<?php

namespace App\Actions;

use App\Enums\PaymentStatusEnum;
use App\Helpers\Helper;
use App\Models\MembershipPlan;
use App\Models\MembershipUserInvoice;
use App\Models\MembershipUserPlan;
use App\Models\Scopes\ActiveMembershipPlanScope;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;

class ActivateMembership
{
    public function __invoke(User $user, MembershipPlan $plan, MembershipUserInvoice $invoice): void
    {
        $activation_has_been_made = $this->checkIfActivationAlreadyMade($user, $plan, $invoice);

        if ($activation_has_been_made) {
            return;
        }

        MembershipUserPlan::create([
            'user_id' => $user->id,
            'membership_plan_id' => $plan->id,
            'membership_user_invoice_id' => $invoice->id,
            'expiration_at' => Helper::GetDurationDate($plan->duration_count, $plan->duration_metric)
        ]);
    }

    private function checkIfActivationAlreadyMade(User $user, MembershipPlan $plan, MembershipUserInvoice $invoice): bool
    {
        return MembershipUserPlan::withoutGlobalScope(ActiveMembershipPlanScope::class)
            ->where([
                'user_id' => $user->id,
                'membership_plan_id' => $plan->id,
                'membership_user_invoice_id' => $invoice->id
            ])->exists();
    }
}
