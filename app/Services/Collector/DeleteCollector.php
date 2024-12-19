<?php
// App\Services\Collector\DeleteCollector;
namespace App\Services\Collector;

use App\Models\Collector;

class DeleteCollector
{
    public function execute(int $id)
    {
         // Get the auth user
         $authUser = auth()->user();

        // Find the collector or throw a 404 if not found
        $collector = Collector::findOrFail($id);

        // Initialize collector information
        $collectorInfo = [
            'collector_id' => $collector->id,
            'market_id' => $collector->market_id
        ];

        if (!($authUser->collector && $collector->id === $authUser->collector->id) && !$this->isAdmin($authUser)) {
            return [
                'authorized' => false,
                'message' => 'You are not authorized to delete this collector.'
            ];
        }

        // Add user information if related user exists
        if ($collector->user) {
            $collectorInfo['user'] = $collector->user->only(['id', 'email', 'name', 'user_type_id']);
            // Delete the related user
            $collector->user->delete();
        }

        // Delete the collector
        $collector->delete();

        // Return the collector information
        return [
            'authorized' => true,
            'the_deleted_collector_info' => $collectorInfo,
            'delete_by' => $authUser->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }

    private function isAdmin($user)
    {
        // '===' is used for strict comparison and returns a *boolean value: true or false*
        return $user->user_type_id === 4 && $user->status_id === 1;
                            // admin && active
    }
}
