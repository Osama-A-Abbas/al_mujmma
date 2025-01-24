<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\General\UserStatus\IndexStatuses;
use App\Services\General\UserStatus\ShowStatus;

class StatusController extends Controller
{
    protected $indexStatuses;
    protected $showStatus;


    public function __construct(
        IndexStatuses $indexStatuses,
        ShowStatus $showStatus,

    ) {
        $this->indexStatuses = $indexStatuses;
        $this->showStatus = $showStatus;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['user_id', 'market_id', 'status_id']);
        $perPage = $request->input('per_page', 20);

        $statuses = $this->indexStatuses->execute($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $statuses,

        ], 200);
    }

    public function show(int $statusId)
    {
        $status = $this->showStatus->execute($statusId);

        if ($status) {
            return response()->json([
                'success' => true,
                'data' => $status,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'status not found.',
        ], 404);
    }
}
