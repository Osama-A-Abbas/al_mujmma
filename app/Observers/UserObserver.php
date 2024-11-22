<?php

namespace App\Observers;

use App\Models\User;
use App\Actions\UserModule\SetDefaultUserStatus;
class UserObserver
{
    protected $setDefaultUserStatus; // A variable that will hold the constructor SetDefaultUserStatus so use the methods in this calss

    // Constructor to Inject the SetDefaultUserStatus and other calls
    public function __construct(SetDefaultUserStatus $setDefaultUserStatus)
    {
        $this->setDefaultUserStatus = $setDefaultUserStatus; // action class the has only 1 method 'execute'
    }

    /**
     * Handle the "creating" event.
     */
    public function creating(User $user)
    {
        $this->setDefaultUserStatus->execute($user);
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
