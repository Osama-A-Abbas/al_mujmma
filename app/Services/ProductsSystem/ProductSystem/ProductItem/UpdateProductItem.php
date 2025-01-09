<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductItem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateProductItem
{
    public function execute($request, int $id)
    {
        try {
            Log::info('Starting Product Item update process.');

            $market = auth()->user()->market;
            DB::beginTransaction();

            //!!!updated this part if anything come back here
            $productItem = ProductItem::where('market_id', $market->id)->where('id', $id)->firstOrFail();
            Log::info('Product Item found. ID: ' . $id);

            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Handle file upload and merge results with other validated data
            $updateData = $this->handleFileUpload($productItem, $request);
            $updateData = array_merge($updateData, $this->filterProductItemFields($validatedData));

            if (!empty($updateData)) {
                Log::info('Updating Product Item fields: ' . json_encode($updateData));
                $productItem->update($updateData);
            }

            DB::commit();

            Log::info('Product Item update process completed successfully. ID: ' . $id);
            return response()->json([
                'message' => 'Product Item updated successfully.',
                'product_item' => $productItem,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update Product Item Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'An error occurred while updating the Product Item.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function handleFileUpload(ProductItem $productItem, $request): array
    {
        Log::info('Handling file upload for Product Item ID: ' . $productItem->id);

        $updatedFields = [];

        if ($request->hasFile('barcode_image')) {
            $dirPath = "Markets/{$productItem->market_id}/products/{$productItem->id}/barcode-image/";

            $this->deleteAllFilesInDirectory($dirPath);

            $file = $request->file('barcode_image');
            $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($dirPath, $filename, 'public');

            $updatedFields['barcode_image'] = $filePath;
            Log::info("Image updated: {$filePath}");
        }

        return $updatedFields;
    }

    private function deleteAllFilesInDirectory(string $dirPath): void
    {
        $files = Storage::disk('public')->files($dirPath);

        foreach ($files as $file) {
            Storage::disk('public')->delete($file);
            Log::info("Deleted old file: {$file}");
        }
    }

    private function filterProductItemFields(array $validatedData): array
    {
        $productItemFields = ['original_price', 'sale_price', 'stock_quantity', 'product_id', 'market_id'];

        return array_intersect_key($validatedData, array_flip($productItemFields));
    }
}


// class UpdateProductItem
// {
//     public function execute($request, int $id)
//     {
//         try {
//             Log::info('Starting Product Item update process.');

//             DB::beginTransaction();

//             $productItem = ProductItem::findOrFail($id);
//             Log::info('Product Item found. ID: ' . $id);

//             $validatedData = $request->validated();
//             Log::info('Validated data: ' . json_encode($validatedData));

//             // Handle file upload and merge results with other validated data
//             $updateData = $this->handleFileUpload($productItem, $request);
//             $updateData = array_merge($updateData, $this->filterProductItemFields($validatedData));

//             if (!empty($updateData)) {
//                 Log::info('Updating Product Item fields: ' . json_encode($updateData));
//                 $productItem->update($updateData);
//             }

//             DB::commit();

//             Log::info('Product Item update process completed successfully. ID: ' . $id);
//             return response()->json([
//                 'message' => 'Product Item updated successfully.',
//                 'product_item' => $productItem,
//             ], 200);

//         } catch (\Exception $e) {
//             DB::rollBack();
//             Log::error('Update Product Item Error: ' . $e->getMessage());

//             return response()->json([
//                 'message' => 'An error occurred while updating the Product Item.',
//                 'error' => $e->getMessage(),
//             ], 500);
//         }
//     }

//     private function handleFileUpload(ProductItem $productItem, $request): array
//     {
//         Log::info('Handling file upload for Product Item ID: ' . $productItem->id);

//         $updatedFields = [];

//         if ($request->hasFile('barcode_image')) {
//             $dirPath = "Markets/{$productItem->market_id}/products/{$productItem->id}/barcode-image/";

//             $this->deleteAllFilesInDirectory($dirPath);

//             $file = $request->file('barcode_image');
//             $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
//             $filePath = $file->storeAs($dirPath, $filename, 'public');

//             $updatedFields['barcode_image'] = $filePath;
//             Log::info("Image updated: {$filePath}");
//         }

//         return $updatedFields;
//     }

//     private function deleteAllFilesInDirectory(string $dirPath): void
//     {
//         $files = Storage::disk('public')->files($dirPath);

//         foreach ($files as $file) {
//             Storage::disk('public')->delete($file);
//             Log::info("Deleted old file: {$file}");
//         }
//     }

//     private function filterProductItemFields(array $validatedData): array
//     {
//         $productItemFields = ['original_price', 'sale_price', 'stock_quantity', 'product_id', 'market_id'];

//         return array_intersect_key($validatedData, array_flip($productItemFields));
//     }
// }
