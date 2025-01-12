<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class FilterTransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => 'nullable|string|max:255',
            'transaction_type_id' => 'nullable|exists:transaction_types,id',
            'status_id' => 'nullable|exists:statuses,id',
            'amount' => 'nullable|numeric|min:0.1',
            'description' => 'nullable|string|max:255',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'discount' => 'nullable|numeric|min:0',
            'per_page' => 'nullable|integer|min:1',

        ];
    }

    protected function prepareForValidation()
    {
        // Example of preparing the amount field for validation (e.g., ensuring the correct format)
        if ($this->has('amount')) {
            $this->merge([
                'amount' => number_format($this->input('amount'), 2, '.', ''),
            ]);
        }

        // Optional: Set default pagination if not provided
        if (!$this->has('per_page')) {
            $this->merge([
                'per_page' => 20, // Default value for per_page
            ]);
        }
    }
}
