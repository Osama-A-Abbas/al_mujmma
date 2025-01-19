<?php

namespace App\Http\Controllers\OrderSystem;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Http\Requests\OrderSystem\Order\FilterOrderRequest;
use App\Http\Requests\OrderSystem\Order\OrderRequest;

use App\Services\OrderSystem\Order\IndexOrder;
use App\Services\OrderSystem\Order\ShowOrder;
use App\Services\OrderSystem\Order\CreateOrder;
use App\Services\OrderSystem\Order\UpdateOrder;
use App\Services\OrderSystem\Order\DeleteOrder;

class OrderController extends Controller
{
    protected $indexOrder;
    protected $createOrder;
    protected $showOrder;
    protected $updateOrder;
    protected $deleteOrder;

    public function __construct(
        IndexOrder $indexOrder,
        CreateOrder $createOrder,
        ShowOrder $showOrder,
        UpdateOrder $updateOrder,
        DeleteOrder $deleteOrder
    ) {
        $this->indexOrder = $indexOrder;
        $this->createOrder = $createOrder;
        $this->showOrder = $showOrder;
        $this->updateOrder = $updateOrder;
        $this->deleteOrder = $deleteOrder;
    }

    /**
     * Display a listing of orders with optional filters.
     */
    public function index(FilterOrderRequest $request)
    {
        try {
            // Extract filters and per_page value
            $perPage = $request->input('per_page', 20);
            $filters = $request->validated();

            // Fetch filtered and paginated orders
            $orders = $this->indexOrder->getAllOrders($filters, $perPage);

            // Return a successful JSON response
            return response()->json($orders, 200);
        } catch (\Exception $e) {
            // Handle unexpected exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Create a new order.
     */
    public function store(OrderRequest $request)
    {
        // {
        //     try {
        //         // Pass the validated request to the service method
        //         $order = $this->createOrder->execute($request);

        //         // Return the created order as a response
        //         return response()->json(['order' => $order], 201);

        //     } catch (\Exception $e) {
        //         // Handle error
        //         return response()->json(['error' => $e->getMessage()], 400);
        //     }
        // }
        return $this->createOrder->execute($request);
    }

    /**
     * Display the specified order.
     */
    public function show(int $orderId)
    {
        try {
            $order = $this->showOrder->showOrder($orderId);

            if (!$order) {
                return response()->json(['message' => 'Order not found.'], 404);
            }

            return response()->json($order, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified order.
     */
    public function update(OrderRequest $request, int $orderId)
    {
        try {
            $orderData = $request->validated();
            $updatedOrder = $this->updateOrder->updateOrder($orderData, $orderId);

            return response()->json([
                'message' => 'Order updated successfully.',
                'data' => $updatedOrder
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(int $orderId)
    {
        try {
            $this->deleteOrder->deleteOrder($orderId);

            return response()->json(['message' => 'Order deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }
}
