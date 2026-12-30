<?php

namespace App\Http\Controllers\Api\Wallet\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Wallet\Contract\WalletServiceInterface;
use App\Http\Resources\WalletResource;

class WalletController extends Controller
{
    public function __construct(private WalletServiceInterface $walletService){}

    public function viewWalletByUser(){
        $user = auth()->user();

        return new WalletResource($this->walletService->viewWalletByUser($user));
    }
}
