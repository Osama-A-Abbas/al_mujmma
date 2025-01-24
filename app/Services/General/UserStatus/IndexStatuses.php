<?php
// use App\Services\General\UserStatus\IndexStatuses;
namespace App\Services\General\UserStatus;

use App\Models\Status;
use Illuminate\Support\Facades\Auth;

class IndexStatuses
{
    public function execute(array $filters, int $perPage = 20)
    {
        //$user = Auth::user();
        // Load related models to prevent N+1 queries.
        $query = Status::with([
            'statusType',
        ]);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);

        // try {
        //     if ($user->isAdmin()) {
        //         return $this->adminIndex($filters, $perPage);
        //     } elseif ($user->isCustomer()) {
        //         return $this->userIndex($filters, $perPage, $user->id);
        //     } else {
        //         throw new \RuntimeException('Unauthorized access.', 403);
        //     }
        // } catch (\Illuminate\Database\QueryException $e) {
        //     throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        // } catch (\Exception $e) {
        //     throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        // }
    }
}
