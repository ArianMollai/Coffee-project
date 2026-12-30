<?php

namespace App\Repositories\WalletTransaction\Contract;

use Illuminate\Support\Collection;
use App\Models\Wallet;
use App\Models\WalletTransaction;

interface WalletTransactionRepositoryInterface
{
    public function viewWalletTransactions(): Collection;
    public function viewWalletTransactionsByWallet(Wallet $wallet): Collection;
    public function createWalletTransaction(Wallet $wallet, array $data): ?WalletTransaction;
}
