<?php

namespace App\Http\Controllers;

use App\Models\LandingGalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingGalleryPhotoController extends Controller
{
    public function index()
    {
        $photos = LandingGalleryPhoto::orderBy('sort_order')->get();
        return view('admin.landing-gallery-photos.index', compact('photos'));
    }

    public function create()
    {
        return view('admin.landing-gallery-photos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'caption'    => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        LandingGalleryPhoto::create([
            'image_path' => $path,
            'caption'    => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('landing-gallery-photos.index')
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(LandingGalleryPhoto $landingGalleryPhoto)
    {
        return view('admin.landing-gallery-photos.edit', ['photo' => $landingGalleryPhoto]);
    }

    public function update(Request $request, LandingGalleryPhoto $landingGalleryPhoto)
    {
        $data = $request->validate([
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'caption'    => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($landingGalleryPhoto->image_path) {
                Storage::disk('public')->delete($landingGalleryPhoto->image_path);
            }
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }

        $landingGalleryPhoto->update([
            'image_path' => $data['image_path'] ?? $landingGalleryPhoto->image_path,
            'caption'    => $data['caption'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('landing-gallery-photos.index')
            ->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(LandingGalleryPhoto $landingGalleryPhoto)
    {
        if ($landingGalleryPhoto->image_path) {
            Storage::disk('public')->delete($landingGalleryPhoto->image_path);
        }

        $landingGalleryPhoto->delete();

        return redirect()->route('landing-gallery-photos.index')
            ->with('success', 'Foto berhasil dihapus.');
    }
}
