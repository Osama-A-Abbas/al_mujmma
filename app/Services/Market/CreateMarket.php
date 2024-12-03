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
     * @param User $user The user registering the market.
     * @param RegisterUserRequest $request The request containing the market registration data.
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(User $user, RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Step 1: Create and save the market
            Log::info('Starting market creation process.');
            $market = $this->createMarket($user, $request);
            Log::info('Market created: ', ['market' => $market]);

            // Step 2: Handle file uploads
            $this->handleFileUploads($market, $request);

            DB::commit();

            return response()->json(['message' => 'Market registered successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error registering market: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => 'Failed to process the market data.'], 500);
        }
    }

    /**
     * Create a new market record.
     *
     * @param User $user
     * @param RegisterUserRequest $request
     * @return Market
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

        $market->save();

        return $market;
    }

    /**
     * Handle file uploads for the market.
     *
     * @param Market $market
     * @param RegisterUserRequest $request
     */
    private function handleFileUploads(Market $market, RegisterUserRequest $request): void
    {
        // File key to directory mapping
        $fileMappings = [
            'commercial_register_document' => 'commercial_register_document',
            'market_logo' => 'market_logo',
        ];

        foreach ($fileMappings as $fileKey => $directory) {
            $this->handleFileUpload($market, $request, $fileKey, "Markets/{$directory}/{$market->id}");
        }
    }

    /**
     * Handle a single file upload and update the market with the file path.
     *
     * @param Market $market
     * @param RegisterUserRequest $request
     * @param string $fileKey
     * @param string $directory
     */
    private function handleFileUpload(Market $market, RegisterUserRequest $request, string $fileKey, string $directory): void
    {
        if ($request->hasFile($fileKey)) {
            $path = $this->storeFile($request->file($fileKey), $directory);

            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " uploaded to: {$path}");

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
        // Store the file in the specified directory
        return $file->storeAs($directory, $filename, 'public');
    }
}
