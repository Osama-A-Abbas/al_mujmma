<?php

namespace App\Http\Controllers\ProductsSystem\ShoppingCartSystem;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart\CreateShoppingCartRequest;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart\UpdateShoppingCartRequest;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart\FilterShoppingCartRequest;

use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\IndexShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\CreateShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\ShowShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\UpdateShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\DeleteShoppingCart;

class ShoppingCartController extends Controller
{
    protected $indexShoppingCart;
    protected $showShoppingCart;
    protected $createShoppingCart;
    protected $deleteShoppingCart;
    protected $updateShoppingCart;

    public function __construct(
        IndexShoppingCart $indexShoppingCart,
        ShowShoppingCart $showShoppingCart,
        CreateShoppingCart $createShoppingCart,
        DeleteShoppingCart $deleteShoppingCart,
        UpdateShoppingCart $updateShoppingCart
    ) {
        $this->indexShoppingCart = $indexShoppingCart;
        $this->showShoppingCart = $showShoppingCart;
        $this->createShoppingCart = $createShoppingCart;
        $this->deleteShoppingCart = $deleteShoppingCart;
        $this->updateShoppingCart = $updateShoppingCart;
    }

    public function index(FilterShoppingCartRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexShoppingCart->execute($filters, $perPage);
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateShoppingCartRequest $request)
    {
        return $this->createShoppingCart->execute($request);
    }

    public function show(int $shopping_cart_id)
    {
        return $this->showShoppingCart->execute($shopping_cart_id);
    }

    public function update(UpdateShoppingCartRequest $request, int $shopping_cart_id)
    {
        return $this->updateShoppingCart->execute($request, $shopping_cart_id);
    }

    public function destroy(int $shopping_cart_id)
    {
        return $this->deleteShoppingCart->execute($shopping_cart_id);
    }
}
