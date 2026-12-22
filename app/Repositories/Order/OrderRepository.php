<?php

namespace App\Repositories\Order;

use Illuminate\Support\Collection;
use App\Models\Order;
use App\Models\Order_item;
Use App\Models\User;
use App\Repositories\Order\Constract\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function viewOrders(): Collection
    {
        return Order::with(['user', 'orderItems'])->latest()->get();
    }

    public function viewOrdersByUser(User $user): Collection
    {
        return $user->Orders()->with('orderItems')->latest()->get();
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

        return $order->load(['orderItems', 'user']);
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

        return $order->load(['orderItems', 'user']);
    }

    public function viewOrderItemsByOrder(Order $order): Collection
    {
        return $order->orderItems()->with('Price.Ingridients')->get();
    }
}
