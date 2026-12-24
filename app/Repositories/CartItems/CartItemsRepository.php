<?php

namespace App\Repositories\CartItems;

use Illuminate\Support\Collection;
use App\Models\Cart_item;
use App\Models\Cart;
use App\Models\User;
use App\Repositories\CartItems\Contract\CartItemsRepositoryInterface;

class CartItemsRepository implements CartItemsRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}

    public function viewCartItems(): Collection
    {
        return Cart_item::with('Product')->with('price')->latest()->get();
    }

    public function viewCartItem(int $id): ?Cart_item
    {
        return Cart_item::with("Product")->with('price')->findOrFail($id);
    }

    public function viewCartItemByUser(User $user): Collection
    {
        $cart=$user->Cart;

        if(! $cart){
            return new collection();
        }

        return $cart->cart_items()->with(['Product', 'price.Product', 'price.AttributeValues.Attribute'])->get();
    }

    public function createCartItem(Cart $cart, array $data): Cart_item
    {
        $cartItem=$cart->cart_items()->create($data);

        return $cartItem->load(['Product', 'price']);
    }

    public function updateCartItem(Cart_item $cartItem, array $data): ?Cart_item
    {
        $cartItem->update($data);

        return $cartItem->load(['Product', 'price']);;
    }

    public function deleteCartItem(Cart_item $cartItem): bool
    {
        return $cartItem->delete();
    }

    public function findCartItembyPrice(Cart $cart, int $priceId): ?Cart_item
    {
       return $cart->Cart_items()->where('price_id', $priceId)->first();
    }
}
