<?php

namespace App\Services\Order\Contract;

use App\Repositories\Order\Constract\OrderRepositoryInterface;
use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Order;
use App\Models\Order_item;

interface OrderServiceInterface
{
    public function viewOrders(): Collection;
    public function viewOrdersByUser(User $user): Collection;
    public function createOrder(User $user, array $data);
    public function findOrderForUpdate(int $orderId): ?Order;
    public function updateOrder(Order $order, array $data): ?Order;
    public function createOrderItems(Order $order, array $data): void;
    public function updateOrderStatus(Order $order, string $status): ?Order;
    public function cancelOrder(Order $order, string $reason): ?Order;
    public function createOrderExtras(Order $order, array $data): void;
     public function viewOrderExtrasByOrder(Order $order): Collection;
    public function markAsPaid(Order $order): ?Order;
}
