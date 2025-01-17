<?php

namespace App\Services\Order;

use App\Models\PaymentMethod;
use App\Models\Address;
use App\Models\Market;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Order\OrderRequest;
use App\Services\Transaction\CreateTransaction;
use App\Http\Resources\Order\OrderResource;

use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;

class CreateOrder2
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
    public function execute(OrderRequest $request)
    {
        $user = auth()->user();
        $market = Market::where('id', $request->market_id)->first();
        $order = New Order();

        //get the user cart
        $userShoppingCart = ShoppingCart::where('user_id', $user->id)->findOrFail($request->shopping_cart_id);

        //get the user address
        $address = Address::where('user_id', $user->id)->findOrFail($request->address_id);

        //if the cart doesnt belkong to user or doesnt exixst
        if(!$userShoppingCart){
            return response()->json(['error' => 'Cart Not Found or does not belong to user'], 404);
        };

        //check user address
        if(!$address){
            return response()->json(['error' => 'User Address is invalid or does not exist'], 404);
        };

        //check user balance
        if ($user->wallet->balance < $userShoppingCart->total_price) {
            return response()->json(['error' => 'Insufficient balance'], 400);
        }

        //subtract user balance
        $user->wallet->balance -= $userShoppingCart->total_price;
        $user->wallet->save();

        $order->user_id = $user->id;
        $order->market_id = $market->id;
        $order->address_id = $address->id;
        $order->payment_method_id = $request->payment_method_id;
        $order->status_id = 16; //pending
        $order->delivery_method = $request->delivery_method;
        //$order->total_amount = $userShoppingCart->total_price; //+ delivery fee
        
        $order->save();


    }

}
