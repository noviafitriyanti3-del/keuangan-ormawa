@extends('layouts.keuangan')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')

<div class="panel">

    <h3>Form Edit Transaksi</h3>

    <form action="{{ route('transaksi.update', $transaksi->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Jenis Transaksi</label>

            <select name="jenis" id="jenis" class="form-control" required>
                <option value="pemasukan"
                    {{ old('jenis', $transaksi->jenis) == 'pemasukan' ? 'selected' : '' }}>
                    Pemasukan
                </option>

                <option value="pengeluaran"
                    {{ old('jenis', $transaksi->jenis) == 'pengeluaran' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Kategori</label>

            <select name="kategori_id" id="kategori_id"
                    class="form-control" required>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                            data-jenis="{{ $kategori->jenis }}"
                            {{ old('kategori_id', $transaksi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                        ({{ ucfirst($kategori->jenis) }})
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Kas</label>

            <select name="kas_id" class="form-control" required>
                @foreach($kas as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kas_id', $transaksi->kas_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kegiatan (Opsional)</label>

            <select name="kegiatan_id" class="form-control">
                <option value="">-- Tidak terkait kegiatan --</option>

                @foreach($kegiatans as $kegiatan)
                    <option value="{{ $kegiatan->id }}"
                        {{ old('kegiatan_id', $transaksi->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                        {{ $kegiatan->nama_kegiatan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Transaksi</label>

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Sumber / Tujuan Dana *</label>
            <input type="text"
                   name="sumber_atau_tujuan"
                   class="form-control"
                   maxlength="150"
                   placeholder="Contoh: Sponsor PT Maju (pemasukan) atau Toko ATK (pengeluaran)"
                   value="{{ old('sumber_atau_tujuan', $transaksi->sumber_atau_tujuan) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jumlah (Rp)</label>

            <input type="number"
                   name="jumlah"
                   class="form-control"
                   min="1"
                   step="0.01"
                   value="{{ old('jumlah', $transaksi->jumlah) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan"
                      class="form-control">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
        </div>

        <div class="form-group">
            <label>Bukti Transaksi Saat Ini</label>

            @if($transaksi->bukti_transaksi)
                <p style="margin-bottom:10px;">
                    <a href="{{ asset('storage/' . $transaksi->bukti_transaksi) }}"
                       target="_blank">
                        Lihat bukti sebelumnya
                    </a>
                </p>
            @else
                <p>Belum ada bukti transaksi.</p>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Bukti Transaksi (Opsional)</label>

            <input type="file"
                   name="bukti_transaksi"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.pdf">

            <small style="color:var(--muted);">
                Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
            </small>
        </div>

        <button type="submit" class="btn">
            Update Transaksi
        </button>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');

    function filterKategori() {
        const jenis = jenisSelect.value;

        Array.from(kategoriSelect.options).forEach(option => {
            option.hidden = option.dataset.jenis !== jenis;

            if (option.hidden && option.selected) {
                kategoriSelect.value = '';
            }
        });
    }

    jenisSelect.addEventListener('change', filterKategori);

    filterKategori();
</script>

@endsection