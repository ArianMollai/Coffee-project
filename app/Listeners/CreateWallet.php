<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Services\Wallet\Contract\WalletServiceInterface;

class CreateWallet
{
    /**
     * Create the event listener.
     */
    public function __construct(private WalletServiceInterface $walletService)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        $this->walletService->createWallet($event->user);
    }
}
