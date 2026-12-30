<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\WalletResource;

class WalletTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'amount' => $this->amount,
            'reason' => $this->reason,
            'balance_before' => $this->balance_before,
            'balance_after' => $this->balance_after,
            'wallet' => new WalletResource($this->whenLoaded('wallet')),
            'created_at' => $this->created_at
        ];
    }
}
