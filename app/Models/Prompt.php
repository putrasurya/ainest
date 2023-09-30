<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prompt extends Model
{
    use SoftDeletes, HasFactory;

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
}
