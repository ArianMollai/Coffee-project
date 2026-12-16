<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use App\Models\Order_item;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function adminviewAny(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-orders');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function adminview(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-orders');
    }

    public function adminViewByUser(User $user, User $model): bool
    {
        if($user->id === $model->id){
            return true;
        }

        if($model->level === "creator"){
            return false;
        }

        if($user->level === 'creator'){
            return true;
        }

        return $user->HasPermission('view-orders');
    }

    /**
     * Determine whether the user can create models.
     */
    public function adminCheckout(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('create-orders');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function adminupdate(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('update-orders');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }

    public function adminUpdateStatus(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('update_status-orders');
    }

    public function adminCancel(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('cancel-orders');
    }

    public function viewOrdersByUser(User $user): bool
    {
        return true;
    }

    public function viewOrder(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    public function updateOrder(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    public function cancelOrder(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    public function viewOrderItem(User $user, $orderItem): bool
    {
        if($user->level === "creator"){
            return true;
        }

        $order = $orderItem->order;

        if($order->user_id === $user->id){
            return true;
        }

        return $user->HasPermission('view-orders');
    }
}
