<?php

namespace App\Models;

use App\Enums\AiTypeEnum;
use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Models\Scopes\DoNotShowPrivateAiExceptForAdminOrCurrentUserOwnScope;
use App\Models\Scopes\OrderByLatestScope;
use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prompt extends Model
{
    use SoftDeletes;
    use HasDateFormat;
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url_video_description',
        'prompt',
        'ai_type',
        'ai_agent_name',
        'input_name',
        'input_label',
        'input_type',
        'input_options',
        'is_featured',
        'is_private',
        'chat_training_set_roles',
        'chat_training_set_contents',
        'can_use_image'
    ];

    protected $casts = [
        'ai_type' => AiTypeEnum::class,
        'input_name' => 'array',
        'input_label' => 'array',
        'input_type' => 'array',
        'input_options' => 'array',
        'is_featured' => 'bool',
        'is_private' => 'bool',
        'chat_training_set_roles' => 'array',
        'chat_training_set_contents' => 'array',
        'can_use_image' => 'bool'
    ];

    protected $with = [
        'author',
        'tags',
        'metrics'
    ];

    protected $hidden = [
        'chat_training_set_roles',
        'chat_training_set_contents',
        'prompt'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new DoNotShowPrivateAiExceptForAdminOrCurrentUserOwnScope());
        static::addGlobalScope(new OrderByLatestScope());
    }

    public function author() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prompt_favorite(): HasMany
    {
        return $this->hasMany(PromptFavorite::class);
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(PromptDiscussion::class)->whereNull('parent_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PromptResult::class)->latest();
    }

    public function metrics()
    {
        return $this->hasOne(PromptMetrics::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tags::class,
            PromptTags::class,
            'prompt_id',
            'tag_id',
            'id',
            'id'
        );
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

    public function tagsString(): Attribute
    {
        return Attribute::get(function () {
            $tags = array_map(fn ($tag) => $tag['tag'], $this->tags->toArray());
            return implode(' ', $tags);
        });
    }

    public function tagsStringComma(): Attribute
    {
        return Attribute::get(function () {
            $tags = array_map(fn ($tag) => $tag['tag'], $this->tags->toArray());
            return implode(', ', $tags);
        });
    }

    public function tagsStringHash(): Attribute
    {
        return Attribute::get(function () {
            $tags = array_map(fn ($tag) => '#'.$tag['tag'], $this->tags->toArray());
            return implode(' ', $tags);
        });
    }

    public function appxPromptTokenSize(): Attribute
    {
        if ($this->ai_type === AiTypeEnum::Text) {
            return Attribute::get(fn () => Helper::ApproximateTokenCount($this->prompt, WebConfig::String(WebConfigEnum::OpenAiModelText)));
        }
        if ($this->ai_type === AiTypeEnum::Chat) {
            return Attribute::get(fn () => Helper::ApproximateTokenCount(implode("\n", $this->chat_training_set_contents), WebConfig::String(WebConfigEnum::OpenAiModelText)));
        }
        return Attribute::get(fn () => 0);
    }

    public function scopeFilter(Builder $query, string $filter)
    {
        return [

            'newest' => fn () => $query->latest(),

            'latest_used' => fn () => $query
                ->withoutGlobalScope(OrderByLatestScope::class)
                ->leftJoin('prompt_metrics', 'prompt_metrics.prompt_id', '=', 'id')
                ->orderBy('prompt_metrics.latest_used_timestamp', 'desc'),

            'most_favorite' => fn () => $query
                ->withoutGlobalScope(OrderByLatestScope::class)
                ->leftJoin('prompt_metrics', 'prompt_metrics.prompt_id', '=', 'id')
                ->orderBy('prompt_metrics.total_favorite', 'desc'),

        ][ $filter ]();
    }

    public function scopeIncludeFeatured(Builder $query)
    {
        return $query->orderBy('is_featured', 'desc');
    }
}
