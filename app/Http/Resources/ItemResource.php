<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'cost' => $this->cost,
            'has_variants' => $this->has_variants,
            'shop_id' => $this->shop_id,
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'shops' => ShopResource::collection($this->whenLoaded('shops')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'variants' => ItemVariantResource::collection($this->whenLoaded('variants')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

