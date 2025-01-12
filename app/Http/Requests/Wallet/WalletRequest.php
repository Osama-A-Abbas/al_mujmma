<?php

namespace App\Http\Requests\Wallet;

use Illuminate\Foundation\Http\FormRequest;

class WalletRequest extends FormRequest  
{
    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:0.1',
        ];
    }

    public function messages()
{
    return [
        'amount.required' => 'The balance is required.',
        'amount.numeric' => 'The balance must be a number.',
        'amount.min' => 'The balance cannot be negative.',
    ];
}
}