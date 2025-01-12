<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\User\IndexUsers;
use App\Services\User\UpdateUser;
use App\Services\User\ShowUser;
use App\Services\User\DeleteUser;
use App\Http\Requests\User\FilterUserRequest;
use App\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    protected $indexUsers;
    protected $updateUser;
    protected $showUser;
    protected $deleteUser;
    public function __construct(IndexUsers $indexUsers, UpdateUser $updateUser, ShowUser $showUser, DeleteUser $deleteUser)
    {
        $this->indexUsers = $indexUsers;
        $this->updateUser = $updateUser;
        $this->showUser = $showUser;
        $this->deleteUser = $deleteUser;
    }
    /**
     * Display a listing of the resource.
     */

    public function index(FilterUserRequest $request) 
    {
        try {
            // Get per_page value, with a default of 20
            $perPage = $request->input('per_page', 20);
    
            // Exclude 'per_page' from the filters
            $filters = collect($request->validated())->except('per_page')->toArray();
    
            // Call the service method to get filtered and paginated users
            $response = $this->indexUsers->execute($filters, $perPage);
    
            // Return the response in JSON format
            return response()->json($response, 200);
        } catch (\RuntimeException $e) {
            // Handle database-related exceptions
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        } catch (\Exception $e) {
            // Handle other unexpected exceptions
            return response()->json(['message' => 'An unexpected error occurred.'], 500);
        }
    }

    /**
     * Display the specified user resource by ID.
     *
     * @param int $id The ID of the user to display.
     *
     * @return \Illuminate\Http\JsonResponse|UserIndexResource The user resource or an error response.
     */
    public function show(int $id)
    {
        return $this->showUser->execute($id);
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
