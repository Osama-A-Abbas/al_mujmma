
<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Collector;
use App\Policies\CollectorPolicy;
use App\Services\Collector\IndexCollector;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Services\Collector\ShowAuthCollector;
use App\Services\Collector\ShowCollectorById;
use App\Services\Collector\UpdateCollector;
use App\Http\Requests\Auth\BaseUpdateRequest;
use App\Http\Requests\Collector\CollectorUpdateRequest;
use App\Services\Collector\DeleteCollector;
use App\Http\Requests\Collector\FilterCollectorRequest;
use App\Http\Resources\Collector\CollectorIndexResource;

class CollectorController extends Controller
{
   // use AuthorizesRequests;

    protected $indexCollector;
    protected $showAuthCollector;
    protected $showCollectorById;
    protected $updateCollector;
    protected $deleteCollector;

    public function __construct(IndexCollector $indexCollector, ShowAuthCollector $showAuthCollector,
     ShowCollectorById $showCollectorById, UpdateCollector $updateCollector, DeleteCollector $deleteCollector)
    {
        $this->indexCollector = $indexCollector;
        $this->showAuthCollector = $showAuthCollector;
        $this->showCollectorById = $showCollectorById;
        $this->updateCollector = $updateCollector;
        $this->deleteCollector = $deleteCollector;
    }

    // protected $policies = [
    //     Collector::class => CollectorPolicy::class,
    // ];

    /**
     * Display a listing of the resource.
     */
    public function index(FilterCollectorRequest $request)
    {
        try {
            $perPage = $request->input('per_page', 20);
            $filters = collect($request->validated())->except(['per_page', 'view_mode'])->toArray();
            $viewMode = $request->input('view_mode', 'own');

            $response = $this->indexCollector->execute(auth()->user(), $filters, $perPage, $viewMode);

            return response()->json(CollectorIndexResource::collection($response), 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show()
    {
        return $this->showAuthCollector->execute();
    }

    public function showById(int $id)
{
    return $this->showCollectorById->execute($id);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectorUpdateRequest $request)
    {
        return $this->updateCollector->execute($request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        return $this->deleteCollector->execute($id);
    }
}
