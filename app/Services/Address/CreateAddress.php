<?php

namespace App\Services\Address;

use App\Models\Address;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\Address\AddressResource;
use App\Http\Requests\Address\AddressRequest;

class CreateAddress
{
    public function createAddress(AddressRequest $request)
    {
        try {
            $user = auth()->user();
            
            $existingAddress = $user->addresses()->where([
                ['address_line_1', $request->address_line_1],
                ['city', $request->city],
                ['postal_code', $request->postal_code],
                ['street_number', $request->street_number],
            ])->exists();
    
            if ($existingAddress) {
                return response()->json(['message' => 'This address already exists.'], 400);
            }
            
            // Enforce address limit
            $maxAddresses = config('address.max_addresses', 5);
            if ($user->addresses()->count() >= $maxAddresses) {
                return response()->json(['message' => 'Address limit reached.'], 403);
            }
    
            $addressData = array_merge($request->validated(), ['user_id' => $user->id]);
            $address = null;
    
            DB::transaction(function () use ($user, $addressData, $request, &$address) {
                $address = Address::create($addressData);
                if ($request->get('is_primary', false)) {
                    $user->addresses()->update(['is_primary' => false]);
                    $address->update(['is_primary' => true]);
                } else {
                    if ($user->addresses()->count() === 0) {
                        $address->update(['is_primary' => true]);
                    }
                }
            });
            Log::info('Address created:', ['address' => $address]);
            // Return the created address as a resource
            return new AddressResource($address);
    
        } catch (\Exception $e) {
            Log::error('Error Creating Address:', [
                'user_id' => $user->id ?? null,
                'request_data' => $request->all(),
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
    
            return response()->json([
                'message' => 'An error occurred while creating the address.',
                'error' => 'internal_server_error',
                'details' => [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            ], 500);
        }
    }    
}
