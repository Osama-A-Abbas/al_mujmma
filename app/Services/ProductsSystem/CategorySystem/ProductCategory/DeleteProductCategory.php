<?php
namespace App\Services\ProductsSystem\CategorySystem\ProductCategory;

use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class DeleteProductCategory
{
    public function execute(int $product_category_id)
    {
        try {
            // Find the product category or throw a 404 if not found
            $productCategory = ProductCategory::findOrFail($product_category_id);

            // Collect product category information before deleting
            $categoryInfo = $productCategory;

            // Define the file path for the category directory
            $directoryPath = 'products-system/product-categories/' . $product_category_id;

            // Log the beginning of the deletion process
            Log::info("Deleting Product Category ID: {$product_category_id}, Name: {$categoryInfo['category_name']}");

            // Delete the category record from the database
            $productCategory->delete();

            // Check if the directory exists before attempting to delete
            if (Storage::disk('public')->exists($directoryPath)) {
                Storage::disk('public')->deleteDirectory($directoryPath);
                Log::info("Deleted files in directory: {$directoryPath}");
            } else {
                Log::warning("Directory does not exist: {$directoryPath}");
            }

            // Log successful deletion
            Log::info("Successfully deleted Product Category ID: {$product_category_id}");

            // Return a success response with relevant details
            return [
                'message' => 'Product Category deleted successfully.',
                'deleted_category_info' => $categoryInfo,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ];
        } catch (\Exception $e) {
            // Log the error message
            Log::error('Error deleting Product Category: ' . $e->getMessage());

            // Return an error response
            return response()->json([
                'message' => 'An error occurred while deleting the product category.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}

















// class DeleteProductCategory
// {
//     public function execute(int $product_category_id)
//     {
//         try {
//         // Find the Global Category or throw a 404 if not found
//         $productCategory = ProductCategory::findOrFail($product_category_id);

//         // Collect global category information before deleting
//         $categoryInfo = $productCategory;
//         // Delete the global category
//         $productCategory->delete();

//         return [
//             'message' => 'Product Category deleted successfully.',
//             'deleted_category_info' => $categoryInfo,
//             'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
//         ];
//         } catch (\Exception $e) {
//             throw new \Exception($e->getMessage());
//         }
//     }
// }
