<?php

namespace App\Http\Controllers\ProductsSystem\ShoppingCartSystem;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart\UpdateShoppingCartRequest;
use App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart\FilterShoppingCartRequest;

use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\IndexShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\ShowShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\UpdateShoppingCart;
use App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart\DeleteShoppingCart;

use App\Http\Resources\ProductsSystem\ShoppingCart\ShoppingCartResource;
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
        DeleteShoppingCart $deleteShoppingCart,
        UpdateShoppingCart $updateShoppingCart
    ) {
        $this->indexShoppingCart = $indexShoppingCart;
        $this->showShoppingCart = $showShoppingCart;
        $this->deleteShoppingCart = $deleteShoppingCart;
        $this->updateShoppingCart = $updateShoppingCart;
    }

    public function index(FilterShoppingCartRequest $request)
    {
        $filters = $request->only(['user_id', 'market_id', 'status_id']);
        $perPage = $request->input('per_page', 20);

        $shoppingCarts = $this->indexShoppingCart->execute($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => ShoppingCartResource::collection($shoppingCarts),
           // 'data' => $shoppingCarts,

        ], 200);
    }

    public function show(int $shopping_cart_id)
    {
        $shoppingCart = $this->showShoppingCart->execute($shopping_cart_id);

        if ($shoppingCart) {
            return response()->json([
                'success' => true,
                'data' =>  new ShoppingCartResource ($shoppingCart),
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart not found.',
        ], 404);
    }

    public function update(int $shopping_cart_id, UpdateShoppingCartRequest $request)
    {
        $shoppingCart = $this->updateShoppingCart->execute($shopping_cart_id, $request->validated());

        if ($shoppingCart) {
            return response()->json([
                'success' => true,
                'message' => 'Shopping Cart updated successfully.',
                'data' => $shoppingCart,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart not found or access denied.',
        ], 404);
    }

    public function destroy(int $shopping_cart_id)
    {
        $deleted = $this->deleteShoppingCart->execute($shopping_cart_id);

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Shopping Cart deleted successfully.',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Shopping Cart not found or access denied.',
        ], 404);
    }
}
