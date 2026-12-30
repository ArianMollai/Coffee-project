<?php

namespace App\Repositories\WalletTransaction;

use Illuminate\Support\Collection;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Repositories\WalletTransaction\Contract\WalletTransactionRepositoryInterface;
use Exception;

class WalletTransactionRepository implements WalletTransactionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}

    public function viewWalletTransactions(): Collection
    {
        return WalletTransaction::with('wallet')->latest()->get();
    }

    public function viewWalletTransactionsByWallet(Wallet $wallet): Collection
    {
        return $wallet->walletTransactions()->with('wallet')->latest()->get();
    }

    public function createWalletTransaction(Wallet $wallet, array $data): ?WalletTransaction
    {
        $walletTransaction = $wallet->walletTransactions()->make($data);

        if(!$walletTransaction->save()){
            throw new Exception("somthing went wrong try again later");
        }

        return $walletTransaction->load('wallet');
    }
}
