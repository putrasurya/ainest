<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipUserInvoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'payment_date',
        'payment_status',
        'total_amount',
        'currency',
        'currency_symbol',
        'payment_gateway',
        'payment_gateway_identifier'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'payment_status' => PaymentStatusEnum::class,
    ];

    public function plan(): HasOne
    {
        return $this->hasOne(MembershipPlan::class, 'id', 'membership_plan_id')->withTrashed();
    }
}
