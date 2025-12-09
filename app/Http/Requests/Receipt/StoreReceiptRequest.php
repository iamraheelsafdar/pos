<?php

namespace App\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;

class StoreReceiptRequest extends FormRequest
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
            'order_id' => 'required|uuid|exists:orders,id',
            'shop_id' => 'required|uuid|exists:shops,id',
            'receipt_number' => 'required|string|max:100|unique:receipts,receipt_number',
            'receipt_data' => 'nullable|array',
            'is_printed' => 'nullable|boolean',
        ];
    }
}

