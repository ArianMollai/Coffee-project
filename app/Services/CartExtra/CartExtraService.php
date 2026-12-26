<?php

namespace App\Services\CartExtra;

use App\Models\User;
use App\Models\Cart;
use App\Models\CartExtra;
use Illuminate\Support\Collection;
use App\Repositories\CartExtra\Contract\CartExtraRepositoryInterface;
use App\Services\CartExtra\Contract\CartExtraServiceInterface;
use App\Services\Cart\Contract\CartServiceInterface;
use App\Services\Extra\Contract\ExtraServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;

class CartExtraService implements CartExtraServiceInterface
{
    public function __construct(
        private CartExtraRepositoryInterface $cartExtraRepository,
        private CartServiceInterface $cartService,
        private ExtraServiceInterface $extraService
    ){}

    public function viewCartExtrasByUser(User $user): Collection
    {
        $cart = $this->cartService->viewCartByUser($user);

        if (!$cart) {
            return collect();
        }

        return $this->cartExtraRepository
            ->viewCartExtras($cart);
    }

    public function createCartExtra(
        User $user,
        array $data
    ): CartExtra
    {
        $cart = $this->getCart($user);

        $extra = $this->extraService->ViewExtra($data['extra_id'])
            ?? throw new ModelNotFoundException("Extra not found");

        $this->validateQuantity($data['quantity']);

        $cartExtra = $this->cartExtraRepository
            ->findCartExtraByExtra($cart, $extra->id);

        if ($cartExtra) {
            throw ValidationException::withMessages([
                'extra_id' => 'This extra has already been added'
            ]);
        }

        return $this->cartExtraRepository->createCartExtra(
            $cart,
            [
                'extra_id' => $extra->id,
                'quantity' => $data['quantity']
            ]
        );
    }

    public function updateCartExtra(
        User $user,
        CartExtra $cartExtra,
        array $data
    ): CartExtra
    {
        $this->ensureCartOwnership($user, $cartExtra);

        $this->validateQuantity($data['quantity']);

        return $this->cartExtraRepository->updateCartExtra(
            $cartExtra,
            [
                'quantity' => $data['quantity']
            ]
        );
    }

    public function deleteCartExtra(
        User $user,
        CartExtra $cartExtra
    ): bool
    {
        $this->ensureCartOwnership($user, $cartExtra);

        return $this->cartExtraRepository
            ->deleteCartExtra($cartExtra);
    }

    private function getCart(User $user): Cart
    {
        return $this->cartService->viewCartByUser($user)
            ?? throw new ModelNotFoundException("Cart not found");
    }

    private function validateQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be greater than zero'
            ]);
        }
    }

    private function ensureCartOwnership(
        User $user,
        CartExtra $cartExtra
    ): void
    {
        $cart = $this->getCart($user);

        if ($cart->id !== $cartExtra->cart_id) {
            throw new AuthorizationException(
                "This extra does not belong to the selected cart"
            );
        }
    }

    public function addOrIncrementCartExtra(User $user, array $data): CartExtra
    {
        $cart = $this->getCart($user);

        $this->validateQuantity($data['quantity']);

        $cartExtra = $this->cartExtraRepository->findCartExtraByExtra($cart, $data['extra_id']);

        if ($cartExtra) {
            return $this->updateCartExtra($user, $cartExtra, ['quantity' => $cartExtra->quantity + $data['quantity']]);
        }
        
        return $this->createCartExtra($user, $data);
    }

}