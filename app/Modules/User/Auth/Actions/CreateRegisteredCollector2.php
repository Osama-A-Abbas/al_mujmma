<?php
namespace App\Modules\User\Auth\Actions;

use App\Models\Collector;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Auth\RegisterUserRequest;
use Illuminate\Support\Facades\Log;

// use Illuminate\Support\Facades\Bus;
// use App\Jobs\HandleCollectorFilesUpload;

class CreateRegisteredCollector2
{

    public function execute(User $user, RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Save the collector's basic info first to generate the ID
            $collector = new Collector;
            $collector->user_id = $user->id;
            $collector->date_of_birth = $request->date_of_birth;
            $collector->identification_number = $request->identification_number;
            $collector->save(); // Save collector to generate the ID

            ///////   Handle Collector file upload     \\\\\\\\\\\

            // Generate filename with timestamp and store file
            $filename = $collector->id . '_' . time() . '.' . $request->file('identification_card_document')->getClientOriginalExtension();
            // Store file in the correct folder without the redundant "private/"
            $path = $request->file('identification_card_document')
                ->storeAs("Collector/identification_cards/{$collector->id}", $filename);
            // Log the file path for debugging or tracking
            Log::info('File uploaded to: ' . $path);

            // Save the file path in the collector record
            $collector->identification_card_document = $path;
            $collector->save();

            DB::commit();



        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to process the collector data.'], 500);
        }

        return response()->json(['message' => 'Collector registered, file is being uploaded.']);
    }
}


   // DO IT LATER -- using Job & queue...
        // // Temporarily store the file in the session or a temporary location
        // $filePath = $request->file('identification_card_document')->store('temporary');
        // // Dispatch the file upload to a queue with the collector ID and file path
        // HandleCollectorFilesUpload::dispatch($collector->id, $filePath);
