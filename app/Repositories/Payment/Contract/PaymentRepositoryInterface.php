<?php

namespace App\Repositories\Payment\Contract;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Wallet;
use App\Models\WalletTransaction;

interface PaymentRepositoryInterface
{
    public function viewPayments(): Collection;
    public function viewPaymentByUser(User $user): Collection;
    public function createPayment(Order | Reservation | Wallet $payable, array $data): Payment;
    public function completePayment(Payment $payment, WalletTransaction $walletTransaction): Payment;
}
