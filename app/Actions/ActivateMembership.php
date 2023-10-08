<?php

namespace App\Actions;

use App\Enums\PaymentStatus;
use App\Helpers\Helper;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use App\Models\MembershipUserPlan;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;

class ActivateMembership
{
    public function __invoke(User $user, MembershipPlan $plan, bool $manual_activate)
    {
        $exception = DB::transaction(function () use ($user, $plan, $manual_activate) {
            $user_plan = MembershipUserPlan::create([
                'user_id' => $user->id,
                'membership_plan_id' => $plan->id,
                'expiration_at' => Helper::GetDurationDate($plan->subscription_duration, $plan->duration_metric)
            ]);

            if ($manual_activate) {
                MembershipUserInvoice::create([
                    'user_id' => $user->id,
                    'membership_user_plan_id' => $user_plan->id,
                    'status' => 'paid',
                    'total_amount' => 0,
                    'currency' => $plan->currency,
                    'payment_status' => PaymentStatus::Paid
                ]);
                return;
            }

            // TODO: activate membership after payment notification
        });

        if (is_null($exception)) {
            return true;
        }

        throw $exception;
    }
}
