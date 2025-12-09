<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ShopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        // Handle case where resource might be a string (ID), null, or not a model
        if (!is_object($this->resource) || is_string($this->resource) || $this->resource === null) {
            if (is_string($this->resource)) {
                return ['id' => $this->resource];
            }
            return [];
        }
        
        // Ensure we have a valid model before accessing properties
        if (!isset($this->resource->id)) {
            return [];
        }
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->logo,
            'address' => $this->address,
            'phone' => $this->phone,
            'status' => $this->status,
            'organizer' => new UserResource($this->whenLoaded('organizer')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
