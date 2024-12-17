<?php
//App\Services\Collector\UpdateCollector
namespace App\Services\Collector;

namespace App\Services\Collector;

use App\Http\Requests\Auth\BaseUpdateRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateCollector
{
    public function execute(BaseUpdateRequest $request)
    {
        try {
            // Fetch the authenticated user's collector
            $collector = auth()->user()->collector;

            if (!$collector) {
                return response()->json([
                    'message' => 'Collector not found.'
                ], 404);
            }

            // Get validated data from the request
            $validatedData = $request->validated();

            // Check if any fields have changed
            if ($collector->isDirty()) {
                $collector->update($validatedData);
                return response()->json([
                    'message' => 'Profile updated successfully.',
                    'collector' => $collector
                ], 200);
            } else {
                // In case no changes are detected
                return response()->json([
                    'message' => 'No changes detected.',
                    'collector' => $collector
                ], 200);
            }

        } catch (\Exception $e) {
            // Handle unexpected errors
            return response()->json([
                'message' => 'An error occurred while updating the profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
