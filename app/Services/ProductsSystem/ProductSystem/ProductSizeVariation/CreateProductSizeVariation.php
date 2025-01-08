<?php
//use App\Services\ProductsSystem\ProductSystem\Product\CreateProduct;
namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;
use App\Models\ProductsSystem\ProductSystem\ProductSizeVariation;
use Illuminate\Support\Facades\DB;

class CreateProductSizeVariation
{
    public function execute($request)
    {
        try{
            DB::beginTransaction();

            $product = ProductSizeVariation::create($request->all());

            DB::commit();
            return $product;
        }catch(\Exception $e){
            throw new \Exception($e->getMessage());
        }
    }
}
