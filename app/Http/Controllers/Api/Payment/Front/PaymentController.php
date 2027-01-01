<?php

namespace App\Http\Controllers\Api\Payment\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Payment\Contract\PaymentServiceInterface;
use App\Http\Resources\PaymentResource;
use App\Models\Reservation;

class PaymentController extends Controller
{
    public function __construct(private PaymentServiceInterface $paymentService){}

    public function viewPayments(){
        $user = auth()->user();

        return PaymentResource::collection($this->paymentService->viewPaymentsByUser($user));
    }

    public function payReservationByWallet(Reservation $reservation){
        $user = auth()->user();

        return new PaymentResource($this->paymentService->payReservationByWallet($reservation->id, $user));
    }
}
