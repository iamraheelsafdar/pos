<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptResource extends JsonResource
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
            'receipt_number' => $this->receipt_number,
            'receipt_data' => $this->receipt_data,
            'is_printed' => $this->is_printed,
            'printed_at' => $this->printed_at,
            'order' => new OrderResource($this->whenLoaded('order')),
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

