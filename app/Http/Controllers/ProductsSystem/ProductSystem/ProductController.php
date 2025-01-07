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
            // Get per_page separately, with a default of 20
            $perPage = $request->input('per_page', 20);

            // Exclude per_page from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexProducts->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }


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
