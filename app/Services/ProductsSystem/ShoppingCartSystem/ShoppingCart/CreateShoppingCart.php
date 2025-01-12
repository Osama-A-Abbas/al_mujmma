<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ProductSystem\Product;
use Illuminate\Support\Facades\DB;

class CreateShoppingCart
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
