<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\OrderItemsResource;
use App\Http\Resources\ReservationResource;
use App\Http\Resources\OrderExtraResource;
use App\Http\Resources\PaymentResource;

class OrderResource extends JsonResource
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
            'created_by' => $this->created_by,
            'order_type' => $this->order_type,
            'delivery_address' => $this->delivery_address,
            'postal_code' => $this->postal_code,
            'phone_number' => $this->phone_number,
            'status' => $this->status,
            'order_items' => OrderItemsResource::collection($this->whenLoaded('orderItems')),
            'reservation'  => new ReservationResource($this->whenLoaded('reservation')),
            'total_amount' => $this->total_amount,
            'order_extras' => OrderExtraResource::collection($this->whenLoaded('orderExtras')),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'paid_at' => $this->paid_at,
            'payment_expires_at' => $this->payment_expires_at,
        ];
    }
}
