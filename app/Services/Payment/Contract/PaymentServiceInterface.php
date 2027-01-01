<?php

namespace App\Services\Payment\Contract;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;

interface PaymentServiceInterface
{
    public function viewPayments(): Collection;
    public function viewPaymentsByUser(User $user): Collection;
    public function payOrderByWallet(int $orderId, User $user): Payment;
    public function payReservationByWallet(int $reserveId, User $user): Payment;
}
