@extends('layouts.keuangan')

@section('title', 'Tambah Kas')
@section('page-title', 'Tambah Kas')

@section('content')

<div class="panel">
    <h3>Form Tambah Kas</h3>

    <form action="{{ route('kas.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kas</label>
            <input type="text"
                   name="nama_kas"
                   class="form-control"
                   placeholder="Contoh: Kas Utama Himatika"
                   value="{{ old('nama_kas') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Saldo Awal (Rp)</label>
            <input type="number"
                   name="saldo_awal"
                   class="form-control"
                   min="0"
                   step="0.01"
                   placeholder="Contoh: 500000"
                   value="{{ old('saldo_awal', 0) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"
                      placeholder="Keterangan kas">{{ old('keterangan') }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Kas
        </button>

        <a href="{{ route('kas.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection