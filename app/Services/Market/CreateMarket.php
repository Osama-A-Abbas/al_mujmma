<?php
namespace App\Services\Market;

use App\Models\Market;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Requests\Auth\RegisterUserRequest;
use Exception;

class CreateMarket
{
    /**
     * Register a new market.
     *
     * The method attempts to create a new market, save it to the database, and handle file uploads if present.
     * If the creation and file uploads are successful, the method returns a JSON response with a success message.
     *
     * Otherwise, the method logs the exception for debugging, rolls back the database transaction,
     * and returns a JSON response with a failure message and a 500 status code.
     *
     * @param User $user The user who is registering a market.
     * @param RegisterUserRequest $request The request containing the market registration data.
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(User $user, RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Step 1: Create and save market
            Log::info('Starting market creation process');

            $market = $this->createMarket($user, $request);

            Log::info('Market created: ', ['market' => $market]);

            // Step 2: Handle file uploads if files are present
            if ($request->hasFile('market_logo') && $request->hasFile('commercial_register_document')) {
                Log::info('Handling market file uploads');
                $this->handleMarketFileUploads($market, $request);
            } else {
                Log::info('Market file uploads not processed, missing files');
            }

            // Save market with or without files
            $market->save();

            DB::commit();

            return response()->json(['message' => 'Market registered successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            // Log the exception for debugging
            Log::error('Error registering market: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => 'Failed to process the market data.'], 500);
        }
    }


    /**
     * Create a new market record.
     */
    private function createMarket(User $user, RegisterUserRequest $request): Market
    {
        $market = new Market([
            'user_id' => $user->id,
            'market_name' => $request->market_name,
            'market_branch' => $request->market_branch,
            'commercial_register_number' => $request->commercial_register_number,
            'number_of_collectors' => $request->number_of_collectors,
        ]);

        // Save the market initially
        $market->save();

        return $market;
    }


    /**
     * Handle the upload of market files and update the market with file paths.
     */
    private function handleMarketFileUploads(Market $market, RegisterUserRequest $request): void
    {
        // Initialize paths for files
        $commercialRegisterDocumentPath = null;
        $marketLogoPath = null;

        // Handle file upload for commercial register document
        if ($request->hasFile('commercial_register_document')) {
            $commercialRegisterDocumentPath = $this->storeFile(
                $request->file('commercial_register_document'),
                "Markets/commercial_register_document/{$market->id}"
            );
        }

        // Handle file upload for market logo
        if ($request->hasFile('market_logo')) {
            $marketLogoPath = $this->storeFile(
                $request->file('market_logo'),
                "Markets/market_logo/{$market->id}"
            );
        }

        // Log the paths for debugging
        Log::info('commercial_register_document uploaded to: ' . $commercialRegisterDocumentPath);
        Log::info('market_logo uploaded to: ' . $marketLogoPath);

        // Update the market with the file paths if files were uploaded
        $market->update([
            'commercial_register_document' => $commercialRegisterDocumentPath,
            'market_logo' => $marketLogoPath,
        ]);
    }


    /**
     * Store a file in the specified directory and return the storage path.
     */
    private function storeFile($file, string $directory): string
    {
        // Generate a unique filename for the file
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Store the file in the specified directory
        return $file->storeAs($directory, $filename, 'public');
    }
}
