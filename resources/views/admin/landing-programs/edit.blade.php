@extends('layouts.admin')

@section('title', 'Edit Program')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Program</h3>
    </div>

    <form action="{{ route('landing-programs.update', $program) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.landing-programs._form', ['program' => $program])
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-programs.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
