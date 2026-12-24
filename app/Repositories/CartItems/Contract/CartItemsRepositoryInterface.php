<?php

namespace App\Repositories\CartItems\Contract;

use Illuminate\Support\Collection;
use App\Models\Cart_item;
use App\Models\Cart;
use App\Models\User;

interface CartItemsRepositoryInterface
{
    public function viewCartItems(): Collection;
    public function viewCartItem(int $id): ?Cart_item;
    public function createCartItem(Cart $cart, array $data): Cart_item;
    public function updateCartItem(Cart_item $cartItem, array $data): ?Cart_item;
    public function deleteCartItem(Cart_item $cartItem): bool;
    public function viewCartItemByUser(User $user): Collection;
    public function findCartItembyPrice(Cart $cart, int $priceId): ?Cart_item;
}