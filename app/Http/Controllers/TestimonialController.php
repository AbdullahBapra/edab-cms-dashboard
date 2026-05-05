<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'testimonials.*.name' => 'required|string|max:255',
            'testimonials.*.role' => 'nullable|string|max:255',
            'testimonials.*.description' => 'nullable|string',
            'testimonials.*.profile_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'testimonials.*.school_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'testimonials.*.city_name' => 'nullable|string|max:255',
            'testimonials.*.school_name' => 'nullable|string|max:255',
        ], [
            'testimonials.*.name.required' => 'The name field is required for all testimonials.',
            'testimonials.*.profile_img.image' => 'Profile image must be an image file.',
            'testimonials.*.school_logo.image' => 'School logo must be an image file.',
        ]);

        if ($request->has('testimonials')) {
            foreach ($request->testimonials as $index => $testimonial) {

                $profileImgName = null;
                $schoolLogoName = null;

                if ($request->hasFile("testimonials.$index.profile_img")) {
                    $img = $request->file("testimonials.$index.profile_img");
                    $profileImgName = time() . '_p_' . $index . '.' . $img->extension();
                    $img->move(public_path('images/testimonials'), $profileImgName);
                }

                if ($request->hasFile("testimonials.$index.school_logo")) {
                    $logo = $request->file("testimonials.$index.school_logo");
                    $schoolLogoName = time() . '_l_' . $index . '.' . $logo->extension();
                    $logo->move(public_path('images/testimonials'), $schoolLogoName);
                }

                Testimonial::create([
                    'name' => $testimonial['name'] ?? null,
                    'role' => $testimonial['role'] ?? null,
                    'description' => $testimonial['description'] ?? null,
                    'profile_img' => $profileImgName,
                    'school_logo' => $schoolLogoName,
                    'city_name' => $testimonial['city_name'] ?? null,
                    'school_name' => $testimonial['school_name'] ?? null,
                ]);
            }
        }

        return back()->with('success', 'Testimonials saved successfully');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'profile_img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'school_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'city_name'   => 'nullable|string|max:255',
            'school_name' => 'nullable|string|max:255',
        ]);

        $data = [
            'name'        => $request->name,
            'role'        => $request->role,
            'description' => $request->description,
            'city_name'   => $request->city_name,
            'school_name' => $request->school_name,
        ];

        if ($request->hasFile('profile_img')) {
            if ($testimonial->profile_img && file_exists(public_path('images/testimonials/' . $testimonial->profile_img))) {
                unlink(public_path('images/testimonials/' . $testimonial->profile_img));
            }
            $img = $request->file('profile_img');
            $name = time() . '_p.' . $img->extension();
            $img->move(public_path('images/testimonials'), $name);
            $data['profile_img'] = $name;
        }

        if ($request->hasFile('school_logo')) {
            if ($testimonial->school_logo && file_exists(public_path('images/testimonials/' . $testimonial->school_logo))) {
                unlink(public_path('images/testimonials/' . $testimonial->school_logo));
            }
            $logo = $request->file('school_logo');
            $name = time() . '_l.' . $logo->extension();
            $logo->move(public_path('images/testimonials'), $name);
            $data['school_logo'] = $name;
        }

        $testimonial->update($data);
        return back()->with('success', 'Testimonial updated successfully');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->profile_img && file_exists(public_path('images/testimonials/' . $testimonial->profile_img))) {
            unlink(public_path('images/testimonials/' . $testimonial->profile_img));
        }

        if ($testimonial->school_logo && file_exists(public_path('images/testimonials/' . $testimonial->school_logo))) {
            unlink(public_path('images/testimonials/' . $testimonial->school_logo));
        }

        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted successfully');
    }
}
