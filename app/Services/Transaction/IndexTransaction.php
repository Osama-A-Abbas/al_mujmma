<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;
use Illuminate\Database\QueryException;

class IndexTransaction
{
    /**
     * Get all transactions with filters and pagination.
     *
     * @param array|null $filters
     * @param int $perPage
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getAllTransactions($filters, $perPage)
    {
        $user = auth()->user();

        try {
            // Initialize the query builder for Transaction
            $query = Transaction::query();

            // Role-based access control
            if ($user->isAdmin()) {
                // Admin can access all transactions
            } elseif ($user->isCustomer()) {
                // Customers can only access their own transactions
                $query->where('user_id', $user->id);
            } else {
                // Unauthorized access for other roles
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }

            // Dynamically apply filters if provided
            if (!empty($filters)) {
                foreach ($filters as $key => $value) {
                    if (!is_null($value)) {
                        // Apply strict equality for specific fields
                        if (in_array($key, ['transaction_type_id', 'status_id', 'payment_method_id', 'user_id'])) {
                            $query->where($key, $value);
                        }
                        // Apply '>=' for numeric fields like amount and discount
                        elseif (in_array($key, ['amount', 'discount'])) {
                            $query->where($key, '>=', $value);
                        }
                        // Apply 'LIKE' for the description field
                        elseif ($key == 'description') {
                            $query->where($key, 'LIKE', '%' . $value . '%');
                        }
                    }
                }
            }

            // Apply pagination
            $transactions = $query->paginate($perPage);

            // Return paginated data as a resource collection
            return TransactionResource::collection($transactions);

        } catch (QueryException $e) {
            // Handle database errors
            return response()->json(['message' => 'Database error occurred: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            // Handle unexpected errors
            return response()->json(['message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }
}
