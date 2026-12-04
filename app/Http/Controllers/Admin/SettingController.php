<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request, ActivityLogger $logger)
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        foreach ($data['settings'] as $key => $value) {
            $existing = SystemSetting::where('key', $key)->first();
            SystemSetting::set($key, $value ?? '', $existing?->group ?? 'general', $existing?->type ?? 'string');
        }

        if ($request->hasFile('logo')) {
            $current = SystemSetting::get('platform_logo');
            if ($current && Storage::disk('public')->exists($current)) {
                Storage::disk('public')->delete($current);
            }
            $path = $request->file('logo')->store('branding', 'public');
            SystemSetting::set('platform_logo', $path, 'general');
        }

        $logger->log('platform.settings.updated', 'Platform settings updated', null);

        return back()->with('success', 'Platform settings saved.');
    }
}
