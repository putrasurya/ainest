<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Carbon;

class ActiveMembershipPlanScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $builder
            ->whereDate('expiration_at', '>', Carbon::now())
            ->orderBy('created_at', 'desc');
    }
}
