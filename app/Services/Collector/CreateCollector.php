<?php
namespace App\Services\Collector;


use App\Models\Collector;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Requests\Auth\RegisterUserRequest;
class CreateCollector  //store method in CollectorController
{
    /**
     * Create a new collector and save it to the database.
     *
     * The method attempts to create a new collector and save it to the database.
     * If the creation is successful, the method returns a JSON response with a success message.
     *
     * Otherwise, the method logs the exception for debugging, rolls back the database transaction,
     * and returns a JSON response with a failure message and a 500 status code.
     *
     * @param User $user The user who is registering to be a collector.
     * @param RegisterUserRequest $request The request containing the collector registration data.
     * @return \Illuminate\Http\JsonResponse
     */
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
            //'market_id' => $request->market_id,   // Solve this issue later

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
        //   لما الكوليكتر يسجل, المفترض يدخل معلومات الماركت الي يشتغل فيه في حالة كان تابع لماركت, كيف راح يدخلها وفين تتخزن؟
        //    FK: market_id الفكرة ان المفترض معلومات الماركت تكون موجودة عندنا في جدول الماركت, وبكذا ما يحتاج نخزن المعلومات مرة ثانية, يكفي نربطها ب
        //    GOT NO IDEA YET بس كذا لازم تحصل عملية فلترة ومقارنة في الفرونت والباك...كيف؟
        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
        ]);
        $collector->save();

        return $collector;
    }


    /**
     * Handle the upload of collector files and update the collector with file paths.
     */
    private function handleCollectorFileUploads(Collector $collector, RegisterUserRequest $request): void
    {
        // Check and upload identification card document
        if ($request->hasFile('identification_card_document')) {
            $identificationCardPath = $this->storeFile(
                $request->file('identification_card_document'),
                "Collectors/identification_cards/{$collector->id}"
            );

            // Log uploaded path for debugging
            Log::info('Identification card uploaded to: ' . $identificationCardPath);

            // Update the collector with the file path
            $collector->update([
                'identification_card_document' => $identificationCardPath,
            ]);
        } else {
            Log::warning('Identification card document not uploaded.');
        }

        // Check and upload work prove document (optional)
        if ($request->hasFile('work_prove_document')) {
            $workProvePath = $this->storeFile(
                $request->file('work_prove_document'),
                "Collectors/work_proves/{$collector->id}"
            );

            // Log uploaded path for debugging
            Log::info('Work prove uploaded to: ' . $workProvePath);

            // Update the collector with the file path
            $collector->update([
                'work_prove_document' => $workProvePath,
            ]);
        } else {
            Log::info('Work prove document not uploaded (optional).');
        }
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
