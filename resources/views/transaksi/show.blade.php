
@extends('layouts.keuangan')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')

<div class="panel">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
        <h3 style="margin:0;">Detail Transaksi</h3>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Informasi Transaksi --}}
    <div style="background:var(--surface-2); padding:18px; border-radius:10px; margin-bottom:20px;">
        <p style="margin:0 0 8px;">
            <strong>Jenis Transaksi:</strong>

            @if($transaksi->jenis == 'pemasukan')
                <span class="badge badge-income">
                    Pemasukan
                </span>
            @else
                <span class="badge badge-expense">
                    Pengeluaran
                </span>
            @endif
        </p>

        <h2 style="color:var(--heading); margin:10px 0;">
            Rp {{ number_format((float)$transaksi->jumlah, 0, ',', '.') }}
        </h2>

        <small style="color:var(--muted);">
            Transaksi tanggal
            {{ $transaksi->tanggal->format('d F Y') }}
        </small>
    </div>

    {{-- Informasi Lengkap --}}
    <h4>Informasi Transaksi</h4>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border); width:35%;">
                    Kategori
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->kategori->nama_kategori ?? '-' }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    Kas
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->kas->nama_kas ?? '-' }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    Kegiatan
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->kegiatan->nama_kegiatan ?? '-' }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    Diinput Oleh
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->user->name ?? '-' }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    Sumber / Tujuan Dana
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->sumber_atau_tujuan ?: '-' }}
                </td>
            </tr>

            <tr>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    Keterangan
                </td>
                <td style="padding:12px; border-bottom:1px solid var(--border);">
                    {{ $transaksi->keterangan ?: '-' }}
                </td>
            </tr>

        </table>
    </div>

    {{-- Riwayat perubahan (OI-01, NFR-10) --}}
    @if($transaksi->log->isNotEmpty())
        <h4 style="margin-top:25px;">Riwayat Perubahan</h4>
        <ul style="margin-top:8px; padding-left:18px;">
            @foreach($transaksi->log as $entri)
                <li>{{ $entri->created_at->format('d-m-Y H:i') }} — {{ ucfirst($entri->aksi) }} oleh {{ $entri->user->name ?? '-' }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Bukti Transaksi --}}
    <h4 style="margin-top:25px;">Bukti Transaksi</h4>

    @if(auth()->user()->role === 'anggota')
        <p style="color:var(--muted); background:var(--surface-2); padding:15px; border-radius:8px;">
            Bukti transaksi hanya dapat dilihat oleh Admin dan Bendahara.
        </p>

    @elseif($transaksi->bukti_transaksi)

        @php
            $file = $transaksi->bukti_transaksi;
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        @endphp

        @if(in_array($extension, ['jpg', 'jpeg', 'png']))
            <div style="margin-top:12px;">
                <img
                    src="{{ route('transaksi.bukti', $transaksi) }}"
                    alt="Bukti Transaksi"
                    style="max-width:100%; max-height:450px; border-radius:10px; border:1px solid var(--border);"
                >
            </div>

            <div style="margin-top:12px;">
                <a href="{{ route('transaksi.bukti', $transaksi) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn">
                    Lihat Gambar Ukuran Penuh
                </a>
            </div>

        @elseif($extension === 'pdf')
            <div style="background:var(--surface-2); padding:15px; border-radius:8px;">
                <p>Dokumen bukti transaksi tersedia dalam format PDF.</p>

                <a href="{{ route('transaksi.bukti', $transaksi) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn">
                    Lihat Bukti PDF
                </a>
            </div>
        @else
            <p>Format file bukti tidak dikenali.</p>
        @endif

    @else
        <p style="color:var(--muted); background:var(--surface-2); padding:15px; border-radius:8px;">
            Belum ada bukti transaksi yang diunggah.
        </p>
    @endif

    <div style="margin-top:25px;">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali ke Daftar Transaksi
        </a>
    </div>

</div>

@endsection
