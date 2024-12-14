<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\User\IndexUsers;
use App\Services\User\UpdateUser;

use App\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    protected $indexUsers;
    protected $updateUser;
    public function __construct(IndexUsers $indexUsers, UpdateUser $updateUser)
    {
        $this->indexUsers = $indexUsers;
        $this->updateUser = $updateUser;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->indexUsers->execute();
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
    public function update(UpdateUserRequest $request)
    {
        return $this->updateUser->execute($request);
    }

    // public function update(UpdateUserRequest $request, string $id)
    // {
    //     return $this->updateUser->execute($request);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
