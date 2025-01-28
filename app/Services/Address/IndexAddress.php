<?php

namespace App\Services\Address;

use App\Models\Address;
use App\Http\Resources\Address\AddressResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IndexAddress
{
    public function getAllAddresses($filters, $perPage)
    {
        $user = auth()->user();

        try {
            // Start the query builder for Address
            $query = Address::query();

            // Role-based access control
            if ($user->isAdmin()) {
                // Admin can access all addresses
            } elseif ($user->isCustomer() || $user->isMarket() || $user->isCollector()) {
                // Customers can only access their own addresses
                $query->where('user_id', $user->id);
            } else {
                // Unauthorized role
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Apply filters if provided
            if (!empty($filters)) {
                foreach ($filters as $key => $value) {
                    if (!is_null($value)) {
                        $query->where($key, is_string($value) ? 'LIKE' : '=', is_string($value) ? '%' . $value . '%' : $value);
                    }
                }
            }

            // Apply pagination with the dynamic 'perPage' value
            $addresses = $query->paginate($perPage);

            return AddressResource::collection($addresses);
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
