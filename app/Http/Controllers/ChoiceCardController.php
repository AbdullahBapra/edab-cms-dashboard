<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChoiceCard;

class ChoiceCardController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cards.*.heading' => 'required|string|max:255',
            'cards.*.subheading' => 'nullable|string|max:255',
            'cards.*.description' => 'nullable|string',
            'cards.*.icon' => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
        ], [
            'cards.*.heading.required' => 'The heading field is required for all cards.',
            'cards.*.icon.required' => 'An icon is required for all cards.',
            'cards.*.icon.image' => 'The uploaded file must be an image.',
            'cards.*.icon.mimes' => 'The icon must be a file of type: jpg, jpeg, png, svg.',
        ]);

        if ($request->has('cards')) {
            foreach ($request->cards as $index => $card) {

                $iconName = null;

                if ($request->hasFile("cards.$index.icon")) {
                    $icon = $request->file("cards.$index.icon");
                    $iconName = time() . '_' . $index . '.' . $icon->extension();
                    $icon->move(public_path('images/choice_cards'), $iconName);
                }

                ChoiceCard::create([
                    'heading' => $card['heading'] ?? null,
                    'subheading' => $card['subheading'] ?? null,
                    'description' => $card['description'] ?? null,
                    'icon' => $iconName,
                ]);
            }
        }

        return back()->with('success', 'Cards saved successfully');
    }

    public function update(Request $request, ChoiceCard $card)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'subheading'  => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        $data = [
            'heading'     => $request->heading,
            'subheading'  => $request->subheading,
            'description' => $request->description,
        ];

        if ($request->hasFile('icon')) {
            if ($card->icon && file_exists(public_path('images/choice_cards/' . $card->icon))) {
                unlink(public_path('images/choice_cards/' . $card->icon));
            }
            $icon = $request->file('icon');
            $iconName = time() . '.' . $icon->extension();
            $icon->move(public_path('images/choice_cards'), $iconName);
            $data['icon'] = $iconName;
        }

        $card->update($data);
        return back()->with('success', 'Card updated successfully');
    }

    public function destroy(ChoiceCard $card)
    {
        if ($card->icon && file_exists(public_path('images/choice_cards/' . $card->icon))) {
            unlink(public_path('images/choice_cards/' . $card->icon));
        }

        $card->delete();

        return back()->with('success', 'Card deleted successfully');
    }
}
