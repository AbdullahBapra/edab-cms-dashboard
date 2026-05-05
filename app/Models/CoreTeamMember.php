<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoreTeamMember extends Model
{
    protected $table = 'core_team_members';

    protected $fillable = [
        'name',
        'role',
        'image',
        'experience',
    ];
}
