@extends('layouts.keuangan')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan')

@section('content')

<div class="panel">
    <h3>Form Edit Kegiatan</h3>
    <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kegiatan._form')
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

@endsection
