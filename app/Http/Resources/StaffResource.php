<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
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
            'phone' => $this->phone,
            'role' => $this->role,
            'salary_type' => $this->salary_type,
            'salary_amount' => $this->salary_amount,
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'salaries' => SalaryResource::collection($this->whenLoaded('salaries')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

