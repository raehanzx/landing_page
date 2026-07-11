<?php

namespace App\Http\Controllers;

use App\Models\LandingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingSettingController extends Controller
{
    /**
     * Key-key yang isinya berupa FOTO (upload file), bukan teks biasa.
     */
    protected array $imageKeys = ['footer_photo'];

    public function index()
    {
        $settings = LandingSetting::orderBy('key')->get();
        return view('admin.landing-settings.index', [
            'settings'  => $settings,
            'imageKeys' => $this->imageKeys,
        ]);
    }

    public function edit(LandingSetting $landingSetting)
    {
        return view('admin.landing-settings.edit', [
            'setting'  => $landingSetting,
            'isImage'  => in_array($landingSetting->key, $this->imageKeys),
        ]);
    }

    public function update(Request $request, LandingSetting $landingSetting)
    {
        // Kalau ini key foto (misal footer_photo), tangani sebagai upload file
        if (in_array($landingSetting->key, $this->imageKeys)) {
            $request->validate([
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            ]);

            if ($request->hasFile('image')) {
                // hapus file lama kalau itu file upload (bukan path bawaan di public/images)
                if ($landingSetting->value && str_starts_with($landingSetting->value, 'site/')) {
                    Storage::disk('public')->delete($landingSetting->value);
                }

                $path = $request->file('image')->store('site', 'public');
                $landingSetting->update(['value' => $path]);
            }

            return redirect()->route('landing-settings.index')
                ->with('success', 'Foto "' . $landingSetting->key . '" berhasil diperbarui.');
        }

        // Key teks biasa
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
