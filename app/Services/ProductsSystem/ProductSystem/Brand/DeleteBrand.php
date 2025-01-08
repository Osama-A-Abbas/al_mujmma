<?php

namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteBrand
{
    /**
     * Execute the deletion of a brand.
     *
     * @param int $brand_id
     * @return \Illuminate\Http\JsonResponse|array
     */
    public function execute(int $brand_id)
    {
        try {
            // Log the start of the deletion process
            Log::info("Starting deletion of Brand with ID: {$brand_id}");

            // Find the Brand by ID or fail with a ModelNotFoundException
            $brand = Brand::findOrFail($brand_id);

            // Collect brand information before deleting
            $brandInfo = $brand;

            // Define the directory path for brand logo files
            $directoryPath = 'products-system/brands/' . $brand_id;

            // Delete the brand record from the database
            $brand->delete();

            // Check if the directory exists before attempting to delete files
            if (Storage::disk('public')->exists($directoryPath)) {
                Storage::disk('public')->deleteDirectory($directoryPath);
                Log::info("Deleted files in directory: {$directoryPath}");
            } else {
                Log::warning("Directory does not exist: {$directoryPath}");
            }

            // Log successful deletion
            Log::info("Brand deleted successfully. ID: {$brand_id}");

            // Return a success response
            return [
                'message' => 'Brand deleted successfully.',
                'deleted_brand_info' => $brandInfo,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ];
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Log the case where the Brand was not found
            Log::warning("Brand not found. ID: {$brand_id}");

            // Return a 404 response
            return response()->json([
                'message' => 'Brand not found.',
            ], 404);
        } catch (\Exception $e) {
            // Log any other exceptions that occur
            Log::error("Error deleting Brand with ID {$brand_id}: " . $e->getMessage());

            // Return a 500 response
            return response()->json([
                'message' => 'An error occurred while deleting the brand.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
// class DeleteBrand
// {
//     /**
//      * Execute the deletion of a brand.
//      *
//      * @param int $brand_id
//      * @return \Illuminate\Http\JsonResponse
//      */
//     public function execute(int $brand_id)
//     {
//         try {
//             // Log the start of the deletion process
//             Log::info("Starting deletion of Brand with ID: {$brand_id}");

//             // Find the Brand by ID or fail with a ModelNotFoundException
//             $brand = Brand::findOrFail($brand_id);

//             $brandInfo =  $brand;

//             // Delete the Brand
//             $brand->delete();

//             // Log successful deletion
//             Log::info("Brand deleted successfully. ID: {$brand_id}");

//             // Return a success JSON response
//             return response()->json([
//                 'message' => 'Brand deleted successfully.',
//                 'deleted_brand_info' => $brandInfo,
//                 'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
//             ], 200);
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             // Log the case where the Brand was not found
//             Log::warning("Brand not found. ID: {$brand_id}");

//             // Return a 404 JSON response
//             return response()->json([
//                 'message' => 'Brand not found.'
//             ], 404);
//         } catch (\Exception $e) {
//             // Log any other exceptions that occur
//             Log::error("Error deleting Brand with ID {$brand_id}: " . $e->getMessage());

//             // Return a 500 JSON response with error details
//             return response()->json([
//                 'message' => 'An error occurred while deleting the brand.',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }
// }
