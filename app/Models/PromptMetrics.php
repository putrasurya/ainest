<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromptMetrics extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'total_used',
        'total_favorite',
        'latest_used_timestamp',
        'prompt_id'
    ];

    protected $casts = [
        'latest_used_timestamp' => 'datetime',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
