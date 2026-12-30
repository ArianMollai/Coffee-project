<?php

namespace App\Http\Controllers\Api\Wallet\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Wallet\Contract\WalletServiceInterface;
use App\Http\Resources\WalletResource;
use App\Models\User;
use App\Models\Wallet;
use App\Http\Requests\Wallet\UpdateWalletRequest;

class WalletController extends Controller
{
    public function __construct(private WalletServiceInterface $walletService){}

    public function viewWallets(){
        return WalletResource::collection($this->walletService->viewWallets());
    }

    public function viewWalletByUser(User $user){
        return new WalletResource($this->walletService->viewWalletByUser($user));
    }

    public function updateWalletStatus(Wallet $wallet, UpdateWalletRequest $request)
    {
        $validatedRequest = $request->validated();

        return new WalletResource($this->walletService->updateStatus($wallet, $validatedRequest['status']));
    }

    public function deleteWallet(Wallet $wallet){
        $this->walletService->deleteWallet($wallet);

        return response()->json([
            'message' => 'Wallet deleted successfully'
        ]);
    }
}
