<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Support\Facades\Storage;

class GuruManagementController extends Controller
{
    public function __construct()
    {
        // Halaman ini dilihat lewat dashboard admin (guard 'web'), jadi cukup 'auth' biasa
        $this->middleware('auth');
    }

    /**
     * Admin menerima pendaftaran guru.
     */
    public function accept(Guru $guru)
    {
        $guru->update(['status' => 'diterima']);

        return back()->with('success', "Pendaftaran {$guru->name} berhasil diterima.");
    }

    /**
     * Admin menolak pendaftaran guru.
     */
    public function reject(Guru $guru)
    {
        $guru->update(['status' => 'ditolak']);

        return back()->with('success', "Pendaftaran {$guru->name} ditolak.");
    }

    /**
     * Admin menghapus data pendaftar guru (beserta file KTP/Ijazah-nya).
     */
    public function destroy(Guru $guru)
    {
        if ($guru->ktp_path) {
            Storage::disk('public')->delete($guru->ktp_path);
        }
        if ($guru->ijazah_path) {
            Storage::disk('public')->delete($guru->ijazah_path);
        }

        $nama = $guru->name;
        $guru->delete();

        return back()->with('success', "Data pendaftar {$nama} berhasil dihapus.");
    }
}
