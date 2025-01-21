<?php

namespace App\Http\Controllers\OrderSystem;

use App\Http\Requests\OrderSystem\OrderItem\FilterOrderItemRequest;
use App\Http\Requests\OrderSystem\OrderItem\OrderItemRequest;

use App\Services\OrderSystem\OrderItem\IndexOrderItems;
use App\Services\OrderSystem\OrderItem\ShowOrderItem;
use App\Services\OrderSystem\OrderItem\UpdateOrderItem;
use App\Services\OrderSystem\OrderItem\DeleteOrderItem;

use Illuminate\Http\JsonResponse;
use Exception;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    protected $indexOrderItems;
    protected $showOrderItem;
    protected $updateOrderItem;
    protected $deleteOrderItem;

    public function __construct(
        IndexOrderItems $indexOrderItems,
        ShowOrderItem $showOrderItem,
        UpdateOrderItem $updateOrderItem,
        DeleteOrderItem $deleteOrderItem
    ) {
        $this->indexOrderItems = $indexOrderItems;
        $this->showOrderItem = $showOrderItem;
        $this->updateOrderItem = $updateOrderItem;
        $this->deleteOrderItem = $deleteOrderItem;
    }

    /**
     * Display a listing of orders with optional filters.
     */
    public function index(FilterOrderItemRequest $request)
    {
        try {
            // Extract filters and per_page value
            $perPage = $request->input('per_page', 20);
            $filters = $request->validated();

            // Fetch filtered and paginated orders
            $orders = $this->indexOrderItems->getAllOrders($filters, $perPage);

            // Return a successful JSON response
            return response()->json($orders, 200);
        } catch (\Exception $e) {
            // Handle unexpected exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderItemRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
