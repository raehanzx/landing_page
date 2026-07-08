<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\LandingProgramController;
use App\Http\Controllers\LandingMomentController;
use App\Http\Controllers\LandingWhyPointController;

// ============ HALAMAN LANDING PAGE (publik) ============
Route::get('/', function () {
    $settings = DB::table('landing_settings')->pluck('value', 'key');

    $programs = DB::table('landing_programs')->orderBy('sort_order')->get();
    $moments  = DB::table('landing_moments')->orderBy('sort_order')->get();
    $whyPoints = DB::table('landing_why_points')->orderBy('sort_order')->get();

    return view('welcome', compact('settings', 'programs', 'moments', 'whyPoints'));
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ============ ADMIN CRUD - harus login dulu ============
Route::middleware(['auth'])->group(function () {

    // Settings: cuma bisa lihat & edit (key-nya tetap, tidak bisa tambah/hapus)
    Route::get('landing-settings', [LandingSettingController::class, 'index'])->name('landing-settings.index');
    Route::get('landing-settings/{landingSetting}/edit', [LandingSettingController::class, 'edit'])->name('landing-settings.edit');
    Route::put('landing-settings/{landingSetting}', [LandingSettingController::class, 'update'])->name('landing-settings.update');

    // CRUD penuh: tambah, edit, hapus
    Route::resource('landing-programs', LandingProgramController::class)->except(['show']);
    Route::resource('landing-moments', LandingMomentController::class)->except(['show']);
    Route::resource('landing-why-points', LandingWhyPointController::class)->except(['show']);
});
