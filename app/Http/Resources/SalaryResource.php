<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SalaryResource extends JsonResource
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
            'month' => $this->month,
            'base_salary' => $this->base_salary,
            'bonus' => $this->bonus,
            'deduction' => $this->deduction,
            'paid_amount' => $this->paid_amount,
            'status' => $this->status,
            'staff' => new StaffResource($this->whenLoaded('staff')),
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

