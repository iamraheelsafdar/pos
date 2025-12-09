<?php

namespace App\Http\Requests\Discount;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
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
            'code' => 'required|string|max:50|unique:discounts,code',
            'name' => 'required|string|max:255',
            'shop_id' => 'required|uuid|exists:shops,id',
            'type' => 'required|string|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Normalize is_active to proper boolean
        // Checkboxes send "on" when checked, nothing when unchecked
        if ($this->has('is_active')) {
            $value = $this->input('is_active');
            // Convert to boolean
            if ($value === true || $value === 'true' || $value === '1' || $value === 1 || $value === 'on' || $value === 'yes') {
                $this->merge(['is_active' => true]);
            } else {
                $this->merge(['is_active' => false]);
            }
        } else {
            // If not present, default to true (checked by default in form)
            $this->merge(['is_active' => true]);
        }
    }
}

