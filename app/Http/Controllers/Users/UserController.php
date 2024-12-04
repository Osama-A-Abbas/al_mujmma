<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\User\IndexUsers;

class UserController extends Controller
{
    protected $indexUsers;
    public function __construct(IndexUsers $indexUsers)
    {
        $this->indexUsers = $indexUsers;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->indexUsers->execute();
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
