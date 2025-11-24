<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="tutupModal()">&times;</span>
        <h2>Edit Barang</h2>
        <form method="POST" enctype="multipart/form-data" onsubmit="return konfirmasiEdit()">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label for="edit_nama_barang">Nama Barang</label>
                <input type="text" id="edit_nama_barang" name="nama_barang" required>
            </div>

            <div class="form-group">
                <label for="edit_harga">Harga</label>
                <input type="number" id="edit_harga" name="harga" required>
            </div>

            <div class="form-group">
                <label for="edit_stok">Stok</label>
                <input type="number" id="edit_stok" name="stok" required>
            </div>

            <div class="form-group">
                <label for="edit_deskripsi">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" required></textarea>
            </div>

            <div class="form-group">
                <label for="edit_kategori">Kategori</label>
                <input type="text" id="edit_kategori" name="kategori" required>
            </div>

            <div class="form-group">
                <label for="edit_gambar">Gambar (kosongkan jika tidak ingin mengubah)</label>
                <input type="file" id="edit_gambar" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
