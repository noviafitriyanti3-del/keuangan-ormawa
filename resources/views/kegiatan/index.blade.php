@extends('layouts.keuangan')

@section('title', 'Data Kegiatan')
@section('page-title', 'Data Kegiatan')

@section('content')

<div class="panel">
    <h3>Daftar Kegiatan</h3>
    <p style="color:var(--muted); margin-bottom:16px;">Kegiatan dipakai untuk mengelompokkan transaksi dan membuat laporan per kegiatan.</p>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kegiatan</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Status</th>
                    <th>Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kegiatan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->nama_kegiatan }}</strong></td>
                        <td>{{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') : '-' }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>{{ $item->transaksi_count }}</td>
                        <td>
                            <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada kegiatan. Tambahkan lewat formulir di bawah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <h3>Tambah Kegiatan</h3>
    <form action="{{ route('kegiatan.store') }}" method="POST">
        @csrf
        @include('kegiatan._form', ['kegiatan' => null])
        <button type="submit" class="btn">Simpan Kegiatan</button>
    </form>
</div>

@endsection
