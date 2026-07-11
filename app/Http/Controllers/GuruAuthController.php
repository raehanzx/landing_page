<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GuruAuthController extends Controller
{
    public function __construct()
    {
        // Semua method di sini pakai guard 'guru' (session terpisah dari admin),
        // KECUALI form daftar, proses daftar, form login, dan proses login.
        $this->middleware('auth:guru')->except([
            'showRegisterForm', 'register', 'showLoginForm', 'login',
        ]);
    }

    /**
     * Halaman daftar guru (banner landing page + form di bawahnya).
     */
    public function showRegisterForm()
    {
        $settings = DB::table('landing_settings')->pluck('value', 'key');

        return view('guru.register', compact('settings'));
    }

    /**
     * Proses simpan pendaftaran guru baru, lalu otomatis login (guard: guru).
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_ktp'        => 'required|string|max:30',
            'lulusan'       => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'email'         => 'required|email|unique:gurus,email',
            'password'      => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain atau login.',
        ]);

        $guru = Guru::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password'      => Hash::make($data['password']),
            'alamat'        => $data['alamat'],
            'no_ktp'        => $data['no_ktp'],
            'lulusan'       => $data['lulusan'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'status'        => 'draft',
        ]);

        Auth::guard('guru')->login($guru);

        return redirect()->route('guru.dashboard');
    }

    /**
     * Form login khusus guru.
     */
    public function showLoginForm()
    {
        return view('guru.login');
    }

    /**
     * Proses login guru (guard: guru, tabel: gurus).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('guru')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('guru.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('guru')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guru.login.form');
    }

    /**
     * Dashboard guru setelah login/daftar.
     */
    public function dashboard()
    {
        $guru = Auth::guard('guru')->user();

        return view('guru.dashboard', compact('guru'));
    }

    public function uploadKtp(Request $request)
    {
        $request->validate([
            'ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $guru = Auth::guard('guru')->user();
        $path = $request->file('ktp')->store('guru/ktp', 'public');
        $guru->update(['ktp_path' => $path]);

        return back()->with('success', 'KTP berhasil diupload.');
    }

    public function uploadIjazah(Request $request)
    {
        $request->validate([
            'ijazah' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $guru = Auth::guard('guru')->user();
        $path = $request->file('ijazah')->store('guru/ijazah', 'public');
        $guru->update(['ijazah_path' => $path]);

        return back()->with('success', 'Ijazah berhasil diupload.');
    }

    public function saveKeahlian(Request $request)
    {
        $request->validate([
            'keahlian' => 'required|string',
        ]);

        $guru = Auth::guard('guru')->user();
        $guru->update(['keahlian' => $request->input('keahlian')]);

        return back()->with('success', 'Keahlian berhasil disimpan.');
    }

    public function submitPengajuan()
    {
        $guru = Auth::guard('guru')->user();

        if (!$guru->ktp_path || !$guru->ijazah_path || !$guru->keahlian) {
            return back()->with('error', 'Lengkapi Upload KTP, Upload Ijazah, dan Isi Keahlian terlebih dahulu sebelum mengajukan.');
        }

        $guru->update(['status' => 'diajukan']);

        return back()->with('success', 'Pengajuan berhasil dikirim. Tim kami akan menghubungi Anda selanjutnya.');
    }
}
