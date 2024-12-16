<?php
// App\Services\Collector\DeleteCollector;
namespace App\Services\Collector;

use App\Models\Collector;

class DeleteCollector
{
    public function execute(int $id)
    {
        // Find the collector or throw a 404 if not found
        $collector = Collector::findOrFail($id);

        // Initialize collector information
        $collectorInfo = [
            'collector_id' => $collector->id,
        ];

        // Add user information if related user exists
        if ($collector->user) {
            $collectorInfo['user'] = $collector->user->only(['id', 'email', 'name']);
            // Delete the related user
            $collector->user->delete();
        }

        // Delete the collector
        $collector->delete();

        // Return the collector information
        return [
            'collectorInfo' => $collectorInfo,
            'message' => 'Collector and related user deleted successfully',
        ];
    }
}
