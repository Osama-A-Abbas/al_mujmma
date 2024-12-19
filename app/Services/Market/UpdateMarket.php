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
            DB::beginTransaction();

            // Fetch the authenticated user's collector
            $market = auth()->user()->market;

            // Check if the authenticated user owns the collector
            if (!$market || $request->user()->id !== $market->user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Get validated data from the request
            $validatedData = $request->validated();

            // Separate `users` table fields and `collectors` table fields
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
                $market->user->update($userData);
                $changesMade = true;
            }

            // Handle file uploads before updating collector data
            $this->handleFileUploads($market, $request);

            // Update `collectors` table fields
            $marketData = array_intersect_key($validatedData, array_flip($marketFields));
            if (!empty($marketData)) {
                $market->update($marketData);
                $changesMade = true;
            }

            // Commit transaction after all operations
            DB::commit();

            if ($changesMade) {
                return response()->json([
                    'message' => 'Profile updated successfully.',
                    'market' => $market
                ], 200);
            }

            return response()->json([
                'message' => 'Nothing to update.',
                'collector' => $market
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Roll back on error
            Log::error('UpdateCollector Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'An error occurred while updating the profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    /**
     * Handle file uploads for the market.
     *
     * @param Market $market
     * @param MarketUpdateRequest $request
     */
    private function handleFileUploads(Market $market, MarketUpdateRequest $request): void
    {
        // Define file key to directory mapping
        $fileMappings = [
            'commercial_register_document' => 'commercial_register_document',
            'market_logo' => 'market_logo',
        ];

        foreach ($fileMappings as $fileKey => $directory) {
            $this->handleFileUpload($market, $request, $fileKey, $directory);
        }
    }


    /**
     * Handle a single file upload and update the market with the file path.
     *
     * @param Market $market
     * @param MarketUpdateRequest $request
     * @param string $fileKey
     * @param string $directory
     */
    private function handleFileUpload(Market $market, MarketUpdateRequest $request, string $fileKey, string $directory): void
    {
        if ($request->hasFile($fileKey)) {
            // Delete the old file if it exists
            if ($market->$fileKey && Storage::disk('public')->exists($market->$fileKey)) {
                Storage::disk('public')->delete($market->$fileKey);
                Log::info("Old " . str_replace('_', ' ', $fileKey) . " deleted: {$market->$fileKey}");
            }

            // Upload the new file
            $path = $this->storeFile(
                $request->file($fileKey),
                "Markets/{$directory}/{$market->id}"
            );

            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " uploaded to: {$path}");

            // Update the file path in the collector model
            $market->update([$fileKey => $path]);
        } else {
            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . ' not uploaded (optional).');
        }
    }

    /**
     * Store a file in the specified directory and return the storage path.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @return string
     */
    private function storeFile($file, string $directory): string
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename, 'public');
    }
}
