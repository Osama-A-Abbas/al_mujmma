<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;

use App\Services\User\IndexUsers;
use App\Services\User\UpdateUser;
use App\Services\User\ShowUser;
use App\Services\User\DeleteUser;


use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\FilterUserRequest;

class UserController extends Controller
{
    protected $indexUsers;
    protected $updateUser;
    protected $showUser;
    protected $deleteUser;

    public function __construct(IndexUsers $indexUsers,
    UpdateUser $updateUser, ShowUser $showUser
   , DeleteUser $deleteUser)
    {
        $this->indexUsers = $indexUsers;
        $this->updateUser = $updateUser;
        $this->showUser = $showUser;
        $this->showUser = $showUser;
        $this->deleteUser = $deleteUser;
    }
    /**
     * Display a listing of the resource.
     */

    public function index(FilterUserRequest $request)
    {
        try {
            // Get per_page separately, with a default of 20
            $perPage = $request->input('per_page', 20);

            // Exclude per_page from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();

            $response = $this->indexUsers->execute($filters, $perPage);

            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(int $user_id)
    {
        return $this->showUser->execute($user_id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request)
    {
        return $this->updateUser->execute($request);
    }

    public function updateUserStatus(int $user_id,UpdateUserRequest $request)
    {
        return $this->updateUser->adminUpdateUserStatus($user_id, $request);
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


}
