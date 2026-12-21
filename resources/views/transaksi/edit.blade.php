@extends('layouts.keuangan')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')

<div class="panel">

    <h3>Form Edit Transaksi</h3>
    <p style="color:var(--muted); font-size:13px; margin-bottom:16px;">Isian bertanda * wajib diisi.</p>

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

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="jenis">Jenis Transaksi *</label>
            <select name="jenis" id="jenis" class="form-control" data-pesan="Pilih jenis transaksi." required>
                <option value="pemasukan" {{ old('jenis', $transaksi->jenis) == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ old('jenis', $transaksi->jenis) == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori *</label>
            <select name="kategori_id" id="kategori_id" class="form-control" data-pesan="Pilih kategori." required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" data-jenis="{{ $kategori->jenis }}" {{ old('kategori_id', $transaksi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }} ({{ ucfirst($kategori->jenis) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kas_id">Kas *</label>
            <select name="kas_id" id="kas_id" class="form-control" data-pesan="Pilih kas." required>
                @foreach($kas as $item)
                    <option value="{{ $item->id }}" {{ old('kas_id', $transaksi->kas_id) == $item->id ? 'selected' : '' }}>{{ $item->nama_kas }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kegiatan_id">Kegiatan (Opsional)</label>
            <select name="kegiatan_id" id="kegiatan_id" class="form-control">
                <option value="">-- Tidak terkait kegiatan --</option>
                @foreach($kegiatans as $kegiatan)
                    <option value="{{ $kegiatan->id }}" {{ old('kegiatan_id', $transaksi->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>{{ $kegiatan->nama_kegiatan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal Transaksi *</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}" data-pesan="Isi tanggal transaksi." required>
        </div>

        <div class="form-group">
            <label for="sumber_atau_tujuan">Sumber / Tujuan Dana *</label>
            <input type="text" name="sumber_atau_tujuan" id="sumber_atau_tujuan" class="form-control" maxlength="150" placeholder="Contoh: Toko ATK" value="{{ old('sumber_atau_tujuan', $transaksi->sumber_atau_tujuan) }}" data-pesan="Isi sumber atau tujuan dana." required>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah (Rp) *</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" step="0.01" inputmode="decimal" value="{{ old('jumlah', $transaksi->jumlah) }}" data-pesan="Isi jumlah, minimal 1." required>
            <small id="pratinjau-jumlah" style="display:block; color:var(--heading); margin-top:6px;"></small>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
        </div>

        <div class="form-group">
            <label>Bukti Transaksi Saat Ini</label>
            @if($transaksi->bukti_transaksi)
                <p style="margin-bottom:10px;"><a href="{{ asset('storage/' . $transaksi->bukti_transaksi) }}" target="_blank">Lihat bukti sebelumnya</a></p>
            @else
                <p>Belum ada bukti transaksi.</p>
            @endif
        </div>

        <div class="form-group">
            <label for="bukti_transaksi">Ganti Bukti Transaksi (Opsional)</label>
            <input type="file" name="bukti_transaksi" id="bukti_transaksi" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            <small style="color:var(--muted);">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.</small>
        </div>

        <button type="submit" class="btn">Update Transaksi</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>

<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');
    const jumlahInput = document.getElementById('jumlah');
    const pratinjau = document.getElementById('pratinjau-jumlah');

    function filterKategori() {
        Array.from(kategoriSelect.options).forEach(option => {
            if (!option.value) return;
            option.hidden = option.dataset.jenis !== jenisSelect.value;
            if (option.hidden && option.selected) kategoriSelect.value = '';
        });
    }

    function tampilkanRupiah() {
        const nilai = Number(jumlahInput.value);
        pratinjau.textContent = nilai > 0 ? 'Terbaca: Rp' + nilai.toLocaleString('id-ID') : '';
    }

    document.querySelectorAll('[data-pesan]').forEach(el => {
        el.addEventListener('invalid', () => el.setCustomValidity(el.dataset.pesan));
        el.addEventListener('input', () => el.setCustomValidity(''));
    });

    jenisSelect.addEventListener('change', filterKategori);
    jumlahInput.addEventListener('input', tampilkanRupiah);

    filterKategori();
    tampilkanRupiah();
</script>

@endsection