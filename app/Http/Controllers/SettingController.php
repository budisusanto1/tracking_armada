<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Display settings page
     */
    public function index()
    {
        $settings = Setting::getAllGrouped();
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string',
        ]);

        foreach ($request->settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            
            if ($setting) {
                $oldValue = $setting->value;
                $setting->update(['value' => $value]);
                
                // Log the change
                ActivityLogService::log(
                    'setting_update',
                    "Updated setting: {$setting->label}",
                    null,
                    [
                        'setting_key' => $key,
                        'old_value' => $oldValue,
                        'new_value' => $value
                    ]
                );
            }
        }

        // Clear settings cache
        Setting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui');
    }

    /**
     * Store new setting
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:settings,key',
            'value' => 'nullable|string',
            'type' => 'required|in:string,integer,boolean,json,file',
            'group' => 'required|string',
            'label' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $setting = Setting::create($request->all());

        ActivityLogService::log(
            'setting_create',
            "Created new setting: {$setting->label}",
            $setting
        );

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan baru berhasil ditambahkan');
    }

    /**
     * Delete setting
     */
    public function destroy(Setting $setting)
    {
        $settingName = $setting->label;
        $setting->delete();

        ActivityLogService::log(
            'setting_delete',
            "Deleted setting: {$settingName}",
            $setting
        );

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil dihapus');
    }
}
