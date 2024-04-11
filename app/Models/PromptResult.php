<?php

namespace App\Models;

use App\Events\PromptUsedEvent;
use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class PromptResult extends Model
{
    use SoftDeletes, HasUlids, HasDateFormat;

    protected $fillable = [
        'gpt_model',
        'result',
        'image_dimension',
        'messages',
        'total_words',
        'total_tokens',
        'tokens_prompt',
        'tokens_completion',
        'completion_finish_reason',
        'user_input_log',
        'user_id',
        'prompt_id',
        'conversation_is_open',
        'marked'
    ];

    protected $casts = [
        'user_input_log' => 'array',
        'messages' => 'array',
        'conversation_is_open' => 'bool',
        'marked' => 'bool',
    ];

    protected $hidden = [
        'messages'
    ];

    protected $dispatchesEvents = [
        'created' => PromptUsedEvent::class,
    ];

    public function resultBr(): Attribute
    {
        return Attribute::get(fn () => nl2br($this->result));
    }

    public function scopeHasOpenConversation($query, $userId, $promptId)
    {
        return $query->where('user_id', $userId)
            ->where('prompt_id', $promptId)
            ->where('conversation_is_open', true);
    }

    public function conversations()
    {
        return $this->hasMany(PromptConversation::class);
    }

    public function getConversations(): Collection
    {
        return $this->conversations()->latest()->get();
    }
}
