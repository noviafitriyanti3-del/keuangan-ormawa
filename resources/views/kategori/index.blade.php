
@extends('layouts.keuangan')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

<style>
    .category-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .category-header h3 {
        margin: 0 0 6px;
        font-size: 19px;
        font-weight: 650;
        color: #171717;
    }

    .category-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
    }

    .category-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        overflow: hidden;
    }

    .category-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .category-table th {
        padding: 13px 16px;
        background: #FAFAFA;
        color: #737373;
        font-size: 11px;
        font-weight: 650;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #E5E5E5;
    }

    .category-table td {
        padding: 15px 16px;
        font-size: 13px;
        color: #404040;
        border-bottom: 1px solid #EEEEEE;
    }

    .category-table tbody tr:last-child td {
        border-bottom: none;
    }

    .category-table tbody tr:hover {
        background: #FAFAFA;
    }

    .category-number {
        color: #737373 !important;
        width: 55px;
    }

    .category-name {
        color: #171717 !important;
        font-weight: 600;
    }

    .category-description {
        color: #737373 !important;
        white-space: normal;
        min-width: 180px;
        max-width: 300px;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .category-badge.income {
        color: #15803D;
        background: #DCFCE7;
    }

    .category-badge.expense {
        color: #B42332;
        background: #FCE7E9;
    }

    .category-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .category-actions form {
        margin: 0;
    }

    .category-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #737373 !important;
        white-space: normal;
    }

    .category-empty strong {
        display: block;
        color: #404040;
        margin-bottom: 5px;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .category-header {
            align-items: flex-start;
        }

        .category-header .btn {
            width: 100%;
            text-align: center;
        }

        .category-table th,
        .category-table td {
            padding: 12px;
        }
    }
</style>

<div class="category-page">

    {{-- Header --}}
    <div class="category-header">
        <div>
            <h3>Daftar Kategori Keuangan</h3>
            <p>Kelola kategori pemasukan dan pengeluaran organisasi.</p>
        </div>

        @if(auth()->user()->isBendahara())
            <a href="{{ route('kategori.create') }}" class="btn">
                + Tambah Kategori
            </a>
        @endif
    </div>

    {{-- Tabel Kategori --}}
    <div class="category-card">
        <div class="category-table-wrapper">
            <table class="category-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Jenis</th>
                        <th>Deskripsi</th>

                        @if(auth()->user()->isBendahara())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategoris as $kategori)
                        <tr>
                            <td class="category-number">
                                {{ $loop->iteration }}
                            </td>

                            <td class="category-name">
                                {{ $kategori->nama_kategori }}
                            </td>

                            <td>
                                @if($kategori->jenis == 'pemasukan')
                                    <span class="category-badge income">
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="category-badge expense">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>

                            <td class="category-description">
                                {{ $kategori->deskripsi ?? '-' }}
                            </td>

                            @if(auth()->user()->isBendahara())
                                <td>
                                    <div class="category-actions">
                                        <a href="{{ route('kategori.edit', $kategori->id) }}"
                                           class="btn btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isBendahara() ? 5 : 4 }}"
                                class="category-empty">
                                <strong>Belum Ada Kategori</strong>
                                Silakan tambahkan kategori keuangan baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
