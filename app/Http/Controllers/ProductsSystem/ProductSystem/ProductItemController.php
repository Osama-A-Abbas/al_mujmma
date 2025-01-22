<?php

namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;

use App\Services\ProductsSystem\ProductSystem\ProductItem\CreateProductItem;
use App\Services\ProductsSystem\ProductSystem\ProductItem\DeleteProductItem;
use App\Services\ProductsSystem\ProductSystem\ProductItem\IndexProductItem;
use App\Services\ProductsSystem\ProductSystem\ProductItem\ShowProductItem;
use App\Services\ProductsSystem\ProductSystem\ProductItem\UpdateProductItem;

use App\Http\Requests\ProductsSystem\ProductSystem\ProductItem\CreateProductItemRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductItem\UpdateProductItemRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductItem\FilterProductItemRequest;

use App\Http\Resources\ProductsSystem\Products\ProductItemResource;

class ProductItemController extends Controller
{
    protected $indexProductItem;
    protected $showProductItem;
    protected $createProductItem;
    protected $deleteProductItem;
    protected $updateProductItem;

    public function __construct(IndexProductItem $indexProductItem, ShowProductItem $showProductItem,
    CreateProductItem $createProductItem, DeleteProductItem $deleteProductItem, UpdateProductItem $updateProductItem)
    {
        $this->indexProductItem = $indexProductItem;
        $this->showProductItem = $showProductItem;
        $this->createProductItem = $createProductItem;
        $this->deleteProductItem = $deleteProductItem;
        $this->updateProductItem = $updateProductItem;
    }



    public function index(FilterProductItemRequest $request)
{
    try {
        $perPage = $request->input('per_page', 20);
        $filters = collect($request->validated())->except('per_page')->toArray();
        $response = $this->indexProductItem->execute($filters, $perPage);

        return response()->json([
            'data' => $response->items(), // Paginated items
            'pagination' => [
                'total' => $response->total(),
                'per_page' => $response->perPage(),
                'current_page' => $response->currentPage(),
                'last_page' => $response->lastPage(),
            ],
        ], 200);
    } catch (\RuntimeException $e) {
        return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 400);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An unexpected error occurred.'], 500);
    }
}





    // public function index(FilterProductItemRequest $request)
    // {
    //     try {
    //         $perPage = $request->input('per_page', 20);
    //         $filters = collect($request->validated())->except('per_page')->toArray();
    //         $response = $this->indexProductItem->execute($filters, $perPage);

    //         return response()->json($response, 200);
    //     } catch (\RuntimeException $e) {
    //         return response()->json(['message' => $e->getMessage()], $e->getCode());
    //     } catch (\Exception $e) {
    //         return response()->json(['message' => 'An unexpected error occurred.'], 500);
    //     }
    // }

    public function store(CreateProductItemRequest $request)
    {
        return $this->createProductItem->execute($request);
    }

    public function show(int $product_item_id)
    {
        return $this->showProductItem->execute($product_item_id);
    }

    public function update(UpdateProductItemRequest $request, int $product_item_id)
    {
        return $this->updateProductItem->execute($request, $product_item_id);
    }

    public function destroy(int $product_item_id)
    {
        return $this->deleteProductItem->execute($product_item_id);
    }
}
