<?php

namespace App\Services\Address;

use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Address\AddressResource;

class ShowAddress
{
    /**
     * Execute the service logic to show an address by ID.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function showAddress(int $address_id): JsonResponse
    {
        // $user = auth()->user();

        $address = Address::find($address_id);

        // Query the address based on the user type
        // if ($user->user_type_id == 4) {
        //     // Admin can access any address
        //     $address = Address::find($address_id);
        // } else {
        //     // Non-admin users can only access their own addresses
        //     $address = $user->addresses()->find($address_id);
        // }

        // If the address is not found, return a 404 response
        if (!$address) {
            return response()->json(['message' => 'Address not found'], 404);
        }
        // Return the found address wrapped in a JsonResponse using the resource
        return response()->json(new AddressResource($address));
    }
}
