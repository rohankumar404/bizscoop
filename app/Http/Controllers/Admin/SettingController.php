<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        $seoWarnings = app(\App\Services\SeoService::class)->healthWarnings();
        return view('admin.settings.index', compact('settings', 'seoWarnings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method');

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            
            if (!$setting) continue;

            if ($setting->type === 'image' && $request->hasFile($key)) {
                if ($setting->value) {
                    Storage::disk('public')->delete($setting->value);
                }
                $path = $request->file($key)->store('settings', 'public');
                $setting->update(['value' => $path]);
            } else {
                $setting->update(['value' => $value]);
            }
        }

        Cache::forget('global_settings');
        Cache::forget('seo_canonical_base');

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    public function removeValue($key)
    {
        $setting = Setting::where('key', $key)->firstOrFail();
        
        if ($setting->type === 'image' && $setting->value) {
            Storage::disk('public')->delete($setting->value);
        }
        
        $setting->update(['value' => null]);
        
        Cache::forget('global_settings');
        Cache::forget('seo_canonical_base');
        
        return redirect()->back()->with('success', ucfirst(str_replace('_', ' ', $key)) . ' removed successfully.');
    }

    public function clearCache()
    {
        Cache::flush();
        return redirect()->back()->with('success', 'Application cache cleared.');
    }
}
