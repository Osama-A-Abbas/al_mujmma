<?php

namespace App\Http\Controllers\OrderSystem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\OrderSystem\Delivery\FilterDeliveryRequest;
use App\Http\Requests\OrderSystem\Delivery\CreateDeliveryRequest;
use App\Http\Requests\OrderSystem\Delivery\UpdateDeliveryRequest;

use App\Services\OrderSystem\Delivery\IndexDelivery;
use App\Services\OrderSystem\Delivery\ShowDelivery;
use App\Services\OrderSystem\Delivery\CreateDelivery;
use App\Services\OrderSystem\Delivery\UpdateDelivery;
use App\Services\OrderSystem\Delivery\DeleteDelivery;

use Illuminate\Http\JsonResponse;
use Exception;

class DeliveryController extends Controller
{
    protected $indexDelivery;
    protected $createDelivery;
    protected $showDelivery;
    protected $updateDelivery;
    protected $deleteDelivery;

    public function __construct(
        IndexDelivery $indexDelivery,
        CreateDelivery $createDelivery,
        ShowDelivery $showDelivery,
        UpdateDelivery $updateDelivery,
        DeleteDelivery $deleteDelivery
    ) {
        $this->indexDelivery = $indexDelivery;
        $this->createDelivery = $createDelivery;
        $this->showDelivery = $showDelivery;
        $this->updateDelivery = $updateDelivery;
        $this->deleteDelivery = $deleteDelivery;
    }

    /**
     * Display a listing of deliveries with optional filters.
     */
    public function index(FilterDeliveryRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = $request->validated();

            $deliveries = $this->indexDelivery->getAllDeliveries($filters, $perPage);

            return response()->json($deliveries, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Store a newly created delivery.
     */
    public function store(CreateDeliveryRequest $request): JsonResponse
    {
        try {
            $delivery = $this->createDelivery->execute($request);
            return response()->json(['delivery' => $delivery], 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified delivery.
     */
    public function show(int $deliveryId)
    {
        try {
            $delivery = $this->showDelivery->showDelivery($deliveryId);

            if (!$delivery) {
                return response()->json(['message' => 'Delivery not found.'], 404);
            }

            return response()->json($delivery, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Update the specified delivery.
     */
    public function update(UpdateDeliveryRequest $request, int $deliveryId)
    {
        try {
            $deliveryData = $request->validated();
            $updatedDelivery = $this->updateDelivery->updateDelivery($deliveryData, $deliveryId);

            return response()->json([
                'message' => 'Delivery updated successfully.',
                'data' => $updatedDelivery
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    /**
     * Remove the specified delivery from storage.
     */
    public function destroy(int $deliveryId)
    {
        try {
            $this->deleteDelivery->deleteDelivery($deliveryId);

            return response()->json(['message' => 'Delivery deleted successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }
}
