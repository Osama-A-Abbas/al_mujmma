<?php

namespace App\Services\General\UserStatus;

use App\Models\User;

// THIS class is used in UserObserver to set default user status while a user is being created (creating event)
class SetDefaultUserStatus
{
// ACTION CLASS which contains only 1 method called execute which does a specific action or logic
    public function execute(User $user): void
    {
        $statusMapping = [
            1 => 1, // customer -> active
            2 => 4, // collector -> under revision
            3 => 4, // market -> under revision
            4 => 4, // admin -> under revision
        ];

        // Default to Suspended (status_id = 2) for unrecognized user_type_id
        $user->status_id = $statusMapping[$user->user_type_id] ?? 2; // Default to suspended if not mapped
    }
}
