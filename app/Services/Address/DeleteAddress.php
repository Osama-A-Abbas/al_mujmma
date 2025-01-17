<?php

namespace App\Services\Address;

use App\Models\Address;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteAddress
{
    public function deleteAddress($addressId)
    {
        $user = auth()->user();

        try {
            // Admin can delete any address
            if ($user->isAdmin()) {
                $address = Address::findOrFail($addressId);
            } elseif ($user->isCustomer()) {
                // Customers can only delete their own addresses
                $address = Address::where('user_id', $user->id)
                                  ->where('id', $addressId)
                                  ->firstOrFail();
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Delete the address
            $address->delete();

            // Return success response
            return response()->json(['message' => 'Address deleted successfully.'], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Address not found.'], 404);
        } catch (\Exception $e) {
            // Generic error handling
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
}
