<?php

namespace App\Models;

use App\Models\Scopes\OrderByLatestScope;
use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workbook extends Model
{
    use SoftDeletes;
    use HasUlids;
    use HasDateFormat;
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'prompt_id',
        'bookmarked'
    ];

    protected $casts = [
        'bookmarked' => 'boolean'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new OrderByLatestScope());
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class)->withDefault();
    }
}
