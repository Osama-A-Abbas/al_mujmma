<?php
namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;
use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class DeleteDelivery
{
    public function execute(int $deliveryId)
    {
        try {
            // Find the product category or throw a 404 if not found
            $delivery = Delivery::findOrFail($deliveryId);

            $delivery->delete();

            // Return a success response with relevant details
            return [
                'message' => 'Delivery deleted successfully.',
                'deleted_category_info' => $delivery,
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
