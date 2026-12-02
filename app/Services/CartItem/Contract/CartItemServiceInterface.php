<?php

namespace App\Services\CartItem\Contract;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Cart;
use App\Models\Cart_item;

interface CartItemServiceInterface
{
    public function viewCartItems(): Collection;
    public function viewCartItemByUser(User $user): Collection;
    public function createCartItem(array $data): Cart_item;
    public function updateCartItem(Cart_item $cartItem, array $data): ?Cart_item;
    public function deleteCartItem(Cart_item $cartItem): bool;

}
