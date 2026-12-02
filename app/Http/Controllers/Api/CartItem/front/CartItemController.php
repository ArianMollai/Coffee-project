<?php

namespace App\Http\Controllers\Api\CartItem\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use App\Http\Resources\CartItemResource;
use App\Models\User;
use App\Models\Cart_item;
use App\Http\Requests\CartItem\CreateCartItemRequest;


class CartItemController extends Controller
{
    public function __construct(private CartItemServiceInterface $cartItemService){}

    public function viewCartItemsByUser()
    {
        $user=auth()->user();

        return CartItemResource::collection($this->cartItemService->viewCartItemByUser($user));
    }

    public function createCartItems(CreateCartItemRequest $request){
        $validatedRequest=$request->validated();

        $validatedRequest['user_id']=auth()->id();

        return new CartItemResource($this->cartItemService->createCartItem($validatedRequest));
    }

    public function updateCartItems(Cart_item $cartItem, CreateCartItemRequest $request){
        $validatedRequest=$request->validated();

        return new CartItemResource($this->cartItemService->updateCartItem($cartItem, $validatedRequest));
    }

    public function deleteCartItem(Cart_item $cartItem){
        $this->cartItemService->deleteCartItem($cartItem);

        return response()->json([
            'message' => 'Cart item deleted successfully'
        ]);
    }
}
