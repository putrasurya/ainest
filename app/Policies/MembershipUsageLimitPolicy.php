<?php

namespace App\Policies;

use App\Actions\MembershipUsageHasReachLimit;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MembershipUsageLimitPolicy
{
    use HandlesAuthorization;

    public function HasNotReachUsageLimit(User $user): bool
    {
        return !app(MembershipUsageHasReachLimit::class)($user);
    }
}
