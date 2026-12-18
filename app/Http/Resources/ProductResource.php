<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'sku'         => $this->sku,
            'price'       => (float) $this->price,
            'stock'       => (int) $this->stock,
            'is_active'   => (bool) $this->is_active,
            'category'    => [
                'id'   => $this->category_id,
                'name' => $this->whenLoaded('category', fn () => $this->category->name),
            ],
            'tags'        => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
