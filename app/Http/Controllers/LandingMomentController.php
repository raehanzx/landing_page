<?php

namespace App\Http\Controllers;

use App\Models\LandingMoment;
use Illuminate\Http\Request;

class LandingMomentController extends Controller
{
    public function index()
    {
        $moments = LandingMoment::orderBy('sort_order')->get();
        return view('admin.landing-moments.index', compact('moments'));
    }

    public function create()
    {
        return view('admin.landing-moments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'caption'    => 'required|string',
            'art_type'   => 'required|integer|in:1,2,3',
            'sort_order' => 'nullable|integer',
        ]);

        LandingMoment::create($data);

        return redirect()->route('landing-moments.index')
            ->with('success', 'Moment baru berhasil ditambahkan.');
    }

    public function edit(LandingMoment $landingMoment)
    {
        return view('admin.landing-moments.edit', ['moment' => $landingMoment]);
    }

    public function update(Request $request, LandingMoment $landingMoment)
    {
        $data = $request->validate([
            'caption'    => 'required|string',
            'art_type'   => 'required|integer|in:1,2,3',
            'sort_order' => 'nullable|integer',
        ]);

        $landingMoment->update($data);

        return redirect()->route('landing-moments.index')
            ->with('success', 'Moment berhasil diperbarui.');
    }

    public function destroy(LandingMoment $landingMoment)
    {
        $landingMoment->delete();

        return redirect()->route('landing-moments.index')
            ->with('success', 'Moment berhasil dihapus.');
    }
}
