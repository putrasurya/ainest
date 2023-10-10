<?php

namespace App\Actions;

use App\Models\MembershipPlan;
use App\Models\User;

class CanPurchasePlan
{
    public function __invoke(User $user, MembershipPlan $plan)
    {
        if ($user->is_membership() && $user->membership->plan->is($plan)) {
            return $plan->can_repeat_order;
        }

        return true;
    }
}
