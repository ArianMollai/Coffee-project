<?php

namespace App\Services\Wallet;

use Illuminate\Support\Collection;
use App\Repositories\Wallet\Contract\WalletRepositoryInterface;
use App\Models\User;
use App\Models\Wallet;
use App\Services\Wallet\Contract\WalletServiceInterface;
use Exception;

class WalletService implements WalletServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(private WalletRepositoryInterface $walletRepository)
    {}

    public function viewWallets(): Collection
    {
        return $this->walletRepository->viewWallets();
    }

    public function viewWalletByUser(User $user): ?Wallet
    {
        return $this->walletRepository->viewWalletByUser($user);
    }

    public function findWalletByUserForUpdate(User $user): Wallet
    {
        return $this->walletRepository->findWalletByUserForUpdate($user);
    }

    public function createWallet(User $user): ?Wallet
    {
        return $this->walletRepository->createWallet($user);
    }

    public function deleteWallet(Wallet $wallet): bool
    {
        return $this->walletRepository->deleteWallet($wallet);
    }

    public function validateAmount(string $amount): void
    {
        if(!preg_match('/^[0-9]{1,12}(\.[0-9]{1,3})?\z/', $amount)){
            throw new \InvalidArgumentException("Invalid amount format");
        }

        if(bccomp($amount, '0', 3) <= 0){
            throw new \InvalidArgumentException("Amount must be greater than zero");
        }
    }

    public function updateStatus(Wallet $wallet, string $status): ?Wallet
    {
        return $this->walletRepository->updateWallet($wallet, ['status' => $status]);
    }

    public function updateBalance(Wallet $wallet, string $balance): ?Wallet
    {
        return $this->walletRepository->updateWallet($wallet, ['balance' => $balance]);
    }
}