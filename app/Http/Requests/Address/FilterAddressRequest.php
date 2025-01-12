<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;

class FilterAddressRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => 'nullable|string|max:255',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'street_name' => 'nullable|string|max:50',
            'unit_number' => 'nullable|string|max:50',
            'location_google_maps' => 'nullable|url',
            'is_primary' => 'nullable|boolean',
            
            'per_page' => 'nullable|integer|min:1',
        ];
    }
    public function messages()
    {
        return [
            'address_line_1.string' => 'The address line 1 must be a string.',
            'address_line_1.max' => 'The address line 1 may not be greater than 255 characters.',
            'address_line_2.string' => 'The address line 2 must be a string.',
            'address_line_2.max' => 'The address line 2 may not be greater than 255 characters.',
            'city.string' => 'The city must be a string.',
            'city.max' => 'The city may not be greater than 255 characters.',
            'country.string' => 'The country must be a string.',
            'country.max' => 'The country may not be greater than 255 characters.',
            'region.string' => 'The region must be a string.',
            'region.max' => 'The region may not be greater than 255 characters.',
            'postal_code.string' => 'The postal code must be a string.',
            'postal_code.max' => 'The postal code may not be greater than 20 characters.',
            'street_name.string' => 'The street name must be a string.',
            'street_name.max' => 'The street name may not be greater than 50 characters.',
            'unit_number.string' => 'The unit number must be a string.',
            'unit_number.max' => 'The unit number may not be greater than 50 characters.',
            'location_google_maps.url' => 'The location must be a valid URL.',
            'is_primary.boolean' => 'The is_primary field must be a boolean.',
            'per_page.integer' => 'The per_page field must be an integer.',
            'per_page.min' => 'The per_page field must be at least 1.',
        ];
    }
}
