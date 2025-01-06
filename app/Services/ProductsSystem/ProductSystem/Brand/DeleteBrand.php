<?php

namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use Illuminate\Support\Facades\Log;

class DeleteBrand
{
    /**
     * Execute the deletion of a brand.
     *
     * @param int $brand_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(int $brand_id)
    {
        try {
            // Log the start of the deletion process
            Log::info("Starting deletion of Brand with ID: {$brand_id}");

            // Find the Brand by ID or fail with a ModelNotFoundException
            $brand = Brand::findOrFail($brand_id);

            // Delete the Brand
            $brand->delete();

            // Log successful deletion
            Log::info("Brand deleted successfully. ID: {$brand_id}");

            // Return a success JSON response
            return response()->json([
                'message' => 'Brand deleted successfully.',
                'deleted_brand_info' => $brand
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Log the case where the Brand was not found
            Log::warning("Brand not found. ID: {$brand_id}");

            // Return a 404 JSON response
            return response()->json([
                'message' => 'Brand not found.'
            ], 404);

        } catch (\Exception $e) {
            // Log any other exceptions that occur
            Log::error("Error deleting Brand with ID {$brand_id}: " . $e->getMessage());

            // Return a 500 JSON response with error details
            return response()->json([
                'message' => 'An error occurred while deleting the brand.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
