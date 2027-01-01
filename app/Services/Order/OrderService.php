<?php

namespace App\Services\Order;

use App\Repositories\Order\Contract\OrderRepositoryInterface;
use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Order;
use App\Models\Order_item;
use App\Services\Order\Contract\OrderServiceInterface;
use Exception;
use App\Services\Inventory\Contract\InventoryServiceInterface;
use Illuminate\Support\Facades\DB;

class OrderService implements OrderServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private InventoryServiceInterface $inventoryService
        )
    {}

    public function viewOrders(): Collection
    {
        return $this->orderRepository->viewOrders();
    }

    public function viewOrdersByUser(User $user): Collection
    {
        return $this->orderRepository->viewOrdersByUser($user);
    }

    public function findOrderForUpdate(int $orderId): ?Order
    {
        return $this->orderRepository->findOrderForUpdate($orderId);
    }

    public function createOrder(User $user, array $data)
    {
        return $this->orderRepository->createOrder($user, $data);
    }

    public function updateOrder(Order $order, array $data): ?Order
    {
        $allowedMethods = ['pending', 'confirmed', 'preparing'];

        if(!in_array($order->status, $allowedMethods, true)){
            throw new Exception('This order cant be updated');
        }

        return $this->orderRepository->updateOrder($order, $data);
    }

    public function createOrderItems(Order $order, array $data): void
    {
        $this->orderRepository->createOrderItems($order, $data);
    }

    public function updateOrderStatus(Order $order, string $status): ?Order
    {
        return DB::transaction(function() use($order, $status){
            $order = $this->orderRepository->findOrderForUpdate($order->id);

            $allowedTransitions = [
                'awaiting_payment' => [],
                'pending' => ['confirmed'],
                'confirmed' => ['preparing'],
                'preparing' => ['ready'],
                'ready' => ['completed'],
                'completed' => [],
                'cancelled' => []
            ];

            if(!in_array($status, $allowedTransitions[$order->status] ?? [], true)){
                throw new Exception("This transition is not defined");
            }

            if($order->status === "pending" && $status === "confirmed"){
                $orderItems = $this->orderRepository->viewOrderItemsByOrder($order);
                if($orderItems->isEmpty()){
                    throw new Exception("Order has no items");
                }

/*                 if(!$this->inventoryService->checkAvailability($orderItems)){
                    throw new Exception("Insufficient ingredient stock");
                } */

                if($order->paid_at === null){
                    throw new Exception("Order has not been paid");
                }

                $this->inventoryService->deductStock($orderItems);
            }

            $updatedOrder = $this->orderRepository->updateOrderStatus($order, $status);
            if(!$updatedOrder){
                throw new Exception("Failed to update order status");
            }

            return $updatedOrder;
        });
    }

    public function cancelOrder(Order $order, string $reason): ?Order
    {
        $allowedStatuses = [
            'pending', 'confirmed', 'preparing'
        ];

        if($order->status === "cancelled"){
            return $order;
        }

        if(!in_array($order->status, $allowedStatuses, true)){
            throw new Exception("Cant cancel the order");
        }

        $refundCharge = match($order->status){
            'pending' => 100,
            'confirmed' => 50,
            'preparing' => 40,
            default => 0
        };

        $cancellingUser = auth()->user();

        $refundAmount = $order->total_amount * ($refundCharge / 100);

        return $this->orderRepository->updateOrder($order, [
            'status' => 'cancelled',
            'cancelled_by' => $cancellingUser->id,
            'cancel_reason' => $reason,
            'refund_percentage' => $refundCharge,
            'refund_amount' => $refundAmount,
            'cancelled_at' => now()
        ]);
    }

    public function createOrderExtras(Order $order, array $data): void
    {
        $this->orderRepository->createOrderExtras($order, $data);
    }

    public function viewOrderExtrasByOrder(Order $order): Collection
    {
        return $this->orderRepository->viewOrderExtrasByOrder($order);
    }

    public function markAsPaid(Order $order): ?Order
    {
        if($order->status !== 'awaiting_payment' || $order->paid_at !== null){
            throw new Exception("Order cannot be marked as paid");
        }

        return $this->orderRepository->markAsPaid($order);
    }
}
