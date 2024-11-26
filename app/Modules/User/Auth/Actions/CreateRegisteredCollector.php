<?php
namespace App\Modules\User\Auth\Actions;

use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use App\Models\Collector;
use App\Jobs\Auth\HandleCollectorFilesUpload;
class CreateRegisteredCollector
{

    public function execute(User $user, RegisterUserRequest  $request)
    {
        $collector = new Collector;
        $collector->user_id = $user->id;
        $collector->market_id = $request->market_id;
        $collector->date_of_birth = $request->date_of_birth;

        $collector->identification_number = $request->identification_number;

        $collector->identification_card_document = $request->file('identification_card_document')->store('public/Collector/identification_cards');
        $collector->work_prove_document = $request->file('work_prove_document')->store('public/Collector/work_prove_documents');

        //$collector->identification_card_document = $request->identification_card_document;
       // $collector->work_prove_document = $request->work_prove_document;
        //$collector->save();

        HandleCollectorFilesUpload::dispatch($user, $collector->identification_card_document, $collector->work_prove_document);

    }
}

