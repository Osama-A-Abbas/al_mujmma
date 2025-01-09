<?php

namespace App\Services\Address;

use App\Models\Address;

class DeleteAddress
{
    public function deleteAddress(int $address_id)
    {
        $user = auth()->user();

        // Find the address by ID
        $address = $user->addresses()->find($address_id);

        // If no address found, return an error message
        if (!$address) {
            return response()->json(['message' => 'Address not found'], 404);
        }

        // Delete the address
        $address->delete();

        // Return a success message
        return response()->json(['message' => 'Address deleted successfully']);
    }
}
