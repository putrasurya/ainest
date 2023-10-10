<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Models\Scopes\ActiveMembershipPlanScope;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipUserPlan extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'membership_plan_id',
        'membership_user_invoice_id',
        'words_used',
        'tokens_used',
        'expiration_at',
    ];

    protected $casts = [
        'expiration_at' => 'datetime',
    ];

    protected $with = [
        'plan'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new ActiveMembershipPlanScope);
    }

    public function wordsUsedFormatted(): Attribute
    {
        return Attribute::get(fn () => Helper::NumberFormat($this->words_used));
    }

    public function tokensUsedFormatted(): Attribute
    {
        return Attribute::get(fn () => Helper::NumberFormat($this->tokens_used));
    }

    public function plan()
    {
        return $this->hasOne(MembershipPlan::class, 'id', 'membership_plan_id')->withTrashed();
    }
}
