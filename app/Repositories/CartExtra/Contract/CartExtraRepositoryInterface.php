<?php

namespace App\Repositories\CartExtra\Contract;

use App\Models\Cart;
use App\Models\CartExtra;
use Illuminate\Support\Collection;

interface CartExtraRepositoryInterface
{
    public function viewCartExtras(Cart $cart): Collection;

    public function findCartExtraByExtra(
        Cart $cart,
        int $extraId
    ): ?CartExtra;

    public function createCartExtra(
        Cart $cart,
        array $data
    ): CartExtra;

    public function updateCartExtra(
        CartExtra $cartExtra,
        array $data
    ): CartExtra;

    public function deleteCartExtra(CartExtra $cartExtra): bool;
}