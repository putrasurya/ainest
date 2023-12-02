<?php

namespace App\Models;

use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TokenPricing extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'token',
        'price',
        'price_decimal',
        'discount_price',
        'discount_price_decimal',
        'currency',
        'currency_symbol',
        'highlight',
    ];

    protected $casts = [
        'highlight' => 'bool'
    ];

    public function tokenFormatted(): Attribute
    {
        return Attribute::get(fn () => Helper::NumberFormat($this->token));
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

    public function total_price_topay(): float
    {
        if ($this->has_discount_price()) {
            return Helper::MergeNumberToFloat($this->discount_price, $this->discount_price_decimal);
        }

        return Helper::MergeNumberToFloat($this->price, $this->price_decimal);
    }

    public function is_free(): bool
    {
        return (int)$this->price === 0 && (int)$this->price_decimal === 0;
    }

    public function has_discount_price(): bool
    {
        return !is_null($this->discount_price) && !is_null($this->discount_price_decimal);
    }
}
