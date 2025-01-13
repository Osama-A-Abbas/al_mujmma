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
        return $this->createShoppingCartItem->execute($request);
    }

    public function show(int $shopping_cart_item_id)
    {
        return $this->showShoppingCartItem->execute($shopping_cart_item_id);
    }

    public function update(UpdateShoppingCartItemRequest $request, int $shopping_cart_item_id)
    {
        return $this->updateShoppingCartItem->execute($request, $shopping_cart_item_id);
    }

    public function destroy(int $shopping_cart_item_id)
    {
        return $this->deleteShoppingCartItem->execute($shopping_cart_item_id);
    }
}
