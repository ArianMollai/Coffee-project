<?php

namespace App\Http\Controllers\Api\CartItem\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use App\Http\Resources\CartItemResource;
use App\Models\User;
use App\Http\Requests\CartItem\AdminCreateCartItemRequest;
use App\Services\Cart\Contract\CartService;
use App\Services\Users\Contracts\UserServiceInterface;
use App\Models\Cart_item;
use App\Http\Requests\CartItem\AdminUpdateCartIemRequest;

class CartItemController extends Controller
{
    public function __construct(
        private CartItemServiceInterface $cartItemService,
        private UserServiceInterface $userService
        ){}
    
    public function viewCartItems(){
        return CartItemResource::collection($this->cartItemService->viewCartItems());
    }

    public function viewCartItemByUser(User $user){
        return CartItemResource::collection($this->cartItemService->viewCartItemByUser($user));
    }

    public function createCartItem(AdminCreateCartItemRequest $request){
        $validatedRequest=$request->validated();

        $user = $this->userService->get($validatedRequest['user_id']);

        return new CartItemResource($this->cartItemService->createCartItemWithExtras($user, $validatedRequest));
    }

    public function updateCartItem(Cart_item $cartItem, AdminUpdateCartIemRequest $request){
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