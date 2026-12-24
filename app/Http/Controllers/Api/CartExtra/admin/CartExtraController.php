<?php

namespace App\Http\Controllers\Api\CartExtra\admin;

use App\Http\Controllers\Controller;
use App\Services\CartExtra\Contract\CartExtraServiceInterface;
use App\Http\Resources\CartExtraResource;
use App\Http\Requests\CartExtra\UpdateCartExtraRequest;
use App\Models\User;
use App\Models\CartExtra;
use Exception;

class CartExtraController extends Controller
{
    public function __construct(
        private CartExtraServiceInterface $cartExtraService
    ){}

    public function viewCartExtrasByUser(User $user)
    {
        return CartExtraResource::collection(
            $this->cartExtraService->viewCartExtrasByUser($user)
        );
    }

    public function updateCartExtra(
        User $user,
        CartExtra $cartExtra,
        UpdateCartExtraRequest $request
    ){
        return new CartExtraResource(
            $this->cartExtraService->updateCartExtra(
                $user,
                $cartExtra,
                $request->validated()
            )
        );
    }

    public function deleteCartExtra(
        User $user,
        CartExtra $cartExtra
    ){
        if (!$this->cartExtraService->deleteCartExtra(
            $user,
            $cartExtra
        )){
            throw new Exception("Failed to delete cart extra");
        }

        return response()->json([
            'message' => 'Cart extra deleted successfully'
        ]);
    }
}