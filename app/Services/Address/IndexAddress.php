<?php

namespace App\Services\Address;

use App\Models\Address;
use App\Http\Resources\Address\AddressResource;
use Illuminate\Support\Facades\Auth;

class IndexAddress
{
    public function getAllAddresses()
    {
        $addresses = Address::paginate(10);

        // Return the paginated addresses as a collection of IndexAddressResource
        return AddressResource::collection($addresses);
    }
}
