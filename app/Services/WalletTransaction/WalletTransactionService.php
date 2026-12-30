<?php

namespace App\Services\WalletTransaction;

use App\Repositories\WalletTransaction\Contract\WalletTransactionRepositoryInterface;
use Illuminate\Support\Collection;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Services\Wallet\Contract\WalletServiceInterface;
use Exception;
use App\Services\WalletTransaction\Contract\WalletTransactionServiceInterface;

class WalletTransactionService implements WalletTransactionServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private WalletTransactionRepositoryInterface $walletTransactionRepository,
        private WalletServiceInterface $walletService
        )
    {}

    public function viewTransactions(): Collection
    {
        return $this->walletTransactionRepository->viewWalletTransactions();
    }

    public function viewTransactionsByWallet(Wallet $wallet): Collection
    {
        return $this->walletTransactionRepository->viewWalletTransactionsByWallet($wallet);
    }

    public function viewTransactionsByUser(User $user): Collection
    {
        $wallet = $this->walletService->viewWalletByUser($user);

        return $this->walletTransactionRepository->viewWalletTransactionsByWallet($wallet);
    }

    private function createWalletTransaction(Wallet $wallet, array $data): ?WalletTransaction
    {
        return $this->walletTransactionRepository->createWalletTransaction($wallet, $data);
    }

    public function deposit(User $user, array $data): ?WalletTransaction
    {
        return $this->proccessTransaction($user, $data, 'deposit');
    }

    public function withdraw(User $user, array $data): ?WalletTransaction
    {
        return $this->proccessTransaction($user, $data, 'withdraw');
    }

    private function proccessTransaction(User $user, array $data, string $type): WalletTransaction
    {
        $amount = $data['amount'];

        $this->walletService->validateAmount($amount);

        return DB::transaction(function() use($user, $data, $type, $amount){
            $wallet = $this->walletService->findWalletByUserForUpdate($user);

            if($wallet->status !== "active"){
                throw new Exception("Wallet is blocked");
            }

            $balanceBefore = $wallet->balance;

            if($type === "deposit"){
                $balanceAfter = bcadd($balanceBefore, $amount, 3);
            }elseif($type === "withdraw"){
                if(bccomp($wallet->balance, $amount, 3) < 0){
                    throw new Exception("Insufficient balance");
                }

                $balanceAfter = bcsub($wallet->balance, $amount, 3);
            }else{
                throw new Exception("Invalid transaction type");
            }

            if(bccomp($balanceAfter, '999999999999.999', 3) > 0){
                throw new Exception("Wallet balance limit exceeded");
            }

            $this->walletService->updateBalance($wallet, $balanceAfter);

            return $walletTransaction = $this->createWalletTransaction($wallet, [
                'type' => $type,
                'amount' => $amount,
                'reason' => $data['reason'],
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter
            ]);
        });
    }
}
