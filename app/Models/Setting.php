<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'site_name',
        'contact_email',
        'footer_text',
        'logo',
    ];

    public static function instance(): static
    {
        return static::firstOrCreate([], [
            'site_name' => 'EDAP Web Portal',
        ]);
    }
}
