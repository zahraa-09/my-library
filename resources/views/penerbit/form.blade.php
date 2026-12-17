<div class="mb-3">
    <label class="form-label">Nama Penerbit</label>
    <input type="text" name="nama_penerbit"
        class="form-control"
        value="{{ old('nama_penerbit', $penerbit->nama_penerbit ?? '') }}"
        placeholder="Masukkan nama penerbit" required>
    @error('nama_penerbit')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="3"
        placeholder="Masukkan alamat penerbit">{{ old('alamat', $penerbit->alamat ?? '') }}</textarea>
    @error('alamat')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
