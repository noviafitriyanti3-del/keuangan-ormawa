@extends('layouts.keuangan')

@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('content')

<style>
    .filter-box { background: var(--background); padding: 20px; border-radius: 14px; margin-bottom: 20px; }
    .filter-toggle { display: none; }
    .trx-tabel td.tgl { white-space: nowrap; }

    @media (max-width: 639px) {
        .filter-box { padding: 12px; }
        .filter-box h4 { display: none; }
        .filter-toggle { display: block; width: 100%; }
        .filter-box form { display: none; margin-top: 12px; }
        .filter-box.buka form { display: block; }

        .trx-tabel, .trx-tabel tbody, .trx-tabel tr, .trx-tabel td { display: block; width: 100%; min-width: 0; }
        .trx-tabel thead { display: none; }
        .trx-tabel tr { border: 1px solid var(--border); border-radius: 14px; padding: 10px 12px; margin-bottom: 12px; }
        .trx-tabel td[data-label] { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 5px 0; border: 0; text-align: right; }
        .trx-tabel td[data-label]::before { content: attr(data-label); color: var(--muted); font-size: 12px; text-align: left; }
        .trx-tabel td.no, .trx-tabel td.sama { display: none; }
        .trx-tabel .actions { justify-content: flex-end; flex-wrap: wrap; }
    }
</style>

<div class="panel">

    {{-- HEADER HALAMAN --}}
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
            <h3>Daftar Transaksi Keuangan</h3>
            <p style="color:var(--muted); font-size:13px;">
                Catat dan pantau seluruh pemasukan serta pengeluaran organisasi.
            </p>
        </div>

        @if(auth()->user()->role === 'bendahara')
            <a href="{{ route('transaksi.create') }}" class="btn">+ Tambah Transaksi</a>
        @endif
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div style="background:var(--ok-bg); color:var(--muted); padding:12px 15px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div style="background:var(--bad-bg); color:var(--danger); padding:12px 15px; border-radius:8px; margin-bottom:15px;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div class="filter-box {{ request()->anyFilled(['search', 'jenis', 'kategori_id', 'tanggal_mulai', 'tanggal_selesai']) ? 'buka' : '' }}">

        <h4 style="margin-bottom:15px; color:var(--heading);">Filter dan Pencarian Transaksi</h4>

        <button type="button" class="btn btn-secondary filter-toggle" onclick="this.parentElement.classList.toggle('buka')">
            Filter dan Pencarian
        </button>

        <form action="{{ route('transaksi.index') }}" method="GET">

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px;">

                <div>
                    <label for="search" style="display:block; margin-bottom:6px; font-size:13px;">Kata Kunci</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari keterangan atau kategori..." class="form-control">
                </div>

                <div>
                    <label for="jenis" style="display:block; margin-bottom:6px; font-size:13px;">Jenis Transaksi</label>
                    <select id="jenis" name="jenis" class="form-control">
                        <option value="">Semua Jenis</option>
                        <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label for="kategori_id" style="display:block; margin-bottom:6px; font-size:13px;">Kategori</label>
                    <select id="kategori_id" name="kategori_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tanggal_mulai" style="display:block; margin-bottom:6px; font-size:13px;">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control">
                </div>

                <div>
                    <label for="tanggal_selesai" style="display:block; margin-bottom:6px; font-size:13px;">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control">
                </div>

            </div>

            <div style="display:flex; gap:10px; margin-top:15px; flex-wrap:wrap;">
                <button type="submit" class="btn">Cari Transaksi</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Reset Filter</a>
            </div>

        </form>
    </div>

    {{-- INFORMASI HASIL --}}
    <div style="margin-bottom:15px; color:var(--muted); font-size:13px;">
        Menampilkan <strong>{{ $transaksis->count() }}</strong> transaksi pada halaman ini.
        Total hasil pencarian: <strong>{{ $transaksis->total() }}</strong> transaksi.
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div style="overflow-x:auto;">

        <table class="table trx-tabel">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Sumber / Tujuan</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Kas</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksis as $item)

                    <tr>
                        <td class="no">{{ $transaksis->firstItem() + $loop->index }}</td>
                        <td class="tgl" data-label="Tanggal">{{ $item->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                        <td data-label="Sumber / Tujuan">{{ $item->sumber_atau_tujuan ?? '-' }}</td>
                        <td data-label="Keterangan" class="{{ $item->keterangan === $item->sumber_atau_tujuan ? 'sama' : '' }}">{{ $item->keterangan ?? '-' }}</td>
                        <td data-label="Kategori">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td data-label="Kas">{{ $item->kas->nama_kas ?? '-' }}</td>
                        <td data-label="Jenis">
                            @if($item->jenis == 'pemasukan')
                                <span class="badge badge-income">Pemasukan</span>
                            @else
                                <span class="badge badge-expense">Pengeluaran</span>
                            @endif
                        </td>
                        <td data-label="Jumlah">
                            <span class="nominal {{ $item->jenis == 'pemasukan' ? 'masuk' : 'keluar' }}">{{ $item->jenis == 'pemasukan' ? '+' : '-' }}Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}</span>
                        </td>
                        <td data-label="Bukti">
                            @if($item->bukti_transaksi)
                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank">Lihat Bukti</a>
                            @else
                                -
                            @endif
                        </td>
                        <td data-label="Aksi">
                            <div class="actions">
                                <a href="{{ route('transaksi.show', $item->id) }}" class="btn">Detail</a>

                                @if(auth()->user()->role === 'bendahara')
                                    <a href="{{ route('transaksi.edit', $item->id) }}" class="btn btn-warning">Edit</a>

                                    <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="10" style="text-align:center; padding:25px;">
                            Tidak ada transaksi yang sesuai dengan pencarian.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div style="margin-top:20px;">
        {{ $transaksis->withQueryString()->links() }}
    </div>

</div>

@endsection