<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipUserInvoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'membership_user_plan_id',
        'payment_date',
        'payment_status',
        'total_amount',
        'currency'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'payment_status' => PaymentStatus::class
    ];
}
