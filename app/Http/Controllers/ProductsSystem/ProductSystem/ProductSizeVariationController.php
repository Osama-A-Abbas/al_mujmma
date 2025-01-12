<?php

namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\ProductSystem\ProductSizeVariation\CreateProductSizeVariation;
use App\Services\ProductsSystem\ProductSystem\ProductSizeVariation\DeleteProductSizeVariation;
use App\Services\ProductsSystem\ProductSystem\ProductSizeVariation\IndexProductSizeVariation;
use App\Services\ProductsSystem\ProductSystem\ProductSizeVariation\ShowProductSizeVariation;
use App\Services\ProductsSystem\ProductSystem\ProductSizeVariation\UpdateProductSizeVariation;

use App\Http\Requests\ProductsSystem\ProductSystem\ProductSizeVariation\CreateProductSizeVariationRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductSizeVariation\UpdateProductSizeVariationRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductSizeVariation\FilterProductSizeVariationRequest;

class ProductSizeVariationController extends Controller
{
    protected $indexProductSizeVariation;
    protected $showProductSizeVariation;
    protected $createProductSizeVariation;
    protected $deleteProductSizeVariation;
    protected $updateProductSizeVariation;

    public function __construct(IndexProductSizeVariation $indexProductSizeVariation, ShowProductSizeVariation $showProductSizeVariation,
    CreateProductSizeVariation $createProductSizeVariation, DeleteProductSizeVariation $deleteProductSizeVariation, UpdateProductSizeVariation $updateProductSizeVariation)
    {
        $this->indexProductSizeVariation = $indexProductSizeVariation;
        $this->showProductSizeVariation = $showProductSizeVariation;
        $this->createProductSizeVariation = $createProductSizeVariation;
        $this->deleteProductSizeVariation = $deleteProductSizeVariation;
        $this->updateProductSizeVariation = $updateProductSizeVariation;
    }

    public function index(FilterProductSizeVariationRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();
            $response = $this->indexProductSizeVariation->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateProductSizeVariationRequest $request)
    {
        return $this->createProductSizeVariation->execute($request);
    }

    public function show(int $product_size_variation_id)
    {
        return $this->showProductSizeVariation->execute($product_size_variation_id);
    }

    public function update(UpdateProductSizeVariationRequest $request, int $product_size_variation_id)
    {
        return $this->updateProductSizeVariation->execute($request, $product_size_variation_id);
    }

    public function destroy(int $product_size_variation_id)
    {
        return $this->deleteProductSizeVariation->execute($product_size_variation_id);
    }
}
