<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use Illuminate\Database\QueryException;

class IndexWallet
{
    /**
     * Get all wallets with filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getAllWallets(array $filters, int $perPage = 10)
    {
        $user = auth()->user();

        try {
            // Start the query builder for Wallet
            $query = Wallet::query();

            // Role-based access control
            if ($user->isAdmin()) {
                // Admin can access all wallets
            } elseif ($user->isCustomer()) {
                // Customers can only access their own wallets
                $query->where('user_id', $user->id);
            } else {
                // Unauthorized roles are denied access
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Apply filters if provided
            foreach ($filters as $key => $value) {
                if (isset($value)) {
                    // For filtering by amount, apply a 'greater than or equal to' condition
                    if ($key === 'amount') {
                        $query->where($key, '>=', $value);
                    }
                    // Filter by user_id if needed
                    elseif ($key === 'user_id') {
                        $query->where($key, $value);
                    }
                    // Apply other filters directly
                    else {
                        $query->where($key, $value);
                    }
                }
            }

            // Apply pagination
            $wallets = $query->paginate($perPage);

            // Return paginated wallets as a resource collection
            return WalletResource::collection($wallets);

        } catch (QueryException $e) {
            // Handle database errors
            return response()->json(['message' => 'Database error occurred: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            // Handle unexpected errors
            return response()->json(['message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }
}
