<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Order\FilterOrderRequest;
use App\Http\Requests\Order\OrderRequest;
use App\Services\Order\indexOrder;
use App\Services\Order\showOrder;
use App\Services\Order\createOrder;
use App\Services\Order\updateOrder;
use App\Services\Order\deleteOrder;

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

    public function index(FilterOrderRequest $request)  
    {
        try {
            // Get per_page value, with a default of 20
            $perPage = $request->input('per_page', 20);
    
            // Exclude 'per_page' from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();
    
            // Call the service method to get filtered and paginated transactions
            $response = $this->indexOrder->getAllOrders($filters, $perPage); 
    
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

    public function store(array $orderData)
    {
        return $this->createOrder->createOrder( $orderData);
    }

    public function show(int $orderId)
    {
        return $this->showOrder->showOrder($orderId);
    }

    public function update(OrderRequest $request, int $orderId)
    {
        return $this->updateOrder->updateOrder($request, $orderId);
    }
    public function destroy(int $orderId)
    {
        return $this->deleteOrder->deleteOrder($orderId);
    }
}
