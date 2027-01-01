<?php

namespace App\Repositories\Payment;

use Illuminate\Support\Collection;
use App\Models\Payment;
use App\Models\User;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Exception;
use App\Repositories\Payment\Contract\PaymentRepositoryInterface;

class PaymentRepository implements PaymentRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(){}

    public function viewPayments(): Collection
    {
        return Payment::with(['payable', 'user', 'walletTransaction'])->latest()->get();
    }

    public function viewPaymentByUser(User $user): Collection
    {
        return $user->payments()->with(['payable', 'walletTransaction'])->latest()->get();
    }

    public function createPayment(Order|Reservation|Wallet $payable, array $data): Payment
    {
        $payment = $payable->payments()->make($data);
        if(!$payment->save()){
            throw new Exception("Failed to create payment");
        }

        return $payment;
    }

    public function completePayment(Payment $payment, WalletTransaction $walletTransaction): Payment
    {
        if(!$payment->update([
            'status' => 'completed',
            'wallet_transaction_id' => $walletTransaction->id,
            'completed_at' => now()
        ])){
            throw new Exception("Failed to complete payment");
        }

        return $payment->refresh();
    }



}
