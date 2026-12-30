<?php

namespace App\Services\WalletTransaction\Contract;

use App\Models\Wallet;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Collection;

interface WalletTransactionServiceInterface
{
    public function viewTransactions(): Collection;
    public function viewTransactionsByWallet(Wallet $wallet): Collection;
    public function viewTransactionsByUser(User $user): Collection;
    public function deposit(User $user, array $data): ?WalletTransaction;
    public function withdraw(User $user, array $data): ?WalletTransaction;
}
