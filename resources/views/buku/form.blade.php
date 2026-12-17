<div class="mb-3">
    <label class="form-label fw-semibold">Judul Buku</label>
    <input type="text" name="judul_buku" class="form-control"
        placeholder="Masukkan judul buku"
        value="{{ old('judul_buku', $buku->judul_buku ?? '') }}" required>
    @error('judul_buku') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Penulis</label>
    <input type="text" name="penulis" class="form-control"
        placeholder="Masukkan nama penulis"
        value="{{ old('penulis', $buku->penulis ?? '') }}" required>
    @error('penulis') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Kategori</label>
    <select name="id_kategori" class="form-select" required>
        <option value="">Pilih Kategori</option>
        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id_kategori }}"
                {{ old('id_kategori', $buku->id_kategori ?? '') == $kategori->id_kategori ? 'selected' : '' }}>
                {{ $kategori->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('id_kategori') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Penerbit</label>
    <select name="id_penerbit" class="form-select" required>
        <option value="">Pilih Penerbit</option>
        @foreach($penerbits as $penerbit)
            <option value="{{ $penerbit->id_penerbit }}"
                {{ old('id_penerbit', $buku->id_penerbit ?? '') == $penerbit->id_penerbit ? 'selected' : '' }}>
                {{ $penerbit->nama_penerbit }}
            </option>
        @endforeach
    </select>
    @error('id_penerbit') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Tahun Terbit</label>
    <input type="number" name="tahun_terbit" class="form-control"
        placeholder="Contoh: 2024"
        value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}">
    @error('tahun_terbit') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Stok</label>
    <input type="number" name="stok" class="form-control"
        min="0" placeholder="Masukkan jumlah stok"
        value="{{ old('stok', $buku->stok ?? 0) }}" required>
    @error('stok') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Cover Buku</label>
    <input type="file" name="cover" class="form-control" accept=".jpg,.jpeg,.png">
    <small class="text-muted">Format JPG atau PNG, maksimal 2 MB.</small>
    @error('cover') <small class="text-danger d-block">{{ $message }}</small> @enderror

    @if(isset($buku) && $buku->cover)
        <div class="mt-3">
            <p class="small text-muted mb-1">Cover saat ini:</p>
            <img src="{{ asset('storage/'.$buku->cover) }}"
                width="110" class="rounded border" alt="Cover Buku">
        </div>
    @endif
</div>
