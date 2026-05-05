<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;

class ModuleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'modules.*.heading'     => 'required|string|max:255',
            'modules.*.description' => 'nullable|string',
            'modules.*.slug'        => 'required|string|max:255',
            'modules.*.image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'modules.*.features'    => 'nullable|array',
            'modules.*.features.*'  => 'nullable|string|max:255',
        ], [
            'modules.*.heading.required' => 'The heading field is required for all modules.',
            'modules.*.slug.required'    => 'The slug field is required for all modules.',
            'modules.*.image.image'      => 'The uploaded file must be an image.',
            'modules.*.image.mimes'      => 'The image must be a file of type: jpg, jpeg, png, webp.',
            'modules.*.image.max'        => 'The image must not be greater than 2MB.',
        ]);

        if ($request->has('modules')) {
            foreach ($request->modules as $index => $module) {
                $imageName = null;

                if ($request->hasFile("modules.$index.image")) {
                    $image = $request->file("modules.$index.image");
                    $imageName = time() . '_' . $index . '.' . $image->extension();
                    $image->move(public_path('images/modules'), $imageName);
                }

                $features = array_values(array_filter(
                    $module['features'] ?? [],
                    fn($f) => !empty(trim($f))
                ));

                Module::create([
                    'heading'     => $module['heading'],
                    'description' => $module['description'] ?? null,
                    'features'    => $features ?: null,
                    'slug'        => $module['slug'],
                    'image'       => $imageName,
                ]);
            }
        }

        return back()->with('success', 'Module saved successfully');
    }

    public function update(Request $request, Module $module)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'description' => 'nullable|string',
            'slug'        => 'required|string|max:255|unique:modules,slug,' . $module->id,
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'features'    => 'nullable|array',
            'features.*'  => 'nullable|string|max:255',
        ]);

        $data = [
            'heading'     => $request->heading,
            'description' => $request->description,
            'slug'        => $request->slug,
            'features'    => array_values(array_filter($request->features ?? [], fn($f) => !empty(trim($f)))) ?: null,
        ];

        if ($request->hasFile('image')) {
            if ($module->image && file_exists(public_path('images/modules/' . $module->image))) {
                unlink(public_path('images/modules/' . $module->image));
            }
            $img = $request->file('image');
            $imgName = time() . '.' . $img->extension();
            $img->move(public_path('images/modules'), $imgName);
            $data['image'] = $imgName;
        }

        $module->update($data);
        return back()->with('success', 'Module updated successfully');
    }

    public function destroy(Module $module)
    {
        if ($module->image && file_exists(public_path('images/modules/' . $module->image))) {
            unlink(public_path('images/modules/' . $module->image));
        }

        $module->delete();

        return back()->with('success', 'Module deleted successfully');
    }
}
