<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Access\Response;

class WalletPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-wallets');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-wallets');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Wallet $wallet): bool
    {
        return false;
    }

    public function updateStatus(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('update_status-wallets');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Wallet $wallet): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('delete-wallets');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Wallet $wallet): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Wallet $wallet): bool
    {
        return false;
    }

    public function deposit(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('deposit');
    }

    public function withdraw(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('withdraw');
    }
}
