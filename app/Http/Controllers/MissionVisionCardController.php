<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MissionVisionCard;

class MissionVisionCardController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'mv_cards.*.heading'     => 'required|string|max:255',
            'mv_cards.*.description' => 'nullable|string',
            'mv_cards.*.icon'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ], [
            'mv_cards.*.heading.required' => 'The heading field is required for all cards.',
        ]);

        if ($request->has('mv_cards')) {
            foreach ($request->mv_cards as $index => $card) {
                $iconName = null;

                if ($request->hasFile("mv_cards.$index.icon")) {
                    $file = $request->file("mv_cards.$index.icon");
                    $iconName = time() . '_mvc_' . $index . '.' . $file->extension();
                    $file->move(public_path('images/mission_vision_cards'), $iconName);
                }

                MissionVisionCard::create([
                    'heading'     => $card['heading'],
                    'description' => $card['description'] ?? null,
                    'icon'        => $iconName,
                ]);
            }
        }

        return back()->with('success', 'Mission & Vision cards saved successfully.');
    }

    public function update(Request $request, MissionVisionCard $missionVisionCard)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $data = [
            'heading'     => $request->heading,
            'description' => $request->description,
        ];

        if ($request->hasFile('icon')) {
            if ($missionVisionCard->icon && file_exists(public_path('images/mission_vision_cards/' . $missionVisionCard->icon))) {
                unlink(public_path('images/mission_vision_cards/' . $missionVisionCard->icon));
            }
            $file = $request->file('icon');
            $name = time() . '_mvc.' . $file->extension();
            $file->move(public_path('images/mission_vision_cards'), $name);
            $data['icon'] = $name;
        }

        $missionVisionCard->update($data);

        return back()->with('success', 'Card updated successfully.');
    }

    public function destroy(MissionVisionCard $missionVisionCard)
    {
        if ($missionVisionCard->icon && file_exists(public_path('images/mission_vision_cards/' . $missionVisionCard->icon))) {
            unlink(public_path('images/mission_vision_cards/' . $missionVisionCard->icon));
        }

        $missionVisionCard->delete();

        return back()->with('success', 'Card deleted successfully.');
    }
}
