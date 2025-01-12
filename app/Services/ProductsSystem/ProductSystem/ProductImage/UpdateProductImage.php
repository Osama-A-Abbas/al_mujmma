<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\ProductImage;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UpdateProductImage
{
    public function execute($request, int $product_image_id)
    {
        try {
            // Log the start of the update process
            Log::info('Starting Product Image update process for Product Image ID: ' . $product_image_id);

            // Find the product image or throw a 404 error if not found
            $productImage = ProductImage::findOrFail($product_image_id);

            // Validate ownership of the product item
            $productItem = ProductItem::where('id', $productImage->product_item_id)
                                      ->where('market_id', auth()->user()->market->id)
                                      ->first();

            if (!$productItem) {
                Log::warning('Unauthorized access attempt to update Product Image ID: ' . $product_image_id);
                return response()->json(['message' => 'Unauthorized access to this product item.'], 403);
            }

            // Validate incoming data
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Handle file upload for the product image
            $updateData = $this->handleFileUpload($productImage, $request);

            // Update product image fields if there is any data to update
            if (!empty($updateData)) {
                Log::info('Updating Product Image fields: ' . json_encode($updateData));
                $productImage->update($updateData);
            }

            // Log success and return response
            Log::info('Product Image update process completed successfully. Product Image ID: ' . $product_image_id);
            return response()->json([
                'message' => 'Product image updated successfully.',
                'product_image' => $productImage
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Product Image not found. ID: ' . $product_image_id);
            return response()->json(['message' => 'Product Image not found.'], 404);
        } catch (\Exception $e) {
            Log::error('UpdateProductImage Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while updating the product image.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method to handle file upload and delete the old image
    private function handleFileUpload(ProductImage $productImage, $request): array
    {
        Log::info('Handling file upload for Product Image ID: ' . $productImage->id);

        $updatedFields = [];

        if ($request->hasFile('product_item_image')) {
            $dirPath = "Markets/{$productImage->productItem->market_id}/products/{$productImage->product_item_id}/images";

            // Delete the existing product image if it exists
            if (!empty($productImage->product_item_image)) {
                Storage::disk('public')->delete($productImage->product_item_image);
                Log::info("Deleted old image: {$productImage->product_item_image}");
            }

            // Store the new product image
            $file = $request->file('product_item_image');
            $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($dirPath, $filename, 'public');

            $updatedFields['product_item_image'] = $filePath;
            Log::info("Image updated: {$filePath}");
        }

        return $updatedFields;
    }
}
