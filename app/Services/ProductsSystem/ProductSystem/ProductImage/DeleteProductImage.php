<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteProductImage
{
    public function execute(int $product_id)
    {
        try {
            $market = auth()->user()->market;

            // Check if the user has an associated market
            if (!$market) {
                return response()->json(['message' => 'No market associated with this user.'], 403);
            }

            // Find the product image
            $productImage = ProductImage::where('id', $product_id)
                ->whereHas('productItem', function ($query) use ($market) {
                    $query->where('market_id', $market->id);
                })
                ->firstOrFail();

            // Get the file path of the image
            $imagePath = $productImage->product_item_image;

            // Delete the file from storage if it exists
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
                Log::info("Deleted file: {$imagePath}");
            }

            // Delete the product image record from the database
            $productImage->delete();

            // Return a success message
            return response()->json([
                'message' => 'Product image deleted successfully.',
                'deleted_product_info' => $productImage,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product image not found.'], 404);
        } catch (\Exception $e) {
            Log::error('DeleteProductImage Error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
