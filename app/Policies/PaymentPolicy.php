<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;
use App\Models\Reservation;
use Illuminate\Auth\Access\Response;

class PaymentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function adminViewAny(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-payments');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function adminView(User $user, Payment $payment): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-payments');
    }

    public function adminViewByUser(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('view-payments');
    }

    public function adminpayReservationByWallet(User $user): bool
    {
        if($user->level === "creator"){
            return true;
        }

        return $user->HasPermission('pay-reservation');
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
    public function update(User $user, Payment $payment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Payment $payment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Payment $payment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Payment $payment): bool
    {
        return false;
    }

    public function payReservationByWallet(User $user, Reservation $reservation): bool
    {
        return (int) $user->id === (int) $reservation->user_id;
    }
}
