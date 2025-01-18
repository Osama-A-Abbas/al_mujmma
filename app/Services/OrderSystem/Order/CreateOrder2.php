<?php

namespace App\Services\Order;

use App\Models\PaymentMethod;
use App\Models\Address;
use App\Models\Market;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Order\OrderRequest;
use App\Services\Transaction\CreateTransaction;
//use App\Http\Resources\Order\OrderResource;

use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use App\Models\User;
use App\Services\General\OTP\OtpService;
use App\Services\OrderSystem\Delivery\DeliveryService;
use App\Services\Wallet\UpdateWallet;
use Exception;

class CreateOrder2
{
    protected $transactionService;
    protected $otpService;
    protected $deliveryService;
    protected $updateWallet;

    public function __construct(CreateTransaction $transactionService,
    OtpService $otpService, DeliveryService $deliveryService, UpdateWallet $updateWallet)
    {
        $this->transactionService = $transactionService;
        $this->otpService = $otpService;
        $this->deliveryService = $deliveryService;
        $this->updateWallet = $updateWallet;

    }

    public function execute(OrderRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $shoppingCart = $this->validateCartOwnership($request->shopping_cart_id, $user->id);
            $address = $this->validateAddressOwnership($request->address_id, $user->id);

            $this->updateWallet->deductBalance($user, $shoppingCart->total_price);

            $order = $this->createOrder($request, $user, $shoppingCart, $address);
            $this->deliveryService->setupDelivery($order);

            DB::commit();
            return $order;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Order creation failed'], 500);
        }
    }

    public function createOrder(OrderRequest $request, User $user, ShoppingCart $shoppingCart, Address $address): Order
    {
        $order = Order::create([
            'user_id' => $user->id,
            'market_id' => $shoppingCart->market_id,
            'total_amount' => $shoppingCart->total_price,
            'status_id' => 16, //pending
            'payment_method_id' => $request->payment_method_id, // 3 only for now (only wallet)
            'address_id' => $address->id,
        ]);
        return $order;
    }
    protected function validateCartOwnership(ShoppingCart $shopping_cart_id, User $user_id){
        if ($shopping_cart_id->user_id !== $user_id->id) {
            throw new Exception('Cart does not Exist or does not belong to user');
        }
        return $shopping_cart_id;
    }

    protected function validateAddressOwnership(Address $address_id, User $user_id){
        if ($address_id->user_id !== $user_id->id) {
            throw new Exception('Address does not Exist or does not belong to user');
        }
        return $address_id;
    }
}
