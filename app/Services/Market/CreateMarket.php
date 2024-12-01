<?php
namespace App\Services\Market;

use App\Models\Market;
use App\Models\User;


class CreateMarket
{
    public function execute(User $user, $request)
    {
        $market = new Market;
        $market->name = $request->name;
        $market->user_id = $user->id;
        $market->save();
    }
}
