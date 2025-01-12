<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ProductSystem\Product;
use Illuminate\Support\Facades\Auth;

class DeleteShoppingCartItem
{
    public function execute(int $product_id)
    {
        try {
            // Find the product
            $product = Product::findOrFail($product_id);

            $productInfo =  $product;

            // Delete the product
            $product->delete();

            // Return a success message
            return response()->json([
                'message' => 'Product deleted successfully.',
                'deleted_product_info' => $productInfo,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
