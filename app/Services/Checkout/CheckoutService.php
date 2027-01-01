<?php

namespace App\Services\Checkout;

use App\Models\User;
use App\Models\Order;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use App\Services\CartExtra\Contract\CartExtraServiceInterface;
use App\Services\Order\Contract\OrderServiceInterface;
use App\Services\Checkout\Contract\CheckoutServiceInterface;
use App\Services\Inventory\Contract\InventoryServiceInterface;
use App\Services\Reservation\contract\ReservationServiceInterface;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Services\Payment\Contract\PaymentServiceInterface;

class CheckoutService implements CheckoutServiceInterface
{
    public function __construct(
        private CartItemServiceInterface $cartItemService,
        private CartExtraServiceInterface $cartExtraService,
        private OrderServiceInterface $orderService,
        private InventoryServiceInterface $inventoryService,
        private ReservationServiceInterface $reservationService,
        private PaymentServiceInterface $paymentService
    ){}

    public function checkOut(
        User $user,
        User $createdBy,
        array $data
    ): Order
    {
        return DB::transaction(function () use ($user, $createdBy, $data) {
            $paymentMethod = $data['payment_method'];

            unset($data['payment_method']);
            if($paymentMethod !== 'wallet'){
                throw new Exception("Unsupported payment method");
            }

            if ($data['order_type'] === 'dine in') {

                $reservation = $this->reservationService
                    ->getOrderableReservation(
                        $user,
                        $data['reservation_id']
                    );

                $data['reservation_id'] = $reservation->id;

            } else {

                $data['reservation_id'] = null;
            }

            $cartItems = $this->cartItemService
                ->viewCartItemByUser($user);

            $cartExtras = $this->cartExtraService
                ->viewCartExtrasByUser($user);

            if ($cartItems->isEmpty()) {
                throw new Exception("Your cart has no products");
            }

            if (!$this->inventoryService->checkAvailability($cartItems)) {
                throw new Exception("Insufficient ingredient stock");
            }

            $orderItems = [];

            $orderExtras = [];

            $totalAmount = '0.000';

            foreach ($cartItems as $cartItem) {

                $price = $cartItem->price;

                $product = $price->Product;

                $quantity = (string) $cartItem->quantity;

                $attributeSnapshot = $price->AttributeValues
                    ->map(function ($attributeValue) {

                        return $attributeValue->Attribute->name
                            . ':' .
                            $attributeValue->value;

                    })->implode(',');

                $discountAmount = bcmul(bcsub((string) $price->price, (string) $price->final_price, 3), $quantity, 3);

                $totalPrice = bcmul((string) $price->final_price, $quantity, 3);

                $orderItems[] = [
                    'product_id' => $product->id,
                    'price_id' => $price->id,
                    'product_title' => $product->name,
                    'attribute_snapshot' => $attributeSnapshot,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $price->price,
                    'discount_amount' => $discountAmount,
                    'total_price' => $totalPrice
                ];

                $totalAmount = bcadd($totalAmount, $totalPrice, 3);
            }

            foreach ($cartExtras as $cartExtra) {

                $extra = $cartExtra->extra;

                $totalPrice = bcmul((string) $extra->price, $extra->quantity, 3);

                $orderExtras[] = [
                    'extra_id' => $extra->id,
                    'extra_title' => $extra->name,
                    'quantity' => $cartExtra->quantity,
                    'unit_price' => $extra->price,
                    'total_price' => $totalPrice
                ];

                $totalAmount = bcadd($totalAmount, $totalPrice, 3);
            }

            $data['total_amount'] = $totalAmount;

            $data['status'] = 'awaiting_payment';

            $data['payment_expires_at'] = now()->addMinutes(30);

            $data['created_by'] = $createdBy->id;

            $order = $this->orderService
                ->createOrder($user, $data);

            $this->orderService
                ->createOrderItems($order, $orderItems);

            $this->orderService
                ->createOrderExtras($order, $orderExtras);

            $this->paymentService->payOrderByWallet($order->id, $user);


            foreach ($cartItems as $cartItem) {

                if (!$this->cartItemService->deleteCartItem($cartItem)) {
                    throw new Exception("Failed to clear cart items");
                }
            }

            foreach ($cartExtras as $cartExtra) {

                if (!$this->cartExtraService->deleteCartExtra(
                    $user,
                    $cartExtra
                )) {
                    throw new Exception("Failed to clear cart extras");
                }
            }

            return $order->refresh()->load([
                'orderItems',
                'orderExtras',
                'reservation.Table',
                'payments'
            ]);
        });
    }
}