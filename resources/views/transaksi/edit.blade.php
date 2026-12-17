
@extends('layouts.keuangan')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi')

@section('content')

<style>
    .edit-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .edit-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 650;
        color: #171717;
    }

    .edit-card {
        background: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 12px;
        padding: 24px;
    }

    .edit-description {
        color: #737373;
        font-size: 13px;
        margin: 7px 0 22px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .edit-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .edit-group.full {
        grid-column: 1 / -1;
    }

    .edit-group label {
        color: #404040;
        font-size: 13px;
        font-weight: 600;
    }

    .edit-group input,
    .edit-group select,
    .edit-group textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #D4D4D4;
        border-radius: 7px;
        padding: 10px 12px;
        background: #FFFFFF;
        color: #262626;
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-group input,
    .edit-group select {
        min-height: 42px;
    }

    .edit-group textarea {
        min-height: 105px;
        resize: vertical;
    }

    .edit-group input:focus,
    .edit-group select:focus,
    .edit-group textarea:focus {
        border-color: #7A1626;
        box-shadow: 0 0 0 3px rgba(122, 22, 38, .10);
    }

    .edit-group small {
        color: #737373;
        font-size: 12px;
        line-height: 1.5;
    }

    .edit-file-box {
        background: #FAFAFA;
        border: 1px solid #E5E5E5;
        border-radius: 8px;
        padding: 14px;
    }

    .edit-file-box p {
        margin: 0 0 8px;
        font-size: 13px;
        color: #525252;
    }

    .edit-file-box a {
        color: #7A1626;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .edit-file-box a:hover {
        text-decoration: underline;
    }

    .edit-divider {
        border: 0;
        border-top: 1px solid #EEEEEE;
        margin: 22px 0;
    }

    .edit-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px;
    }

    .edit-error {
        color: #B42332;
        font-size: 12px;
    }

    @media (max-width: 650px) {
        .edit-card {
            padding: 17px;
        }

        .edit-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .edit-group.full {
            grid-column: auto;
        }
    }
</style>

<div class="edit-page">

    {{-- Header --}}
    <div class="edit-header">
        <h3>Form Edit Transaksi</h3>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="edit-card">

        <p class="edit-description">
            Perbarui informasi transaksi sesuai data yang diperlukan.
        </p>

        <form action="{{ route('transaksi.update', $transaksi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="edit-grid">

                {{-- Jenis Transaksi --}}
                <div class="edit-group">
                    <label for="jenis">Jenis Transaksi</label>

                    <select name="jenis" id="jenis" required>
                        <option value="pemasukan"
                            {{ old('jenis', $transaksi->jenis) == 'pemasukan' ? 'selected' : '' }}>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            {{ old('jenis', $transaksi->jenis) == 'pengeluaran' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>

                    @error('jenis')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="edit-group">
                    <label for="kategori_id">Kategori</label>

                    <select name="kategori_id" id="kategori_id" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                data-jenis="{{ $kategori->jenis }}"
                                {{ old('kategori_id', $transaksi->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                                ({{ ucfirst($kategori->jenis) }})
                            </option>
                        @endforeach
                    </select>

                    @error('kategori_id')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kas --}}
                <div class="edit-group">
                    <label for="kas_id">Kas</label>

                    <select name="kas_id" id="kas_id" required>
                        @foreach($kas as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kas_id', $transaksi->kas_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kas }}
                            </option>
                        @endforeach
                    </select>

                    @error('kas_id')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kegiatan --}}
                <div class="edit-group">
                    <label for="kegiatan_id">Kegiatan (Opsional)</label>

                    <select name="kegiatan_id" id="kegiatan_id">
                        <option value="">-- Tidak terkait kegiatan --</option>

                        @foreach($kegiatans as $kegiatan)
                            <option value="{{ $kegiatan->id }}"
                                {{ old('kegiatan_id', $transaksi->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                                {{ $kegiatan->nama_kegiatan }}
                            </option>
                        @endforeach
                    </select>

                    @error('kegiatan_id')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="edit-group">
                    <label for="tanggal">Tanggal Transaksi</label>

                    <input type="date"
                           name="tanggal"
                           id="tanggal"
                           value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}"
                           required>

                    @error('tanggal')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Jumlah --}}
                <div class="edit-group">
                    <label for="jumlah">Jumlah (Rp)</label>

                    <input type="number"
                           name="jumlah"
                           id="jumlah"
                           min="1"
                           step="0.01"
                           value="{{ old('jumlah', $transaksi->jumlah) }}"
                           required>

                    @error('jumlah')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Sumber / Tujuan --}}
                <div class="edit-group full">
                    <label for="sumber_atau_tujuan">
                        Sumber / Tujuan Dana *
                    </label>

                    <input type="text"
                           name="sumber_atau_tujuan"
                           id="sumber_atau_tujuan"
                           maxlength="150"
                           placeholder="Contoh: Sponsor PT Maju atau Toko ATK"
                           value="{{ old('sumber_atau_tujuan', $transaksi->sumber_atau_tujuan) }}"
                           required>

                    @error('sumber_atau_tujuan')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="edit-group full">
                    <label for="keterangan">Keterangan</label>

                    <textarea name="keterangan"
                              id="keterangan"
                              placeholder="Tambahkan keterangan transaksi...">{{ old('keterangan', $transaksi->keterangan) }}</textarea>

                    @error('keterangan')
                        <span class="edit-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <hr class="edit-divider">

            {{-- Bukti Saat Ini --}}
            <div class="edit-group">
                <label>Bukti Transaksi Saat Ini</label>

                <div class="edit-file-box">
                    @if($transaksi->bukti_transaksi)
                        <p>Dokumen bukti transaksi sebelumnya tersedia.</p>

                        <a href="{{ asset('storage/' . $transaksi->bukti_transaksi) }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            Lihat Bukti Sebelumnya
                        </a>
                    @else
                        <p>Belum ada bukti transaksi yang diunggah.</p>
                    @endif
                </div>
            </div>

            {{-- Upload Bukti Baru --}}
            <div class="edit-group" style="margin-top:18px;">
                <label for="bukti_transaksi">
                    Ganti Bukti Transaksi (Opsional)
                </label>

                <input type="file"
                       name="bukti_transaksi"
                       id="bukti_transaksi"
                       accept=".jpg,.jpeg,.png,.pdf">

                <small>
                    Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti bukti sebelumnya.
                </small>

                @error('bukti_transaksi')
                    <span class="edit-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="edit-actions">
                <button type="submit" class="btn">
                    Update Transaksi
                </button>

                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');

    function filterKategori() {
        const jenis = jenisSelect.value;

        Array.from(kategoriSelect.options).forEach(option => {
            const sesuaiJenis = option.dataset.jenis === jenis;

            option.hidden = !sesuaiJenis;
            option.disabled = !sesuaiJenis;

            if (!sesuaiJenis && option.selected) {
                kategoriSelect.value = '';
            }
        });
    }

    jenisSelect.addEventListener('change', filterKategori);

    filterKategori();
</script>

@endsection
