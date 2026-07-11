<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\LandingProgramController;
use App\Http\Controllers\LandingMomentController;
use App\Http\Controllers\LandingWhyPointController;
use App\Http\Controllers\LandingGalleryPhotoController;
use App\Http\Controllers\GuruAuthController;
use App\Http\Controllers\GuruManagementController;

// ============ HALAMAN LANDING PAGE (publik) ============
Route::get('/', function () {
    $settings = DB::table('landing_settings')->pluck('value', 'key');

    $programs = DB::table('landing_programs')->orderBy('sort_order')->get();
    $moments  = DB::table('landing_moments')->orderBy('sort_order')->get();
    $whyPoints = DB::table('landing_why_points')->orderBy('sort_order')->get();
    $galleryPhotos = DB::table('landing_gallery_photos')->orderBy('sort_order')->get();

    return view('welcome', compact('settings', 'programs', 'moments', 'whyPoints', 'galleryPhotos'));
});

// ============ LOGIN ADMIN/STAFF (guard: web, tabel: users) ============
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// ============ ADMIN CRUD - guard 'web' (tabel users) ============
Route::middleware(['auth'])->group(function () {
    Route::get('landing-settings', [LandingSettingController::class, 'index'])->name('landing-settings.index');
    Route::get('landing-settings/{landingSetting}/edit', [LandingSettingController::class, 'edit'])->name('landing-settings.edit');
    Route::put('landing-settings/{landingSetting}', [LandingSettingController::class, 'update'])->name('landing-settings.update');

    Route::resource('landing-programs', LandingProgramController::class)->except(['show']);
    Route::resource('landing-moments', LandingMomentController::class)->except(['show']);
    Route::resource('landing-why-points', LandingWhyPointController::class)->except(['show']);
    Route::resource('landing-gallery-photos', LandingGalleryPhotoController::class)->except(['show']);

    // Aksi admin terhadap pendaftar guru
    Route::post('data-guru/{guru}/terima', [GuruManagementController::class, 'accept'])->name('data-guru.accept');
    Route::post('data-guru/{guru}/tolak', [GuruManagementController::class, 'reject'])->name('data-guru.reject');
    Route::delete('data-guru/{guru}', [GuruManagementController::class, 'destroy'])->name('data-guru.destroy');
});

// ============ GURU - guard 'guru' (tabel gurus, TERPISAH dari admin) ============
Route::get('/daftar-guru', [GuruAuthController::class, 'showRegisterForm'])->name('guru.register.form');
Route::post('/daftar-guru', [GuruAuthController::class, 'register'])->name('guru.register');

Route::get('/guru/login', [GuruAuthController::class, 'showLoginForm'])->name('guru.login.form');
Route::post('/guru/login', [GuruAuthController::class, 'login'])->name('guru.login');
Route::post('/guru/logout', [GuruAuthController::class, 'logout'])->name('guru.logout');

Route::middleware(['auth:guru'])->group(function () {
    Route::get('/guru/dashboard', [GuruAuthController::class, 'dashboard'])->name('guru.dashboard');
    Route::post('/guru/upload-ktp', [GuruAuthController::class, 'uploadKtp'])->name('guru.upload-ktp');
    Route::post('/guru/upload-ijazah', [GuruAuthController::class, 'uploadIjazah'])->name('guru.upload-ijazah');
    Route::post('/guru/keahlian', [GuruAuthController::class, 'saveKeahlian'])->name('guru.keahlian');
    Route::post('/guru/pengajuan', [GuruAuthController::class, 'submitPengajuan'])->name('guru.pengajuan');
});
