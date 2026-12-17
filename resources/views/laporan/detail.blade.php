
@extends('layouts.keuangan')

@section('title', 'Detail Laporan Keuangan')

@section('content')
<style>
    .laporan-detail {
        color: #1F1416;
    }

    .laporan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .laporan-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-laporan {
        display: inline-block;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-kembali {
        background: #F3E8E8;
        color: #7A1626;
    }

    .btn-pdf {
        background: #7A1626;
        color: white;
    }

    .btn-cetak {
        background: #D4B896;
        color: #4A1118;
    }

    .laporan-card {
        background: white;
        border: 1px solid #E7DED6;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .laporan-judul {
        color: #7A1626;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .laporan-subjudul {
        color: #5C4A4D;
        margin-bottom: 20px;
    }

    .laporan-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .laporan-info {
        padding: 15px;
        background: #FAF7F5;
        border-radius: 8px;
    }

    .laporan-info small {
        display: block;
        color: #5C4A4D;
        margin-bottom: 7px;
    }

    .laporan-info strong {
        color: #1F1416;
    }

    .laporan-ringkasan {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .ringkasan-item {
        padding: 18px;
        border-radius: 10px;
        background: #FBF1F1;
    }

    .ringkasan-item small {
        display: block;
        color: #5C4A4D;
        margin-bottom: 8px;
    }

    .ringkasan-item strong {
        font-size: 17px;
        color: #7A1626;
        overflow-wrap: anywhere;
    }

    @media (max-width: 768px) {
        .laporan-ringkasan {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .laporan-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body {
            background: white !important;
        }

        .sidebar,
        .navbar,
        header,
        footer,
        .laporan-actions,
        .btn-laporan {
            display: none !important;
        }

        .laporan-detail {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .laporan-card {
            border: 1px solid #ddd;
            box-shadow: none;
            break-inside: avoid;
        }

        .laporan-ringkasan {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="laporan-detail">

    <div class="laporan-header">
        <div>
            <h2>Detail Laporan Keuangan</h2>
            <p>Informasi lengkap laporan keuangan organisasi.</p>
        </div>

        <div class="laporan-actions">
            <a href="{{ route('laporan.riwayat') }}"
               class="btn-laporan btn-kembali">
                Kembali
            </a>

            @if(! auth()->user()->isAnggota())
            <a href="{{ route('laporan.pdf', $laporan->id) }}"
               class="btn-laporan btn-pdf">
                Download PDF
            </a>
            @endif

            <button type="button"
                    onclick="window.print()"
                    class="btn-laporan btn-cetak">
                Cetak Laporan
            </button>
        </div>
    </div>

    <div class="laporan-card">
        <h3 class="laporan-judul">
            {{ $laporan->judul_laporan }}
        </h3>

        <p class="laporan-subjudul">
            Laporan Keuangan Organisasi Mahasiswa
        </p>

        <div class="laporan-grid">
            <div class="laporan-info">
                <small>Periode Mulai</small>
                <strong>
                    {{ \Carbon\Carbon::parse($laporan->periode_mulai)->format('d-m-Y') }}
                </strong>
            </div>

            <div class="laporan-info">
                <small>Periode Selesai</small>
                <strong>
                    {{ \Carbon\Carbon::parse($laporan->periode_selesai)->format('d-m-Y') }}
                </strong>
            </div>

            <div class="laporan-info">
                <small>Kas</small>
                <strong>{{ $laporan->kas->nama_kas ?? '-' }}</strong>
            </div>

            <div class="laporan-info">
                <small>Pembuat Laporan</small>
                <strong>{{ $laporan->user->name ?? '-' }}</strong>
            </div>

            <div class="laporan-info">
                <small>Status Laporan</small>
                <strong>{{ ucfirst($laporan->status ?? 'draft') }}</strong>
            </div>

            <div class="laporan-info">
                <small>Tanggal Dibuat</small>
                <strong>
                    {{ $laporan->created_at
                        ? $laporan->created_at->format('d-m-Y H:i')
                        : '-' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="laporan-card">
        <h3 class="laporan-judul">Ringkasan Keuangan</h3>

        <div class="laporan-ringkasan">
            <div class="ringkasan-item">
                <small>Saldo Awal</small>
                <strong>
                    Rp {{ number_format($laporan->saldo_awal ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ringkasan-item">
                <small>Total Pemasukan</small>
                <strong>
                    Rp {{ number_format($laporan->total_pemasukan ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ringkasan-item">
                <small>Total Pengeluaran</small>
                <strong>
                    Rp {{ number_format($laporan->total_pengeluaran ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ringkasan-item">
                <small>Saldo Akhir</small>
                <strong>
                    Rp {{ number_format($laporan->saldo_akhir ?? 0, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

</div>
@endsection
