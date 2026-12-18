
@extends('layouts.keuangan')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')

<div class="panel">

    <h3>Form Tambah Transaksi</h3>

    {{-- Pesan kesalahan validasi --}}
    @if ($errors->any())
        <div style="background:var(--bad-bg); color:var(--danger); padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Jenis Transaksi</label>
            <select name="jenis" id="jenis" class="form-control" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="pemasukan" {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>
                    Pemasukan
                </option>
                <option value="pengeluaran" {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                            data-jenis="{{ $kategori->jenis }}"
                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                        ({{ ucfirst($kategori->jenis) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kas</label>
            <select name="kas_id" class="form-control" required>
                <option value="">-- Pilih Kas --</option>

                @foreach($kas as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kas_id') == $item->id ? 'selected' : '' }}>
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
                        {{ old('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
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
                   value="{{ old('tanggal', date('Y-m-d')) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Sumber / Tujuan Dana *</label>
            <input type="text"
                   name="sumber_atau_tujuan"
                   class="form-control"
                   maxlength="150"
                   placeholder="Contoh: Sponsor PT Maju (pemasukan) atau Toko ATK (pengeluaran)"
                   value="{{ old('sumber_atau_tujuan') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jumlah (Rp)</label>
            <input type="number"
                   name="jumlah"
                   class="form-control"
                   min="1"
                   step="0.01"
                   value="{{ old('jumlah') }}"
                   placeholder="Contoh: 100000"
                   required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"
                      placeholder="Masukkan keterangan transaksi">{{ old('keterangan') }}</textarea>
        </div>

        {{-- Upload Bukti Transaksi --}}
        <div class="form-group">
            <label for="bukti_transaksi">Bukti Transaksi (Opsional)</label>

            <input type="file"
                   name="bukti_transaksi"
                   id="bukti_transaksi"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.pdf">

            <small style="display:block; color:var(--muted); margin-top:8px;">
                Format yang diperbolehkan: JPG, JPEG, PNG, atau PDF.
                Ukuran maksimal 2 MB.
            </small>

            <small id="nama-file"
                   style="display:block; color:var(--heading); margin-top:6px;">
                Belum ada file dipilih.
            </small>

            @error('bukti_transaksi')
                <small style="display:block; color:var(--danger); margin-top:6px;">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <button type="submit" class="btn">
            Simpan Transaksi
        </button>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');
    const fileInput = document.getElementById('bukti_transaksi');
    const namaFile = document.getElementById('nama-file');

    function filterKategori() {
        const jenis = jenisSelect.value;

        Array.from(kategoriSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = jenis !== '' &&
                option.dataset.jenis !== jenis;

            if (option.hidden && option.selected) {
                kategoriSelect.value = '';
            }
        });
    }

    jenisSelect.addEventListener('change', filterKategori);

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            namaFile.textContent = 'File dipilih: ' + this.files[0].name;
        } else {
            namaFile.textContent = 'Belum ada file dipilih.';
        }
    });

    filterKategori();
</script>

@endsection
