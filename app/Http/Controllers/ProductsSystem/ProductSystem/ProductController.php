<?php

namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\ProductSystem\Product\CreateProduct;
use App\Services\ProductsSystem\ProductSystem\Product\DeleteProduct;
use App\Services\ProductsSystem\ProductSystem\Product\IndexProducts;
use App\Services\ProductsSystem\ProductSystem\Product\ShowProduct;
use App\Services\ProductsSystem\ProductSystem\Product\UpdateProduct;

use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateProductRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\Product\UpdateProductRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\Product\FilterProductsRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected $createProduct;
    protected $deleteProduct;
    protected $indexProducts;
    protected $showProduct;
    protected $updateProduct;

    public function __construct(
        CreateProduct $createProduct,
        DeleteProduct $deleteProduct,
        IndexProducts $indexProducts,
        ShowProduct $showProduct,
        UpdateProduct $updateProduct
    )
    {
        $this->createProduct = $createProduct;
        $this->deleteProduct = $deleteProduct;
        $this->indexProducts = $indexProducts;
        $this->showProduct = $showProduct;
        $this->updateProduct = $updateProduct;

    }


    public function index(FilterProductsRequest $request)
{
    try {
        // Extract per_page and filters
        $perPage = $request->input('per_page', 20);
        $filters = collect($request->validated())->except('per_page')->toArray();

        // Call the service
        $response = $this->indexProducts->execute($filters, $perPage);

        // Return structured response
        return response()->json([
            'success' => true,
            'data' => $response->items(),
            'meta' => [
                'total' => $response->total(),
                'current_page' => $response->currentPage(),
                'filters_applied' => $filters,
            ]
        ], 200);
    } catch (\RuntimeException $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getCode());
    } catch (\Exception $e) {
        // Log unexpected errors for debugging
        Log::error('Unexpected error in IndexProducts', ['error' => $e->getMessage()]);
        return response()->json(['success' => false, 'message' => 'An unexpected error occurred.'], 500);
    }
}

    // public function index(FilterProductsRequest $request)
    // {
    //     try {
    //         // Get per_page separately, with a default of 20
    //         $perPage = $request->input('per_page', 20);

    //         // Exclude per_page from the filters
    //         $filters = collect($request->validated())->except('per_page')->toArray();

    //         $response = $this->indexProducts->execute($filters, $perPage);

    //         return response()->json($response, 200);
    //     } catch (\RuntimeException $e) {
    //         return response()->json(['message' => $e->getMessage()], $e->getCode());
    //     } catch (\Exception $e) {
    //         return response()->json(['message' => 'An unexpected error occurred.'], 500);
    //     }
    // }


    public function store(CreateProductRequest $request)
    {
        return $this->createProduct->execute($request);
    }

    public function show(int $product_id)
    {     //show a market subcategory by the subcategory_id
       return $this->showProduct->execute($product_id);
    }


    // public function filter(Request $request){
    //     return $this->showMarketSubcategory->filter($request);
    // }



    public function update(UpdateProductRequest $request, int $product_id)
    {
        return $this->updateProduct->execute($request, $product_id);
    }

    public function destroy(int $product_id)
    {
      return $this->deleteProduct->execute($product_id);
    }
}
