<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Support\Facades\DB;

class CreateShoppingCartItem
{
    public function execute($request)
    {
        try {
            DB::beginTransaction();

            $shoppingCartItem = new ShoppingCartItem($request->all());
            try {

                // // the update here for the price stuff
                // $shoppingCartItem->cart_item_price = $shoppingCartItem->productItem->sale_price; // original_price
                // $shoppingCartItem->shoppingCart->cart_total += $shoppingCartItem->productItem->sale_price;
                // //

                $shoppingCartItem->save(); // This will trigger the observer
            } catch (\Exception $e) {
                if ($e->getMessage() === 'incremented') {
                    DB::commit();
                    return 'Quantity incremented';
                }

                throw $e; // Rethrow for other errors
            }

            DB::commit();
            return $shoppingCartItem;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
