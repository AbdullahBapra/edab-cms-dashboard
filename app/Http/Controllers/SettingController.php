<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::instance();
        return view('cms.pages.general-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'     => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'footer_text'   => 'nullable|string|max:500',
            'logo'          => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        $settings = Setting::instance();

        $data = [
            'site_name'     => $request->site_name,
            'contact_email' => $request->contact_email,
            'footer_text'   => $request->footer_text ?? '',
        ];

        if ($request->hasFile('logo')) {
            if ($settings->logo && file_exists(public_path('images/settings/' . $settings->logo))) {
                unlink(public_path('images/settings/' . $settings->logo));
            }
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->extension();
            $file->move(public_path('images/settings'), $filename);
            $data['logo'] = $filename;
        }

        $settings->update($data);

        return back()->with('success', 'Settings saved successfully.');
    }
}
