@php $k = $kegiatan ?? null; @endphp

<div class="form-group">
    <label>Nama Kegiatan *</label>
    <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan', $k->nama_kegiatan ?? '') }}" required>
</div>

<div class="form-group">
    <label>Tanggal Mulai *</label>
    <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', optional($k?->tanggal_mulai ? \Carbon\Carbon::parse($k->tanggal_mulai) : null)->toDateString()) }}" required>
</div>

<div class="form-group">
    <label>Tanggal Selesai *</label>
    <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', optional($k?->tanggal_selesai ? \Carbon\Carbon::parse($k->tanggal_selesai) : null)->toDateString()) }}" required>
</div>

<div class="form-group">
    <label>Lokasi</label>
    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $k->lokasi ?? '') }}">
</div>

<div class="form-group">
    <label>Anggaran (Rp)</label>
    <input type="number" step="1" min="0" name="anggaran" class="form-control" value="{{ old('anggaran', isset($k->anggaran) ? (int) $k->anggaran : 0) }}">
</div>

<div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
        @foreach(['direncanakan' => 'Direncanakan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai'] as $nilai => $label)
            <option value="{{ $nilai }}" {{ old('status', $k->status ?? 'direncanakan') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $k->deskripsi ?? '') }}</textarea>
</div>
