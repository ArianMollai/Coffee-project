<?php

namespace App\Http\Controllers\Api\Checkout\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Checkout\Contract\CheckoutServiceInterface;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Models\User;
use App\Http\Resources\OrderResource;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutServiceInterface $checkoutService){}

    public function checkout(CreateOrderRequest $request){
        $user = auth()->user();

        $validatedRequest = $request->validated();

        return new OrderResource($this->checkoutService->checkOut($user, $request->user(), $validatedRequest));
    }
}
