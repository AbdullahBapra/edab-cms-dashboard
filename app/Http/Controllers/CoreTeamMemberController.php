<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoreTeamMember;

class CoreTeamMemberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'team.*.name'       => 'required|string|max:255',
            'team.*.role'       => 'nullable|string|max:255',
            'team.*.image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'team.*.experience' => 'nullable|string|max:255',
        ], [
            'team.*.name.required' => 'The name field is required for all team members.',
        ]);

        if ($request->has('team')) {
            foreach ($request->team as $index => $member) {
                $imageName = null;

                if ($request->hasFile("team.$index.image")) {
                    $file = $request->file("team.$index.image");
                    $imageName = time() . '_ctm_' . $index . '.' . $file->extension();
                    $file->move(public_path('images/core_team_members'), $imageName);
                }

                CoreTeamMember::create([
                    'name'       => $member['name'],
                    'role'       => $member['role'] ?? null,
                    'image'      => $imageName,
                    'experience' => $member['experience'] ?? null,
                ]);
            }
        }

        return back()->with('success', 'Core Team members saved successfully.');
    }

    public function update(Request $request, CoreTeamMember $coreTeamMember)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'role'       => 'nullable|string|max:255',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'experience' => 'nullable|string|max:255',
        ]);

        $data = [
            'name'       => $request->name,
            'role'       => $request->role,
            'experience' => $request->experience,
        ];

        if ($request->hasFile('image')) {
            if ($coreTeamMember->image && file_exists(public_path('images/core_team_members/' . $coreTeamMember->image))) {
                unlink(public_path('images/core_team_members/' . $coreTeamMember->image));
            }
            $file = $request->file('image');
            $name = time() . '_ctm.' . $file->extension();
            $file->move(public_path('images/core_team_members'), $name);
            $data['image'] = $name;
        }

        $coreTeamMember->update($data);

        return back()->with('success', 'Team member updated successfully.');
    }

    public function destroy(CoreTeamMember $coreTeamMember)
    {
        if ($coreTeamMember->image && file_exists(public_path('images/core_team_members/' . $coreTeamMember->image))) {
            unlink(public_path('images/core_team_members/' . $coreTeamMember->image));
        }

        $coreTeamMember->delete();

        return back()->with('success', 'Team member deleted successfully.');
    }
}
