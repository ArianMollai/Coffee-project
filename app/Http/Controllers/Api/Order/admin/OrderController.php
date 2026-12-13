<?php

namespace App\Http\Controllers\Api\Order\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Order\Constract\OrderServiceInterface;
use App\Http\Resources\OrderResource;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Models\Order;
use App\Http\Requests\Order\updateStatusOrderRequest;
use App\Models\Order\Order_item;
use App\Http\Resources\OrderItemsResource;
use App\Models\User;
use App\Http\Requests\Order\CancelOrderRequest;

class OrderController extends Controller
{
    public function __construct(private OrderServiceInterface $orderService){}

    public function viewOrders(){
        return OrderResource::collection($this->orderService->viewOrders());
    }

    public function viewOrder(Order $order){
        return new OrderResource($order->load(['user', 'orderItems']));
    }

    public function viewOrdersByUser(User $user){
        return OrderResource::collection($this->orderService->viewOrdersByUser($user));
    }

    public function updateOrder(Order $order, UpdateOrderRequest $request){
        $validatedRequest= $request->validated();

        return new OrderResource($this->orderService->updateOrder($order, $validatedRequest));
    }

    public function updateOrderStatus(Order $order, updateStatusOrderRequest $request){
        $data = $request->validated();

        return new OrderResource($this->orderService->updateOrderStatus($order, $data['status']));
    }

    public function cancelOrder(Order $order, CancelOrderRequest $request){
        $data = $request->validated();

        $this->orderService->cancelOrder($order, $data['reason']);

        return response()->json([
            'message' => 'Order cancelled successfully'
        ]);
    }

    public function viewOrderItem(Order_item $orderItem){
        return new OrderItemsResource($orderItem);
    }
}
