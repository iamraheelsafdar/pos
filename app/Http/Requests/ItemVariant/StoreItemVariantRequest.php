<?php

namespace App\Http\Requests\ItemVariant;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemVariantRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
        ];
    }
}

