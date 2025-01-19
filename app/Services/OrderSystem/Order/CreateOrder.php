<?php

namespace App\Services\OrderSystem\Order;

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

class CreateOrder // DONT FORGET TO SET THE arrival_date  @Osama-A-Abbas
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
            //get auth user
            $user = auth()->user();

            //validate cart ownership
            $shoppingCart = $this->validateCartOwnership($request->shopping_cart_id, $user->id);

            //validate address ownership
            $address = $this->validateAddressOwnership($request->address_id, $user->id);

            //check and update wallet balance
            $this->updateWallet->deductBalance($user, $shoppingCart->cart_total);

            //create the order
            $order = $this->createOrder($request, $user, $shoppingCart, $address);

            // The process continues in OrderObserver, setting the OrderItems + deducting the product_item quantity
            // and setting the retrival_otp, also setting up the delivery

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
            'total_amount' => $shoppingCart->cart_total,
            'status_id' => 16, //pending
            'receiving_method' => $request->receiving_method,
            'payment_method_id' => $request->payment_method_id, // 3 only for now (only wallet)
            'address_id' => $address->id,
        ]);
        return $order;
    }
    protected function validateCartOwnership(ShoppingCart $shopping_cart_id, User $user_id){
        if ($shopping_cart_id->user_id !== $user_id) {
            throw new Exception('Cart does not Exist or does not belong to user');
        }
        return $shopping_cart_id;
    }

    protected function validateAddressOwnership(Address $address_id, User $user_id){
        if ($address_id->user_id !== $user_id) {
            throw new Exception('Address does not Exist or does not belong to user');
        }
        return $address_id;
    }
}
