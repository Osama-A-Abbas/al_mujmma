<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Update this if needed
    }

    public function rules()
    {
        return [
            'country' => 'sometimes|required|string|max:100',
            'city' => 'sometimes|required|string|max:100',
            'street_number' => 'sometimes|required|string|max:255',
            'unit_number' => 'sometimes|nullable|string|max:50',
            'address_line_1' => 'sometimes|required|string',
            'address_line_2' => 'sometimes|nullable|string',
            'location_google_maps' => 'sometimes|nullable|string',
            'postal_code' => 'sometimes|required|string|max:20',
            'is_primary' => 'sometimes|boolean',
        ];
    }
}

