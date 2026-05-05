<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoreLeadership;

class CoreLeadershipController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'leaders.*.name'        => 'required|string|max:255',
            'leaders.*.role'        => 'nullable|string|max:255',
            'leaders.*.description' => 'nullable|string',
            'leaders.*.image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'leaders.*.name.required' => 'The name field is required for all leaders.',
        ]);

        if ($request->has('leaders')) {
            foreach ($request->leaders as $index => $leader) {
                $imageName = null;

                if ($request->hasFile("leaders.$index.image")) {
                    $file = $request->file("leaders.$index.image");
                    $imageName = time() . '_cl_' . $index . '.' . $file->extension();
                    $file->move(public_path('images/core_leaderships'), $imageName);
                }

                CoreLeadership::create([
                    'name'        => $leader['name'],
                    'role'        => $leader['role'] ?? null,
                    'description' => $leader['description'] ?? null,
                    'image'       => $imageName,
                ]);
            }
        }

        return back()->with('success', 'Core Leadership members saved successfully.');
    }

    public function update(Request $request, CoreLeadership $coreLeadership)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'role'        => $request->role,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            if ($coreLeadership->image && file_exists(public_path('images/core_leaderships/' . $coreLeadership->image))) {
                unlink(public_path('images/core_leaderships/' . $coreLeadership->image));
            }
            $file = $request->file('image');
            $name = time() . '_cl.' . $file->extension();
            $file->move(public_path('images/core_leaderships'), $name);
            $data['image'] = $name;
        }

        $coreLeadership->update($data);

        return back()->with('success', 'Leadership member updated successfully.');
    }

    public function destroy(CoreLeadership $coreLeadership)
    {
        if ($coreLeadership->image && file_exists(public_path('images/core_leaderships/' . $coreLeadership->image))) {
            unlink(public_path('images/core_leaderships/' . $coreLeadership->image));
        }

        $coreLeadership->delete();

        return back()->with('success', 'Leadership member deleted successfully.');
    }
}
