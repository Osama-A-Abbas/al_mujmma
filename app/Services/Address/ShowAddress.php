<?php

namespace App\Services\Address;

use App\Http\Resources\Address\AddressResource;
use App\Models\Address;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowAddress
{
    public function showAddress($addressId)
    {
        $user = auth()->user();

        try {
                if ($user->isCustomer()) {
                // Customers can only access their own addresses
                $address = Address::where('user_id', $user->id)
                                  ->where('id', $addressId)
                                  ->firstOrFail();
            }elseif ($user->isAdmin()) {
                $address = Address::findOrFail($addressId);
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Return the address as a resource
            return new AddressResource($address);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Address not found.'], 404);
        } catch (\Exception $e) {
            // Generic error handling
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
}
