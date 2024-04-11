<?php

namespace App\Models;

use App\Models\Scopes\OrderByLatestScope;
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

    protected static function booted(): void
    {
        static::addGlobalScope(new OrderByLatestScope());
    }
}
