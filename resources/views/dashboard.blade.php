
@extends('layouts.keuangan')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<style>
    .dashboard-welcome {
        background: #7A1626;
        color: #fff;
        padding: 28px 30px;
        border-radius: 18px;
        margin-bottom: 24px;
    }

    .dashboard-welcome h2 {
        color: #fff;
        font-size: 23px;
        font-weight: 650;
        margin: 0 0 8px;
        letter-spacing: -0.5px;
    }

    .dashboard-welcome p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    .dashboard-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 16px;
        padding: 22px;
        min-width: 0;
        transition: border-color .2s, transform .2s;
    }

    .summary-card:hover {
        border-color: #d4b896;
        transform: translateY(-2px);
    }

    .summary-label {
        color: #737373;
        font-size: 13px;
        font-weight: 500;
        margin: 0 0 13px;
    }

    .summary-value {
        color: #171717;
        font-size: clamp(19px, 2vw, 25px);
        font-weight: 700;
        letter-spacing: -0.7px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .summary-value.income {
        color: #15803d;
    }

    .summary-value.expense {
        color: #7A1626;
    }

    .dashboard-section {
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .section-heading h3 {
        color: #171717;
        font-size: 16px;
        font-weight: 650;
        margin: 0;
        letter-spacing: -0.2px;
    }

    .section-caption {
        color: #737373;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .chart-wrapper {
        position: relative;
        height: 320px;
        width: 100%;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .dashboard-table th {
        background: #fafafa;
        color: #737373;
        font-size: 11px;
        font-weight: 650;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 13px 15px;
        text-align: left;
        border-top: 1px solid #e5e5e5;
        border-bottom: 1px solid #e5e5e5;
    }

    .dashboard-table td {
        color: #404040;
        font-size: 13px;
        padding: 15px;
        border-bottom: 1px solid #eeeeee;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tbody tr:hover {
        background: #fafafa;
    }

    .transaction-description {
        color: #171717;
        font-weight: 550;
    }

    .transaction-amount {
        color: #171717;
        font-weight: 650;
    }

    .transaction-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .transaction-badge.income {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .transaction-badge.expense {
        color: #7A1626;
        background: #fff1f2;
        border: 1px solid #fecdd3;
    }

    .dashboard-empty {
        text-align: center;
        color: #737373;
        padding: 35px 15px !important;
    }

    .dashboard-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }

    .dashboard-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #7A1626;
        color: #fff;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s;
    }

    .dashboard-link:hover {
        background: #4A1118;
        color: #fff;
    }

    @media (max-width: 768px) {
        .dashboard-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-welcome {
            padding: 23px;
        }

        .dashboard-section {
            padding: 18px;
        }

        .chart-wrapper {
            height: 270px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .summary-card {
            padding: 18px;
        }

        .dashboard-welcome h2 {
            font-size: 20px;
        }

        .section-heading h3 {
            font-size: 15px;
        }

        .chart-wrapper {
            height: 240px;
        }

        .dashboard-table th,
        .dashboard-table td {
            padding: 12px;
        }
    }
</style>

{{-- Sambutan --}}
<div class="dashboard-welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p>
        Selamat datang di Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa.
    </p>
</div>

{{-- Ringkasan Keuangan --}}
<div class="dashboard-summary">

    <div class="summary-card">
        <p class="summary-label">Total Saldo Kas</p>
        <h2 class="summary-value">
            Rp{{ number_format((float) $totalSaldoKas, 0, ',', '.') }}
        </h2>
    </div>

    <div class="summary-card">
        <p class="summary-label">Pemasukan {{ $namaBulan }}</p>
        <h2 class="summary-value income">
            Rp{{ number_format((float) $pemasukanBulanIni, 0, ',', '.') }}
        </h2>
    </div>

    <div class="summary-card">
        <p class="summary-label">Pengeluaran {{ $namaBulan }}</p>
        <h2 class="summary-value expense">
            Rp{{ number_format((float) $pengeluaranBulanIni, 0, ',', '.') }}
        </h2>
    </div>

</div>

{{-- Grafik Keuangan --}}
<div class="dashboard-section">

    <div class="section-heading">
        <div>
            <h3>Grafik Keuangan</h3>
            <p class="section-caption">
                Perbandingan pemasukan dan pengeluaran setiap bulan
            </p>
        </div>
    </div>

    <div class="chart-wrapper">
        <canvas
            id="grafikBulanan"
            role="img"
            aria-label="Grafik pemasukan dan pengeluaran per bulan">
        </canvas>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('grafikBulanan');

        if (!canvas || typeof Chart === 'undefined') return;

        const dataGrafik = @json($grafik);

        new Chart(canvas, {
            type: 'line',

            data: {
                labels: dataGrafik.map(d => d.bulan),

                datasets: [
                    {
                        label: 'Pemasukan',
                        data: dataGrafik.map(d => Number(d.pemasukan)),
                        borderColor: '#15803D',
                        backgroundColor: 'rgba(21, 128, 61, 0.06)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#15803D',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Pengeluaran',
                        data: dataGrafik.map(d => Number(d.pengeluaran)),
                        borderColor: '#7A1626',
                        backgroundColor: 'rgba(122, 22, 38, 0.05)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#7A1626',
                        pointBorderColor: '#fff',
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
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 7,
                            boxHeight: 7,
                            padding: 18,
                            color: '#525252',
                            font: {
                                size: 11,
                                family: 'Arial'
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#171717',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp' +
                                    new Intl.NumberFormat('id-ID')
                                        .format(context.parsed.y);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#737373',
                            font: {
                                size: 10
                            },
                            callback: function(value) {
                                return 'Rp' +
                                    new Intl.NumberFormat('id-ID')
                                        .format(value);
                            }
                        }
                    },

                    x: {
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#737373',
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    });
</script>

{{-- Transaksi Terbaru --}}
<div class="dashboard-section">

    <div class="section-heading">
        <div>
            <h3>Transaksi Terbaru</h3>
            <p class="section-caption">
                Daftar transaksi keuangan yang terakhir dicatat
            </p>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="dashboard-table">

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

                        <td class="transaction-description">
                            {{ $item->keterangan ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            @if($item->jenis == 'pemasukan')
                                <span class="transaction-badge income">
                                    Pemasukan
                                </span>
                            @else
                                <span class="transaction-badge expense">
                                    Pengeluaran
                                </span>
                            @endif
                        </td>

                        <td class="transaction-amount">
                            Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="dashboard-empty">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="dashboard-footer">
        <a href="{{ route('transaksi.index') }}" class="dashboard-link">
            Lihat Semua Transaksi
            <span aria-hidden="true">→</span>
        </a>
    </div>

</div>

@endsection
