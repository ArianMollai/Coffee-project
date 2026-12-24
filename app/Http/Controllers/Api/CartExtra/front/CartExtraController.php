<?php

namespace App\Http\Controllers\Api\CartExtra\front;

use App\Http\Controllers\Controller;
use App\Services\CartExtra\Contract\CartExtraServiceInterface;
use App\Http\Resources\CartExtraResource;
use App\Http\Requests\CartExtra\UpdateCartExtraRequest;
use App\Models\CartExtra;
use Illuminate\Http\Request;
use Exception;

class CartExtraController extends Controller
{
    public function __construct(
        private CartExtraServiceInterface $cartExtraService
    ){}

    public function viewCartExtrasByUser(Request $request)
    {
        return CartExtraResource::collection(
            $this->cartExtraService->viewCartExtrasByUser(
                $request->user()
            )
        );
    }

    public function updateCartExtra(
        CartExtra $cartExtra,
        UpdateCartExtraRequest $request
    ){
        return new CartExtraResource(
            $this->cartExtraService->updateCartExtra(
                $request->user(),
                $cartExtra,
                $request->validated()
            )
        );
    }

    public function deleteCartExtra(
        CartExtra $cartExtra,
        Request $request
    ){
        if (!$this->cartExtraService->deleteCartExtra(
            $request->user(),
            $cartExtra
        )){
            throw new Exception("Failed to delete cart extra");
        }

        return response()->json([
            'message' => 'Cart extra deleted successfully'
        ]);
    }
}