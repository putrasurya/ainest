<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webconfigs extends Model
{
    protected $primaryKey = 'key';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'key',
        'value'
    ];
}
