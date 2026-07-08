<?php

namespace App\Http\Controllers;

use App\Models\LandingWhyPoint;
use Illuminate\Http\Request;

class LandingWhyPointController extends Controller
{
    public function index()
    {
        $whyPoints = LandingWhyPoint::orderBy('sort_order')->get();
        return view('admin.landing-why-points.index', compact('whyPoints'));
    }

    public function create()
    {
        return view('admin.landing-why-points.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'number'      => 'required|string|max:4',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        LandingWhyPoint::create($data);

        return redirect()->route('landing-why-points.index')
            ->with('success', 'Poin baru berhasil ditambahkan.');
    }

    public function edit(LandingWhyPoint $landingWhyPoint)
    {
        return view('admin.landing-why-points.edit', ['point' => $landingWhyPoint]);
    }

    public function update(Request $request, LandingWhyPoint $landingWhyPoint)
    {
        $data = $request->validate([
            'number'      => 'required|string|max:4',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $landingWhyPoint->update($data);

        return redirect()->route('landing-why-points.index')
            ->with('success', 'Poin berhasil diperbarui.');
    }

    public function destroy(LandingWhyPoint $landingWhyPoint)
    {
        $landingWhyPoint->delete();

        return redirect()->route('landing-why-points.index')
            ->with('success', 'Poin berhasil dihapus.');
    }
}
