<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryItemRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'shop_id' => 'required|uuid|exists:shops,id',
            'unit' => 'required|string|max:50',
            'stock' => 'required|numeric|min:0',
            'low_stock_alert' => 'nullable|numeric|min:0',
        ];
    }
}

