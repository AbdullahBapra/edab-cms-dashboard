<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorySection extends Model
{
    protected $table = 'story_section';

    protected $fillable = [
        'heading',
        'description_1',
        'description_2',
    ];

    public static function instance(): static
    {
        return static::firstOrCreate([], [
            'heading' => '',
        ]);
    }
}
