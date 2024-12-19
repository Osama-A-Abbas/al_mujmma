<?php
//App\Services\Collector\UpdateCollector
namespace App\Services\Collector;

use App\Http\Requests\Collector\CollectorUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Collector;
use Illuminate\Support\Facades\Storage;

class UpdateCollector
{
        /**
         * Update the authenticated user's collector.
         *
         * @param CollectorUpdateRequest $request The request containing the collector update data.
         *
         * @return \Illuminate\Http\JsonResponse
         */
    public function execute(CollectorUpdateRequest $request)
    {
        try {
            DB::beginTransaction();

            // Fetch the authenticated user's collector
            $collector = auth()->user()->collector;

            // Check if the authenticated user owns the collector
            if (!$collector || $request->user()->id !== $collector->user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Get validated data from the request
            $validatedData = $request->validated();

            // Separate `users` table fields and `collectors` table fields
            $userFields = ['name', 'email', 'phone', 'password'];
            $collectorFields = [
                'date_of_birth',
                'identification_number',
                'identification_card_document',
                'work_prove_document',
                'market_id'
            ];

            $changesMade = false; // Flag to check if updates occurred

            // Update `users` table fields
            $userData = array_intersect_key($validatedData, array_flip($userFields));
            if (!empty($userData)) {
                if (isset($userData['password'])) {
                    $userData['password'] = bcrypt($userData['password']); // Hash the password
                }
                $collector->user->update($userData);
                $changesMade = true;
            }

            // Handle file uploads before updating collector data
            $this->handleFileUploads($collector, $request);

            // Update `collectors` table fields
            $collectorData = array_intersect_key($validatedData, array_flip($collectorFields));
            if (!empty($collectorData)) {
                $collector->update($collectorData);
                $changesMade = true;
            }

            // Commit transaction after all operations
            DB::commit();

            if ($changesMade) {
                return response()->json([
                    'message' => 'Profile updated successfully.',
                    'collector' => $collector
                ], 200);
            }

            return response()->json([
                'message' => 'Nothing to update.',
                'collector' => $collector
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
     * Handle file uploads for the collector.
     *
     * @param Collector $collector
     * @param CollectorUpdateRequest $request
     */
    private function handleFileUploads(Collector $collector, CollectorUpdateRequest $request): void
    {
        // Define file key to directory mapping
        $fileMappings = [
            'identification_card_document' => 'identification_cards',
            'work_prove_document' => 'work_proves',
        ];

        foreach ($fileMappings as $fileKey => $directory) {
            $this->handleFileUpload($collector, $request, $fileKey, $directory);
        }
    }

    /**
     * Handle a single file upload and update the collector.
     *
     * @param Collector $collector
     * @param CollectorUpdateRequest $request
     * @param string $fileKey
     * @param string $directory
     */
    private function handleFileUpload(Collector $collector, CollectorUpdateRequest $request, string $fileKey, string $directory): void
    {
        if ($request->hasFile($fileKey)) {
            // Delete the old file if it exists
            if ($collector->$fileKey && Storage::disk('public')->exists($collector->$fileKey)) {
                Storage::disk('public')->delete($collector->$fileKey);
                Log::info("Old " . str_replace('_', ' ', $fileKey) . " deleted: {$collector->$fileKey}");
            }

            // Upload the new file
            $path = $this->storeFile(
                $request->file($fileKey),
                "Collectors/{$directory}/{$collector->id}"
            );

            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " uploaded to: {$path}");

            // Update the file path in the collector model
            $collector->update([$fileKey => $path]);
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
