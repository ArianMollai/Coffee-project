<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductResource;

class MenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'table' => [
                'id' => $this->resource['table']->id,
                'uuid' => $this->resource['table']->uuid,
            ],

            'products' => ProductResource::collection($this->resource['products'])
        ];
    }
}
