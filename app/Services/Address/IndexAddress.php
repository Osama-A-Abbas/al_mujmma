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
            // Start a query builder
            $query = Address::query();

            // Dynamically apply filters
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
