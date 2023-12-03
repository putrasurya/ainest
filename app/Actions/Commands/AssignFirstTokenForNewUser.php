<?php

namespace App\Actions\Commands;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\User;
use App\Models\UserToken;

class AssignFirstTokenForNewUser
{
    public function __invoke(User $user): void
    {
        $token = UserToken::firstOrNew([
            'user_id' => $user->id,
            'token' => WebConfig::Int(WebConfigEnum::NewUserInitialToken)
        ]);
        $token->save();
    }
}
