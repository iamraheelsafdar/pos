<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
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
            'shop_id' => 'required_without:shop_ids|uuid|exists:shops,id',
            'shop_ids' => 'nullable|array',
            'shop_ids.*' => 'uuid|exists:shops,id',
            'category_id' => 'required|uuid|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'has_variants' => 'nullable|boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Normalize has_variants to proper boolean
        if ($this->has('has_variants')) {
            $value = $this->input('has_variants');
            // Convert various boolean representations to actual boolean
            if (in_array($value, [true, 'true', '1', 1, 'on', 'yes'], true)) {
                $this->merge(['has_variants' => true]);
            } elseif (in_array($value, [false, 'false', '0', 0, 'off', 'no', null, ''], true)) {
                $this->merge(['has_variants' => false]);
            }
        } else {
            // If has_variants is not present, default to false
            $this->merge(['has_variants' => false]);
        }
    }
}

