<?php

namespace App\Repositories\Order;

use Illuminate\Support\Collection;
use App\Models\Order;
use App\Models\Order_item;
Use App\Models\User;
use App\Repositories\Order\Contract\OrderRepositoryInterface;
use App\Models\OrderExtra;
use Exception;

class OrderRepository implements OrderRepositoryInterface
{
    public function viewOrders(): Collection
    {
        return Order::with(['user', 'orderItems', 'orderExtras', 'reservation.Table'])->latest()->get();
    }

    public function viewOrdersByUser(User $user): Collection
    {
        return $user->Orders()->with(['orderItems', 'orderExtras', 'user', 'reservation.Table'])->latest()->get();
    }

    public function findOrderForUpdate(int $orderId): Order
    {
        return Order::lockForUpdate()->findOrFail($orderId);
    }

    public function createOrder(User $user, array $data): Order
    {
        $order = $user->Orders()->make($data);

        if(! $order->save()){
            throw new Exception("couldnt create order");
        }

        return $order->load('orderItems');
    }

    public function updateOrder(Order $order, array $data): ?Order
    {
        if(! $order->update($data)){
            throw new Exception("couldnt update order");
        }

        return $order->load(['orderItems', 'orderExtras', 'user', 'reservation.Table']);
    }

    public function createOrderItems(Order $order, array $data): void
    {
        $now = now();

        $items = array_map(function ($item) use ($order, $now){
            return array_merge($item, [
                'order_id' => $order->id,
                'created_at' => $now
            ]);
        }, $data);

        if(!Order_item::insert($items)){
            throw new Exception("Error Processing Request");
        }
    }

    public function updateOrderStatus(Order $order, string $status): ?Order
    {
        $order->update(['status' => $status]);

        return $order->load(['orderItems', 'orderExtras', 'user', 'reservation.Table']);
    }

    public function viewOrderItemsByOrder(Order $order): Collection
    {
        return $order->orderItems()->with('Price.Ingridients')->get();
    }

    public function createOrderExtras(Order $order, array $data): void
    {
        if (empty($data)) {
            return;
        }

        $now = now();

        $extras = array_map(function ($extra) use ($order, $now) {

            return array_merge($extra, [
                'order_id' => $order->id,
                'created_at' => $now,
                'updated_at' => $now
            ]);

        }, $data);

        if (!OrderExtra::insert($extras)) {
            throw new Exception("Failed to create order extras");
        }
    }

    public function viewOrderExtrasByOrder(Order $order): Collection
    {
        return $order->orderExtras;
    }

    public function markAsPaid(Order $order): Order
    {
        if(!$order->update([
            'status' => 'pending',
            'paid_at' => now(),
            'payment_expires_at' => null
        ])){
            throw new Exception("Failed to update order payment status");
        }

        return $order;
    }
}
