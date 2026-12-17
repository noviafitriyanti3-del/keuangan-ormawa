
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
        <p style="color:#5C4A4D;">Pemasukan {{ $namaBulan }}</p>
        <h2 style="color:#15803D;">
            Rp{{ number_format((float)$pemasukanBulanIni, 0, ',', '.') }}
        </h2>
    </div>

    <div class="panel">
        <p style="color:#5C4A4D;">Pengeluaran {{ $namaBulan }}</p>
        <h2 style="color:#C0171F;">
            Rp{{ number_format((float)$pengeluaranBulanIni, 0, ',', '.') }}
        </h2>
    </div>

</div>

{{-- Grafik Pemasukan dan Pengeluaran per Bulan (FR-29) --}}
<div class="panel" style="margin-bottom:20px;">

    <h3 style="margin-bottom:20px;">
        Grafik Pemasukan dan Pengeluaran per Bulan
    </h3>

    <div style="position:relative; height:350px;">
        <canvas id="grafikBulanan"
                role="img"
                aria-label="Grafik garis pemasukan dan pengeluaran per bulan">
        </canvas>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    const dataGrafik = @json($grafik);

    new Chart(document.getElementById('grafikBulanan'), {
        type: 'line',

        data: {
            labels: dataGrafik.map(d => d.bulan),

            datasets: [
                {
                    label: 'Pemasukan',
                    data: dataGrafik.map(d => Number(d.pemasukan)),
                    borderColor: '#15803D',
                    backgroundColor: 'rgba(21, 128, 61, 0.10)',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#15803D',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                },
                {
                    label: 'Pengeluaran',
                    data: dataGrafik.map(d => Number(d.pengeluaran)),
                    borderColor: '#C0171F',
                    backgroundColor: 'rgba(192, 23, 31, 0.08)',
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#C0171F',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp' +
                                new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp' +
                                new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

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
