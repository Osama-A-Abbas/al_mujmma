<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Address;
use App\Models\Market;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Order\OrderRequest;
use App\Services\Transaction\CreateTransaction;
use App\Http\Resources\Order\OrderResource;

class CreateOrder
{
    protected $transactionService;

    public function __construct(CreateTransaction $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Handle the order creation process.
     *
     * @param OrderRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function createOrder(OrderRequest $request)
    {
        DB::beginTransaction();
    
        try {
            // Extract validated data
            $validated = $request->validated();
            
            $user = auth()->user();
    
            // Fetch related data
            $market = Market::findOrFail($validated['market_id']);
            $paymentMethod = $validated['payment_method_id']
                ? PaymentMethod::findOrFail($validated['payment_method_id']) 
                : null;
            $address = $validated['address_id'] 
                ? Address::findOrFail($validated['address_id']) 
                : null;
            $order_date = $validated['order_date'] ?? now();

            // Create the order (Order is created first)
            $order = Order::create([
                'user_id' => $user->id,
                'market_id' => $market->id,
                'status_id' => 24, // pending
                'address_id' => $address->id ?? null,
                'payment_method_id' => $paymentMethod->id ?? null,
                'transaction_id' => null,
                'order_date' => $order_date,
                'total_amount' => $validated['total_amount'],
                'delivery_method' => $validated['delivery_method'],
                'retrieval_otp' => $validated['retrieval_otp'] ?? null,
            ]);
            
            // Create the transaction after the order is saved and get the order ID
            $transactionData = $this->prepareTransactionData(
                $order->id,  // Now using the newly created order ID
                $user->id, 
                $validated['total_amount'], 
                $paymentMethod->id ?? null
            );
    
            // Create transaction
            $transaction = $this->transactionService->createTransaction($transactionData);
    
            // Update order with transaction ID after transaction creation
            $order->update(['transaction_id' => $transaction->id]);

            // Commit the transaction
            DB::commit();
    
            // Return the response
            return response()->json([
                'order' => new OrderResource($order),
                'transaction' => $transaction,
            ], 200);
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Order creation failed: {$e->getMessage()}");
            throw $e;
        }
    }
    

    /**
     * Prepare transaction data for creating a new transaction.
     *
     * @param int $userId
     * @param float $totalAmount
     * @param int|null $paymentMethodId
     * @return array
     */
    protected function prepareTransactionData($orderId,int $userId, float $totalAmount, ?int $paymentMethodId): array
    {
        // Ensure that the total amount is valid (positive)
        if ($totalAmount <= 0) {
            throw new \InvalidArgumentException('Total amount must be greater than zero.');
        }
        return [
            'user_id' => $userId,
            'transaction_type_id' => 2,
            'status_id' => 25,         // completed
            'amount' => $totalAmount,
            'description' => 'Order Payment',
            'order_id' => $orderId,
            'payment_method_id' => $paymentMethodId,
        ];
    }
}
