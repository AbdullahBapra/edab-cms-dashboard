<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'role', 'description', 'profile_img', 'school_logo', 'city_name', 'school_name'
    ];
}
