<?php

namespace App\Services\ProductsSystem\CategorySystem\GlobalCategory;

use App\Http\Requests\ProductsSystem\GlobalCategory\UpdateGlobalCategoryRequest;
use App\Models\ProductsSystem\CategorySystem\GlobalCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateGlobalCategory
{
    public function execute(UpdateGlobalCategoryRequest $request, int $id)
    {
        try {
            // Log the start of the update process
            Log::info('Starting global category update process.');

            // Begin a database transaction
            DB::beginTransaction();

            // Find the Global Category or throw a 404 error if not found
            $globalCategory = GlobalCategory::findOrFail($id);

            // Log the category found
            Log::info('Global Category found. ID: ' . $id);

            // Validate incoming data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Handle file uploads (if any) and merge results with validated data
            $updateData = $this->handleFileUpload($globalCategory, $request);
            $updateData = array_merge($updateData, $this->filterCategoryFields($validatedData));

            // Update the Global Category if there is any data to update
            if (!empty($updateData)) {
                Log::info('Updating global category fields: ' . json_encode($updateData));
                $globalCategory->update($updateData);
            }

            // Commit the transaction
            DB::commit();

            // Log success and return response
            Log::info('Global category update process completed successfully. ID: ' . $id);
            return response()->json([
                'message' => 'Global category updated successfully.',
                'global_category' => $globalCategory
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
    private function handleFileUpload(GlobalCategory $globalCategory, UpdateGlobalCategoryRequest $request): array
    {
        Log::info('Handling file upload for Global Category ID: ' . $globalCategory->id);

        $updatedFields = [];

        if ($request->hasFile('image')) {
            $dirPath = "products-system/global-categories/{$globalCategory->id}";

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
