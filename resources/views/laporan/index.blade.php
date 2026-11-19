
@extends('layouts.keuangan')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')

{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))
    <div class="panel" style="background:#dcfce7; color:#166534;">
        {{ session('success') }}
    </div>
@endif

{{-- NOTIFIKASI ERROR --}}
@if($errors->any())
    <div class="panel" style="background:#fee2e2; color:#991b1b;">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FILTER LAPORAN --}}
<div class="panel">

    <h3>Filter Laporan</h3>

    <form action="{{ route('laporan.index') }}" method="GET">

        <div class="form-group">
            <label>Tanggal Mulai</label>

            <input
                type="date"
                name="tanggal_mulai"
                class="form-control"
                value="{{ $tanggalMulai }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Tanggal Akhir</label>

            <input
                type="date"
                name="tanggal_akhir"
                class="form-control"
                value="{{ $tanggalAkhir }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Pilih Kas</label>

            <select name="kas_id" class="form-control">

                <option value="">Semua Kas</option>

                @foreach($daftarKas as $item)
                    <option
                        value="{{ $item->id }}"
                        {{ $kasTerpilih == $item->id ? 'selected' : '' }}
                    >
                        {{ $item->nama_kas }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn">
            Tampilkan Laporan
        </button>

        <a href="{{ route('laporan.index') }}"
           class="btn btn-secondary">
            Reset
        </a>

    </form>

    {{-- FORM SIMPAN RIWAYAT LAPORAN --}}
    <form
        action="{{ route('laporan.store') }}"
        method="POST"
        style="margin-top:20px;"
    >

        @csrf

        <input
            type="hidden"
            name="tanggal_mulai"
            value="{{ $tanggalMulai }}"
        >

        <input
            type="hidden"
            name="tanggal_akhir"
            value="{{ $tanggalAkhir }}"
        >

        <input
            type="hidden"
            name="kas_id"
            value="{{ $kasTerpilih }}"
        >

        <button type="submit" class="btn">
            Simpan Riwayat Laporan
        </button>

    </form>

</div>


{{-- RINGKASAN KEUANGAN --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));
    gap:15px;
    margin-bottom:20px;
">

    {{-- SALDO AWAL --}}
    <div class="panel">
        <p style="color:#5C4A4D;">
            Saldo Awal
        </p>

        <h2 style="color:#7A1626;">
            Rp{{ number_format($saldoAwal, 0, ',', '.') }}
        </h2>
    </div>

    {{-- PEMASUKAN --}}
    <div class="panel">
        <p style="color:#5C4A4D;">
            Total Pemasukan
        </p>

        <h2 style="color:#15803D;">
            Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
        </h2>
    </div>

    {{-- PENGELUARAN --}}
    <div class="panel">
        <p style="color:#5C4A4D;">
            Total Pengeluaran
        </p>

        <h2 style="color:#C0171F;">
            Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
        </h2>
    </div>

    {{-- SALDO AKHIR --}}
    <div class="panel">
        <p style="color:#5C4A4D;">
            Saldo Akhir
        </p>

        <h2 style="color:#7A1626;">
            Rp{{ number_format($saldoAkhir, 0, ',', '.') }}
        </h2>
    </div>

</div>


{{-- RINCIAN TRANSAKSI --}}
<div class="panel">

    <h3>Rincian Transaksi</h3>

    <p style="color:#5C4A4D; margin-bottom:20px;">
        Periode:

        {{ date('d-m-Y', strtotime($tanggalMulai)) }}

        sampai

        {{ date('d-m-Y', strtotime($tanggalAkhir)) }}
    </p>

    <div style="overflow-x:auto;">

        <table class="table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Kas</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->keterangan ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kas->nama_kas ?? '-' }}
                        </td>

                        <td>
                            @if($item->jenis == 'pemasukan')

                                <span class="badge badge-income">
                                    Pemasukan
                                </span>

                            @else

                                <span class="badge badge-expense">
                                    Pengeluaran
                                </span>

                            @endif
                        </td>

                        <td>
                            Rp{{ number_format((float)$item->jumlah, 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            style="text-align:center; padding:25px;">

                            Tidak ada transaksi pada periode ini.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- RINGKASAN BERDASARKAN KATEGORI --}}
<div class="panel">

    <h3>Ringkasan Berdasarkan Kategori</h3>

    <div style="overflow-x:auto;">

        <table class="table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ringkasanKategori as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $item['nama_kategori'] }}
                        </td>

                        <td>
                            {{ ucfirst($item['jenis']) }}
                        </td>

                        <td>
                            Rp{{ number_format($item['total'], 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4"
                            style="text-align:center; padding:25px;">

                            Belum ada ringkasan kategori.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
