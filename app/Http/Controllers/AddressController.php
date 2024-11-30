<?php


namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
    public function show($id)
    {
        try {
            $address = Address::findOrFail($id);
            return response()->json($address);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Address not found'], 404);
        }
    }

    // Update an existing address
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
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
            $address = Address::findOrFail($id);
            $address->update($validated);
            return response()->json(['message' => 'Address updated successfully', 'address' => $address]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Address not found'], 404);
        }
    }

    // Delete an address
    public function destroy($id)
    {
        try {
            $address = Address::findOrFail($id);
            $address->delete();
            return response()->json(['message' => 'Address deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Address not found'], 404);
        }
    }
}
