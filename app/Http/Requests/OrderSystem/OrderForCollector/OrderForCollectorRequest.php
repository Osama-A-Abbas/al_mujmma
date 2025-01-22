<?php

namespace App\Http\Requests\OrderSystem\OrderForCollector;

use Illuminate\Foundation\Http\FormRequest;

class OrderForCollectorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Allow only authenticated customers to make this request.
        //return auth()->check() && auth()->user()->isCollector();
        return true;

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'order_id' => 'required|exists:orders,id',
            // 'collector_id' => 'required|exists:collectors,id',
            // 'status_id' => 'required|exists:statuses,id',
            // 'is_collected' => 'required|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'order_id.required' => 'The order ID is required.',
            'order_id.exists' => 'Input a valid order_id'
        ];
    }
}
