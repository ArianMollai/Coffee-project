<?php

namespace App\Repositories\Wallet;

use Illuminate\Support\Collection;
use App\Models\Wallet;
use App\Models\User;
use Exception;
use App\Repositories\Wallet\Contract\WalletRepositoryInterface;

class WalletRepository implements WalletRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function viewWallets(): Collection
    {
        return Wallet::with('User')->latest()->get();
    }

    public function viewWalletByUser(User $user): ?Wallet
    {
        $wallet = $user->wallet;
        if(!$wallet){
            throw new Exception("There is no wallet for this user");
        }

        return $wallet->load('User');
    }

    public function findWalletByUserForUpdate(User $user): Wallet
    {
        return $user->wallet()->lockForUpdate()->firstOrFail();
    } 

    public function createWallet(User $user): ?Wallet
    {
        $wallet = $user->wallet()->make();

        if(!$wallet->save()){
            throw new Exception("Couldnt create wallet");
        }

        return $wallet->load('User');
    }

    public function updateWallet(Wallet $wallet, array $data): ?Wallet
    {
        $updatedWallet = $wallet->update($data);
        if(!$updatedWallet){
            throw new Exception("Couldnt update wallet");
        }

        return $wallet->load('User');
    }

    public function deleteWallet(Wallet $wallet): bool
    {
        return $wallet->delete();
    }
}
