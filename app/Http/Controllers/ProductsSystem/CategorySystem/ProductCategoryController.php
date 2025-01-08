<?php

namespace App\Http\Controllers\ProductsSystem\CategorySystem;

use App\Http\Controllers\Controller;

use App\Services\ProductsSystem\CategorySystem\ProductCategory\CreateProductCategory;
use App\Services\ProductsSystem\CategorySystem\ProductCategory\DeleteProductCategory;
use App\Services\ProductsSystem\CategorySystem\ProductCategory\IndexProductCategory;
use App\Services\ProductsSystem\CategorySystem\ProductCategory\ShowProductCategory;
use App\Services\ProductsSystem\CategorySystem\ProductCategory\UpdateProductCategory;


use App\Http\Requests\ProductsSystem\CategorySystem\ProductCategory\CreateProductCategoryRequest;
use App\Http\Requests\ProductsSystem\CategorySystem\ProductCategory\UpdateProductCategoryRequest;
use App\Http\Requests\ProductsSystem\CategorySystem\ProductCategory\FilterProductCategoryRequest;

class ProductCategoryController extends Controller
{

    protected $indexProductCategory;
    protected $showProductCategory;
    protected $createProductCategory;
    protected $deleteProductCategory;
    protected $updateProductCategory;


    public function __construct(IndexProductCategory $indexProductCategory, ShowProductCategory $showProductCategory,
    CreateProductCategory $createProductCategory, DeleteProductCategory $deleteProductCategory
    ,UpdateProductCategory $updateProductCategory)
    {
        $this->indexProductCategory = $indexProductCategory;
        $this->showProductCategory = $showProductCategory;
        $this->createProductCategory = $createProductCategory;
        $this->deleteProductCategory = $deleteProductCategory;
        $this->updateProductCategory = $updateProductCategory;
    }


    public function index(FilterProductCategoryRequest $request)
    {
        try {
            // Get per_page separately, with a default of 20
            $perPage = $request->input('per_page', 20);

            // Exclude per_page from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexProductCategory->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }

    }

    public function store(CreateProductCategoryRequest $request)
    {
        return $this->createProductCategory->execute($request);
    }

    public function show(int $product_category_id)
    {
        return $this->showProductCategory->execute($product_category_id);
    }

    public function update(UpdateProductCategoryRequest $request,int $product_category_id)
    {
        return $this->updateProductCategory->execute($request, $product_category_id);
    }

    public function destroy(int $product_category_id)
    {
        return $this->deleteProductCategory->execute($product_category_id);
    }
}
