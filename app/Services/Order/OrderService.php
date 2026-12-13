<?php

namespace App\Services\Order;

use App\Repositories\Order\Constract\OrderRepositoryInterface;
use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Order;
use App\Models\Order_item;
use App\Services\Order\Constract\OrderServiceInterface;
use Exception;

class OrderService implements OrderServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(private OrderRepositoryInterface $orderRepository)
    {}

    public function viewOrders(): Collection
    {
        return $this->orderRepository->viewOrders();
    }

    public function viewOrdersByUser(User $user): Collection
    {
        return $this->orderRepository->viewOrdersByUser($user);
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
        $allowedTransitions = [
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

        return $this->orderRepository->updateOrderStatus($order, $status);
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
}
