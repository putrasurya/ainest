<?php

namespace App\Models;

use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromptDiscussion extends Model
{
    use HasUlids;
    use HasDateFormat;

    protected $fillable = [
        'comment',
        'user_id',
        'prompt_id',
        'parent_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(PromptDiscussion::class, 'parent_id');
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, (new PromptDiscussionLike())->getTable());
    }

    public function getTotalRepliesAttribute(): int
    {
        return $this->hasMany(PromptDiscussion::class, 'parent_id')->count();
    }

    public function getTotalLikesAttribute(): int
    {
        return $this->hasMany(PromptDiscussionLike::class, 'prompt_discussion_id')->count();
    }

    public static function GetParentCommentIdsRecursive($commentId): array
    {
        $parentCommentIds = [];

        $fetchParentIds = function ($currentCommentId) use (&$parentCommentIds, &$fetchParentIds) {
            $comment = self::find($currentCommentId);

            if ($comment) {
                $parentCommentIds[] = $comment->id;

                if ($comment->parent_id) {
                    $fetchParentIds($comment->parent_id);
                }
            }
        };

        $fetchParentIds($commentId);

        return $parentCommentIds;
    }
}
