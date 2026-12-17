@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Anggota</label>
    <select name="id_anggota" class="form-select" required>
        <option value="">Pilih Anggota</option>
        @foreach($anggotas as $anggota)
            <option value="{{ $anggota->id_anggota }}">{{ $anggota->nama_anggota }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Buku</label>
    <select name="id_buku" class="form-select" required>
        <option value="">Pilih Buku</option>
        @foreach($bukus as $buku)
            <option value="{{ $buku->id_buku }}">{{ $buku->judul_buku }} (Stok: {{ $buku->stok }})</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Jumlah</label>
    <input type="number" name="jumlah" class="form-control" min="1" max="3" value="1" required>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Pinjam</label>
    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Jatuh Tempo</label>
    <input type="date" name="tanggal_jatuh_tempo" class="form-control" required>
</div>
