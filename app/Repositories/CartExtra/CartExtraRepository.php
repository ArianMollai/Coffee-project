<?php

namespace App\Repositories\CartExtra;

use App\Models\Cart;
use App\Models\CartExtra;
use Illuminate\Support\Collection;
use App\Repositories\CartExtra\Contract\CartExtraRepositoryInterface;

class CartExtraRepository implements CartExtraRepositoryInterface
{
    public function viewCartExtras(Cart $cart): Collection
    {
        return $cart->cartExtras()
            ->with('extra')
            ->latest()
            ->get();
    }

    public function findCartExtraByExtra(
        Cart $cart,
        int $extraId
    ): ?CartExtra
    {
        return $cart->cartExtras()
            ->where('extra_id', $extraId)
            ->first();
    }

    public function createCartExtra(
        Cart $cart,
        array $data
    ): CartExtra
    {
        $cartExtra = $cart->cartExtras()->create($data);

        return $cartExtra->load('extra');
    }

    public function updateCartExtra(
        CartExtra $cartExtra,
        array $data
    ): CartExtra
    {
        $cartExtra->update($data);

        return $cartExtra->load('extra');
    }

    public function deleteCartExtra(CartExtra $cartExtra): bool
    {
        return $cartExtra->delete();
    }
}