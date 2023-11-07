<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'url',
        'size',
        'user_id',
        'prompt_id'
    ];
}
