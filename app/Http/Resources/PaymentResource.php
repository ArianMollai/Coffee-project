<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'payable_type' => $this->payable_type,
            'payable_id' => $this->payable_id,
            'amount' => $this->amount,
            'method' => $this->method,
            'status' => $this->status,
            'gateway' => $this->gateway,
            'reference_id' => $this->reference_id,
            'wallet_transaction_id' => $this->wallet_transaction_id,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at
        ];
    }
}
