@extends('layouts.keuangan')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi')

@section('content')

<div class="panel">

    <h3>Form Tambah Transaksi</h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:16px;">Isian bertanda * wajib diisi.</p>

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

    <form action="{{ route('transaksi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="jenis">Jenis Transaksi *</label>
            <select name="jenis" id="jenis" class="form-control" data-pesan="Pilih jenis transaksi." required>
                <option value="">-- Pilih Jenis --</option>
                <option value="pemasukan" {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori *</label>
            <select name="kategori_id" id="kategori_id" class="form-control" data-pesan="Pilih kategori." required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" data-jenis="{{ $kategori->jenis }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }} ({{ ucfirst($kategori->jenis) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kas_id">Kas *</label>
            <select name="kas_id" id="kas_id" class="form-control" data-pesan="Pilih kas." required>
                <option value="">-- Pilih Kas --</option>
                @foreach($kas as $item)
                    <option value="{{ $item->id }}" {{ old('kas_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_kas }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kegiatan_id">Kegiatan (Opsional)</label>
            <select name="kegiatan_id" id="kegiatan_id" class="form-control">
                <option value="">-- Tidak terkait kegiatan --</option>
                @foreach($kegiatans as $kegiatan)
                    <option value="{{ $kegiatan->id }}" {{ old('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>{{ $kegiatan->nama_kegiatan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal Transaksi *</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" data-pesan="Isi tanggal transaksi." required>
        </div>

        <div class="form-group">
            <label for="sumber_atau_tujuan">Sumber / Tujuan Dana *</label>
            <input type="text" name="sumber_atau_tujuan" id="sumber_atau_tujuan" class="form-control" maxlength="150" placeholder="Contoh: Toko ATK" value="{{ old('sumber_atau_tujuan') }}" data-pesan="Isi sumber atau tujuan dana." required>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah (Rp) *</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" step="0.01" inputmode="decimal" value="{{ old('jumlah') }}" placeholder="Contoh: 100000" data-pesan="Isi jumlah, minimal 1." required>
            <small id="pratinjau-jumlah" style="display:block; color:var(--heading); margin-top:6px;"></small>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Masukkan keterangan transaksi">{{ old('keterangan') }}</textarea>
        </div>

        {{-- Upload Bukti Transaksi --}}
        <div class="form-group">
            <label for="bukti_transaksi">Bukti Transaksi (Opsional)</label>
            <input type="file" name="bukti_transaksi" id="bukti_transaksi" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            <small style="display:block; color:var(--muted); margin-top:8px;">
                Format yang diperbolehkan: JPG, JPEG, PNG, atau PDF. Ukuran maksimal 2 MB.
            </small>
            <small id="nama-file" style="display:block; color:var(--heading); margin-top:6px;">Belum ada file dipilih.</small>
            @error('bukti_transaksi')
                <small style="display:block; color:var(--danger); margin-top:6px;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn">Simpan Transaksi</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>

<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');
    const fileInput = document.getElementById('bukti_transaksi');
    const namaFile = document.getElementById('nama-file');
    const jumlahInput = document.getElementById('jumlah');
    const pratinjau = document.getElementById('pratinjau-jumlah');

    function filterKategori() {
        const jenis = jenisSelect.value;

        Array.from(kategoriSelect.options).forEach(option => {
            if (!option.value) return;
            option.hidden = jenis !== '' && option.dataset.jenis !== jenis;
            if (option.hidden && option.selected) kategoriSelect.value = '';
        });
    }

    function tampilkanRupiah() {
        const nilai = Number(jumlahInput.value);
        pratinjau.textContent = nilai > 0 ? 'Terbaca: Rp' + nilai.toLocaleString('id-ID') : '';
    }

    // Pesan validasi berbahasa Indonesia
    document.querySelectorAll('[data-pesan]').forEach(el => {
        el.addEventListener('invalid', () => el.setCustomValidity(el.dataset.pesan));
        el.addEventListener('input', () => el.setCustomValidity(''));
    });

    jenisSelect.addEventListener('change', filterKategori);
    jumlahInput.addEventListener('input', tampilkanRupiah);
    fileInput.addEventListener('change', function () {
        namaFile.textContent = this.files.length ? 'File dipilih: ' + this.files[0].name : 'Belum ada file dipilih.';
    });

    filterKategori();
    tampilkanRupiah();
</script>

@endsection