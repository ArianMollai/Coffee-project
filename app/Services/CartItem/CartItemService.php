<?php

namespace App\Services\CartItem;

use App\Repositories\CartItems\Contract\CartItemsRepositoryInterface;
use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Cart_item;
use App\Models\Cart;
use App\Services\Product\Contract\ProductServiceInterface;
use App\Services\Price\Contract\PriceServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Services\Cart\Contract\CartServiceInterface;
use App\Services\Users\Contracts\UserServiceInterface;
use App\Services\CartItem\Contract\CartItemServiceInterface;
use Throwable;
use Exception;
use App\Services\CartExtra\Contract\CartExtraServiceInterface;
use Illuminate\Support\Facades\DB;

class CartItemService implements CartItemServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private CartItemsRepositoryInterface $cartItemRepository,
        private ProductServiceInterface $productService,
        private PriceServiceInterface $priceservice,
        private UserServiceInterface $userService,
        private CartServiceInterface $cartService,
        private CartExtraServiceInterface $cartExtraService
        )
    {}

    public function viewCartItems(): Collection
    {
        return $this->cartItemRepository->viewCartItems();
    }

    public function viewCartItemByUser(User $user): Collection
    {
        return $this->cartItemRepository->viewCartItemByUser($user);
    }

    public function createCartItem(array $data): Cart_item
    {
        $user=$this->userService->get($data['user_id']) ?? throw new ModelNotFoundException("There is no user");

        $cart = $this->cartService->viewCartByUser($user) ?? throw new ModelNotFoundException("There is no cart for this user");

        $price=$this->priceservice->ViewPrice($data['price_id']) ?? throw new ModelNotFoundException("There is no price for this id");

        if($this->cartItemRepository->findCartItembyPrice($cart, $price->id)){
            throw new Exception("This item has been added before");
        }

        return $this->cartItemRepository->createCartItem($cart, [
            'product_id' => $price->product_id,
            'price_id' => $price->id,
            'quantity' => $data['quantity'],
            'unit_price' => $price->final_price
        ]);
    }

    public function updateCartItem(Cart_item $cartItem, array $data): ?Cart_item
    {
        $updateData=[];

        if(isset($data['price_id'])){
            $price=$this->priceservice->ViewPrice($data['price_id']) ?? throw new ModelNotFoundException("There is no price for this id");

            $product=$this->productService->getProductByPrice($price) ?? throw new ModelNotFoundException("This price dosent have any product");

            $updateData['price_id'] = $price->id;
            $updateData['product_id'] = $product->id;
            $updateData['unit_price'] = $price->final_price;
        }

        if(isset($data['quantity'])){
            $updateData['quantity'] = $data['quantity'];
        }

        return $this->cartItemRepository->updateCartItem($cartItem, $updateData);
    }

    public function deleteCartItem(Cart_item $cartItem): bool
    {
        try{
            return $this->cartItemRepository->deleteCartItem($cartItem);
        }catch(Throwable $e){
            throw new Exception("somthing went wrong try again later");
        }
    }

    public function createCartItemWithExtras(User $user, array $data): Cart_item
    {
        return DB::transaction(function () use ($user, $data) {

            $extras = $data['extras'] ?? [];

            $cartItem = $this->createCartItem([
                'user_id' => $user->id,
                'price_id' => $data['price_id'],
                'quantity' => $data['quantity']
            ]);

            foreach ($extras as $extra) {

                $this->cartExtraService->addOrIncrementCartExtra($user, $extra);
            }

            return $cartItem;
        });
    }
}
