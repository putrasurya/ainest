<?php

namespace App\Models;

use App\Actions\CanPurchasePlan;
use App\Enums\DurationMetricEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Config;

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
        'highlight',
        'can_repeat_order',
    ];

    protected $casts = [
        'can_repeat_order' => 'boolean',
        'highlight' => 'boolean',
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

    public function priceOriginFormatted(): Attribute
    {
        $decimal_separator = WebConfig::String(WebConfigEnum::NumberDecimalSeparator);
        return Attribute::get(fn () => $this->currency_symbol.Helper::NumberFormat($this->price).$decimal_separator.$this->price_decimal);
    }

    public function priceDiscountFormatted(): Attribute
    {
        $decimal_separator = WebConfig::String(WebConfigEnum::NumberDecimalSeparator);
        return Attribute::get(fn () => $this->currency_symbol.Helper::NumberFormat($this->discount_price).$decimal_separator.($this->discount_price_decimal ?? 0));
    }

    public function total_price_topay()
    {
        if ($this->has_discount_price()) {
            return Helper::MergeNumberToFloat($this->discount_price, $this->discount_price_decimal);
        }

        return Helper::MergeNumberToFloat($this->price, $this->price_decimal);
    }

    public function is_free_plan(): bool
    {
        return (int)$this->price === 0 && (int)$this->price_decimal === 0;
    }

    public function has_discount_price(): bool
    {
        return !is_null($this->discount_price) && !is_null($this->discount_price_decimal);
    }

    public function user_can_purchase(User $user)
    {
        return app(CanPurchasePlan::class)($user, $this);
    }
}
