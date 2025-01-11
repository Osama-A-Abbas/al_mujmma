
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
    public function index()
    {
        // $this->authorize('viewAll', Collector::class); // Authorize based on the Collector Policy !!IGNORE FOR NOW!!
        return $this->indexCollector->execute();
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
