<?php

namespace App\Repositories\Order\Contract;

use Illuminate\Support\Collection;
use App\Models\Order;
use App\Models\Order_item;
Use App\Models\User;

interface OrderRepositoryInterface
{
    public function viewOrders(): Collection;
    public function viewOrdersByUser(User $user): Collection;
    public function findOrderForUpdate(int $orderId): Order;
    public function createOrder(User $user, array $data): Order;
    public function updateOrder(Order $order, array $data): ?Order;
    public function createOrderItems(Order $order, array $data): void;
    public function updateOrderStatus(Order $order, string $status): ?Order;
    public function viewOrderItemsByOrder(Order $order): Collection;
    public function createOrderExtras(Order $order, array $data): void;
    public function viewOrderExtrasByOrder(Order $order): Collection;
    public function markAsPaid(Order $order): Order;
}
