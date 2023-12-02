<?php

namespace App\Models;

use App\Enums\TokenSignEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserTokenLog extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'token',
        'token_sign',
        'related_table',
        'related_id',
    ];

    protected $casts = [
        'token_sign' => TokenSignEnum::class
    ];
}
