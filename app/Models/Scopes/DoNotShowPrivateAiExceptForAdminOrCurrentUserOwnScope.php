<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DoNotShowPrivateAiExceptForAdminOrCurrentUserOwnScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = Auth::user();

        if ($user->is_admin()) return;

        $builder->where('prompts.is_private', false);

        $builder->orWhere([
            ['prompts.user_id', $user->id],
            ['prompts.is_private', true]
        ]);
    }
}
