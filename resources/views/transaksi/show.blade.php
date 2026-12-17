
@extends('layouts.keuangan')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')

<style>
    .detail-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 650;
        color: #171717;
    }

    .detail-summary {
        background: #FBF1F1;
        border: 1px solid #EAD5D8;
        border-radius: 12px;
        padding: 24px;
    }

    .detail-summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .detail-label {
        font-size: 13px;
        color: #716164;
        margin-bottom: 6px;
    }

    .detail-type {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .detail-type.income {
        color: #15803D;
        background: #DCFCE7;
    }

    .detail-type.expense {
        color: #B42332;
        background: #FCE7E9;
    }

    .detail-amount {
        font-size: 30px;
        font-weight: 700;
        color: #7A1626;
        margin: 0 0 6px;
        letter-spacing: -1px;
    }

    .detail-date {
        color: #716164;
        font-size: 13px;
    }

    .detail-section {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 22px;
    }

    .detail-section h4 {
        margin: 0 0 18px;
        font-size: 15px;
        font-weight: 650;
        color: #171717;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table tr {
        border-bottom: 1px solid #EEEEEE;
    }

    .detail-table tr:last-child {
        border-bottom: none;
    }

    .detail-table td {
        padding: 14px 10px;
        font-size: 13px;
        vertical-align: top;
        line-height: 1.6;
    }

    .detail-table td:first-child {
        width: 35%;
        color: #737373;
        font-weight: 500;
    }

    .detail-table td:last-child {
        color: #262626;
        font-weight: 500;
    }

    .detail-history {
        padding-left: 20px;
        margin: 0;
    }

    .detail-history li {
        padding: 5px 0;
        font-size: 13px;
        color: #525252;
        line-height: 1.6;
    }

    .detail-notice {
        background: #FBF1F1;
        border: 1px solid #EAD5D8;
        color: #6B3A42;
        padding: 14px 16px;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .detail-image {
        display: block;
        max-width: 100%;
        max-height: 450px;
        object-fit: contain;
        border: 1px solid #E5E5E5;
        border-radius: 10px;
        margin-bottom: 14px;
    }

    .detail-file {
        background: #FAFAFA;
        border: 1px solid #E5E5E5;
        padding: 16px;
        border-radius: 9px;
    }

    .detail-file p {
        color: #525252;
        font-size: 13px;
        margin: 0 0 12px;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    @media (max-width: 600px) {
        .detail-summary,
        .detail-section {
            padding: 17px;
        }

        .detail-amount {
            font-size: 25px;
        }

        .detail-table td {
            padding: 12px 5px;
            font-size: 12px;
        }

        .detail-table td:first-child {
            width: 40%;
        }
    }
</style>

<div class="detail-page">

    {{-- Header --}}
    <div class="detail-header">
        <h3>Detail Transaksi</h3>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Ringkasan Transaksi --}}
    <div class="detail-summary">

        <div class="detail-summary-top">
            <div>
                <div class="detail-label">Jenis Transaksi</div>

                @if($transaksi->jenis == 'pemasukan')
                    <span class="detail-type income">
                        Pemasukan
                    </span>
                @else
                    <span class="detail-type expense">
                        Pengeluaran
                    </span>
                @endif
            </div>

            <div>
                <div class="detail-label">Tanggal Transaksi</div>
                <div style="font-size:13px; font-weight:600; color:#262626;">
                    {{ $transaksi->tanggal->format('d F Y') }}
                </div>
            </div>
        </div>

        <h2 class="detail-amount">
            Rp {{ number_format((float)$transaksi->jumlah, 0, ',', '.') }}
        </h2>

        <div class="detail-date">
            Nominal transaksi tercatat
        </div>

    </div>

    {{-- Informasi Lengkap --}}
    <div class="detail-section">
        <h4>Informasi Transaksi</h4>

        <div style="overflow-x:auto;">
            <table class="detail-table">
                <tbody>
                    <tr>
                        <td>Kategori</td>
                        <td>{{ $transaksi->kategori->nama_kategori ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Kas</td>
                        <td>{{ $transaksi->kas->nama_kas ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Kegiatan</td>
                        <td>{{ $transaksi->kegiatan->nama_kegiatan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Diinput Oleh</td>
                        <td>{{ $transaksi->user->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <td>Sumber / Tujuan Dana</td>
                        <td>{{ $transaksi->sumber_atau_tujuan ?: '-' }}</td>
                    </tr>

                    <tr>
                        <td>Keterangan</td>
                        <td>{{ $transaksi->keterangan ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Perubahan --}}
    @if($transaksi->log->isNotEmpty())
        <div class="detail-section">
            <h4>Riwayat Perubahan</h4>

            <ul class="detail-history">
                @foreach($transaksi->log as $entri)
                    <li>
                        <strong>{{ $entri->created_at->format('d-m-Y H:i') }}</strong>
                        — {{ ucfirst($entri->aksi) }}
                        oleh {{ $entri->user->name ?? '-' }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Bukti Transaksi --}}
    <div class="detail-section">
        <h4>Bukti Transaksi</h4>

        @if(auth()->user()->role === 'anggota')

            <p class="detail-notice">
                Bukti transaksi hanya dapat dilihat oleh Admin dan Bendahara.
            </p>

        @elseif($transaksi->bukti_transaksi)

            @php
                $file = $transaksi->bukti_transaksi;
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            @endphp

            @if(in_array($extension, ['jpg', 'jpeg', 'png']))

                <img
                    src="{{ route('transaksi.bukti', $transaksi) }}"
                    alt="Bukti Transaksi"
                    class="detail-image"
                >

                <a
                    href="{{ route('transaksi.bukti', $transaksi) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn"
                >
                    Lihat Gambar Ukuran Penuh
                </a>

            @elseif($extension === 'pdf')

                <div class="detail-file">
                    <p>
                        Dokumen bukti transaksi tersedia dalam format PDF.
                    </p>

                    <a
                        href="{{ route('transaksi.bukti', $transaksi) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn"
                    >
                        Lihat Bukti PDF
                    </a>
                </div>

            @else

                <p class="detail-notice">
                    Format file bukti tidak dikenali.
                </p>

            @endif

        @else

            <p class="detail-notice">
                Belum ada bukti transaksi yang diunggah.
            </p>

        @endif
    </div>

    {{-- Navigasi --}}
    <div class="detail-actions">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali ke Daftar Transaksi
        </a>
    </div>

</div>

@endsection
