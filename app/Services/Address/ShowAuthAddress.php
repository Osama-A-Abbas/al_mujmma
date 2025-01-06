<?php

namespace App\Services\Address;

use App\Models\Address;
use App\Http\Resources\Address\AddressResource;
use Illuminate\Support\Facades\Auth;

class ShowAuthAddress
{
    public function showAddress()
    {
        $user = auth()->user();

        $addresses = $user->addresses()->get();
    
        if ($addresses->isEmpty()) {
            return response()->json(['message' => 'Address not found'], 404);
        }
    
        return AddressResource::collection($addresses);
    }
}