<?php
// App\Services\Market\UpdateMarket
namespace App\Services\Market;

use App\Http\Requests\Market\MarketUpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Market;
use Illuminate\Support\Facades\Storage;

class UpdateMarket
{
    // Main method to execute the market update process
    public function execute(MarketUpdateRequest $request)
    {
        try {
            // Log the start of the update process
            Log::info('Starting market update process.');

            // Begin a database transaction
            DB::beginTransaction();

            // Get the authenticated user's associated market record
            $market = auth()->user()->market;

            // Check if the authenticated user has permission to update the market
            if (!$market || $request->user()->id !== $market->user->id) {
                // Log unauthorized access and return a 403 Forbidden response
                Log::warning('Unauthorized access attempt by user ID: ' . $request->user()->id);
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Log successful authorization
            Log::info('User authorized to update market. Market ID: ' . $market->id);

            // Validate incoming data from the request
            $validatedData = $request->validated();
            Log::info('Validated data: ' . json_encode($validatedData));

            // Update user fields based on the validated data
            $this->updateUserFields($market, $validatedData);

            // Handle file uploads (if any) and merge the results with the validated data
            $marketData = $this->handleFileUploads($market, $request);
            $marketData = array_merge($marketData, $this->filterMarketFields($validatedData));

            // If there is any data to update, proceed with updating the market record
            if (!empty($marketData)) {
                Log::info('Updating market fields: ' . json_encode($marketData));
                $market->update($marketData);
            }

            // Commit the transaction if everything is successful
            DB::commit();

            // Log success and return a success response
            Log::info('Market update process completed successfully for Market ID: ' . $market->id);
            return response()->json([
                'message' => 'Profile updated successfully.',
                'market' => $market
            ], 200);
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollBack();
            Log::error('UpdateMarket Error: ' . $e->getMessage());

            // Log error and return a 500 internal server error response
            return response()->json([
                'message' => 'An error occurred while updating the profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method to update the user fields such as name, email, phone, and password
    private function updateUserFields(Market $market, array $validatedData): void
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
            $market->user->update($userData);
        }
    }

    // Method to handle file uploads, such as commercial register documents and market logos
    private function handleFileUploads(Market $market, MarketUpdateRequest $request): array
    {
        Log::info('Starting file upload handling for Market ID: ' . $market->id);

        // Define mappings for file input fields to storage directories
        $fileMappings = [
            'commercial_register_document' => 'commercial_register_document',
            'market_logo' => 'market_logo',
        ];

        $updatedFields = [];

        // Loop through file mappings to handle file uploads
        foreach ($fileMappings as $fileKey => $directory) {
            // Check if the request contains the file
            if ($request->hasFile($fileKey)) {
                // Define the directory path where files will be stored
                $dirPath = "Markets/{$market->id}/{$directory}";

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

        Log::info('File upload handling completed for Market ID: ' . $market->id);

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

    // Method to filter and return only market-specific fields
    private function filterMarketFields(array $validatedData): array
    {
        // Define market fields to be updated
        $marketFields = [
            'market_name',
            'market_branch',
            'commercial_register_number',
            'number_of_collectors',
            //these 2 were added recetly 👇👇
            'has_active_collectors',
            'is_ready_to_receive_orders',
        ];

        // Return only the validated fields that match the market fields
        return array_intersect_key($validatedData, array_flip($marketFields));
    }
}
