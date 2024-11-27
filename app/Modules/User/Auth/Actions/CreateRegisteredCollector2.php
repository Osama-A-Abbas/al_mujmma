<?php

namespace App\Modules\User\Auth\Actions;

use App\Models\Collector;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Requests\Auth\RegisterUserRequest;

class CreateRegisteredCollector2
{
    public function execute(User $user, RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Step 1: Create and save collector
            $collector = $this->createCollector($user, $request);

            // Step 2: Handle file uploads and update collector with file paths
            $this->handleCollectorFileUploads($collector, $request);

            DB::commit();

            return response()->json(['message' => 'Collector registered successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            // Log the exception for debugging
            Log::error('Error registering collector: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json(['error' => 'Failed to process the collector data.'], 500);
        }
    }

    /**
     * Create a new collector record.
     */
    private function createCollector(User $user, RegisterUserRequest $request): Collector
    {
        $collector = new Collector([
            'user_id' => $user->id,
            'date_of_birth' => $request->date_of_birth,
            'identification_number' => $request->identification_number,
        ]);
        $collector->save();

        return $collector;
    }

    /**
     * Handle the upload of collector files and update the collector with file paths.
     */
    private function handleCollectorFileUploads(Collector $collector, RegisterUserRequest $request): void
    {
        $identificationCardPath = $this->storeFile(
            $request->file('identification_card_document'),
            "Collector/identification_cards/{$collector->id}"
        );

        $workProvePath = $this->storeFile(
            $request->file('work_prove_document'),
            "Collector/work_proves/{$collector->id}"
        );

        // Log uploaded paths for debugging
        Log::info('Identification card uploaded to: ' . $identificationCardPath);
        Log::info('Work prove uploaded to: ' . $workProvePath);

        // Update the collector with the file paths
        $collector->update([
            'identification_card_document' => $identificationCardPath,
            'work_prove_document' => $workProvePath,
        ]);
    }

    /**
     * Store a file in the specified directory and return the storage path.
     */
    private function storeFile($file, string $directory): string
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($directory, $filename);
    }
}




 // DO IT LATER -- using Job & queue...
        // // Temporarily store the file in the session or a temporary location
        // $filePath = $request->file('identification_card_document')->store('temporary');
        // // Dispatch the file upload to a queue with the collector ID and file path
        // HandleCollectorFilesUpload::dispatch($collector->id, $filePath);


// DB::beginTransaction();

// // Create a new instance of the Collector model and fill its attributes from the request
// $collector = new Collector;
// $collector->user_id = $user->id;
// $collector->date_of_birth = $request->date_of_birth;
// $collector->identification_number = $request->identification_number;
// $collector->save(); // Save collector to generate the ID


// ///////   Handle Collector file upload     \\\\\\\\\\\

// // Generate filename with timestamp and store file
// $filename = $collector->id . '_' . time() . '.' . $request->file('identification_card_document')->getClientOriginalExtension();
// // Store file in the correct folder without the redundant "private/"
// $path = $request->file('identification_card_document')
//     ->storeAs("Collector/identification_cards/{$collector->id}", $filename);
// // Log the file path for debugging or tracking
// Log::info('File uploaded to: ' . $path);

// // Save the file path in the collector record
// $collector->identification_card_document = $path;
// $collector->save();

// DB::commit();
