
@extends('layouts.keuangan')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')

{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))
    <div class="panel" style="background:var(--ok-bg); color:var(--muted);">
        {{ session('success') }}
    </div>
@endif

{{-- NOTIFIKASI ERROR --}}
@if($errors->any())
    <div class="panel" style="background:var(--bad-bg); color:var(--danger);">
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

        <div class="filter-grid">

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

        <div class="form-group">
            <label>Jenis Periode</label>
            <select name="jenis_periode" class="form-control">
                @foreach(['mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'semester' => 'Semester', 'kegiatan' => 'Per Kegiatan'] as $nilai => $label)
                    <option value="{{ $nilai }}" {{ $jenisPeriode === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kegiatan (untuk laporan per kegiatan)</label>
            <select name="kegiatan_id" class="form-control">
                <option value="">-- Pilih kegiatan --</option>
                @foreach($daftarKegiatan as $keg)
                    <option value="{{ $keg->id }}"
                            data-mulai="{{ $keg->tanggal_mulai ? \Carbon\Carbon::parse($keg->tanggal_mulai)->toDateString() : '' }}"
                            data-selesai="{{ $keg->tanggal_selesai ? \Carbon\Carbon::parse($keg->tanggal_selesai)->toDateString() : '' }}"
                            {{ $kegiatanTerpilih == $keg->id ? 'selected' : '' }}>{{ $keg->nama_kegiatan }}</option>
                @endforeach
            </select>
        </div>

        </div>

        <button type="submit" class="btn">
            Tampilkan Laporan
        </button>

        <a href="{{ route('laporan.index') }}"
           class="btn btn-secondary">
            Reset
        </a>

    </form>

    {{-- FORM SIMPAN RIWAYAT LAPORAN (Admin dan Bendahara; Anggota baca saja, FR-26) --}}
    @if(auth()->user()->role !== 'anggota')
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

        <input type="hidden" name="jenis_periode" value="{{ $jenisPeriode }}">
        <input type="hidden" name="kegiatan_id" value="{{ $kegiatanTerpilih }}">

        <button type="submit" class="btn">
            Simpan Riwayat Laporan
        </button>

    </form>
    @endif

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
        <p style="color:var(--muted);">
            Saldo Awal
        </p>

        <h2 style="color:var(--heading);">
            Rp{{ number_format($saldoAwal, 0, ',', '.') }}
        </h2>
    </div>

    {{-- PEMASUKAN --}}
    <div class="panel kartu-masuk">
        <p style="color:var(--muted); margin-bottom:6px;">
            Total Pemasukan
        </p>

        <h2 class="nominal masuk besar">
            Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
        </h2>
    </div>

    {{-- PENGELUARAN --}}
    <div class="panel kartu-keluar">
        <p style="color:var(--muted); margin-bottom:6px;">
            Total Pengeluaran
        </p>

        <h2 class="nominal keluar besar">
            Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
        </h2>
    </div>

    {{-- SALDO AKHIR --}}
    <div class="panel">
        <p style="color:var(--muted);">
            Saldo Akhir
        </p>

        <h2 style="color:var(--heading);">
            Rp{{ number_format($saldoAkhir, 0, ',', '.') }}
        </h2>
    </div>

</div>


{{-- RINCIAN TRANSAKSI --}}
<div class="panel">

    <h3>Rincian Transaksi</h3>

    <p style="color:var(--muted); margin-bottom:20px;">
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
                            <span class="nominal {{ $item->jenis == 'pemasukan' ? 'masuk' : 'keluar' }}">Rp{{ number_format((float)$item->jumlah, 0, ',', '.') }}</span>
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

<script>
    // Tanggal laporan terisi otomatis menurut jenis periode; tetap bisa diubah manual.
    (function () {
        const jenis = document.querySelector('select[name=jenis_periode]');
        const mulai = document.querySelector('input[type=date][name=tanggal_mulai]');
        const akhir = document.querySelector('input[type=date][name=tanggal_akhir]');
        const kegiatan = document.querySelector('select[name=kegiatan_id]');
        if (!jenis || !mulai || !akhir || !kegiatan) return;

        const fmt = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        const isi = (a, b) => { mulai.value = fmt(a); akhir.value = fmt(b); };

        function aturTanggal() {
            const acuan = mulai.value ? new Date(mulai.value + 'T00:00:00') : new Date();
            const y = acuan.getFullYear(), m = acuan.getMonth();

            if (jenis.value === 'mingguan') {
                const hari = acuan.getDay() || 7; // Senin = 1
                const awal = new Date(y, m, acuan.getDate() - hari + 1);
                isi(awal, new Date(awal.getFullYear(), awal.getMonth(), awal.getDate() + 6));
            } else if (jenis.value === 'bulanan') {
                isi(new Date(y, m, 1), new Date(y, m + 1, 0));
            } else if (jenis.value === 'semester') {
                isi(m < 6 ? new Date(y, 0, 1) : new Date(y, 6, 1), m < 6 ? new Date(y, 5, 30) : new Date(y, 11, 31));
            } else if (jenis.value === 'kegiatan') {
                const opsi = kegiatan.selectedOptions[0];
                if (opsi && opsi.dataset.mulai && opsi.dataset.selesai) {
                    mulai.value = opsi.dataset.mulai;
                    akhir.value = opsi.dataset.selesai;
                }
            }
        }

        function aturKegiatan() {
            kegiatan.disabled = jenis.value !== 'kegiatan';
        }

        jenis.addEventListener('change', () => { aturKegiatan(); aturTanggal(); });
        kegiatan.addEventListener('change', () => { if (jenis.value === 'kegiatan') aturTanggal(); });
        aturKegiatan();
    })();
</script>

@endsection
