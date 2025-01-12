<?php

namespace App\Observers;

use App\Jobs\Auth\SendOtpEmail;
use App\Models\Wallet;
use App\Models\User;
use App\Services\General\UserStatus\SetDefaultUserStatus;
use App\Notifications\UserNotification;
use App\Jobs\Auth\SendUserNotification;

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
        // Queue the job to send OTP email
        SendOtpEmail::dispatch($user->email, $user->otp_generated);

        // Notify user when they are created
        $message = "Your profile has been created successfully.";
        $subject = "Account created";
        $url = url('/api/login');
        $user->notify(new UserNotification($message, $subject, $url));

        // Queue the job to create a wallet
        $wallet = Wallet::create([
            'user_id' => $user->id,
        ]);

        $user->wallet_id = $wallet->id;
        $user->save();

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
