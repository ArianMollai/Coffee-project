<?php

namespace App\Repositories\Wallet\Contract;

use Illuminate\Support\Collection;
use App\Models\User;
use App\Models\Wallet;


interface WalletRepositoryInterface
{
    public function viewWallets(): Collection;
    public function viewWalletByUser(User $user): ?Wallet;
    public function createWallet(User $user): ?Wallet;
    public function updateWallet(Wallet $wallet, array $data): ?Wallet;
    public function deleteWallet(Wallet $wallet): bool;
    public function findWalletByUserForUpdate(User $user): Wallet;
}
