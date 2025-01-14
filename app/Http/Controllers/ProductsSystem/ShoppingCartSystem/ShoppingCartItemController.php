<?php

namespace App\Http\Controllers\ProductsSystem\ShoppingCartSystem;

use App\Http\Controllers\Controller;

use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\CreateShoppingCartItemRequest;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\UpdateShoppingCartItemRequest;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\FilterShoppingCartItemRequest;

use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\IndexShoppingCartItem;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\CreateShoppingCartItem;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\ShowShoppingCartItem;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\UpdateShoppingCartItem;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem\DeleteShoppingCartItem;
use Illuminate\Http\JsonResponse;

class ShoppingCartItemController extends Controller
{
    protected $indexShoppingCartItem;
    protected $showShoppingCartItem;
    protected $createShoppingCartItem;
    protected $deleteShoppingCartItem;
    protected $updateShoppingCartItem;

    public function __construct(
        IndexShoppingCartItem $indexShoppingCartItem,
        ShowShoppingCartItem $showShoppingCartItem,
        CreateShoppingCartItem $createShoppingCartItem,
        DeleteShoppingCartItem $deleteShoppingCartItem,
        UpdateShoppingCartItem $updateShoppingCartItem
    ) {
        $this->indexShoppingCartItem = $indexShoppingCartItem;
        $this->showShoppingCartItem = $showShoppingCartItem;
        $this->createShoppingCartItem = $createShoppingCartItem;
        $this->deleteShoppingCartItem = $deleteShoppingCartItem;
        $this->updateShoppingCartItem = $updateShoppingCartItem;
    }

    public function index(FilterShoppingCartItemRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexShoppingCartItem->execute($filters, $perPage);
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateShoppingCartItemRequest $request)
    {
        return $this->createShoppingCartItem->execute($request); // add item to the shopping cart
    }

    public function show(int $shopping_cart_item_id, ShowShoppingCartItem $service): JsonResponse
    {
        $shoppingCartItem = $service->execute($shopping_cart_item_id);

        if ($shoppingCartItem) {
            return response()->json([
                'success' => true,
                'data' => $shoppingCartItem,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart Item not found.',
        ], 404);
    }

    public function update(
        int $shopping_cart_item_id, 
        UpdateShoppingCartItemRequest $request,
        UpdateShoppingCartItem $service
    ): JsonResponse {
        $updated = $service->execute($shopping_cart_item_id, $request->validated());

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Shopping Cart Item updated successfully.',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart Item not found or unauthorized.',
        ], 404);
    }


    public function destroy(int $shopping_cart_item_id, DeleteShoppingCartItem $service): JsonResponse
    {
        $deleted = $service->execute($shopping_cart_item_id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Shopping Cart Item deleted successfully.',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart Item not found.',
        ], 404);
    }
}
