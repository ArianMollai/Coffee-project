<?php

namespace App\Services\Payment;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use App\Services\Order\Contract\OrderServiceInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use Exception;
use App\Services\WalletTransaction\Contract\WalletTransactionServiceInterface;
use App\Services\Reservation\contract\ReservationServiceInterface;
use App\Repositories\Payment\Contract\PaymentRepositoryInterface;
use App\Services\Payment\Contract\PaymentServiceInterface;

class PaymentService implements PaymentServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private OrderServiceInterface $orderService,
        private WalletTransactionServiceInterface $walletTransactionService,
        private ReservationServiceInterface $reservationService
        ){}

    public function viewPayments(): Collection
    {
        return $this->paymentRepository->viewPayments();
    }

    public function viewPaymentsByUser(User $user): Collection
    {
        return $this->paymentRepository->viewPaymentByUser($user);
    }

    public function payOrderByWallet(int $orderId, User $user): Payment
    {
        return DB::transaction(function() use($orderId, $user){
            $order = $this->orderService->findOrderForUpdate($orderId);

            $this->ensureOwnership($order, $user);

            if($order->paid_at !== null){
                throw ValidationException::withMessages(['order' => "Error Processing Request"]);
            }

            if($order->status !== 'awaiting_payment'){
                Throw ValidationException::withMessages(['order' => 'Order cannot be paid']);
            }

            if(!$order->payment_expires_at || $order->payment_expires_at->lte(now())){
                throw ValidationException::withMessages(['order' => 'Order payment has expired']);
            }

            $payment = $this->processWalletPayment($order, $user, (string) $order->total_amount);

            $this->orderService->markAsPaid($order);

            return $payment;

        });
    }

    public function payReservationByWallet(int $reserveId, User $user): Payment
    {
        return DB::transaction(function() use($reserveId, $user){
            $reservation = $this->reservationService->findReservationForUpdate($reserveId);

            $this->ensureOwnership($reservation, $user);

            if($reservation->paid_at !== null){
                throw ValidationException::withMessages(['reservation' => 'Reservation has already been paid']);
            }

            if($reservation->status !== "pending"){
                throw ValidationException::withMessages(['reservation' => 'Reservation cannot be paid']);
            }

            if(!$reservation->payment_expires_at || $reservation->payment_expires_at->lte(now()) || $reservation->ends_at->lte(now())){
                throw ValidationException::withMessages(['reservation' => 'Reservation payment has expired']);
            }

            $payment = $this->processWalletPayment($reservation, $user, (string) $reservation->price);

            $this->reservationService->markAsPaid($reservation);

            return $payment;
        });
    }

    private function processWalletPayment(Order|Reservation $payable, User $user, string $amount): Payment
    {
        $payment = $this->paymentRepository->createPayment($payable, [
            'user_id' => $user->id,
            'amount' => $amount,
            'method' => 'wallet',
            'status' => 'pending'
        ]);

        $walletTransaction = $this->walletTransactionService->withdraw($user, [
            'amount' => $amount,
            'reason' => $payable instanceof Order ? 'order_payment' : 'reservation_payment'
        ]);
        if(!$walletTransaction){
            throw new Exception("Wallet withdrawal failed");
        }

        return $this->paymentRepository->completePayment($payment, $walletTransaction);
    }

    private function ensureOwnership(Order|Reservation $payable, $user): void
    {
        if((int) $payable->user_id !== (int) $user->id){
            throw new AuthorizationException("You do not own this resource");
        }
    }
}
