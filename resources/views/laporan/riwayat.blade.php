
@extends('layouts.keuangan')

@section('title', 'Riwayat Laporan')
@section('page-title', 'Riwayat Laporan')

@section('content')

{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))
    <div class="panel" style="
        background:#dcfce7;
        color:#166534;
        padding:15px;
        margin-bottom:20px;
        border-radius:10px;
    ">
        {{ session('success') }}
    </div>
@endif

{{-- NOTIFIKASI ERROR --}}
@if($errors->any())
    <div class="panel" style="
        background:#fee2e2;
        color:#991b1b;
        padding:15px;
        margin-bottom:20px;
        border-radius:10px;
    ">
        <strong>Terjadi kesalahan:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


{{-- KONTEN RIWAYAT LAPORAN --}}
<div class="panel">

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:20px;
    ">

        <div>
            <h3 style="color:#4A1118; margin-bottom:5px;">
                Riwayat Laporan Keuangan
            </h3>

            <p style="color:#5C4A4D; margin:0;">
                Daftar laporan keuangan yang pernah disimpan.
            </p>
        </div>

        <a href="{{ route('laporan.index') }}"
           class="btn"
           style="
                background:#7A1626;
                color:white;
                padding:10px 18px;
                border-radius:8px;
                text-decoration:none;
           ">
            + Buat Laporan
        </a>

    </div>


    {{-- TABEL RIWAYAT LAPORAN --}}
    <div style="overflow-x:auto;">

        <table class="table" style="width:100%;">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Laporan</th>
                    <th>Periode</th>
                    <th>Kas</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                    <th>Saldo Akhir</th>
                    <th>Pembuat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($laporan as $item)

                    <tr>

                        {{-- NOMOR --}}
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        {{-- JUDUL LAPORAN --}}
                        <td>
                            <strong>
                                {{ $item->judul_laporan }}
                            </strong>
                        </td>

                        {{-- PERIODE --}}
                        <td>
                            {{ \Carbon\Carbon::parse($item->periode_mulai)->format('d-m-Y') }}

                            <br>

                            <span style="color:#5C4A4D;">
                                sampai
                            </span>

                            <br>

                            {{ \Carbon\Carbon::parse($item->periode_selesai)->format('d-m-Y') }}
                        </td>

                        {{-- KAS --}}
                        <td>
                            {{ $item->kas->nama_kas ?? 'Semua Kas' }}
                        </td>

                        {{-- TOTAL PEMASUKAN --}}
                        <td style="color:#15803D;">
                            <strong>
                                Rp{{ number_format($item->total_pemasukan, 0, ',', '.') }}
                            </strong>
                        </td>

                        {{-- TOTAL PENGELUARAN --}}
                        <td style="color:#C0171F;">
                            <strong>
                                Rp{{ number_format($item->total_pengeluaran, 0, ',', '.') }}
                            </strong>
                        </td>

                        {{-- SALDO AKHIR --}}
                        <td>
                            <strong style="color:#7A1626;">
                                Rp{{ number_format($item->saldo_akhir, 0, ',', '.') }}
                            </strong>
                        </td>

                        {{-- PEMBUAT LAPORAN --}}
                        <td>
                            {{ $item->user->name ?? '-' }}
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($item->status == 'draft')

                                <span style="
                                    background:#fef3c7;
                                    color:#92400e;
                                    padding:5px 10px;
                                    border-radius:20px;
                                    font-size:12px;
                                ">
                                    Draft
                                </span>

                            @elseif($item->status == 'selesai')

                                <span style="
                                    background:#dcfce7;
                                    color:#166534;
                                    padding:5px 10px;
                                    border-radius:20px;
                                    font-size:12px;
                                ">
                                    Selesai
                                </span>

                            @else

                                {{ ucfirst($item->status) }}

                            @endif
                        </td>

                        {{-- TOMBOL AKSI --}}
                        <td>
                            <a
                                href="{{ route('laporan.show', $item->id) }}"
                                style="
                                    display:inline-block;
                                    background:#7A1626;
                                    color:white;
                                    padding:8px 14px;
                                    border-radius:7px;
                                    text-decoration:none;
                                    font-size:13px;
                                    white-space:nowrap;
                                "
                            >
                                Lihat Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10"
                            style="
                                text-align:center;
                                padding:30px;
                                color:#5C4A4D;
                            ">

                            <div style="margin-bottom:10px;">
                                Belum ada riwayat laporan.
                            </div>

                            <a href="{{ route('laporan.index') }}"
                               style="
                                    color:#7A1626;
                                    font-weight:bold;
                                    text-decoration:none;
                               ">
                                Buat laporan sekarang
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- JUMLAH LAPORAN --}}
    <div style="
        margin-top:20px;
        color:#5C4A4D;
        font-size:14px;
    ">
        Total laporan tersimpan:
        <strong>{{ $laporan->count() }} laporan</strong>
    </div>

</div>

@endsection
