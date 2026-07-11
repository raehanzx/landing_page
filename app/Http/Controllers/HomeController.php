<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard (khusus admin/staff).
     * Menampilkan juga daftar guru yang mendaftar & daftar akun admin/staff,
     * supaya admin bisa memantau siapa saja yang sudah daftar.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $gurus  = Guru::latest()->get();
        $admins = User::latest()->get();

        return view('home', compact('gurus', 'admins'));
    }
}
