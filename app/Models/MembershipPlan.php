<?php

namespace App\Models;

use App\Actions\CanPurchasePlan;
use App\Enums\DurationMetricEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlan extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'subscription_duration',
        'duration_metric',
        'words_quota',
        'tokens_quota',
        'description',
        'price',
        'discount_price',
        'currency',
        'is_recommended',
        'can_repeat_order',
    ];

    protected $casts = [
        'can_repeat_order' => 'boolean',
        'is_recommended' => 'boolean',
        'price' => 'double',
        'discount_price' => 'double',
        'words_quota' => 'integer',
        'tokens_quota' => 'integer',
        'duration_metric' => DurationMetricEnum::class
    ];

    public function user_can_purchase(User $user)
    {
        return app(CanPurchasePlan::class)($user, $this);
    }
}
