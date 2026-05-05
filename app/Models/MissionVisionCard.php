<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionVisionCard extends Model
{
    protected $table = 'mission_vision_cards';

    protected $fillable = [
        'icon',
        'heading',
        'description',
    ];
}
