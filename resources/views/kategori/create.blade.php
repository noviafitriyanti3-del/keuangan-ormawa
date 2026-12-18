@extends('layouts.keuangan')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="panel">
    <h3>Form Tambah Kategori</h3>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   placeholder="Contoh: Iuran Anggota"
                   value="{{ old('nama_kategori') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jenis Kategori</label>

            <select name="jenis" class="form-control" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="pemasukan"
                    {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>
                    Pemasukan
                </option>
                <option value="pengeluaran"
                    {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Kategori
        </button>

        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection