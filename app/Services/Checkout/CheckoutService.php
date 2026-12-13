<?php

namespace App\Services\Checkout;

use App\Models\User;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use App\Services\Order\Constract\OrderServiceInterface;
use Exception;


class CheckoutService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private CartItemServiceInterface $cartItemService,
        private OrderServiceInterface $orderService
        ){}

    public function checkOut(User $user, array $data)
    {
        $cartItems = $this->cartItemService->viewCartItemByUser($user);

        $order = $this->orderService->createOrder($user, $data) ?? throw new Exception("Couldnt create order");

        foreach($cartItems as $cartItem){
            $this->orderService->
        }

        

    }
}
