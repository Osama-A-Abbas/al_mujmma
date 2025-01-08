<?php


namespace App\Http\Controllers\ProductsSystem\ProductSystem;

use App\Http\Controllers\Controller;
use App\Services\ProductsSystem\ProductSystem\ProductImage\CreateProductImage;
use App\Services\ProductsSystem\ProductSystem\ProductImage\DeleteProductImage;
use App\Services\ProductsSystem\ProductSystem\ProductImage\IndexProductImage;
use App\Services\ProductsSystem\ProductSystem\ProductImage\ShowProductImage;
use App\Services\ProductsSystem\ProductSystem\ProductImage\UpdateProductImage;

use App\Http\Requests\ProductsSystem\ProductSystem\ProductImage\CreateProductImageRequest;

use App\Http\Requests\ProductsSystem\ProductSystem\ProductImage\UpdateProductImageRequest;
use App\Http\Requests\ProductsSystem\ProductSystem\ProductImage\FilterProductImageRequest;

class ProductImageController extends Controller
{
    protected $indexProductImage;
    protected $showProductImage;
    protected $createProductImage;
    protected $deleteProductImage;
    protected $updateProductImage;

    public function __construct(IndexProductImage $indexProductImage, ShowProductImage $showProductImage,
    CreateProductImage $createProductImage, DeleteProductImage $deleteProductImage, UpdateProductImage $updateProductImage)
    {
        $this->indexProductImage = $indexProductImage;
        $this->showProductImage = $showProductImage;
        $this->createProductImage = $createProductImage;
        $this->deleteProductImage = $deleteProductImage;
        $this->updateProductImage = $updateProductImage;
    }

    public function index(FilterProductImageRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except('per_page')->toArray();
            $response = $this->indexProductImage->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    public function store(CreateProductImageRequest $request)
    {
        return $this->createProductImage->execute($request);
    }

    public function show(int $product_image_id)
    {
        return $this->showProductImage->execute($product_image_id);
    }

    public function update(UpdateProductImageRequest $request, int $product_image_id)
    {
        return $this->updateProductImage->execute($request, $product_image_id);
    }

    public function destroy(int $product_image_id)
    {
        return $this->deleteProductImage->execute($product_image_id);
    }
}
