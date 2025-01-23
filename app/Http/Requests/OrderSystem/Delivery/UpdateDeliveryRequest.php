<?php

namespace App\Http\Requests\OrderSystem\Delivery;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryRequest extends FormRequest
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
            'delivery_date' => 'sometimes|date',
            'status_id' => 'required|in:33,25,26,27,28', //33 = accepted, 25 = in_transit, 26 = delivered, 27 = failed, 32 = cancelled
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
            'status_id.in' => 'The status ID must be one of the following: 33, 25, 26, 27, 28.',

            'delivery_date.date' => 'The delivery date must be a valid date.',
        ];
    }
}
