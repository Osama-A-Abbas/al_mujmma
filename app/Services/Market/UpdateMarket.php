<?php
//App\Services\Market\UpdateMarket
namespace App\Services\Market;

use App\Http\Requests\Market\MarketUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Market;
use Illuminate\Support\Facades\Storage;

class UpdateMarket
{
    public function execute(MarketUpdateRequest $request)
    {
        try {
            Log::info('Starting market update process.');
            DB::beginTransaction();

            // Fetch the authenticated user's market
            $market = auth()->user()->market;

            // Check if the authenticated user owns the market
            if (!$market || $request->user()->id !== $market->user->id) {
                Log::warning('Unauthorized access attempt by user ID: ' . $request->user()->id);
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            Log::info('User authorized to update market. Market ID: ' . $market->id);

            // Get validated data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Separate `users` table fields and `markets` table fields
            $userFields = ['name', 'email', 'phone', 'password'];
            $marketFields = [
                'market_name',
                'market_branch',
                'commercial_register_number',
                'commercial_register_document',
                'market_logo',
                'number_of_collectors'
            ];

            $changesMade = false; // Flag to check if updates occurred

            // Update `users` table fields
            $userData = array_intersect_key($validatedData, array_flip($userFields));
            if (!empty($userData)) {
                if (isset($userData['password'])) {
                    $userData['password'] = bcrypt($userData['password']); // Hash the password
                }
                Log::info('Updating user fields: ' . json_encode($userData));
                $market->user->update($userData);
                $changesMade = true;
            }

            // Handle file uploads before updating market data
            $this->handleFileUploads($market, $request);

            // Update `markets` table fields
            $marketData = array_intersect_key($validatedData, array_flip($marketFields));
            if (!empty($marketData)) {
                Log::info('Updating market fields: ' . json_encode($marketData));
                $market->update($marketData);
                $changesMade = true;
            }

            // Commit transaction after all operations
            DB::commit();
            Log::info('Market update process completed successfully for Market ID: ' . $market->id);

            if ($changesMade) {
                return response()->json([
                    'message' => 'Profile updated successfully.',
                    'market' => $market
                ], 200);
            }

            return response()->json([
                'message' => 'Nothing to update.',
                'market' => $market
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Roll back on error
            Log::error('UpdateMarket Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'An error occurred while updating the profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    private function handleFileUploads(Market $market, MarketUpdateRequest $request): void
    {
        Log::info('Starting file upload handling for Market ID: ' . $market->id);

        // Define file key to directory mapping
        $fileMappings = [
            'commercial_register_document' => 'commercial_register_document',
            'market_logo' => 'market_logo',
        ];

        foreach ($fileMappings as $fileKey => $directory) {
            $this->handleFileUpload($market, $request, $fileKey, $directory);
        }

        Log::info('File upload handling completed for Market ID: ' . $market->id);
    }



    private function handleFileUpload(Market $market, MarketUpdateRequest $request, string $fileKey, string $directory): void
    {
        if ($request->hasFile($fileKey)) {
            // Define the directory path
            $dirPath = "Markets/{$directory}/{$market->id}";

            // Delete all existing files in the directory
            $this->deleteAllFilesInDirectory($dirPath);

            // Generate a new unique filename
            $newFile = $request->file($fileKey);
            $filename = Str::random(20) . '_' . time() . '.' . $newFile->getClientOriginalExtension();

            // Save the new file
            Storage::disk('public')->putFileAs($dirPath, $newFile, $filename);

            // Update the database with the new path
            $filePath = "{$dirPath}/{$filename}";
            $market->update([$fileKey => $filePath]);

            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " updated: {$filePath}");
        } else {
            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . ' not uploaded (optional).');
        }
    }

    /**
     * Delete all files in a directory.
     *
     * @param string $dirPath
     */
    private function deleteAllFilesInDirectory(string $dirPath): void
    {
        $files = Storage::disk('public')->files($dirPath);

        foreach ($files as $file) {
            Storage::disk('public')->delete($file);
            Log::info("Deleted old file: {$file}");
        }
    }


    private function storeFile($file, string $directory): string
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        Log::info("Storing file in directory: {$directory} with filename: {$filename}");
        return $file->storeAs($directory, $filename, 'public');
    }
}
