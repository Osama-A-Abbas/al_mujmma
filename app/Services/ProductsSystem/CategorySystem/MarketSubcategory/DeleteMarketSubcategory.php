<?php
namespace App\Services\ProductsSystem\CategorySystem\MarketSubcategory;

use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteMarketSubcategory
{
    public function execute($subcategory_id)
    {
        try {
            // Get the authenticated user's market
            $market = Auth::user()->market;

            // Find the Market Subcategory or throw a 404 if not found
            $marketSubcategory = MarketSubcategory::where('id', $subcategory_id)
                ->whereHas('marketCategory', function ($query) use ($market) {
                    $query->where('market_id', $market->id);
                })
                ->firstOrFail();

            // Collect global category information before deleting
            $categoryInfo = $marketSubcategory->only(['id', 'name', 'description', 'image']);

            // Define the file path for the subcategory directory
            $directoryPath = 'Markets/' . $market->id . '/categories/market-subcategories/' . $subcategory_id;

            // Log the beginning of the deletion process
            Log::info("Deleting Market Subcategory ID: {$subcategory_id}, Name: {$categoryInfo['name']}");

            // Delete the subcategory record from the database
            $marketSubcategory->delete();

            // Check if the directory exists before attempting to delete
            if (Storage::disk('public')->exists($directoryPath)) {
                Storage::disk('public')->deleteDirectory($directoryPath);
                Log::info("Deleted files in directory: {$directoryPath}");
            } else {
                Log::warning("Directory does not exist: {$directoryPath}");
            }

            // Log successful deletion
            Log::info("Successfully deleted Market Subcategory ID: {$subcategory_id}");

            // Return a success response with relevant details
            return [
                'message' => 'Market subcategory deleted successfully.',
                'deleted_market_category_info' => $categoryInfo,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ];
        } catch (\Exception $e) {
            // Log the error message
            Log::error('Error deleting Market Subcategory: ' . $e->getMessage());

            // Return an error response
            return response()->json([
                'message' => 'An error occurred while deleting the market subcategory.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}



// Does NOT delete stored files
// public function execute($subcategory_id)
// {
//     $market = Auth()->user()->market;
//     // Find the Global Category or throw a 404 if not found

//     $marketSubcategory = MarketSubcategory::where('id', $subcategory_id)
//     ->whereHas('marketCategory', function ($query) use ($market) {
//         $query->where('market_id', $market->id);
//     })
//     ->firstOrFail();

//     // Collect global category information before deleting
//     $categoryInfo = $marketSubcategory->only(['id', 'name', 'description', 'image']);

//     // Delete the global category
//     $marketSubcategory->delete();

//     return [
//         'deleted_market_category_info' => $categoryInfo,
//         'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
//     ];
// }
