<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoreLeadership extends Model
{
    protected $table = 'core_leaderships';

    protected $fillable = [
        'name',
        'role',
        'description',
        'image',
    ];
}
