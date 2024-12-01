<?php


namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\User;

class AddressController extends Controller
{
    // Create a new address
    public function store(Request $request)
    {
        
        // Validate the request data
        $request->validate([
            'user_id' => 'required|exists:users,id',  // Ensure user_id exists in the users table
            'unit_number' => 'required|integer',
            'street_number' => 'required|integer',
            'address_line_1' => 'required|string',
            'address_line_2' => 'nullable|string',
            'city' => 'required|string',
            'region' => 'required|string',
            'postal_code' => 'required|string',
            'location_google_maps' => 'required|string',
        ]);
    
        
    
        $existingAddress = Address::where('user_id', $request->user_id)
                    ->where('unit_number', $request->unit_number)
                    ->where('postal_code', $request->postal_code)
                    ->where('street_number', $request->street_number)
                    ->where('city', $request->city)
                    ->first();

        if ($existingAddress) {
            return response()->json(['error' => 'This location is already exist.'], 400);
        }
        else { 

            // Create the address
            $address = Address::create([
                'user_id' => $request->user_id,
                'unit_number' => $request->unit_number,
                'street_number' => $request->street_number,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'region' => $request->region,
                'postal_code' => $request->postal_code,
                'location_google_maps' => $request->location_google_maps,
        ]);
            return response()->json(['message' => 'Your Address has been added successfully.'], 201);
        
            }
    }
        
    

    // Retrieve all addresses
    public function index()
    {
        $addresses = Address::all();
        return response()->json($addresses);
    }

    // Retrieve a specific address
    public function show($user_id)
    {
        try {
            // Find the address by both user_id and address_id
            $addresses = Address::where('user_id', $user_id)->get();

            // Check if the user has any addresses
            if ($addresses->isEmpty()) {
                return response()->json(['error' => 'No addresses found for this user'], 404);
            }

            return response()->json($addresses); // Return the list of addresses
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'User not found'], 404);
        }
    }

    // Update an existing address
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'unit_number' => 'integer',
            'street_number' => 'integer',
            'address_line_1' => 'string',
            'address_line_2' => 'nullable|string',
            'city' => 'string',
            'region' => 'string',
            'postal_code' => 'string',
            'location_google_maps' => 'string',
        ]);

        try {
            // Fetch the address to update
            $address = Address::findOrFail($id); // Find the address by ID
    
            // Check if the new address is the same as the existing one
            $existingAddress = Address::where('user_id', $address->user_id)
                                      ->where('unit_number', $request->unit_number)
                                      ->where('postal_code', $request->postal_code)
                                      ->where('street_number', $request->street_number)
                                      ->where('city', $request->city)
                                      ->first();
    
            // If an existing address is found, prevent the update
            if ($existingAddress) {
                return response()->json(['error' => 'This address already exists for this user'], 400);
            }
    
            // Proceed to update the address if it doesn't already exist
            $address->update($validated);
    
            return response()->json(['message' => 'Address updated successfully', 'address' => $address]);
        } catch (ModelNotFoundException $e) {
            // Handle the case where the address with the given ID was not found
            return response()->json(['error' => 'Address not found'], 404);
        }
    }

    // Delete an address
    public function destroy($user_id, $id)
    {
    try {
        // Find the address by user_id and id
        $address = Address::where('user_id', $user_id)->where('id', $id)->firstOrFail();

        // Delete the address
        $address->delete();

        // Return success response
        return response()->json(['message' => 'Address deleted successfully'], 204);

    } catch (ModelNotFoundException $e) {
        // If no address is found, return an error message
        return response()->json(['error' => 'Address not found for this user'], 404);
    }
    }

}
