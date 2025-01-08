<?php
//use App\Services\ProductsSystem\ProductSystem\Product\CreateProduct;
namespace App\Services\ProductsSystem\ProductSystem\ProductVariation;
use App\Models\ProductsSystem\ProductSystem\Product;
use Illuminate\Support\Facades\DB;

class CreateProductVariation
{
    public function execute($request)
    {
        try{
            DB::beginTransaction();

            $product = Product::create($request->all());

            DB::commit();
            return $product;
        }catch(\Exception $e){
            throw new \Exception($e->getMessage());
        }
    }
}
