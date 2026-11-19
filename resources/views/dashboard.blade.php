@extends('layouts.keuangan')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Sambutan --}}
<div class="panel"
     style="background:#7A1626; color:white; padding:30px; margin-bottom:25px;">

    <h2 style="color:white; margin-bottom:8px;">
        Selamat Datang, {{ auth()->user()->name }}!
    </h2>

    <p style="color:white; margin:0;">
        Selamat datang di Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa.
    </p>
</div>

{{-- Ringkasan Keuangan --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:20px;
    margin-bottom:25px;
">

    <div class="panel">
        <p style="color:#5C4A4D;">Total Saldo Kas</p>

        <h2 style="color:#7A1626;">
            Rp{{ number_format((float)$totalSaldoKas, 0, ',', '.') }}
        </h2>
    </div>

    <div class="panel">
        <p style="color:#5C4A4D;">Total Pemasukan</p>

        <h2 style="color:#15803D;">
            Rp{{ number_format((float)$totalPemasukan, 0, ',', '.') }}
        </h2>
    </div>

    <div class="panel">
        <p style="color:#5C4A4D;">Total Pengeluaran</p>

        <h2 style="color:#C0171F;">
            Rp{{ number_format((float)$totalPengeluaran, 0, ',', '.') }}
        </h2>
    </div>

</div>

{{-- Transaksi Terbaru --}}
<div class="panel">

    <h3 style="margin-bottom:20px;">
        Transaksi Terbaru
    </h3>

    <div style="overflow-x:auto;">
        <table class="table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksiTerbaru as $item)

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
                        <td colspan="6" style="text-align:center; padding:25px;">
                            Belum ada data transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('transaksi.index') }}" class="btn">
            Lihat Semua Transaksi
        </a>
    </div>

</div>

@endsection