<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,card,wallet,bank_transfer',
            'payment_type' => 'nullable|string|in:payment,refund',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ];
    }
}

