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


class CollectorController extends Controller
{
   // use AuthorizesRequests;

    protected $indexCollector;
    protected $showAuthCollector;
    protected $ShowCollectorById;
    public function __construct(IndexCollector $indexCollector, ShowAuthCollector $showAuthCollector, ShowCollectorById $ShowCollectorById)
    {
        $this->indexCollector = $indexCollector;
        $this->showAuthCollector = $showAuthCollector;
        $this->ShowCollectorById = $ShowCollectorById;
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
    return $this->ShowCollectorById->execute($id);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
