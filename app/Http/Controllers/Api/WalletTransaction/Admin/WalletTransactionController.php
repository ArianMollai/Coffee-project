<?php

namespace App\Http\Controllers\Api\WalletTransaction\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WalletTransaction\Contract\WalletTransactionServiceInterface;
use App\Http\Resources\WalletTransactionResource;
use App\Models\WalletTransaction;
use App\Models\Wallet;
use App\Models\User;
use App\Http\Requests\WalletTransaction\AdminDepositRequest;

class WalletTransactionController extends Controller
{
    public function __construct(private WalletTransactionServiceInterface $walletTransactionService){}

    public function viewTransactions(){
        return WalletTransactionResource::collection($this->walletTransactionService->viewTransactions());
    }

    public function viewWalletTransaction(WalletTransaction $walletTransaction){
        return new WalletTransactionResource($walletTransaction);
    }

    public function viewTransactionByWallet(Wallet $wallet){
        return WalletTransactionResource::collection($this->walletTransactionService->viewTransactionsByWallet($wallet));
    }

    public function viewTransactionByUser(User $user){
        return WalletTransactionResource::collection($this->walletTransactionService->viewTransactionsByUser($user));
    }

    public function deposit(User $user, AdminDepositRequest $request){
        return new WalletTransactionResource($this->walletTransactionService->deposit($user, $request->validated()));
    }

    public function withdraw(User $user, AdminDepositRequest $request){
        return new WalletTransactionResource($this->walletTransactionService->withdraw($user, $request->validated()));
    }
}
