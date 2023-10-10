<?php

namespace App\Models;

use App\Actions\CanPurchasePlan;
use App\Enums\DurationMetricEnum;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipPlan extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'duration_count',
        'duration_metric',
        'words_quota',
        'tokens_quota',
        'description',
        'price',
        'price_decimal',
        'discount_price',
        'discount_price_decimal',
        'currency',
        'currency_symbol',
        'is_recommended',
        'can_repeat_order',
    ];

    protected $casts = [
        'can_repeat_order' => 'boolean',
        'is_recommended' => 'boolean',
        'price' => 'integer',
        'discount_price' => 'integer',
        'words_quota' => 'integer',
        'tokens_quota' => 'integer',
        'duration_metric' => DurationMetricEnum::class
    ];

    public function wordsQuotaFormatted(): Attribute
    {
        return Attribute::get(fn () => Helper::NumberFormat($this->words_quota));
    }

    public function tokensQuotaFormatted(): Attribute
    {
        return Attribute::get(fn () => Helper::NumberFormat($this->tokens_quota));
    }

    public function total_price_topay()
    {
        if ($this->has_discount_price()) {
            return Helper::MergeNumberToFloat($this->discount_price, $this->discount_price_decimal);
        }

        return Helper::MergeNumberToFloat($this->price, $this->price_decimal);
    }

    public function is_free_plan()
    {
        return $this->price === 0 && $this->price_decimal === 0;
    }

    public function has_discount_price()
    {
        return !is_null($this->discount_price) && !is_null($this->discount_price_decimal);
    }

    public function user_can_purchase(User $user)
    {
        return app(CanPurchasePlan::class)($user, $this);
    }
}
