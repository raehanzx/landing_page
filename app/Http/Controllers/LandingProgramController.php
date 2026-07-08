<?php

namespace App\Http\Controllers;

use App\Models\LandingProgram;
use Illuminate\Http\Request;

class LandingProgramController extends Controller
{
    public function index()
    {
        $programs = LandingProgram::orderBy('sort_order')->get();
        return view('admin.landing-programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.landing-programs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'icon'        => 'nullable|string|max:10',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        LandingProgram::create($data);

        return redirect()->route('landing-programs.index')
            ->with('success', 'Program baru berhasil ditambahkan.');
    }

    public function edit(LandingProgram $landingProgram)
    {
        return view('admin.landing-programs.edit', ['program' => $landingProgram]);
    }

    public function update(Request $request, LandingProgram $landingProgram)
    {
        $data = $request->validate([
            'icon'        => 'nullable|string|max:10',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $landingProgram->update($data);

        return redirect()->route('landing-programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(LandingProgram $landingProgram)
    {
        $landingProgram->delete();

        return redirect()->route('landing-programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }
}
