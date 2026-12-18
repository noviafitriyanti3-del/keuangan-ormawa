@extends('layouts.keuangan')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

<div class="panel">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <div>
            <h3>Daftar Kategori Keuangan</h3>
            <p style="color:var(--muted); font-size:13px;">
                Kelola kategori pemasukan dan pengeluaran organisasi.
            </p>
        </div>

        @if(auth()->user()->isBendahara())
        <a href="{{ route('kategori.create') }}" class="btn">
            + Tambah Kategori
        </a>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Jenis</th>
                <th>Deskripsi</th>
                @if(auth()->user()->isBendahara())
                <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($kategoris as $kategori)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $kategori->nama_kategori }}</td>

                    <td>
                        @if($kategori->jenis == 'pemasukan')
                            <span class="badge badge-income">Pemasukan</span>
                        @else
                            <span class="badge badge-expense">Pengeluaran</span>
                        @endif
                    </td>

                    <td>{{ $kategori->deskripsi ?? '-' }}</td>

                    @if(auth()->user()->isBendahara())
                    <td>
                        <div class="actions">
                            <a href="{{ route('kategori.edit', $kategori->id) }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isBendahara() ? 5 : 4 }}" style="text-align:center; padding:25px;">
                        Belum ada kategori. Silakan tambahkan kategori baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection