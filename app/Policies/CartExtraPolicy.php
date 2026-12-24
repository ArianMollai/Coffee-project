<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CartExtra;

class CartExtraPolicy
{
    public function update(User $user, CartExtra $cartExtra): bool
    {
        return $user->id === $cartExtra->cart->user_id;
    }

    public function delete(User $user, CartExtra $cartExtra): bool
    {
        return $user->id === $cartExtra->cart->user_id;
    }

    public function adminViewCartExtras(User $user): bool
    {
        if ($user->level === 'creator') {
            return true;
        }

        return $user->HasPermission('view-cart_items');
    }

    public function adminUpdateCartExtra(User $user): bool
    {
        if ($user->level === 'creator') {
            return true;
        }

        return $user->HasPermission('update-cart_items');
    }

    public function adminDeleteCartExtra(User $user): bool
    {
        if ($user->level === 'creator') {
            return true;
        }

        return $user->HasPermission('delete-cart_items');
    }
}