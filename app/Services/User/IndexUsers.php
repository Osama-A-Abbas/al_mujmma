<?php

namespace App\Services\User;

use App\Models\User;
use App\Http\Resources\User\UserIndexResource;

class IndexUsers
{
    public function getAllUsers($filters, $perPage)
    {
        try {
            // Start the query builder for the User model
            $query = User::query();

            // Dynamically apply filters based on the fields provided in $filters
            foreach ($filters as $key => $value) {
                if ($value !== null) {
                    // Apply LIKE for fields such as name, email, phone
                    if (in_array($key, ['name', 'email', 'phone'])) {
                        $query->where($key, 'LIKE', '%' . $value . '%');
                    }
                    // Apply strict equality for fields like 'status_id', 'user_type_id'
                    elseif (in_array($key, ['status_id', 'user_type_id'])) {
                        $query->where($key, $value);
                    }
                }
            }

            // Apply sorting by id in ascending order
            $query->orderBy('id', 'asc');

            // Apply pagination with the dynamic 'perPage' value
            $users = $query->paginate($perPage);

            // Return the paginated users with the resource transformation
            return UserIndexResource::collection($users);
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
