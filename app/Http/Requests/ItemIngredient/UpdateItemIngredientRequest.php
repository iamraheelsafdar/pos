<?php

namespace App\Http\Requests\ItemIngredient;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemIngredientRequest extends FormRequest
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
            'item_id' => 'required|uuid|exists:items,id',
            'inventory_item_id' => 'required|uuid|exists:inventory_items,id',
            'quantity_used' => 'required|numeric|min:0',
        ];
    }
}

