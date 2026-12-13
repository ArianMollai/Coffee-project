<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\OrderItemsResource;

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
            'created_by' =>new UserResource($this->whenLoaded('user')),
            'order_type' => $this->order_type,
            'delivery_address' => $this->delivery_address,
            'postal_code' => $this->postal_code,
            'phone_number' => $this->phone_number,
            'status' => $this->status,
            'order_items' => OrderItemsResource::collection($this->whenLoaded('orderItems'))
        ];
    }
}
