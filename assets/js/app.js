/**
 * Fungsi-fungsi JavaScript untuk aplikasi
 */

// Fungsi untuk membuka modal edit
function editBarang(barang) {
    document.getElementById('edit_id').value = barang.id;
    document.getElementById('edit_nama_barang').value = barang.nama_barang;
    document.getElementById('edit_harga').value = barang.harga;
    document.getElementById('edit_stok').value = barang.stok;
    document.getElementById('edit_deskripsi').value = barang.deskripsi;
    document.getElementById('edit_kategori').value = barang.kategori;
    document.getElementById('editModal').style.display = 'flex';
    console.log('Membuka modal edit untuk barang ID:', barang.id);
}

// Fungsi untuk menutup modal
function tutupModal() {
    document.getElementById('editModal').style.display = 'none';
    console.log('Modal ditutup');
}

// Konfirmasi sebelum tambah
function konfirmasiTambah() {
    return confirm('Apakah Anda yakin ingin menambahkan barang ini?');
}

// Konfirmasi sebelum edit
function konfirmasiEdit() {
    return confirm('Apakah Anda yakin ingin menyimpan perubahan ini?');
}

// Konfirmasi sebelum hapus
function konfirmasiHapus() {
    return confirm('Apakah Anda yakin ingin menghapus barang ini? Tindakan ini tidak dapat dibatalkan!');
}

// Tutup modal saat klik di luar
window.onclick = function(event) {
    var modal = document.getElementById('editModal');
    if (event.target === modal) {
        tutupModal();
    }
}

// Log saat aplikasi dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Aplikasi Manajemen Barang berhasil dimuat');
});
