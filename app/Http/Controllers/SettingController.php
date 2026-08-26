<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;

class SettingController extends Controller
{
    public function settings()
    {
        $data = Settings::find(1);
        $analytics = '';
        if ($data && $data->where('key', 'analytics')->exists()){
            $analytics = $data->where('key', 'analytics')->first()->value;
        }
        $clarity = '';
        if ($data && $data->where('key', 'clarity')->exists()){
            $clarity = $data->where('key', 'clarity')->first()->value;
        }
        $facebookpixel = '';
        if ($data && $data->where('key', 'facebookpixel')->exists()){
            $facebookpixel = $data->where('key', 'facebookpixel')->first()->value;
        }
        return view('admin.settings.setting-view',compact('analytics','clarity','facebookpixel'));
    }
    public function updateSettings(Request $request)
    {
        $settings = $request->input('settings');

        try {
            foreach ($settings as $key => $value) {
                // Find the setting by key or create a new one if it doesn't exist
                $setting = Settings::updateOrCreate(['key' => $key], ['value' => $value]);
            }
            return response()->json(['success' => true, 'message' => 'Settings updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update settings: ' . $e->getMessage()]);
        }
    }
}
