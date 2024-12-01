<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserAddressController extends Controller
{ 
    // Attach an address to a user
    public function attach(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'address_id' => 'required|exists:addresses,id',
            'is_default' => 'sometimes|boolean',
        ]);

        $user = User::findOrFail($validated['user_id']);

        // Attach with optional 'is_default' value
        $user->addresses()->attach($validated['address_id'], [
            'is_default' => $validated['is_default'] ?? false,
        ]);

        return response()->json(['message' => 'Address attached successfully'], 200);
    }

    // Detach an address from a user
    public function detach(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'address_id' => 'required|exists:addresses,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $user->addresses()->detach($validated['address_id']);

        return response()->json(['message' => 'Address detached successfully'], 200);
    }

    // Get all addresses for a user
    public function userAddresses($userId)
    {
        $user = User::with('addresses')->findOrFail($userId);
        return response()->json($user->addresses, 200);
    }
}
