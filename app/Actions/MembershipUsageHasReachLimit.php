<?php

namespace App\Actions;

use App\Models\User;

class MembershipUsageHasReachLimit
{
    public function __invoke(User $user)
    {
        $membership = $user->membership;

        if (is_null($membership)) return true;

        $plan = $user->membership->plan;

        $words_reach_limit = $membership->words_used >= $plan->words_quota;
        $tokens_reach_limit = $membership->tokens_used >= $plan->tokens_quota;

        if ($words_reach_limit or $tokens_reach_limit) {
            return true;
        }

        return false;
    }
}
