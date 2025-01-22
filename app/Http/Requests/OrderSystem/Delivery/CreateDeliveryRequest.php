<?php

namespace App\Http\Requests\OrderSystem\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class CreateDeliveryRequest  extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id' => 'required|exists:orders,id',
            //'status_id' => 'required|exists:statuses,id', //set it to 16 (pending)
            'delivery_date' => 'required|date',
            'delivery_fee' => 'required|numeric|min:0|max:100',

            'delivery_service_provider_id' => 'required|exists:delivery_service_providers,id',
            'api_auth_token' => 'required|string',
            
            'delivery_requires_collection' => 'required|boolean',
        ];
    }

    /**
     * Get the custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_id.required' => 'The order ID is required.',
            'order_id.exists' => 'The selected order ID does not exist.',

            'status_id.required' => 'The status ID is required.',
            'status_id.exists' => 'The selected status ID does not exist.',

            'delivery_date.required' => 'The delivery date is required.',
            'delivery_date.date' => 'The delivery date must be a valid date.',

            'delivery_fee.required' => 'The delivery fee is required.',
            'delivery_fee.numeric' => 'The delivery fee must be a number.',
            'delivery_fee.min' => 'The delivery fee must be at least 0.',
            'delivery_fee.max' => 'The delivery fee may not be greater than 100.',

            'delivery_service_provider_id.required' => 'The delivery service provider ID is required.',
            'delivery_service_provider_id.exists' => 'The selected delivery service provider ID does not exist.',

            'delivery_requires_collection.required' => 'The delivery requires collection field is required.',
            'delivery_requires_collection.boolean' => 'The delivery requires collection field must be true or false.',
        ];
    }
}
