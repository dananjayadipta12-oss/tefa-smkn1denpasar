<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first() ?? new Setting();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'customer_service_name' => 'required|string|max:255',
            'customer_service_whatsapp' => 'required|string|max:255',
            'school_name' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
        ]);

        $setting = Setting::first();
        if (!$setting) {
            $setting = new Setting();
        }

        $setting->fill($request->all());
        $setting->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan web berhasil dikonfigurasi!');
    }
}