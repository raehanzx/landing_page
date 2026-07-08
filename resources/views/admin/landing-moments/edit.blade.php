@extends('layouts.admin')

@section('title', 'Edit Moment')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Moment</h3>
    </div>

    <form action="{{ route('landing-moments.update', $moment) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.landing-moments._form', ['moment' => $moment])
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-moments.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
