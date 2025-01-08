<?php

namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\ProductSystem\ProductVariation\CreateProductVariation;
use App\Services\ProductsSystem\ProductSystem\ProductVariation\DeleteProductVariation;
use App\Services\ProductsSystem\ProductSystem\ProductVariation\IndexProductVariation;
use App\Services\ProductsSystem\ProductSystem\ProductVariation\ShowProductVariation;
use App\Services\ProductsSystem\ProductSystem\ProductVariation\UpdateProductVariation;

use App\Http\Requests\ProductsSystem\ProductSystem\ProductVariation\CreateProductVariationRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductVariation\UpdateProductVariationRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductVariation\FilterProductVariationRequest;

class ProductVariationController extends Controller
{
    protected $indexProductVariation;
    protected $showProductVariation;
    protected $createProductVariation;
    protected $deleteProductVariation;
    protected $updateProductVariation;

    public function __construct(IndexProductVariation $indexProductVariation, ShowProductVariation $showProductVariation,
    CreateProductVariation $createProductVariation, DeleteProductVariation $deleteProductVariation, UpdateProductVariation $updateProductVariation)
    {
        $this->indexProductVariation = $indexProductVariation;
        $this->showProductVariation = $showProductVariation;
        $this->createProductVariation = $createProductVariation;
        $this->deleteProductVariation = $deleteProductVariation;
        $this->updateProductVariation = $updateProductVariation;
    }

    public function index(FilterProductVariationRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();
            $response = $this->indexProductVariation->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateProductVariationRequest $request)
    {
        return $this->createProductVariation->execute($request);
    }

    public function show(int $product_variation_id)
    {
        return $this->showProductVariation->execute($product_variation_id);
    }

    public function update(UpdateProductVariationRequest $request, int $product_variation_id)
    {
        return $this->updateProductVariation->execute($request, $product_variation_id);
    }

    public function destroy(int $product_variation_id)
    {
        return $this->deleteProductVariation->execute($product_variation_id);
    }
}
