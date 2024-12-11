<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Services\Collector\IndexCollector;
use Illuminate\Http\Request;

class CollectorController extends Controller
{
    protected $indexCollector;
    public function __construct(IndexCollector $indexCollector)
    {
        $this->indexCollector = $indexCollector;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->indexCollector->execute();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
