<?php

namespace App\Http\Controllers;

use App\Models\LandingSetting;
use Illuminate\Http\Request;

class LandingSettingController extends Controller
{
    public function index()
    {
        $settings = LandingSetting::orderBy('key')->get();
        return view('admin.landing-settings.index', compact('settings'));
    }

    public function edit(LandingSetting $landingSetting)
    {
        return view('admin.landing-settings.edit', ['setting' => $landingSetting]);
    }

    public function update(Request $request, LandingSetting $landingSetting)
    {
        $request->validate([
            'value' => 'nullable|string',
        ]);

        $landingSetting->update([
            'value' => $request->input('value'),
        ]);

        return redirect()->route('landing-settings.index')
            ->with('success', 'Berhasil memperbarui "' . $landingSetting->key . '".');
    }
}
