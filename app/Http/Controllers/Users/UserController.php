<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\User\IndexUsers;
use App\Services\User\UpdateUser;
use App\Services\User\ShowAuthUser;
use App\Services\User\ShowUserById;
use App\Services\User\DeleteUser;


use App\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    protected $indexUsers;
    protected $updateUser;
    protected $showAuthUser;
    protected $showUserById;
    protected $deleteUser;
    public function __construct(IndexUsers $indexUsers, UpdateUser $updateUser, ShowAuthUser $showAuthUser, ShowUserById $showUserById, DeleteUser $deleteUser)
    {
        $this->indexUsers = $indexUsers;
        $this->updateUser = $updateUser;
        $this->showAuthUser = $showAuthUser;
        $this->showUserById = $showUserById;
        $this->deleteUser = $deleteUser;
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
    public function show()
    {
        return $this->showAuthUser->execute();
    }


    /**
     * Display the specified user resource by ID.
     *
     * @param int $id The ID of the user to display.
     *
     * @return \Illuminate\Http\JsonResponse|UserIndexResource The user resource or an error response.
     */
    public function showById(int $id)
    {
        return $this->showUserById->execute($id);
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
    public function destroy(int $id)
    {
        return $this->deleteUser->execute($id);
    }

    // public function destroyAuthUser()
    // {
    //     return $this->deleteUser->deleteAuthUser();
    // }
}
