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

        // if ($request->hasFile('identification_card_document')) {
        //     $collector->identification_card_document = $this->storeFile($request->file('identification_card_document'), 'Collector/identification_cards');
        // }
        // if ($request->hasFile('work_prove_document')) {
        //     $collector->work_prove_document = $this->storeFile($request->file('work_prove_document'), 'Collector/work_prove_documents');
        //     $collector->market_id = $request->market_id;
        // }
        $collector->save();
    }

    private function storeFile($file, $path)
    {
        return $file->store($path, 'local'); // Store in local disk (storage/app)
    }
}
