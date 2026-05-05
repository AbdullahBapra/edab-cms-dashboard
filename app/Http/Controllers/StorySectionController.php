<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StorySection;

class StorySectionController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'heading'       => 'nullable|string|max:255',
            'description_1' => 'nullable|string',
            'description_2' => 'nullable|string',
        ]);

        $story = StorySection::instance();
        $story->update([
            'heading'       => $request->heading ?? '',
            'description_1' => $request->description_1 ?? '',
            'description_2' => $request->description_2 ?? '',
        ]);

        return back()->with('success', 'Our Story section saved successfully.');
    }
}
