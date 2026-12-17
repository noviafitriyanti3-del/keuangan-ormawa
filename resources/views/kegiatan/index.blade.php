
@extends('layouts.keuangan')

@section('title', 'Data Kegiatan')
@section('page-title', 'Data Kegiatan')

@section('content')

<style>
    .kegiatan-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .kegiatan-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 24px;
    }

    .kegiatan-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
    }

    .kegiatan-header h3 {
        margin: 0 0 7px;
        color: #171717;
        font-size: 18px;
        font-weight: 700;
    }

    .kegiatan-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
        line-height: 1.6;
    }

    .kegiatan-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .kegiatan-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        font-size: 13px;
    }

    .kegiatan-table th {
        padding: 13px 14px;
        background: #FAFAFA;
        border-top: 1px solid #E5E5E5;
        border-bottom: 1px solid #E5E5E5;
        color: #525252;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .kegiatan-table td {
        padding: 14px;
        border-bottom: 1px solid #EEEEEE;
        color: #525252;
        vertical-align: middle;
    }

    .kegiatan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .kegiatan-table tbody tr:hover {
        background: #FAFAFA;
    }

    .kegiatan-number {
        color: #A3A3A3 !important;
    }

    .kegiatan-name {
        color: #262626 !important;
        font-weight: 600;
    }

    .kegiatan-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 27px;
        height: 27px;
        padding: 0 7px;
        border-radius: 6px;
        background: #F5F5F5;
        color: #404040;
        font-weight: 600;
    }

    .kegiatan-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .kegiatan-status.aktif {
        background: #DCFCE7;
        color: #166534;
    }

    .kegiatan-status.selesai {
        background: #F5F5F5;
        color: #525252;
    }

    .kegiatan-status.lainnya {
        background: #FCE7F3;
        color: #9D174D;
    }

    .kegiatan-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .kegiatan-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 30px;
        padding: 0 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .kegiatan-btn-edit {
        border: 1px solid #E5E5E5;
        background: #FFFFFF;
        color: #404040;
    }

    .kegiatan-btn-edit:hover {
        border-color: #7A1626;
        color: #7A1626;
    }

    .kegiatan-btn-delete {
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #B91C1C;
    }

    .kegiatan-btn-delete:hover {
        background: #FEE2E2;
    }

    .kegiatan-empty {
        padding: 35px 15px !important;
        color: #737373 !important;
        text-align: center;
        white-space: normal;
    }

    .kegiatan-form-header {
        margin-bottom: 22px;
        padding-bottom: 17px;
        border-bottom: 1px solid #EEEEEE;
    }

    .kegiatan-form-header h3 {
        margin: 0 0 6px;
        color: #171717;
        font-size: 18px;
        font-weight: 700;
    }

    .kegiatan-form-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
    }

    .kegiatan-form-actions {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #EEEEEE;
    }

    .kegiatan-btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 0 18px;
        border: 1px solid #7A1626;
        border-radius: 7px;
        background: #7A1626;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .kegiatan-btn-save:hover {
        background: #4A1118;
    }

    @media (max-width: 600px) {
        .kegiatan-card {
            padding: 18px 14px;
        }

        .kegiatan-header {
            flex-direction: column;
        }

        .kegiatan-form-actions .kegiatan-btn-save {
            width: 100%;
        }
    }
</style>

<div class="kegiatan-page">

    {{-- Daftar Kegiatan --}}
    <div class="kegiatan-card">

        <div class="kegiatan-header">
            <div>
                <h3>Daftar Kegiatan</h3>
                <p>
                    Kelola kegiatan untuk mengelompokkan transaksi
                    dan menyusun laporan keuangan berdasarkan kegiatan.
                </p>
            </div>
        </div>

        <div class="kegiatan-table-wrapper">
            <table class="kegiatan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kegiatan</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                        <th>Transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kegiatan as $item)
                        @php
                            $statusClass = match(strtolower($item->status)) {
                                'aktif' => 'aktif',
                                'selesai' => 'selesai',
                                default => 'lainnya',
                            };
                        @endphp

                        <tr>
                            <td class="kegiatan-number">
                                {{ $loop->iteration }}
                            </td>

                            <td class="kegiatan-name">
                                {{ $item->nama_kegiatan }}
                            </td>

                            <td>
                                {{ $item->tanggal_mulai
                                    ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_selesai
                                    ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="kegiatan-status {{ $statusClass }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="kegiatan-count">
                                    {{ $item->transaksi_count }}
                                </span>
                            </td>

                            <td>
                                <div class="kegiatan-actions">
                                    <a
                                        href="{{ route('kegiatan.edit', $item->id) }}"
                                        class="kegiatan-btn kegiatan-btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('kegiatan.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus kegiatan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="kegiatan-btn kegiatan-btn-delete"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="kegiatan-empty">
                                Belum ada kegiatan. Silakan tambahkan kegiatan
                                melalui formulir di bawah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Form Tambah Kegiatan --}}
    <div class="kegiatan-card">

        <div class="kegiatan-form-header">
            <h3>Tambah Kegiatan</h3>
            <p>Masukkan informasi kegiatan baru organisasi.</p>
        </div>

        <form action="{{ route('kegiatan.store') }}" method="POST">
            @csrf

            @include('kegiatan._form', ['kegiatan' => null])

            <div class="kegiatan-form-actions">
                <button type="submit" class="kegiatan-btn-save">
                    Simpan Kegiatan
                </button>
            </div>
        </form>

    </div>

</div>

@endsection
