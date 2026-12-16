<?php

namespace App\Services\Checkout;

use App\Models\User;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use App\Services\Order\Constract\OrderServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Services\Product\Contract\ProductServiceInterface;
use App\Services\Checkout\Contract\CheckoutServiceInterface;

class CheckoutService implements CheckoutServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private CartItemServiceInterface $cartItemService,
        private OrderServiceInterface $orderService,
        private ProductServiceInterface $productService
    ){}

    public function checkOut(User $user, User $createdBy, array $data)
    {
        $cartItems = $this->cartItemService->viewCartItemByUser($user);
        if($cartItems->isEmpty()){
            throw new Exception("You have no product in your cart item");
        }

/*         dd([
            'user_id' => $user->id,
            'cart' => $user->Cart,
            'cart_items' => $cartItems
        ]); */

        return DB::transaction(function() use($user, $cartItems, $createdBy, $data){
            $orderItems = [];
            
            $totalAmount = 0;

            foreach($cartItems as $cartItem){
                $price = $cartItem->price;
                
                $product = $price->Product;

                $attributeSnapShot = $price->AttributeValues->map(function($attributeValue){
                    return $attributeValue->Attribute->name . ':' . $attributeValue->value;
                })->implode(',');

                $discountAmount = ($price->price - $price->final_price) * $cartItem->quantity;
                $totalPrice = $price->final_price * $cartItem->quantity;

                $orderItems[] = [

                    'product_title' => $product->name,
                    'attribute_snapshot' => $attributeSnapShot,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $price->price,
                    'discount_amount' => $discountAmount,
                    'total_price' => $totalPrice
                ];

                $this->cartItemService->deleteCartItem($cartItem);

                $totalAmount += $totalPrice;
            }

            $data['total_amount'] = $totalAmount;
            $data['status'] = 'pending';
            $data['created_by'] = $createdBy->id;

            $order = $this->orderService->createOrder($user, $data);

            $this->orderService->createOrderItems($order, $orderItems);

            return $order;

        });
        







    }
}
