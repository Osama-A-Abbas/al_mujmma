<?php
namespace App\Services\Collector;

use App\Http\Requests\Collector\CollectorUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Collector;
use Illuminate\Support\Facades\Storage;

class UpdateCollector
{
    // Main method to execute the collector update process
    public function execute(CollectorUpdateRequest $request)
    {
        try {
            // Log the start of the update process
            Log::info('Starting collector update process.');

            // Begin a database transaction
            DB::beginTransaction();

            // Get the authenticated user's associated collector record
            $collector = auth()->user()->collector;

            // Check if the authenticated user has permission to update the collector
            if (!$collector || $request->user()->id !== $collector->user->id) {
                // Log unauthorized access and return a 403 Forbidden response
                Log::warning('Unauthorized access attempt by user ID: ' . $request->user()->id);
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Log successful authorization
            Log::info('User authorized to update collector. Collector ID: ' . $collector->id);

            // Validate incoming data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Update user fields based on the validated data
            $this->updateUserFields($collector, $validatedData);

            // Handle file uploads (if any) and merge the results with the validated data
            $collectorData = $this->handleFileUploads($collector, $request);
            $collectorData = array_merge($collectorData, $this->filterCollectorFields($validatedData));

            // If there is any data to update, proceed with updating the collector record
            if (!empty($collectorData)) {
                Log::info('Updating collector fields: ' . json_encode($collectorData));
                $collector->update($collectorData);
            }

            // Commit the transaction if everything is successful
            DB::commit();

            // Log success and return a success response
            Log::info('Collector update process completed successfully for Collector ID: ' . $collector->id);
            return response()->json([
                'message' => 'Profile updated successfully.',
                'collector' => $collector
            ], 200);
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollBack();
            Log::error('UpdateCollector Error: ' . $e->getMessage());

            // Log error and return a 500 internal server error response
            return response()->json([
                'message' => 'An error occurred while updating the profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method to update the user fields such as name, email, phone, and password
    private function updateUserFields(Collector $collector, array $validatedData): void
    {
        // Specify the user fields to be updated
        $userFields = ['name', 'email', 'phone', 'password'];
        // Extract relevant user data from validated input
        $userData = array_intersect_key($validatedData, array_flip($userFields));

        // If there is data to update, update the user fields
        if (!empty($userData)) {
            // If password is included, hash it before saving
            if (isset($userData['password'])) {
                $userData['password'] = bcrypt($userData['password']);
            }
            Log::info('Updating user fields: ' . json_encode($userData));
            $collector->user->update($userData);
        }
    }

    // Method to handle file uploads, such as identification cards and work proof documents
    private function handleFileUploads(Collector $collector, CollectorUpdateRequest $request): array
    {
        Log::info('Starting file upload handling for Collector ID: ' . $collector->id);

        // Define mappings for file input fields to storage directories
        $fileMappings = [
            'identification_card_document' => 'identification_cards',
            'work_prove_document' => 'work_proves',
        ];

        $updatedFields = [];

        // Loop through file mappings to handle file uploads
        foreach ($fileMappings as $fileKey => $directory) {
            // Check if the request contains the file
            if ($request->hasFile($fileKey)) {
                // Define the directory path where files will be stored
                $dirPath = "Collectors/{$directory}/{$collector->id}";

                // Delete any existing files in the target directory
                $this->deleteAllFilesInDirectory($dirPath);

                // Store the uploaded file with a unique filename
                $file = $request->file($fileKey);
                $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs($dirPath, $filename, 'public');

                // Add the file path to the updated fields array
                $updatedFields[$fileKey] = $filePath;
                Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " updated: {$filePath}");
            } else {
                Log::info(ucwords(str_replace('_', ' ', $fileKey)) . ' not uploaded (optional).');
            }
        }

        Log::info('File upload handling completed for Collector ID: ' . $collector->id);

        // Return the updated file paths
        return $updatedFields;
    }

    // Method to delete all files in the specified directory
    private function deleteAllFilesInDirectory(string $dirPath): void
    {
        // Retrieve all files in the specified directory
        $files = Storage::disk('public')->files($dirPath);

        // Loop through the files and delete them
        foreach ($files as $file) {
            Storage::disk('public')->delete($file);
            Log::info("Deleted old file: {$file}");
        }
    }

    // Method to filter and return only collector-specific fields
    private function filterCollectorFields(array $validatedData): array
    {
        // Define collector fields to be updated
        $collectorFields = [
            'date_of_birth',
            'identification_number',
            'market_id'
        ];

        // Return only the validated fields that match the collector fields
        return array_intersect_key($validatedData, array_flip($collectorFields));
    }
}
