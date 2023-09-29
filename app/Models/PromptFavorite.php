<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PromptFavorite extends Pivot
{
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function prompt(): BelongsToMany
    {
        return $this->belongsToMany(Prompt::class);
    }
}
