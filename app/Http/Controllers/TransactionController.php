<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\Transaction\TransactionRequest;
use App\Http\Requests\Transaction\FilterTransactionRequest;
use App\Services\Transaction\IndexTransaction;
use App\Services\Transaction\CreateTransaction;
use App\Services\Transaction\ShowTransaction;
use App\Services\Transaction\DeleteTransaction;
use App\Services\Transaction\UpdateTransaction;

class TransactionController extends Controller
{
    protected $indexTransaction;
    protected $createTransaction;
    protected $showTransaction;
    protected $updateTransaction;
    protected $deleteTransaction;

    public function __construct(
        IndexTransaction $indexTransaction,
        CreateTransaction $createTransaction,
        ShowTransaction $showTransaction,
        UpdateTransaction $updateTransaction,
        DeleteTransaction $deleteTransaction

    ) {
        $this->indexTransaction = $indexTransaction;
        $this->createTransaction = $createTransaction;
        $this->showTransaction = $showTransaction;
        $this->updateTransaction = $updateTransaction;
        $this->deleteTransaction = $deleteTransaction;
    }

    /**
     * Display a listing of the transactions.
     */
    public function index(FilterTransactionRequest $request) 
    {
        try {
            // Get per_page value, with a default of 20
            $perPage = $request->input('per_page', 20);
    
            // Exclude 'per_page' from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();
    
            // Call the service method to get filtered and paginated transactions
            $response = $this->indexTransaction->getAllTransactions($filters, $perPage);
    
            // Return the response in JSON format
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            // Handle database-related exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            // Handle other unexpected exceptions
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
    
    /**
     * Create a new transaction for the authenticated user.
     */
    public function store(array $transactionData)
    {
        return $this->createTransaction->createTransaction( $transactionData);
    }

    /**
     * Display the specified transaction by ID.
     */
    public function show(int $transaction_id)
    {
        return $this->showTransaction->showTransaction($transaction_id);
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(TransactionRequest $request, int $transaction_id)
    {
        return $this->updateTransaction->updateTransaction($request, $transaction_id);
    }
    
    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(int $transaction_id)
    {
        return $this->deleteTransaction->deleteTransaction($transaction_id);
    }
}
