<?php

namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Http\Requests\ProductsSystem\MarketCategory\UpdateMarketCategoryRequest;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateMarketCategory
{
    public function execute($request, $category_id)
    {
        try {
            // Log the start of the update process
            Log::info('Starting Market category update process.');

            $market = auth()->user()->market;

            // Begin a database transaction
            DB::beginTransaction();

            // Find the Global Category or throw a 404 error if not found
            $marketCategories = MarketCategory::where('market_id', $market->id)->where('id', $category_id)->firstOrFail();

            // Log the category found
            Log::info('Market Category found. ID: ' . $category_id);

            // Validate incoming data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Handle file uploads (if any) and merge results with validated data
            $updateData = $this->handleFileUpload($marketCategories, $request);
            $updateData = array_merge($updateData, $this->filterCategoryFields($validatedData));

            // Update the Global Category if there is any data to update
            if (!empty($updateData)) {
                Log::info('Updating Market category fields: ' . json_encode($updateData));
                $marketCategories->update($updateData);
            }

            // Commit the transaction
            DB::commit();

            // Log success and return response
            Log::info('Market category update process completed successfully. ID: ' . $category_id);
            return response()->json([
                'message' => 'Market category updated successfully.',
                'market_category' => $marketCategories
            ], 200);

        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            Log::error('UpdateGlobalCategory Error: ' . $e->getMessage());

            // Return error response
            return response()->json([
                'message' => 'An error occurred while updating the global category.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method to handle file upload (for the image field)
    private function handleFileUpload(MarketCategory $marketCategories, UpdateMarketCategoryRequest $request): array
    {
        Log::info('Handling file upload for Market Category ID: ' . $marketCategories->id);

        $updatedFields = [];

        if ($request->hasFile('image')) {
            $marketId = $marketCategories->market->id;
            $id = $marketCategories->id;

            $dirPath = 'products-system/categories/market-categories/' . $marketId .'/'. $id;

            // Delete old files in the directory
            $this->deleteAllFilesInDirectory($dirPath);

            // Store the new image file
            $file = $request->file('image');
            $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($dirPath, $filename, 'public');

            $updatedFields['image'] = $filePath;
            Log::info("Image updated: {$filePath}");
        }

        return $updatedFields;
    }

    // Method to delete all files in the specified directory
    private function deleteAllFilesInDirectory(string $dirPath): void
    {
        $files = Storage::disk('public')->files($dirPath);

        foreach ($files as $file) {
            Storage::disk('public')->delete($file);
            Log::info("Deleted old file: {$file}");
        }
    }

    // Method to filter and return only global category-specific fields
    private function filterCategoryFields(array $validatedData): array
    {
        $categoryFields = ['name', 'description'];

        return array_intersect_key($validatedData, array_flip($categoryFields));
    }
}






//REFACTORED CODE BELOW seems better but didn't bother to test it couz what I did works for now
// class UpdateMarketCategory
// {
//     public function execute(UpdateMarketCategoryRequest $request, $category_id)
//     {
//         try {
//             Log::info('Starting Market Category update process.');

//             $market = auth()->user()->market;

//             DB::beginTransaction();

//             $marketCategory = $this->findMarketCategory($market->id, $category_id);

//             $validatedData = $request->validated();

//             $updateData = array_merge(
//                 $this->filterCategoryFields($validatedData),
//                 $this->handleFileUpload($marketCategory, $request)
//             );

//             if (!empty($updateData)) {
//                 $marketCategory->update($updateData);
//             }

//             DB::commit();

//             Log::info('Market category update successful. ID: ' . $category_id);

//             return response()->json([
//                 'message' => 'Market category updated successfully.',
//                 'market_category' => $marketCategory,
//             ], 200);

//         } catch (\Exception $e) {
//             DB::rollBack();
//             Log::error('UpdateMarketCategory Error: ' . $e->getMessage());

//             return response()->json([
//                 'message' => 'An error occurred while updating the market category.',
//                 'error' => $e->getMessage(),
//             ], 500);
//         }
//     }

//     private function findMarketCategory($marketId, $categoryId): MarketCategory
//     {
//         return MarketCategory::where('market_id', $marketId)
//             ->where('id', $categoryId)
//             ->firstOrFail();
//     }

//     private function handleFileUpload(MarketCategory $marketCategory, UpdateMarketCategoryRequest $request): array
//     {
//         if (!$request->hasFile('image')) {
//             return [];
//         }

//         $dirPath = 'products-system/categories/market-categories/' . $marketCategory->market->id . '/' . $marketCategory->id;

//         $this->deleteAllFilesInDirectory($dirPath);

//         $file = $request->file('image');
//         $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
//         $filePath = $file->storeAs($dirPath, $filename, 'public');

//         Log::info("Image uploaded: {$filePath}");

//         return ['image' => $filePath];
//     }

//     private function deleteAllFilesInDirectory(string $dirPath): void
//     {
//         $files = Storage::disk('public')->files($dirPath);
//         foreach ($files as $file) {
//             Storage::disk('public')->delete($file);
//             Log::info("Deleted file: {$file}");
//         }
//     }

//     private function filterCategoryFields(array $validatedData): array
//     {
//         return array_intersect_key($validatedData, array_flip(['name', 'description']));
//     }
// }
