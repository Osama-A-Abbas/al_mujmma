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
        try {
            $user = auth()->user();

            // Start a query builder
            $query = Address::query();

            if ($user->user_type_id !== 4) {
                $query->where('user_id', $user->id);
            }

            // Dynamically apply filters
            if ($filters) {
                foreach ($filters as $key => $value) {
                    if ($value !== null) {
                        if (is_string($value)) {
                            // Apply a 'LIKE' filter if the value is a string
                            $query->where($key, 'LIKE', '%' . $value . '%');
                        } else {
                            // Apply a strict equality filter if the value is not a string
                            $query->where($key, $value);
                        }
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
