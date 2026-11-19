@extends('layouts.keuangan')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="panel">
    <h3>Form Edit Kategori</h3>

    <form action="{{ route('kategori.update', $kategori->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jenis Kategori</label>

            <select name="jenis" class="form-control" required>
                <option value="pemasukan"
                    {{ old('jenis', $kategori->jenis) == 'pemasukan' ? 'selected' : '' }}>
                    Pemasukan
                </option>

                <option value="pengeluaran"
                    {{ old('jenis', $kategori->jenis) == 'pengeluaran' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <button type="submit" class="btn">
            Update Kategori
        </button>

        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection