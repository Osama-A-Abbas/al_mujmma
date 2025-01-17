<?php

namespace App\Services\Address;

use App\Models\Address;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\Address\AddressResource;
use App\Http\Requests\Address\UpdateAddressRequest;

class UpdateAddress
{
    /**
     * Update an existing address for the authenticated user.
     *
     * @param UpdateAddressRequest $request
     * @param int $addressId
     * @return AddressResource|\Illuminate\Http\JsonResponse
     */
    public function updateAddress(UpdateAddressRequest $request, $addressId)
    {
        try {
            $user = auth()->user();
    
            // Find the address by ID
            $address = $user->addresses()->find($addressId);
    
            if (!$address) {
                return response()->json(['message' => 'Address not found.'], 404);
            }

            // Check if the new address data is the same as the existing data
            $isUpdated = false;
            $updatedData = $request->validated();

            foreach ($updatedData as $key => $value) {
                if ($address->$key != $value) {
                    $address->$key = $value;
                    $isUpdated = true;
                }
            }

            // If no changes, return a message saying nothing was updated
            if (!$isUpdated) {
                return response()->json(['message' => 'No changes detected in the address.'], 200);
            }

            // Save the updated address
            $address->save();
    
            return new AddressResource($address);
    
        } catch (\Exception $e) {
            Log::error('Error Updating Address:', [
                'error' => $e->getMessage(),
                'stack' => $e->getTraceAsString(),
            ]);
    
            return response()->json([
                'message' => 'An error occurred while updating the address.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
