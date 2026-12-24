<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartExtraResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'extra_id' => $this->extra_id,
            'quantity' => $this->quantity,

            'extra' => new ExtraResource(
                $this->whenLoaded('extra')
            ),

            'total_price' => $this->whenLoaded(
                'extra',
                fn () => $this->extra->price * $this->quantity
            )
        ];
    }
}