<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\Transaction\TransactionRequest;
use App\Http\Requests\Transaction\FilterTransactionRequest;
use App\Services\Transaction\IndexTransaction;
use App\Services\Transaction\CreateTransaction;
use App\Services\Transaction\ShowAuthTransaction;
use App\Services\Transaction\ShowTransactionById;
use App\Services\Transaction\DeleteTransaction;
use App\Services\Transaction\UpdateTransaction;
use App\Models\User;

class TransactionController extends Controller
{
    protected $indexTransaction;
    protected $createTransaction;
    protected $showAuthTransaction;
    protected $showTransactionById;
    protected $updateTransaction;
    protected $deleteTransaction;

    public function __construct(
        IndexTransaction $indexTransaction,
        CreateTransaction $createTransaction,
        ShowAuthTransaction $showAuthTransaction,
        ShowTransactionById $showTransactionById,
        UpdateTransaction $updateTransaction,
        DeleteTransaction $deleteTransaction

    ) {
        $this->indexTransaction = $indexTransaction;
        $this->createTransaction = $createTransaction;
        $this->showAuthTransaction = $showAuthTransaction;
        $this->showTransactionById = $showTransactionById;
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
    
            // Call the service method to get filtered and paginated addresses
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
    public function store(TransactionRequest $request)
    {
        return $this->createTransaction->createTransaction($request);
    }

    /**
     * Display the authenticated user's transactions.
     */
    public function showAuth()
    {
        return $this->showAuthTransaction->showTransactions();
    }

    /**
     * Display the specified transaction by ID.
     */
    public function showTransactionsById(int $id)
    {
        return $this->showTransactionById->showTransactionById($id);
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(TransactionRequest $request, $transactionId)
    {
        return $this->updateTransaction->updateTransaction($request, $transactionId);
    }
    
    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(int $id)
    {
        return $this->deleteTransaction->deleteTransaction($id);
    }
}
