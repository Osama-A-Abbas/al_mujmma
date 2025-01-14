<?php

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Models\Collector;

class IndexCollector
{
    public function execute($user, array $filters, int $perPage = 20, string $viewMode = 'own')
    {
        $query = Collector::with('user');

        if ($viewMode === 'own') {
            if ($user->user_type_id === 3) {
                $query->where('market_id', $user->market_id);
            } elseif (!in_array($user->user_type_id, [4])) {
                throw new \RuntimeException('Unauthorized', 403);
            }
        } elseif ($viewMode === 'search') {
            // No market-based restriction for searching collectors
        } else {
            throw new \RuntimeException('Invalid view mode', 400);
        }

        foreach ($filters as $key => $value) {
            if (in_array($key, ['name', 'email', 'phone'])) {
                $query->whereHas('user', function ($query) use ($key, $value) {
                    $query->where($key, 'LIKE', '%' . $value . '%');
                });
            } elseif ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }

}
