<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'transaction_type_id' => 'required|exists:transaction_types,id',
            'status_id' => 'required|exists:statuses,id',
            'amount' => 'required|numeric|min:0.1',
            'description' => 'required|string|max:255',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'discount' => 'nullable|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'transaction_type_id.required' => 'The transaction type is required.',
            'transaction_type_id.exists' => 'The selected transaction type is invalid.',
            'status_id.required' => 'The status is required.',
            'status_id.exists' => 'The selected status is invalid.',
            'amount.required' => 'The amount is required.',
            'amount.numeric' => 'The amount must be a numeric value.',
            'amount.min' => 'The amount must be at least 0.01.',
            'transaction_date.date' => 'The transaction date must be a valid date.',
            'transaction_date.date_format' => 'The transaction date must be in the format Y-m-d.',
            'payment_method_id.required' => 'The payment method is required.',
            'payment_method_id.exists' => 'The selected payment method is invalid.',
            'discount.numeric' => 'The discount must be a numeric value.',
            'discount.min' => 'The discount must be at least 0.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description must not exceed 255 characters.',
        ];
    }
}
