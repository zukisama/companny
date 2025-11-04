<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('key')->get();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'items' => 'array',
            'items.*.key' => 'required|string|max:255',
            'items.*.value' => 'nullable',
        ]);

        foreach ($data['items'] ?? [] as $item) {
            Setting::updateOrCreate(['key' => $item['key']], ['value' => $item['value']]);
        }
        return back()->with('ok','Saved');
    }
}
