<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class CreateAddressRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Update this if needed
    }

    public function rules()
    {
        return [
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'street_number' => 'required|string|max:255',
            'unit_number' => 'nullable|string|max:50',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'location_google_maps' => 'nullable|string',
            'postal_code' => 'required|string|max:20',
            'is_primary' => 'boolean',
        ];
    }
}
