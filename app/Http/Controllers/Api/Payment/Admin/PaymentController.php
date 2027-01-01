<?php

namespace App\Http\Controllers\Api\Payment\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Payment\Contract\PaymentServiceInterface;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Models\User;
use App\Models\Reservation;

class PaymentController extends Controller
{
    public function __construct(private PaymentServiceInterface $paymentService){}

    public function viewPayments(){
        return PaymentResource::collection($this->paymentService->viewPayments());
    }

    public function viewPayment(Payment $payment){
        return new PaymentResource($payment);
    }

    public function viewPaymentsByUser(User $user){
        return PaymentResource::collection($this->paymentService->viewPaymentsByUser($user));
    }

    public function payReservationByWallet(Reservation $reservation){
        return new PaymentResource($this->paymentService->payReservationByWallet($reservation->id, $reservation->user));
    }
}
