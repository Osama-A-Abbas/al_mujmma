<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Collector;
use App\Policies\CollectorPolicy;
use App\Services\Collector\IndexCollector;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;



class CollectorController extends Controller
{
    use AuthorizesRequests;

    protected $indexCollector;
    public function __construct(IndexCollector $indexCollector)
    {
        $this->indexCollector = $indexCollector;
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
    public function show(string $id)
    {
        //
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
