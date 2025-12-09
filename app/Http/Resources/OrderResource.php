<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'order_number' => $this->order_number,
            'type' => $this->type,
            'subtotal' => $this->subtotal,
            'discount_amount' => $this->discount,
            'tax' => $this->tax,
            'service_charges' => $this->service_charges,
            'total_amount' => $this->total_amount,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'notes' => $this->notes,
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'shop' => new ShopResource($this->whenLoaded('shop')),
            'cashier' => new UserResource($this->whenLoaded('cashier')),
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'table' => new TableResource($this->whenLoaded('table')),
            'discount_relation' => $this->when(
                $this->relationLoaded('discount') && 
                $this->discount !== null && 
                is_object($this->discount) && 
                !is_string($this->discount) &&
                method_exists($this->discount, 'getKey'),
                function () {
                    return new DiscountResource($this->discount);
                }
            ),
            'shift' => new ShiftResource($this->whenLoaded('shift')),
            'order_items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

