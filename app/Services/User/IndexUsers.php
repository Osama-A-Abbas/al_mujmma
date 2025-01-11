<?php

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;

class IndexUsers
{
    public function execute(array $filters, int $perPage = 20)
    {
        try {
            // Start a query builder
            $query = User::query();

            // Dynamically apply filters
            foreach ($filters as $key => $value) {
                if ($key === 'name' || $key === 'email' || $key === 'phone') {
                    $query->where($key, 'LIKE', '%' . $value . '%');
                } elseif ($value !== null) {
                    $query->where($key, $value);
                }
            }

            // Apply pagination - perPage value is coming from the request
            //thus it is handling the number of return resource dynamicly

            $users = $query->paginate($perPage);
           // return UserIndexResource::collection($users); // when receiving multiple resources, use collection
           return $users;
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
