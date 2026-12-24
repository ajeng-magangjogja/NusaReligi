<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        $siteName = Setting::get('site_name', 'Nusa Religi');
        $tagline = Setting::get('tagline', 'Wisata Religi Nusantara');
        return view('admin.settings.edit', compact('whatsapp', 'siteName', 'tagline'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required|string|max:30',
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
        ]);

        Setting::set('whatsapp_number', $request->whatsapp_number);
        Setting::set('site_name', $request->site_name);
        Setting::set('tagline', $request->tagline);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
