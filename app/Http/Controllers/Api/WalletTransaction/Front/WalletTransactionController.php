<?php

namespace App\Http\Controllers\Api\WalletTransaction\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WalletTransaction\Contract\WalletTransactionServiceInterface;
use App\Http\Resources\WalletTransactionResource;
use App\Http\Requests\WalletTransaction\AdminDepositRequest;

class WalletTransactionController extends Controller
{
    public function __construct(private WalletTransactionServiceInterface $walletTransactionService){}

    public function viewMyTransactions(Request $request){
        return WalletTransactionResource::collection($this->walletTransactionService->viewTransactionsByUser($request->user()));
    }

/*     public function deposit(AdminDepositRequest $request){
        return new WalletTransactionResource($this->walletTransactionService->deposit($request->user(), $request->validated()));
    }

    public function withdraw(AdminDepositRequest $request){
        return new WalletTransactionResource($this->walletTransactionService->withdraw($request->user(), $request->validated()));
    } */
}
