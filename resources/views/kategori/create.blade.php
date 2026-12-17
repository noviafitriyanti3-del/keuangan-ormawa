
@extends('layouts.keuangan')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<style>
    .category-form-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .category-form-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 650;
        color: #171717;
    }

    .category-form-header p {
        margin: 7px 0 0;
        color: #737373;
        font-size: 13px;
    }

    .category-form-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 24px;
    }

    .category-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .category-form-group label {
        color: #404040;
        font-size: 13px;
        font-weight: 600;
    }

    .category-form-group input,
    .category-form-group select,
    .category-form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        background: #FFFFFF;
        color: #262626;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .category-form-group input,
    .category-form-group select {
        min-height: 42px;
    }

    .category-form-group textarea {
        min-height: 115px;
        resize: vertical;
    }

    .category-form-group input:focus,
    .category-form-group select:focus,
    .category-form-group textarea:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .10);
    }

    .category-form-group small {
        color: #737373;
        font-size: 12px;
    }

    .category-form-error {
        color: #B42332;
        font-size: 12px;
    }

    .category-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px;
    }

    @media (max-width: 600px) {
        .category-form-card {
            padding: 17px;
        }

        .category-form-actions {
            flex-direction: column;
        }

        .category-form-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="category-form-page">

    {{-- Header --}}
    <div class="category-form-header">
        <h3>Form Tambah Kategori</h3>
        <p>Tambahkan kategori baru untuk mengelompokkan pemasukan dan pengeluaran organisasi.</p>
    </div>

    {{-- Form --}}
    <div class="category-form-card">

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            {{-- Nama Kategori --}}
            <div class="category-form-group">
                <label for="nama_kategori">Nama Kategori</label>

                <input type="text"
                       name="nama_kategori"
                       id="nama_kategori"
                       placeholder="Contoh: Iuran Anggota"
                       value="{{ old('nama_kategori') }}"
                       required>

                @error('nama_kategori')
                    <span class="category-form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Jenis Kategori --}}
            <div class="category-form-group">
                <label for="jenis">Jenis Kategori</label>

                <select name="jenis" id="jenis" required>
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

                @error('jenis')
                    <span class="category-form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="category-form-group">
                <label for="deskripsi">Deskripsi</label>

                <textarea name="deskripsi"
                          id="deskripsi"
                          placeholder="Masukkan deskripsi kategori">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <span class="category-form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="category-form-actions">
                <button type="submit" class="btn">
                    Simpan Kategori
                </button>

                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
