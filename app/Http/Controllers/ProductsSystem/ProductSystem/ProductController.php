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
    public function index()
    {
        //return $this->indexProducts->execute();
    }

    public function store(CreateProductRequest $request)
    {
        return $this->createProduct->execute($request);
    }

    public function show(Request $request)
    {     //show a market subcategory by the subcategory_id
       // return $this->showProduct->execute();
    }


    // public function filter(Request $request){
    //     return $this->showMarketSubcategory->filter($request);
    // }



    public function update(UpdateProductRequest $request, int $brand_id)
    {
        //return $this->updateProduct->execute($request, $brand_id);
    }

    public function destroy(int $brand_id)
    {
      //return $this->deleteProduct->execute($brand_id);
    }
}
