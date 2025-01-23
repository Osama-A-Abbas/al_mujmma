<?php

namespace App\Http\Requests\OrderSystem\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class FilterDeliveryRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'order_id' => 'sometimes|exists:orders,id',
            'status_id' => 'sometimes|exists:statuses,id',

            'delivery_date_from' => 'sometimes|date',
            'delivery_date_to' => 'sometimes|date|after_or_equal:delivery_date_from',

            'delivery_fee_min' => 'sometimes|numeric|min:0',
            'delivery_fee_max' => 'sometimes|numeric|min:0|gte:delivery_fee_min',

            'delivery_service_provider_id' => 'sometimes|exists:delivery_service_providers,id',
            'delivery_requires_collection' => 'sometimes|boolean',

            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'order_id.exists' => 'The selected order ID does not exist.',
            'status_id.exists' => 'The selected status ID does not exist.',

            'delivery_date_from.date' => 'The delivery date (from) must be a valid date.',
            'delivery_date_to.date' => 'The delivery date (to) must be a valid date.',
            'delivery_date_to.after_or_equal' => 'The delivery date (to) must be after or equal to the delivery date (from).',

            'delivery_fee_min.numeric' => 'The minimum delivery fee must be a number.',
            'delivery_fee_max.numeric' => 'The maximum delivery fee must be a number.',
            'delivery_fee_max.gte' => 'The maximum delivery fee must be greater than or equal to the minimum delivery fee.',

            'delivery_service_provider_id.exists' => 'The selected delivery service provider ID does not exist.',
            'delivery_requires_collection.boolean' => 'The delivery requires collection field must be true or false.',
        ];
    }
}
