<?php

namespace App\Services\CartExtra\Contract;

use App\Models\User;
use App\Models\CartExtra;
use Illuminate\Support\Collection;

interface CartExtraServiceInterface
{
    public function viewCartExtrasByUser(User $user): Collection;

    public function createCartExtra(
        User $user,
        array $data
    ): CartExtra;

    public function updateCartExtra(
        User $user,
        CartExtra $cartExtra,
        array $data
    ): CartExtra;

    public function deleteCartExtra(
        User $user,
        CartExtra $cartExtra
    ): bool;

    public function addOrIncrementCartExtra(User $user, array $data): CartExtra;
}