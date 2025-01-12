<?php

namespace App\Services\Collector;

use App\Models\Collector;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Requests\Auth\RegisterUserRequest;

class CreateCollector
{
    /**
     * Create a new collector and save it to the database.
     *
     * @param User $user
     * @param RegisterUserRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function execute(User $user, RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Step 1: Create and save the collector
            $collector = $this->createCollector($user, $request);

            // Step 2: Handle file uploads
            $this->handleFileUploads($collector, $request);

            DB::commit();

            return response()->json(['message' => 'Collector registered successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error registering collector: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => 'Failed to process the collector data.'], 500);
        }
    }

    /**
     * Create a new collector record.
     *
     * @param User $user
     * @param RegisterUserRequest $request
     * @return Collector
     */
    private function createCollector(User $user, RegisterUserRequest $request): Collector
    {
        $collector = new Collector([  // 1- Create a new instance of the Collector model and save it in the varible $collector
            'user_id' => $user->id,   //2- the $user is passed from the previous function, and here we take that specific user's id and store it in the FK user_id in the collectors_table
            'date_of_birth' => $request->date_of_birth, // 3- get the other info from the request...
            'identification_number' => $request->identification_number,
        ]);

        $collector->save(); // save this collector

        return $collector;  // return this collector in which we have just saved
    }

    /**
     * Handle file uploads for the collector.
     *
     * @param Collector $collector
     * @param RegisterUserRequest $request
     */
    private function handleFileUploads(Collector $collector, RegisterUserRequest $request): void
    {
        // Define file key to directory mapping
        $fileMappings = [
            'identification_card_document' => 'identification_cards',
            'work_prove_document' => 'work_proves',
        ];
        //loop through the file mappings, and use the handleFileUpload method to deal with the actual upload
        foreach ($fileMappings as $fileKey => $directory) {
            $this->handleFileUpload($collector, $request, $fileKey, $directory);
        }
    }

    /**
     * Handle a single file upload and update the collector.
     *
     * @param Collector $collector
     * @param RegisterUserRequest $request
     * @param string $fileKey
     * @param string $directory
     */
    private function handleFileUpload(Collector $collector, RegisterUserRequest $request, string $fileKey, string $directory): void
    {
        if ($request->hasFile($fileKey)) {
            $path = $this->storeFile(
                $request->file($fileKey),
                "Collectors/{$collector->id}/{$directory}"
            );

            Log::info(ucwords(str_replace('_', ' ', $fileKey)) . " uploaded to: {$path}");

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
