<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'banners.*.heading' => 'required|string|max:255',
            'banners.*.description' => 'nullable|string',
            'banners.*.image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'banners.*.heading.required' => 'The heading field is required for all banners.',
            'banners.*.image.required' => 'An image is required for all banners.',
            'banners.*.image.image' => 'The uploaded file must be an image.',
            'banners.*.image.mimes' => 'The image must be a file of type: jpg, jpeg, png.',
            'banners.*.image.max' => 'The image must not be greater than 2MB.',
        ]);

        if ($request->has('banners')) {
            foreach ($request->banners as $index => $banner) {

                $imageName = null;

                if ($request->hasFile("banners.$index.image")) {
                    $image = $request->file("banners.$index.image");
                    $imageName = time() . '_' . $index . '.' . $image->extension();
                    $image->move(public_path('images/banners'), $imageName);
                }

                Banner::create([
                    'heading' => $banner['heading'] ?? null,
                    'description' => $banner['description'] ?? null,
                    'image' => $imageName,
                ]);
            }
        }

        return back()->with('success', 'Saved successfully');
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'heading'     => $request->heading,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && file_exists(public_path('images/banners/' . $banner->image))) {
                unlink(public_path('images/banners/' . $banner->image));
            }
            $img = $request->file('image');
            $imgName = time() . '.' . $img->extension();
            $img->move(public_path('images/banners'), $imgName);
            $data['image'] = $imgName;
        }

        $banner->update($data);
        return back()->with('success', 'Banner updated successfully');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image && file_exists(public_path('images/banners/' . $banner->image))) {
            unlink(public_path('images/banners/' . $banner->image));
        }

        $banner->delete();

        return back()->with('success', 'Banner deleted successfully');
    }
}