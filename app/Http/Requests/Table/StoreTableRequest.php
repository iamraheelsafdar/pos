<?php

namespace App\Http\Requests\Table;

use Illuminate\Foundation\Http\FormRequest;

class StoreTableRequest extends FormRequest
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
            'capacity' => 'required|integer|min:1',
            'status' => 'nullable|string|in:available,occupied,reserved,maintenance',
            'notes' => 'nullable|string',
        ];
    }
}

