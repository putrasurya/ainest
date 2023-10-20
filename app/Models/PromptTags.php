<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromptTags extends Model
{
    use SoftDeletes;
    use HasTimestamps;

    protected $fillable = [
        'prompt_id',
        'tag_id'
    ];
}
