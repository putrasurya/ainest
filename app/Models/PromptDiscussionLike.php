<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PromptDiscussionLike extends Pivot
{
    public function discussion(): BelongsToMany
    {
        return $this->belongsToMany(PromptDiscussion::class);
    }

    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
