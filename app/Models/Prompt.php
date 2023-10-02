<?php

namespace App\Models;

use App\Models\Traits\HasDateFormat;
use App\Models\Traits\HasOpenAI;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Completions;

class Prompt extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasDateFormat;
//    use HasOpenAI;

    protected $fillable = [
        'title',
        'description',
        'prompt',
        'input_name',
        'input_label',
    ];

    protected $casts = [
        'input_name' => 'array',
        'input_label' => 'array',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prompt_favorite(): HasMany
    {
        return $this->hasMany(PromptFavorite::class);
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(PromptDiscussion::class)->whereNull('parent_id');
    }

    public function histories()
    {
        return $this->hasMany(PromptResult::class)->latest();
    }

    public function hasHistory($user_id)
    {
        return $this->hasMany(PromptResult::class)->where('user_id', $user_id)->exists();
    }

    public function emptyUserInput(): Attribute
    {
        return Attribute::get(fn () => array_fill_keys($this->input_name, ''));
    }

    public function emptyUserInputLog(): Attribute
    {
        return Attribute::get(fn () => array_fill_keys($this->input_label, ''));
    }

    public function promptFavoriteCount(): Attribute
    {
        return Attribute::get(fn () => $this->prompt_favorite->count());
    }

    public function totalUsedTimes(): Attribute
    {
        return Attribute::get(fn () => $this->hasMany(PromptResult::class)->count());
    }
}
