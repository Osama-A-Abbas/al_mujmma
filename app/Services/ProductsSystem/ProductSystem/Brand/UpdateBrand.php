<?php

namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Http\Requests\ProductsSystem\ProductSystem\Brand\UpdateBrandRequest;
use App\Models\ProductsSystem\ProductSystem\Brand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateBrand
{
    public function execute(UpdateBrandRequest $request, int $id)
    {
        try {
            // Log the start of the update process
            Log::info('Starting brand update process.');

            // Begin a database transaction
            DB::beginTransaction();

            // Find the Brand or throw a 404 error if not found
            $brand = Brand::findOrFail($id);

            // Log the brand found
            Log::info('Brand found. ID: ' . $id);

            // Validate incoming data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Handle file uploads (if any) and merge results with validated data
            $updateData = $this->handleFileUpload($brand, $request);
            $updateData = array_merge($updateData, $this->filterBrandFields($validatedData));

            // Update the Brand if there is any data to update
            if (!empty($updateData)) {
                Log::info('Updating brand fields: ' . json_encode($updateData));
                $brand->update($updateData);
            }

            // Commit the transaction
            DB::commit();

            // Log success and return response
            Log::info('Brand update process completed successfully. ID: ' . $id);
            return response()->json([
                'message' => 'Brand updated successfully.',
                'brand' => $brand
            ], 200);

        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            Log::error('UpdateBrand Error: ' . $e->getMessage());

            // Return error response
            return response()->json([
                'message' => 'An error occurred while updating the brand.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method to handle file upload (for the brand_logo field)
    private function handleFileUpload(Brand $brand, UpdateBrandRequest $request): array
    {
        Log::info('Handling file upload for Brand ID: ' . $brand->id);

        $updatedFields = [];

        if ($request->hasFile('brand_logo')) {
            $dirPath = "products-system/brands/{$brand->id}";

            // Delete old files in the directory
            $this->deleteAllFilesInDirectory($dirPath);

            // Store the new brand logo
            $file = $request->file('brand_logo');
            $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($dirPath, $filename, 'public');

            $updatedFields['brand_logo'] = $filePath;
            Log::info("Brand logo updated: {$filePath}");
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

    // Method to filter and return only brand-specific fields
    private function filterBrandFields(array $validatedData): array
    {
        $brandFields = ['brand_name', 'brand_description'];

        return array_intersect_key($validatedData, array_flip($brandFields));
    }
}
