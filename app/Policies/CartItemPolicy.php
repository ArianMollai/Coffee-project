<?php

namespace App\Policies;

use App\Models\Cart_item;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Exception;

class CartItemPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Cart_item $cartItem): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Cart_item $cartItem): bool
    {
        $cart=$cartItem->cart ?? throw new Exception("No Cart found");

        return $user->id === $cart->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Cart_item $cartItem): bool
    {
        $cart=$cartItem->cart ?? throw new Exception("No Cart found");

        return $user->id === $cart->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Cart_item $cartItem): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Cart_item $cartItem): bool
    {
        return false;
    }

    public function adminViewCartItems(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-cart_items');
    }

    public function adminViewCartItemsByUser(User $user, User $model): bool
    {
        if($user->level === "creator"){
            return true;
        }

        if($model->level === "creator"){
            return false;
        }

        return $user->HasPermission('view-cart_items');
    }

    public function adminCreateCartItems(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('create-cart_items');
    }

    public function adminUpdateCartItems(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('update-cart_items');
    }

    public function adminDeleteCartItems(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('delete-cart_items');
    }
}
