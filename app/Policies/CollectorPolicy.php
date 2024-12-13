<?php

namespace App\Policies;

use App\Models\Collector;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CollectorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // if ($user->user_type_id == 4) {
        //     return true;
        // }
       // return false;
       // return true;
        return $user->isAdmin(); // Example: Only admins can view the list

    }

    public function viewAll(User $user)
{
    return $user->isAdmin(); // Example: Only admins can view all resources
}

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Collector $collector): bool
    {
       // return false;
      // return $user->id === $collector->user_id; // Example: Only allow if the user owns the resource

    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Collector $collector): bool
    {
        return false;
        //return $user->id === $collector->user_id; // Example: Only allow if the user owns the resource

    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Collector $collector): bool
    {
        return $user->id === $collector->user_id; // Example: Only allow if the user owns the resource
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Collector $collector): bool
    {
        return false;
        //return $user->isAdmin(); // Example: Only admins can restore resources

    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Collector $collector): bool
    {
        return false;
      // return $user->isAdmin(); // Example: Only admins can force delete resources

    }
}
