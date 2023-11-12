<?php

namespace App\Actions;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\User;

class MembershipUsageAvailableForGivenToken
{
    public function __invoke(User $user, int $for_token): bool
    {
        $membership = $user->membership;

        if (is_null($membership)) return true;

        $plan = $user->membership->plan;
        $is_quota_token_active = WebConfig::Boolean(WebConfigEnum::MembershipQuotaTokenLimitEnabled);
        $tokens_reach_limit = ($membership->tokens_used + $for_token) > $plan->tokens_quota;
        $tokens_reached = $is_quota_token_active && $tokens_reach_limit;
        $will_reach_limit = $tokens_reached;

        if ($will_reach_limit) {
            return false;
        }

        return true;
    }
}
