<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use App\Enums\TokenSignEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class TokenInvoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'token',
        'total_amount',
        'payment_date',
        'payment_status',
        'currency',
        'currency_symbol',
        'payment_gateway',
        'payment_gateway_identifier',
        'token_pricing_id',
        'user_id'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'token_sign' => TokenSignEnum::class
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paymentDateFormatted(): Attribute
    {
        return Attribute::get(function () {
            if (null == $this->payment_date) return '';
            return date_format($this->payment_date, 'Y/m/d H:m');
        });
    }

    public function scopePaid(): void
    {
        $this->where('status', PaymentStatusEnum::Paid);
    }

    public function scopeNewest(Builder $query): void
    {
        $query->orderBy('payment_date', 'desc');
    }

    public static function GetTotalAmountsOfCurrentYear(): array
    {
        $currentYear = now()->year;

        $totals = self::whereYear('payment_date', $currentYear)
            ->groupBy(DB::raw('MONTH(payment_date)'))
            ->orderBy(DB::raw('MONTH(payment_date)'))
            ->pluck(DB::raw('SUM(total_amount) as total'), DB::raw('MONTH(payment_date)'));

        $result = [];
        for ($month = 1; $month <= 12; $month++) {
            $result[$month] = $totals[$month] ?? 0;
        }

        return $result;
    }
}
