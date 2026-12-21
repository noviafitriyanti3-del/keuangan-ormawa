
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Keuangan Ormawa</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1F1416;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #7A1626;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #7A1626;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .header p {
            margin: 4px 0;
            color: #5C4A4D;
        }

        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h2 {
            font-size: 16px;
            color: #4A1118;
            margin-bottom: 5px;
        }

        .judul p {
            color: #5C4A4D;
        }

        .informasi {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .informasi td {
            padding: 7px;
            border-bottom: 1px solid #E7DED6;
        }

        .informasi td:first-child {
            width: 30%;
            font-weight: bold;
        }

        .ringkasan {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .ringkasan th {
            background: #7A1626;
            color: white;
            padding: 10px;
            text-align: left;
        }

        .ringkasan td {
            padding: 12px 10px;
            border: 1px solid #E7DED6;
        }

        .saldo-awal {
            color: #7A1626;
            font-weight: bold;
        }

        .pemasukan {
            color: #15803D;
            font-weight: bold;
        }

        .pengeluaran {
            color: #C0171F;
            font-weight: bold;
        }

        .saldo-akhir {
            background: #FBF1F1;
            color: #7A1626;
            font-size: 14px;
            font-weight: bold;
        }

        .catatan {
            border: 1px solid #E7DED6;
            padding: 12px;
            margin-top: 20px;
            color: #5C4A4D;
        }

        .ttd {
            width: 100%;
            margin-top: 45px;
            text-align: center;
        }

        .ttd td {
            width: 50%;
            vertical-align: top;
        }

        .garis {
            padding-top: 65px;
            text-decoration: underline;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #756568;
            border-top: 1px solid #E7DED6;
            padding-top: 8px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">

        <h1>KEUANGAN ORMAWA</h1>

        <p>
            Sistem Informasi Pengelolaan Keuangan
            Organisasi Mahasiswa
        </p>

        <p>
            Laporan Keuangan Organisasi Mahasiswa
        </p>

    </div>


    {{-- JUDUL LAPORAN --}}
    <div class="judul">

        <h2>LAPORAN KEUANGAN</h2>

        <p>
            {{ $laporan->judul_laporan }}
        </p>

    </div>


    {{-- INFORMASI LAPORAN --}}
    <h3>Informasi Laporan</h3>

    <table class="informasi">

        <tr>
            <td>Judul Laporan</td>
            <td>{{ $laporan->judul_laporan }}</td>
        </tr>

        <tr>
            <td>Periode Mulai</td>
            <td>
                {{ \Carbon\Carbon::parse($laporan->periode_mulai)->locale('id')->translatedFormat('d M Y') }}
            </td>
        </tr>

        <tr>
            <td>Periode Selesai</td>
            <td>
                {{ \Carbon\Carbon::parse($laporan->periode_selesai)->locale('id')->translatedFormat('d M Y') }}
            </td>
        </tr>

        <tr>
            <td>Kas</td>
            <td>
                {{ $laporan->kas->nama_kas ?? 'Semua Kas' }}
            </td>
        </tr>

        <tr>
            <td>Dibuat Oleh</td>
            <td>
                {{ $laporan->user->name ?? '-' }}
            </td>
        </tr>

        <tr>
            <td>Tanggal Dibuat</td>
            <td>
                {{ $laporan->created_at
                    ? $laporan->created_at->locale('id')->translatedFormat('d M Y H:i')
                    : '-' }}
            </td>
        </tr>

        <tr>
            <td>Status</td>
            <td>
                {{ ucfirst($laporan->status ?? 'draft') }}
            </td>
        </tr>

    </table>


    {{-- RINGKASAN KEUANGAN --}}
    <h3>Ringkasan Keuangan</h3>

    <table class="ringkasan">

        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Saldo Awal</td>
                <td class="saldo-awal">
                    Rp{{ number_format($laporan->saldo_awal, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Total Pemasukan</td>
                <td class="pemasukan">
                    Rp{{ number_format($laporan->total_pemasukan, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Total Pengeluaran</td>
                <td class="pengeluaran">
                    Rp{{ number_format($laporan->total_pengeluaran, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td><strong>Saldo Akhir</strong></td>
                <td class="saldo-akhir">
                    Rp{{ number_format($laporan->saldo_akhir, 0, ',', '.') }}
                </td>
            </tr>

        </tbody>

    </table>

    {{-- RINCIAN TRANSAKSI --}}
    <h3>Rincian Transaksi</h3>

    <table class="ringkasan">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Sumber / Tujuan</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan->transaksi as $transaksi)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->locale('id')->translatedFormat('d M Y') }}</td>
                    <td>{{ ucfirst($transaksi->jenis) }}</td>
                    <td>{{ $transaksi->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $transaksi->sumber_atau_tujuan ?? '-' }}</td>
                    <td>{{ $transaksi->keterangan ?? '-' }}</td>
                    <td>Rp{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- CATATAN --}}
    <div class="catatan">

        <strong>Catatan:</strong>

        <p>
            Laporan ini dibuat berdasarkan data keuangan
            yang tersimpan dalam Sistem Informasi Pengelolaan
            Keuangan Organisasi Mahasiswa.
        </p>

        <p>
            Dokumen ini merupakan hasil pencetakan otomatis
            dari sistem.
        </p>

    </div>


    {{-- TANDA TANGAN --}}
    <table class="ttd">

        <tr>
            <td>
                Mengetahui,<br>
                Ketua Organisasi

                <div class="garis">
                    (................................)
                </div>
            </td>

            <td>
                Dibuat Oleh,<br>
                Bendahara

                <div class="garis">
                    (................................)
                </div>
            </td>
        </tr>

    </table>


    {{-- FOOTER --}}
    <div class="footer">

        Sistem Informasi Keuangan Ormawa |
        Dicetak pada {{ now()->locale('id')->translatedFormat('d M Y H:i') }}

    </div>

</body>
</html>
