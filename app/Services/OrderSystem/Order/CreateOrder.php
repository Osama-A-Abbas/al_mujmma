<?php

namespace App\Services\OrderSystem\Order;

use App\Models\Address;
use App\Models\OrderSystem\Order;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\OrderSystem\Order\OrderRequest;
use App\Services\Wallet\UpdateWallet;
use App\Services\OrderSystem\Delivery\DeliveryService;
use Exception;

/**
 * Service responsible for creating and processing orders.
 */
class CreateOrder
{
    protected UpdateWallet $updateWallet;
    protected DeliveryService $deliveryService;

    /**
     * CreateOrder constructor.
     *
     * @param UpdateWallet $updateWallet
     * @param DeliveryService $deliveryService
     */
    public function __construct(UpdateWallet $updateWallet, DeliveryService $deliveryService)
    {
        $this->updateWallet = $updateWallet;
    }

    /**
     * Main method to execute the order creation process.
     *
     //* @param OrderRequest $request
     * @return Order
     * @throws Exception
     */
    public function execute($request): Order
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();

            $shoppingCart = $this->validateCartOwnership($request->shopping_cart_id, $user->id);
            $this->validateAddressOwnership($request->address_id, $user->id);

            $this->updateWallet->deductBalance($user, $shoppingCart->cart_total);

            $order = $this->createOrder($request, $user, $shoppingCart);
            $order = $this->handleCollectorAvailability($request, $shoppingCart->market, $order);

            $order->save();

            DB::commit();
            return $order;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed', ['error' => $e->getMessage()]);
            throw new Exception('Order creation failed. Please try again later.');
        }
    }

    /**
     * Creates a new order instance with validated data.
     *
    // * @param OrderRequest $request
     * @param User $user
     * @param ShoppingCart $shoppingCart
     * @return Order
     */
    private function createOrder($request, User $user, ShoppingCart $shoppingCart): Order
    {
        // return Order::create([
        //     'user_id' => $user->id,
        //     'market_id' => $shoppingCart->market_id,
        //     //'shopping_cart_id' => $shoppingCart->id,
        //     'total_amount' => $shoppingCart->cart_total,
        //     'status_id' => 16, // Pending
        //     'receiving_method' => $request->receiving_method,
        //     'payment_method_id' => $request->payment_method_id,
        //     'address_id' => $request->address_id,    
        // ]);
        $order = new Order();
        $order->user_id = $user->id;
        $order->market_id = $shoppingCart->market_id;
        $order->total_amount = $shoppingCart->cart_total;
        $order->status_id = 16; // Pending
        $order->receiving_method = $request->receiving_method;
        $order->payment_method_id = $request->payment_method_id;
        $order->address_id = $request->address_id;

        return $order;
    }

    /**
     * Handles collector availability for the order.
     *
     //* @param OrderRequest $request
     * @param mixed $market
     * @param Order $order
     * @return Order
     * @throws Exception
     */
    private function handleCollectorAvailability($request, $market, Order $order): Order
    {
        if ($market->has_active_collectors) {
            $order->is_collector_available = true;
        } else {
            if ($request->receiving_method === 'delivery') {
                $order->is_collector_available = false;
            } elseif ($request->receiving_method === 'self_pickup') {
                throw new Exception('Self-pickup option is unavailable due to no active collectors in this market.');
            }
        }

        return $order;
    }

    /**
     * Validates the ownership of the shopping cart.
     *
     * @param int $shopping_cart_id
     * @param int $user_id
     * @return ShoppingCart
     * @throws Exception
     */
    private function validateCartOwnership(int $shopping_cart_id, int $user_id): ShoppingCart
    {
        $shoppingCart = ShoppingCart::where('user_id', $user_id)
            ->where('id', $shopping_cart_id)
            ->firstOrFail();

        if (!$shoppingCart) {
            throw new Exception('The shopping cart does not exist or does not belong to the user.');
        }

        return $shoppingCart;
    }

    /**
     * Validates the ownership of the address.
     *
     * @param int $address_id
     * @param int $user_id
     * @throws Exception
     */
    private function validateAddressOwnership(int $address_id, int $user_id): void
    {
        if (!Address::where('user_id', $user_id)->where('id', $address_id)->exists()) {
            throw new Exception('The address does not exist or does not belong to the user.');
        }
    }
}
