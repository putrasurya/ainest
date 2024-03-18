<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Weblang extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'rtl'];

    protected $casts = [
        'rtl' => 'boolean',
    ];
}
