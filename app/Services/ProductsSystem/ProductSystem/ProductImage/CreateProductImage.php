<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\ProductImage;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class CreateProductImage
 *
 * Service class responsible for creating a new ProductImage record and handling its associated file upload.
 */
class CreateProductImage
{
    /**
     * Executes the creation of a ProductImage.
     *
     * Validates ownership of the ProductItem, creates a new ProductImage record, and uploads the associated image file.
     *
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing the product_item_id and the image file.
     * @return \Illuminate\Http\JsonResponse|\App\Models\ProductsSystem\ProductSystem\ProductImage JSON response or the created ProductImage object.
     */
    public function execute($request)
    {
        try {
            // Validate ownership of the product item by the authenticated user's market
            $productItem = ProductItem::where('id', $request->product_item_id)
                                      ->where('market_id', auth()->user()->market->id)
                                      ->first();

            if (!$productItem) {
                return response()->json(['message' => 'Unauthorized access to this product item.'], 403);
            }

            DB::beginTransaction();

            // Create a new ProductImage record
            $productImage = new ProductImage();
            $productImage->product_item_id = $productItem->id;
            $productImage->save();

            // Handle image file upload if present
            if ($request->hasFile('product_item_image')) {
                $productImage->product_item_image = $this->handleImageUpload(
                    $request->file('product_item_image'),
                    $productItem->market_id,
                    $productItem->id
                );
                $productImage->save();
            }

            DB::commit();

            return $productImage;
        } catch (\Exception $e) {
            // Rollback transaction in case of an error
            DB::rollBack();
            Log::error('Error creating product image: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred.'], 500);
        }
    }

    /**
     * Handles the upload of the product item image.
     *
     * Stores the image file in a structured directory based on the market and product item IDs.
     *
     * @param \Illuminate\Http\UploadedFile $image The uploaded image file.
     * @param int $marketId The ID of the market to which the product item belongs.
     * @param int $productItemId The ID of the product item for which the image is being uploaded.
     * @return string The stored file path.
     */
    private function handleImageUpload($image, $marketId, $productItemId)
    {
        // Define the storage path for the image
        $path = "Markets/{$marketId}/products/{$productItemId}/images/";

        // Generate a unique file name for the image
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        // Store the file in the public storage disk and return the file path
        return $image->storeAs($path, $fileName, 'public');
    }
}
