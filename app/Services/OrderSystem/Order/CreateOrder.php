<?php

namespace App\Services\OrderSystem\Order;

use App\Models\Address;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\OrderSystem\Order\OrderRequest;
use App\Models\OrderSystem\Order;
use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use App\Models\User;
use App\Models\Delivery; // Import Delivery model for setting the flag

use App\Services\OrderSystem\Delivery\DeliveryService;

use App\Services\Wallet\UpdateWallet;
use Exception;

class CreateOrder // DONT FORGET TO SET THE arrival_date @Osama-A-Abbas
{
    protected $updateWallet;
    protected $deliveryService;

    public function __construct(UpdateWallet $updateWallet, DeliveryService $deliveryService)
    {
        $this->updateWallet = $updateWallet;
        $this->deliveryService = $deliveryService;

    }

    public function execute(OrderRequest $request)
    {
        DB::beginTransaction();
        try {
            // Get authenticated user
            $user = auth()->user();

            // Validate cart ownership
            $shoppingCart = $this->validateCartOwnership($request->shopping_cart_id, $user->id);

            // Validate address ownership
            $this->validateAddressOwnership($request->address_id, $user->id);

            // Check and update wallet balance
            $this->updateWallet->deductBalance($user, $shoppingCart->cart_total);

            // Create the order
            $order = $this->createOrder($request, $user, $shoppingCart);

            // Handle collector availability (pass order to this method)
            $order = $this->handleCollectorAvailability($request, $shoppingCart->market, $order);

            // Process continues in OrderObserver for OTP, setting OrderItems, and delivery setup

            DB::commit();
            return $order;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Order creation failed'], 500);
        }
    }

    /**
     * Creates the order
     *
     * @param OrderRequest $request
     * @param User $user
     * @param ShoppingCart $shoppingCart
     * @param Address $address
     * @return Order
     */
    public function createOrder(OrderRequest $request, User $user, ShoppingCart $shoppingCart): Order
    {
        $order = Order::create([
            'user_id' => $user->id,
            'market_id' => $shoppingCart->market_id,
            'shopping_cart_id' => $shoppingCart->id,
            'total_amount' => $shoppingCart->cart_total,
            'status_id' => 16, // Pending
            'receiving_method' => $request->receiving_method,
            'payment_method_id' => $request->payment_method_id, // Only wallet for now (ID 3)
            'address_id' => $request->address_id,
        ]);

        return $order;
    }

    /**
     * Handle collector availability based on receiving method and market's active collectors
     *
     * @param OrderRequest $request
     * @param Market $market
     * @param Order $order
     * @return Order
     * @throws Exception
     */
    protected function handleCollectorAvailability(OrderRequest $request, $market, Order $order): Order
    {
        if ($market->has_active_collectors) {
            // Case 1: Market has active collectors, process self-pickup or delivery as usual
            if ($request->receiving_method == 'self_pickup') {
                // No change needed, collectors available for pickup
                $order->is_collector_available = true;
            } elseif ($request->receiving_method == 'delivery') {
                // No change needed, collectors available for delivery as well
                $order->is_collector_available = true;
            }
        } else {
            // Case 2: Market has no active collectors
            if ($request->receiving_method == 'delivery') {
                // Delivery requires collection, so we need to set the flag in Delivery model
                $order->is_collector_available = false;
                // Update the delivery model with a flag to indicate the need for collection
                $this->deliveryService->setDeliveryRequiresCollection($order);
            } elseif ($request->receiving_method == 'self_pickup') {
                // Self-pickup is not possible without active collectors, so we should cancel the order creation
                throw new Exception('Self-pickup option is not available as there are no active collectors in this market. Please choose delivery.');
            }
        }

        // Return the modified order
        return $order;
    }


    /**
     * Validate shopping cart ownership
     *
     * @param int $shopping_cart_id
     * @param int $user_id
     * @return ShoppingCart
     */
    protected function validateCartOwnership(int $shopping_cart_id, int $user_id): ShoppingCart
    {
        $shoppingCart = ShoppingCart::where('user_id', $user_id)
            ->where('id', $shopping_cart_id)
            ->firstOrFail();

        if (!$shoppingCart) {
            throw new Exception('Cart does not exist or does not belong to the user');
        }

        return $shoppingCart;
    }

    /**
     * Validate address ownership
     *
     * @param int $address_id
     * @param int $user_id
     * @return Address
     */
    // protected function validateAddressOwnership(int $address_id, int $user_id): Address
    // {
    //     $address = Address::where('user_id', $user_id)
    //         ->where('id', $address_id)
    //         ->firstOrFail();

    //     if (!$address) {
    //         throw new Exception('Address does not exist or does not belong to the user');
    //     }

    //     return $address;
    // }

    protected function validateAddressOwnership(int $address_id, int $user_id): void
    {
        $addressExists = Address::where('user_id', $user_id)
            ->where('id', $address_id)
            ->exists();

        if (!$addressExists) {
            throw new Exception('Address does not exist or does not belong to the user');
        }
    }
    /**
     * Placeholder for setting the arrival date later (this can be added outside this service)
     *
     * @param Order $order
     * @return void
     */
    protected function setArrivalDate(Order $order): void
    {
        // Logic to set the arrival date goes here, like $order->arrival_date = now();
        $order->arrival_date = now(); // Example: set arrival date as current time
        $order->save();
    }
}
