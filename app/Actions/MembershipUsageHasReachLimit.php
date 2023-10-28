<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Config;

class MembershipUsageHasReachLimit
{
    public function __invoke(User $user)
    {
        $membership = $user->membership;

        if (is_null($membership)) return true;

        $plan = $user->membership->plan;

        $is_quota_word_active = Config::get('promptforge.membership.quota_word_limit');
        $is_quota_token_active = Config::get('promptforge.membership.quota_token_limit');

        $words_reach_limit = $membership->words_used >= $plan->words_quota;
        $tokens_reach_limit = $membership->tokens_used >= $plan->tokens_quota;

        $words_reached = $is_quota_word_active && $words_reach_limit;
        $tokens_reached = $is_quota_token_active && $tokens_reach_limit;

        $has_reach_limit = $words_reached || $tokens_reached;

        if ($has_reach_limit) {
            return true;
        }

        return false;
    }
}
