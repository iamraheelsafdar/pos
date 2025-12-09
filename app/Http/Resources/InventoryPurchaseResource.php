<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryPurchaseResource extends JsonResource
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
            'quantity' => $this->quantity,
            'price_per_unit' => $this->price_per_unit,
            'total_cost' => $this->total_cost,
            'purchase_date' => $this->purchase_date,
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'inventory_item' => new InventoryItemResource($this->whenLoaded('inventoryItem')),
            'supplier' => new SupplierResource($this->whenLoaded('supplier')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

