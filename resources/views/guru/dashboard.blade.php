@extends('layouts.guru')

@section('title', 'LOGIN BERHASIL')

@section('content')

@if($guru->status === 'diterima')
    <div class="alert alert-success">
        <h4 class="mb-1"><i class="fas fa-check-circle mr-2"></i>Anda Diterima</h4>
        Selamat! Pendaftaran Anda sebagai guru sudah diterima oleh admin. Tim kami akan menghubungi Anda untuk langkah selanjutnya.
    </div>
@elseif($guru->status === 'ditolak')
    <div class="alert alert-danger">
        <h4 class="mb-1"><i class="fas fa-times-circle mr-2"></i>Anda Ditolak</h4>
        Mohon maaf, pendaftaran Anda sebagai guru belum bisa kami terima saat ini.
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title text-white"><i class="fas fa-check-circle mr-2"></i>LOGIN BERHASIL</h3>
            </div>
            <div class="card-body">
                Selamat datang, <strong>{{ $guru->name }}</strong>. Lengkapi berkas di bawah ini untuk menyelesaikan pendaftaran sebagai guru.

                <div class="mt-3">
                    @if($guru->status === 'diterima')
                        <span class="badge badge-success p-2">Status: Diterima</span>
                    @elseif($guru->status === 'ditolak')
                        <span class="badge badge-danger p-2">Status: Ditolak</span>
                    @elseif($guru->status === 'diajukan')
                        <span class="badge badge-info p-2">Status: Pengajuan Terkirim</span>
                    @else
                        <span class="badge badge-secondary p-2">Status: Belum Diajukan</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
    <!-- Upload KTP -->
   <div class="col-md-4 d-flex">
    <div class="card w-100 d-flex flex-column">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-id-card mr-2"></i>Upload KTP</h3>
        </div>
        <form action="{{ route('guru.upload-ktp') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column h-100">
            @csrf
            <div class="card-body flex-grow-1">
                @if($guru->ktp_path)
                    <p class="text-success mb-2"><i class="fas fa-check-circle"></i> KTP sudah diupload.
                        <a href="{{ asset('storage/' . $guru->ktp_path) }}" target="_blank">Lihat file</a>
                    </p>
                @else
                    <p class="text-muted mb-2">Belum ada file diupload.</p>
                @endif
                <div class="form-group">
                    <input type="file" name="ktp" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    @error('ktp')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="card-footer bg-transparent mt-auto">
                <button type="submit" class="btn btn-primary btn-block">Upload KTP</button>
            </div>
        </form>
    </div>
</div>

    <!-- Upload Ijazah -->
<div class="col-md-4 d-flex">
    <div class="card w-100 d-flex flex-column">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-graduation-cap mr-2"></i>Upload Ijazah</h3>
        </div>
        <form action="{{ route('guru.upload-ijazah') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column h-100">
            @csrf
            <div class="card-body flex-grow-1">
                @if($guru->ijazah_path)
                    <p class="text-success mb-2"><i class="fas fa-check-circle"></i> Ijazah sudah diupload.
                        <a href="{{ asset('storage/' . $guru->ijazah_path) }}" target="_blank">Lihat file</a>
                    </p>
                @else
                    <p class="text-muted mb-2">Belum ada file diupload.</p>
                @endif
                <div class="form-group">
                    <input type="file" name="ijazah" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    @error('ijazah')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="card-footer bg-transparent mt-auto">
                <button type="submit" class="btn btn-primary btn-block">Upload Ijazah</button>
            </div>
        </form>
    </div>
</div>

<!--Upload Keahlian-->
<div class="col-md-4 d-flex">
    <div class="card w-100 d-flex flex-column">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-star mr-2"></i>Isi Keahlian</h3>
        </div>
        <form action="{{ route('guru.keahlian') }}" method="POST" class="d-flex flex-column h-100">
            @csrf
            <div class="card-body flex-grow-1">
                @if($guru->keahlian)
                    <p class="text-success mb-2"><i class="fas fa-check-circle"></i> Keahlian sudah disimpan.</p>
                    @else
                    <p class="text-muted mb-2">Belum ada file diupload.</p>
                @endif
                <div class="form-group">
                    <textarea name="keahlian" rows="3" class="form-control" placeholder="Contoh: Tahsin, Tajwid, Tahfidz Juz 30">{{ old('keahlian', $guru->keahlian) }}</textarea>
                    @error('keahlian')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="card-footer bg-transparent mt-auto">
                <button type="submit" class="btn btn-primary btn-block">Simpan Keahlian</button>
            </div>
        </form>
    </div>
</div>
    
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                @if(in_array($guru->status, ['diterima', 'ditolak']))
                    <p class="text-muted mb-0">Pengajuan Anda sudah diputuskan oleh admin, tidak bisa diajukan ulang dari sini.</p>
                @else
                    <form action="{{ route('guru.pengajuan') }}" method="POST" onsubmit="return confirm('Kirim pengajuan sekarang?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg px-5" {{ $guru->status === 'diajukan' ? 'disabled' : '' }}>
                            <i class="fas fa-paper-plane mr-2"></i>
                            {{ $guru->status === 'diajukan' ? 'Pengajuan Sudah Terkirim' : 'Pengajuan' }}
                        </button>
                    </form>
                    <p class="text-muted mt-2 mb-0" style="font-size:0.85rem;">
                        Pastikan KTP, Ijazah, dan Keahlian sudah diisi sebelum menekan tombol Pengajuan.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
