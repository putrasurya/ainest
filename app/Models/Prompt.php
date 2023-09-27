<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prompt extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'editor',
        'input_name',
        'input_label',
    ];

    protected $casts = [
        'input_name' => 'array',
        'input_label' => 'array',
    ];
}
