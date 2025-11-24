<!-- Form Tambah Barang -->
<div class="form-section">
    <h2>Tambah Barang Baru</h2>
    <form method="POST" enctype="multipart/form-data" onsubmit="return konfirmasiTambah()">
        <input type="hidden" name="action" value="tambah">

        <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" required>
        </div>

        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" required>
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" required></textarea>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" required>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">
        </div>

        <button type="submit" class="btn-primary">Tambah Barang</button>
    </form>
</div>
