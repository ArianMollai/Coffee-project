<?php

namespace App\Services\Checkout\Contract;

use App\Models\User;

interface CheckoutServiceInterface
{
    public function checkOut(User $user, User $createdBy, array $data);
}
