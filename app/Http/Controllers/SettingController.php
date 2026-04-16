<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'attendance_start_time' => 'required|string',
            'attendance_late_time' => 'required|string',
            'attendance_end_time' => 'required|string',
            'fonnte_token' => 'nullable|string',
            'whatsapp_message_template' => 'nullable|string',
            'face_match_threshold' => 'required|numeric|min:0.1|max:1.0',
        ]);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, $value ?? '');
        }

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
