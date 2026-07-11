@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

@if (session('status'))
    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
@endif

<!-- ============ KARTU RINGKASAN ============ -->
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $gurus->count() }}</h3>
                <p>Total Guru Terdaftar</p>
            </div>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $gurus->where('status', 'diajukan')->count() }}</h3>
                <p>Sudah Mengajukan</p>
            </div>
            <div class="icon"><i class="fas fa-paper-plane"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $gurus->where('status', 'draft')->count() }}</h3>
                <p>Belum Mengajukan</p>
            </div>
            <div class="icon"><i class="fas fa-hourglass-half"></i></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $admins->count() }}</h3>
                <p>Total Admin / Staff</p>
            </div>
            <div class="icon"><i class="fas fa-user-shield"></i></div>
        </div>
    </div>
</div>

<!-- ============ QUICK LINK KE CRUD LANDING PAGE ============ -->
<div class="row">
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-settings.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-sliders-h fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Teks Hero &amp; Umum</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-programs.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-graduation-cap fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Kartu Program</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-moments.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-images fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Galeri / Moments</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-why-points.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Tujuan Kami</h5>
            </div>
        </a>
    </div>
</div>

<!-- ============ DATA GURU YANG MENDAFTAR ============ -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-graduate mr-2"></i>Data Pendaftaran Guru</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No KTP</th>
                    <th>Lulusan</th>
                    <th>Tgl Lahir</th>
                    <th>Keahlian</th>
                    <th>Berkas</th>
                    <th>Status</th>
                    <th>Daftar Pada</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gurus as $i => $guru)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $guru->name }}</td>
                    <td>{{ $guru->email }}</td>
                    <td>{{ $guru->no_ktp }}</td>
                    <td>{{ $guru->lulusan }}</td>
                    <td>{{ $guru->tanggal_lahir?->format('d-m-Y') }}</td>
                    <td>{{ $guru->keahlian ?: '-' }}</td>
                    <td class="text-nowrap">
                        @if($guru->ktp_path)
                            <a href="{{ asset('storage/' . $guru->ktp_path) }}" target="_blank" class="badge badge-info" title="Buka file KTP di tab baru">
                                <i class="fas fa-eye"></i> KTP
                            </a>
                        @else
                            <span class="badge badge-light">KTP</span>
                        @endif
                        @if($guru->ijazah_path)
                            <a href="{{ asset('storage/' . $guru->ijazah_path) }}" target="_blank" class="badge badge-info" title="Buka file Ijazah di tab baru">
                                <i class="fas fa-eye"></i> Ijazah
                            </a>
                        @else
                            <span class="badge badge-light">Ijazah</span>
                        @endif
                    </td>
                    <td>
                        @if($guru->status === 'diterima')
                            <span class="badge badge-success">Diterima</span>
                        @elseif($guru->status === 'ditolak')
                            <span class="badge badge-danger">Ditolak</span>
                        @elseif($guru->status === 'diajukan')
                            <span class="badge badge-info">Diajukan</span>
                        @else
                            <span class="badge badge-secondary">Draft</span>
                        @endif
                    </td>
                    <td>{{ $guru->created_at->format('d-m-Y H:i') }}</td>
                    <td class="text-nowrap">
                        <form action="{{ route('data-guru.accept', $guru) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-xs" title="Terima pendaftar ini">Terima</button>
                        </form>
                        <form action="{{ route('data-guru.reject', $guru) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-xs" title="Tolak pendaftar ini">Tolak</button>
                        </form>
                        <form action="{{ route('data-guru.destroy', $guru) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus data {{ $guru->name }}? Data yang sudah dihapus tidak bisa dikembalikan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" title="Hapus data pendaftar ini">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-3">Belum ada guru yang mendaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ============ DATA ADMIN / STAFF ============ -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-shield mr-2"></i>Data Admin / Staff</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar Pada</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $i => $admin)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        {{ $admin->name }}
                        @if($admin->id === auth()->id())
                            <span class="badge badge-primary">Anda</span>
                        @endif
                    </td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->created_at->format('d-m-Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
