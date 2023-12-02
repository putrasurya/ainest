<?php

namespace App\Observers;

use App\Actions\Commands\AssignFirstTokenForNewUser;
use App\Models\User;
use App\Models\UserToken;

class UserObserver
{
    public function created(User $user): void
    {
        app(AssignFirstTokenForNewUser::class)($user);
    }

    public function updated(User $user): void
    {
    }

    public function deleted(User $user): void
    {
    }

    public function restored(User $user): void
    {
    }

    public function forceDeleted(User $user): void
    {
    }
}
