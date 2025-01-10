<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductItem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class DeleteProductItem
{
    /**
     * Execute the deletion of a product item.
     *
     * @param int $product_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(int $product_id)
    {
        try {
            $market_id = auth()->user()->market->id;

            // Find the product item belonging to the market
            // Market can only delete its items
            $productItem = ProductItem::where('market_id', $market_id)
                ->where('id', $product_id)
                ->firstOrFail();

            // Collect product item information before deleting
            $productItemInfo = $productItem->only(['id', 'original_price', 'sale_price', 'stock_quantity', 'barcode_image', 'market_id', 'product_id']);

            // Define the directory path for product images
            $directoryPath = 'Markets/' . $market_id . '/products/' . $product_id . '/barcode-image/';

            // Delete the product item from the database
            $productItem->delete();

            // Check if the directory exists before attempting to delete files
            if (Storage::disk('public')->exists($directoryPath)) {
                Storage::disk('public')->deleteDirectory($directoryPath);
                Log::info("Deleted files in directory: {$directoryPath}");
            } else {
                Log::warning("Directory does not exist: {$directoryPath}");
            }

            // Return a success response
            return response()->json([
                'message' => 'Product Item deleted successfully.',
                'deleted_product_item_info' => $productItemInfo,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle case where product item is not found or doesn't belong to the user
            Log::warning("Product item not found or unauthorized access. Product ID: {$product_id}, Market ID: {$market_id}");

            return response()->json([
                'message' => 'Product item not found or does not belong to you!',
            ], 404);
        } catch (\Exception $e) {
            // Handle any other exceptions
            Log::error("Error deleting Product Item with ID {$product_id}: " . $e->getMessage());

            return response()->json([
                'message' => 'An error occurred while deleting the product item.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}








// class DeleteProductItem
// {
//     public function execute(int $product_id)
//     {
//         try {
//             $market_id = auth()->user()->market->id;

//             // Find the product item belonging to the market
//             // Market can Only delete its items
//             $productItem = ProductItem::where('market_id', $market_id)
//                 ->where('id', $product_id) // Add a condition for the product ID
//                 ->firstOrFail();

//             $productItemInfo = $productItem;

//             // Delete the product item
//             $productItem->delete();

//             // Return a success message
//             return response()->json([
//                 'message' => 'Product Item deleted successfully.',
//                 'deleted_product_info' => $productItemInfo,
//                 'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
//             ], 200);
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json(['message' => 'Product item not found or DOES NOT BELONG to you!'], 404);
//         } catch (\Exception $e) {
//             return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
//         }
//     }
// }
