<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'shop_id' => 'required|uuid|exists:shops,id',
            'cashier_id' => 'required|uuid|exists:users,id',
            'type' => 'required|string|in:dine_in,takeaway,delivery',
            'customer_id' => 'nullable|uuid|exists:customers,id',
            'table_id' => 'nullable|uuid|exists:tables,id',
            'discount_id' => 'nullable|uuid|exists:discounts,id',
            'flat_discount_amount' => 'nullable|numeric|min:0',
            'shift_id' => 'nullable|uuid|exists:shifts,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|uuid|exists:items,id',
            'items.*.variant_id' => 'nullable|uuid|exists:item_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }
}

