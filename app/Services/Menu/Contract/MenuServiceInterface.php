<?php

namespace App\Services\Menu\Contract;

use App\Models\User;
use App\Models\Reservation;

interface MenuServiceInterface
{
    public function getMenuByTable(string $uuid): array;
    public function getActiveReservationByTable(User $user, string $uuid): ?Reservation;
}
