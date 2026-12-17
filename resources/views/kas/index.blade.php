
@extends('layouts.keuangan')

@section('title', 'Data Kas')
@section('page-title', 'Data Kas')

@section('content')

<style>
    .cash-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .cash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .cash-header h3 {
        margin: 0 0 6px;
        font-size: 19px;
        font-weight: 650;
        color: #171717;
    }

    .cash-header p {
        margin: 0;
        color: #737373;
        font-size: 13px;
    }

    .cash-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        overflow: hidden;
    }

    .cash-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .cash-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .cash-table th {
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

    .cash-table td {
        padding: 15px 16px;
        font-size: 13px;
        color: #404040;
        border-bottom: 1px solid #EEEEEE;
    }

    .cash-table tbody tr:last-child td {
        border-bottom: none;
    }

    .cash-table tbody tr:hover {
        background: #FAFAFA;
    }

    .cash-number {
        width: 55px;
        color: #737373 !important;
    }

    .cash-name {
        color: #171717 !important;
        font-weight: 600;
    }

    .cash-balance {
        color: #7A1626 !important;
        font-weight: 650;
        font-variant-numeric: tabular-nums;
    }

    .cash-description {
        color: #737373 !important;
        white-space: normal;
        min-width: 180px;
        max-width: 280px;
    }

    .cash-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .cash-status.active {
        color: #15803D;
        background: #DCFCE7;
    }

    .cash-status.inactive {
        color: #B42332;
        background: #FCE7E9;
    }

    .cash-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .cash-actions form {
        margin: 0;
    }

    .cash-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #737373 !important;
        white-space: normal;
    }

    .cash-empty strong {
        display: block;
        color: #404040;
        margin-bottom: 5px;
        font-size: 14px;
    }

    @media (max-width: 600px) {
        .cash-header {
            align-items: flex-start;
        }

        .cash-header .btn {
            width: 100%;
            text-align: center;
        }

        .cash-table th,
        .cash-table td {
            padding: 12px;
        }
    }
</style>

<div class="cash-page">

    {{-- Header --}}
    <div class="cash-header">
        <div>
            <h3>Daftar Kas Organisasi</h3>
            <p>Kelola sumber kas dan saldo awal organisasi.</p>
        </div>

        @if(auth()->user()->isBendahara())
            <a href="{{ route('kas.create') }}" class="btn">
                + Tambah Kas
            </a>
        @endif
    </div>

    {{-- Tabel Kas --}}
    <div class="cash-card">
        <div class="cash-table-wrapper">
            <table class="cash-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kas</th>
                        <th>Saldo Awal</th>
                        <th>Keterangan</th>
                        <th>Status</th>

                        @if(auth()->user()->isBendahara())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($kas as $item)
                        <tr>
                            <td class="cash-number">
                                {{ $loop->iteration }}
                            </td>

                            <td class="cash-name">
                                {{ $item->nama_kas }}
                            </td>

                            <td class="cash-balance">
                                Rp {{ number_format((float) $item->saldo_awal, 0, ',', '.') }}
                            </td>

                            <td class="cash-description">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                            <td>
                                @if($item->status_aktif)
                                    <span class="cash-status active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="cash-status inactive">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->isBendahara())
                                <td>
                                    <div class="cash-actions">
                                        <a href="{{ route('kas.edit', $item->id) }}"
                                           class="btn btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('kas.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data kas ini?')">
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
                            <td colspan="{{ auth()->user()->isBendahara() ? 6 : 5 }}"
                                class="cash-empty">
                                <strong>Belum Ada Data Kas</strong>
                                Silakan tambahkan sumber kas organisasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
