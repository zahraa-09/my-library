<div class="mb-3">
    <label class="form-label fw-semibold">Nama Kategori</label>
    <input type="text" name="nama_kategori" class="form-control"
        placeholder="Contoh: Novel"
        value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
        required>
    @error('nama_kategori')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4"
        placeholder="Masukkan deskripsi kategori">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
