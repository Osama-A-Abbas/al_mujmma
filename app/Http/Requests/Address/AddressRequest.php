<?php

namespace App\Http\Requests\Address;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'street_name' => 'required|string|max:50',
            'unit_number' => 'nullable|string|max:50',
            'location_google_maps' => 'nullable|url',
            'is_primary' => 'required|boolean',
        ];
    }
    public function messages()
    {
        return [
            'address_line_1.required' => 'Please provide the first line of your address.',
            'address_line_1.string' => 'Address line 1 must be a valid string.',
            'address_line_1.max' => 'Address line 1 can have a maximum of 255 characters.',
            'address_line_2.string' => 'Address line 2 must be a valid string.',
            'address_line_2.max' => 'Address line 2 can have a maximum of 255 characters.',
            'city.required' => 'The city field is mandatory.',
            'city.string' => 'City must be a valid string.',
            'city.max' => 'City can have a maximum of 255 characters.',
            'postal_code.required' => 'Postal code is required.',
            'postal_code.string' => 'Postal code must be a valid string.',
            'postal_code.max' => 'Postal code can have a maximum of 20 characters.',
            'country.required' => 'Please provide the country.',
            'country.string' => 'Country must be a valid string.',
            'country.max' => 'Country can have a maximum of 255 characters.',
            'region.required' => 'Please provide the Region.',
            'region.string' => 'Region must be a valid string.',
            'region.max' => 'Region can have a maximum of 255 characters.',
            'is_primary.boolean' => 'Is Primary must be a boolean value.',
            'is_primary.nullable' => 'If no value is provided, it will be considered as non-primary.',
        ];
    }
}