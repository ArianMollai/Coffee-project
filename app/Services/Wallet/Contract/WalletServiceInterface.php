<?php

namespace App\Services\Wallet\Contract;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Wallet;

interface WalletServiceInterface
{
    public function viewWallets(): Collection;
    public function viewWalletByUser(User $user): ?Wallet;
    public function findWalletByUserForUpdate(User $user): Wallet;
    public function createWallet(User $user): ?Wallet;
    public function deleteWallet(Wallet $wallet): bool;
    public function validateAmount(string $amount): void;
    public function updateStatus(Wallet $wallet, string $status): ?Wallet;
    public function updateBalance(Wallet $wallet, string $amount): ?Wallet;
}
