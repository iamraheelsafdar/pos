<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'role' => 'required|string|max:50',
            'salary_type' => 'required|string|in:monthly,hourly',
            'salary_amount' => 'required|numeric|min:0',
        ];
    }
}

