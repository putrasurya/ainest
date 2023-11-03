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

    public static function FavoritedByUser(int $prompt_id, int $user_id): bool
    {
        return self::where(['prompt_id' => $prompt_id, 'user_id' => $user_id])->exists();
    }
}
