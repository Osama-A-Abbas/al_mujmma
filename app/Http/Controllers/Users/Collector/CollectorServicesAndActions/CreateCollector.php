<?php
namespace App\Http\Controllers\Users\User\CollectorServicesAndActions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
//use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\Collector;

class CreateCollector
{
    public function execute(User $user,RegisterUserRequest $request): Collector
    {
        $collector = new Collector([
            'user_id' => $user->id,
            'date_of_birth' => $request->date_of_birth,
            'identification_number' => $request->identification_number,
        ]);
        $collector->save();

        return $collector;
    }
}

