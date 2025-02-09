<?php

namespace App\Http\Controllers\OrderSystem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\OrderSystem\OrderForCollector\FilterOrderForCollectorRequest;
use App\Http\Requests\OrderSystem\OrderForCollector\OrderForCollectorRequest;
use App\Http\Requests\OrderSystem\OrderForCollector\UpdateOrderForCollectorRequest;
use App\Models\OrderSystem\OrderForCollector;
use App\Services\OrderSystem\OrderForCollector\IndexOrderForCollector;
use App\Services\OrderSystem\OrderForCollector\ShowOrderForCollector;
use App\Services\OrderSystem\OrderForCollector\CreateOrderForCollector;
use App\Services\OrderSystem\OrderForCollector\UpdateOrderForCollector;
use App\Services\OrderSystem\OrderForCollector\DeleteOrderForCollector;

use Illuminate\Http\JsonResponse;
use Exception;

class OrderForCollectorController extends Controller
{
    protected $indexOrderForCollector;
    protected $createOrderForCollector;
    protected $showOrderForCollector;
    protected $updateOrderForCollector;
    protected $deleteOrderForCollector;

    public function __construct(
        IndexOrderForCollector $indexOrderForCollector,
        CreateOrderForCollector $createOrderForCollector,
        ShowOrderForCollector $showOrderForCollector,
        UpdateOrderForCollector $updateOrderForCollector,
        DeleteOrderForCollector $deleteOrderForCollector
    ) {
        $this->indexOrderForCollector = $indexOrderForCollector;
        $this->createOrderForCollector = $createOrderForCollector;
        $this->showOrderForCollector = $showOrderForCollector;
        $this->updateOrderForCollector = $updateOrderForCollector;
        $this->deleteOrderForCollector = $deleteOrderForCollector;
    }

    /**
     * Display a listing of orders for collectors with optional filters.
     */
    public function index(FilterOrderForCollectorRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = $request->validated();

            $orders = $this->indexOrderForCollector->execute($filters, $perPage);

            return response()->json($orders, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Store a newly created order for collector.
     *
     * @param OrderForCollectorRequest $request
     * @return JsonResponse
     */
    public function store(OrderForCollectorRequest $request)
    {
        // try {
        //     $orderForCollector = $this->createOrderForCollector->execute($request);
        //     return response()->json(['Order For Collector' => $orderForCollector], 201);
        // } catch (Exception $e) {
        //     return response()->json(['error' => $e->getMessage()], 400);
        // }

        return $this->createOrderForCollector->execute($request);

    }

    /**
     * Display the specified order for collector.
     */
    public function show(OrderForCollector $orderForCollectorId)
    {
        try {
            $order = $this->showOrderForCollector->show($orderForCollectorId);

            if (!$order) {
                return response()->json(['message' => 'Order for collector not found.'], 404);
            }

            return response()->json($order, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified order for collector.
     */
    public function update(UpdateOrderForCollectorRequest $request, OrderForCollector $orderForCollectorId)
    {
        try {
            $orderData = $request->validated();
            $updatedOrder = $this->updateOrderForCollector->updateOrder($orderData, $orderForCollectorId);

            return response()->json([
                'message' => 'Order for collector updated successfully.',
                'data' => $updatedOrder
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Remove the specified order for collector from storage.
     */
    public function destroy(OrderForCollector $orderForCollectorId)
    {
        try {
            $this->deleteOrderForCollector->deleteOrder($orderForCollectorId);

            return response()->json(['message' => 'Order for collector deleted successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }
}
