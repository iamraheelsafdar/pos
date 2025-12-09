<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryUsageResource extends JsonResource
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
            'used_for' => $this->used_for,
            'quantity' => $this->quantity,
            'note' => $this->note,
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'inventory_item' => new InventoryItemResource($this->whenLoaded('inventoryItem')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

