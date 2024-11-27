<?php
namespace App\Modules\User\Auth\Actions;

use App\Models\Collector;
use App\Models\User;

use App\Http\Requests\Auth\RegisterUserRequest;

class CreateRegisteredCollector2
{

    public function execute(User $user, RegisterUserRequest  $request)
    {
        $collector = new Collector;
        $collector->user_id = $user->id;
        $collector->date_of_birth = $request->date_of_birth;
        $collector->identification_number = $request->identification_number;

      // $collector->identification_card_document = ($request->file('identification_card_document')->store('Collector/identification_cards'));



        $collector->save();
    }

     private function handleCollectorFiles($collector, RegisterUserRequest $request)
    {
        $collector->identification_card_document = ($request->file('identification_card_document')->store('Collector/identification_cards'));

        if($request->hasFile('work_prove_document')){
            $collector->work_prove_document = ($request->file('work_prove_document')->store('Collector/work_prove_documents'));
            $collector->market_id = $request->market_id;
        }
    }
}
