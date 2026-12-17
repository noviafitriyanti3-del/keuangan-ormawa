
@extends('layouts.keuangan')

@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('content')

<div class="panel">

    {{-- HEADER HALAMAN --}}
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
            <h3>Daftar Transaksi Keuangan</h3>
            <p style="color:#5C4A4D; font-size:13px;">
                Catat dan pantau seluruh pemasukan serta pengeluaran organisasi.
            </p>
        </div>

        @if(auth()->user()->role === 'bendahara')
            <a href="{{ route('transaksi.create') }}" class="btn">
                + Tambah Transaksi
            </a>
        @endif
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div style="background:#DCFCE7; color:#166534; padding:12px 15px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div style="background:#FEE2E2; color:#991B1B; padding:12px 15px; border-radius:8px; margin-bottom:15px;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div style="background:#FBF1F1; padding:20px; border-radius:10px; margin-bottom:20px;">

        <h4 style="margin-bottom:15px; color:#7A1626;">
            Filter dan Pencarian Transaksi
        </h4>

        <form action="{{ route('transaksi.index') }}" method="GET">

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px;">

                {{-- PENCARIAN --}}
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:13px;">
                        Kata Kunci
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari keterangan atau kategori..."
                        class="form-control"
                        style="width:100%; padding:10px; border:1px solid #E7DED6; border-radius:6px;"
                    >
                </div>

                {{-- JENIS TRANSAKSI --}}
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:13px;">
                        Jenis Transaksi
                    </label>

                    <select
                        name="jenis"
                        class="form-control"
                        style="width:100%; padding:10px; border:1px solid #E7DED6; border-radius:6px;"
                    >
                        <option value="">Semua Jenis</option>

                        <option value="pemasukan"
                            {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                {{-- KATEGORI --}}
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:13px;">
                        Kategori
                    </label>

                    <select
                        name="kategori_id"
                        class="form-control"
                        style="width:100%; padding:10px; border:1px solid #E7DED6; border-radius:6px;"
                    >
                        <option value="">Semua Kategori</option>

                        @foreach($kategoris as $kategori)
                            <option
                                value="{{ $kategori->id }}"
                                {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}
                            >
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TANGGAL MULAI --}}
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:13px;">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                        class="form-control"
                        style="width:100%; padding:10px; border:1px solid #E7DED6; border-radius:6px;"
                    >
                </div>

                {{-- TANGGAL SELESAI --}}
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:13px;">
                        Tanggal Selesai
                    </label>

                    <input
                        type="date"
                        name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                        class="form-control"
                        style="width:100%; padding:10px; border:1px solid #E7DED6; border-radius:6px;"
                    >
                </div>

            </div>

            {{-- TOMBOL FILTER --}}
            <div style="display:flex; gap:10px; margin-top:15px; flex-wrap:wrap;">

                <button type="submit" class="btn">
                    Cari Transaksi
                </button>

                <a href="{{ route('transaksi.index') }}"
                   class="btn"
                   style="background:#D4B896; color:#4A1118;">
                    Reset Filter
                </a>

            </div>

        </form>
    </div>

    {{-- INFORMASI HASIL --}}
    <div style="margin-bottom:15px; color:#5C4A4D; font-size:13px;">
        Menampilkan
        <strong>{{ $transaksis->count() }}</strong>
        transaksi pada halaman ini.

        Total hasil pencarian:
        <strong>{{ $transaksis->total() }}</strong> transaksi.
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div style="overflow-x:auto;">

        <table class="table">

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
                        <td>
                            {{ $transaksis->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $item->tanggal->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->sumber_atau_tujuan ?? '-' }}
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
                            Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($item->bukti_transaksi)
                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}"
                                   target="_blank">
                                    Lihat Bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                {{-- DETAIL TRANSAKSI --}}
                                <a href="{{ route('transaksi.show', $item->id) }}"
                                   class="btn">
                                    Detail
                                </a>

                                {{-- EDIT DAN HAPUS KHUSUS BENDAHARA --}}
                                @if(auth()->user()->role === 'bendahara')

                                    <a href="{{ route('transaksi.edit', $item->id) }}"
                                       class="btn btn-warning">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('transaksi.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Hapus
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" style="text-align:center; padding:25px;">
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
