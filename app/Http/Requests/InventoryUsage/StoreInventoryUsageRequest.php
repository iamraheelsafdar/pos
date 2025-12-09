<?php

namespace App\Http\Requests\InventoryUsage;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryUsageRequest extends FormRequest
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
            'used_for' => 'required|string|in:sale,wastage,damage',
            'quantity' => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ];
    }
}

