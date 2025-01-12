<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Http\Resources\Transaction\TransactionResource;

class IndexTransaction
{
    public function getAllTransactions($filters, $perPage)
    {
        try {
            // Start a query builder
            $query = Transaction::query();

            // Dynamically apply filters
            foreach ($filters as $key => $value) {
                if ($value !== null) {
                    // Strict equality for specific fields
                    if (in_array($key, ['transaction_type_id', 'status_id', 'payment_method_id', 'user_id'])) {
                        $query->where($key, $value);
                    }
                    // Apply >= for amount and discount fields
                    elseif ($key == 'amount' || $key == 'discount') {
                        $query->where($key, '>=', $value);
                    }
                    // Apply LIKE for description field
                    elseif ($key == 'description') {
                        $query->where($key, 'LIKE', '%' . $value . '%');
                    }
                }
            }

            // Apply pagination with the dynamic 'perPage' value
            $transactions = $query->paginate($perPage);

            return TransactionResource::collection($transactions);
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
