<?php

namespace App\Models;

use App\Enums\AiRoleEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Events\PromptUsedEvent;

class PromptConversation extends Model
{
    use SoftDeletes, HasUlids, HasDateFormat;

    protected $fillable = [
        'role',
        'content',
        'token_consumed',
        'user_id',
        'prompt_id',
        'prompt_result_id'
    ];

    protected $casts = [
        'role' => AiRoleEnum::class
    ];

    protected $dispatchesEvents = [
        'created' => PromptUsedEvent::class,
    ];

    public function resultBr(): Attribute
    {
        return Attribute::get(fn () => nl2br($this->content));
    }

    public function scopeLatestConversations($query, $userId, $promptId, $promptResultId)
    {
        return $query->where('user_id', $userId)
            ->where('prompt_id', $promptId)
            ->where('prompt_result_id', $promptResultId)
            ->latest()
            ->limit(5);
    }

    public function transformResult()
    {
        return [
            'role' => $this->role,
            'content' => $this->content,
            'timestamp' => $this->created_at->diffForHumans()
        ];
    }
}
