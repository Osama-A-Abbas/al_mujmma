<?php

namespace App\Services\Wallet;

use App\Http\Resources\Wallet\WalletResource;
use App\Models\Wallet;
use App\Http\Requests\Wallet\WalletRequest;
use App\Services\Transaction\CreateTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class UpdateWallet
{
    protected $transactionService;

    public function __construct(CreateTransaction $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Add balance to the user's wallet.
     *
     * @param WalletRequest $request
     * @return JsonResponse
     */
    public function addBalance(WalletRequest $request): JsonResponse
    {
        $user = auth()->user();

        // Fetch the wallet associated with the user
        $wallet = Wallet::where('id', $user->wallet_id)->first();

        if (!$wallet) {
            return response()->json(['error' => 'Wallet not found'], 404);
        }

        $amountToAdd = $request->input('amount');
        if (!$amountToAdd || $amountToAdd <= 0) {
            return response()->json(['error' => 'Invalid amount'], 400);
        }

        DB::beginTransaction();

        try {
            // Update wallet balance
            $this->updateWalletBalance($wallet, $amountToAdd);

            // Prepare transaction data
            $transactionData = $this->prepareTransactionData($user->id, $amountToAdd, $request->payment_method_id,1, 'Balance added to wallet');

            // Create transaction and send notification
            $transaction = $this->transactionService->createTransaction($transactionData);

            // Commit transaction if everything is successful
            DB::commit();

            return response()->json([
                'wallet' => new WalletResource($wallet),
                'transaction' => $transaction,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error: ' . $e->getMessage());

            return response()->json(['error' => 'An error occurred while adding balance'], 500);
        }
    }

    /**
     * Update the wallet balance.
     *
     * @param Wallet $wallet
     * @param float $amount
     * @return void
     */
    protected function updateWalletBalance(Wallet $wallet, float $amount): void
    {
        $wallet->balance += $amount;
        $wallet->save();
    }

    /**
     * Prepare transaction data for wallet operations.
     *
     * @param int $userId
     * @param float $amount
     * @param int $paymentMethodId
     * @return array
     */
    protected function prepareTransactionData(int $userId, float $amount, int $paymentMethodId, int $transactionType, String $description): array
    {
        return [
            'user_id' => $userId,
            'transaction_type_id' => $transactionType, // Adding balance
            'status_id' => 19,          // Pending
            'amount' => $amount,
            'description' => $description,
            'payment_method_id' => $paymentMethodId,
        ];
    }

    //custome method to deduct balance from the wallet balance
    //this method is invoked as part of the order process. check the order service
    public function deductBalance($user, $amount)
    {
        if ($user->wallet->balance < $amount) {
            throw new \Exception('Insufficient balance');
            // abort(400, 'Insufficient balance');
        }
        $user->wallet->balance -= $amount;
        $user->wallet->save();

        // Prepare transaction data
        $transactionData = $this->prepareTransactionData($user->id, $amount, 3,2, 'Balance deduct to wallet');

        // Create transaction and send notification
        $transaction = $this->transactionService->createTransaction($transactionData);
        
        // Return the transaction ID
        return $transaction->id;
        //@ny0y NOTIFCATION HERE OF DUDUCTED BALANCE
        
        //possibly return a response + notification to indicate the deduction + new balance
        // make a transaction too
    }

}
