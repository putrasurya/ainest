<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserState extends Model
{
    use SoftDeletes, HasFactory;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_id',
        'navigation_maximize',
    ];
}
