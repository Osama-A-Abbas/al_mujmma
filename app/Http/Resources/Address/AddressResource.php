<?php

namespace App\Http\Resources\Address;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'country' => $this->country,
            'region' => $this->region,
            'city' => $this->city,
            'street_name' => $this->street_name,
            'unit_number' => $this->unit_number,
            'address_line_1' => $this->address_line_1,
            'address_line_2' => $this->address_line_2,
            'location_google_maps' => $this->location_google_maps,
            'postal_code' => $this->postal_code,
            'is_primary' => (bool) $this->is_primary,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
