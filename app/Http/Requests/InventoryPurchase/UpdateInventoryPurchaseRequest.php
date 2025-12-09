<?php

namespace App\Http\Requests\InventoryPurchase;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryPurchaseRequest extends FormRequest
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
            'inventory_item_id' => 'required|uuid|exists:inventory_items,id',
            'supplier_id' => 'nullable|uuid|exists:suppliers,id',
            'quantity' => 'required|numeric|min:0',
            'price_per_unit' => 'required|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
        ];
    }
}

