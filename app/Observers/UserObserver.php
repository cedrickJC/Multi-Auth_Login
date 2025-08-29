<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "creating" event.
     */
    public function creating(User $user): void
    {
        $user->roles = $user->is_admin ? 'Admin' : 'User';
    }

    /**
     * Handle the User "updating" event.
     */
    public function updating(User $user): void
    {
        $user->roles = $user->is_admin ? 'Admin' : 'User';
    }
}
