<?php

namespace App\Actions\Commands;

use App\Models\User;
use App\Models\UserToken;

class AssignFirstTokenForNewUser
{
    public function __invoke(User $user): void
    {
        $token = UserToken::firstOrNew(['user_id' => $user->id, 'token' => 0]);
        $token->save();
    }
}
