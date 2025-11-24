# Sistem Manajemen Inventori Barang

Aplikasi web sederhana untuk mengelola data inventori barang dengan operasi CRUD (Create, Read, Update, Delete).

dibuat oleh Trahwidhi (230040210)

## Fitur

- Menampilkan daftar semua barang
- Menambah barang baru dengan gambar
- Mengubah data barang
- Menghapus barang
- Upload gambar produk

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- cURL extension aktif
- Web server (Apache/Nginx)

## Struktur Proyek

```
crud-barang/
├── index.php           # Halaman utama
├── config.php          # Konfigurasi API URL
├── api.php             # Fungsi-fungsi API
├── actions.php         # Handler aksi form
├── assets/
│   ├── css/
│   │   └── style.css   # Stylesheet
│   └── js/
│       └── app.js      # JavaScript
└── templates/
    ├── header.php      # Template header
    ├── footer.php      # Template footer
    ├── form_tambah.php # Form tambah barang
    ├── tabel_barang.php# Tabel daftar barang
    └── modal_edit.php  # Modal edit barang
```

## Instalasi

1. Clone atau download repository ini
2. Tempatkan di folder web server (htdocs/www)
3. Buka `config.php` dan sesuaikan URL API jika diperlukan:
   ```php
   define('API_URL', 'http://jayarana.my.id/barang');
   define('IMG_URL', 'http://jayarana.my.id/img/');
   ```
4. Akses melalui browser: `http://localhost/crud-barang`

## Penggunaan

### Menambah Barang
1. Isi form "Tambah Barang Baru" di halaman utama
2. Masukkan nama, harga, stok, deskripsi, dan kategori
3. Upload gambar (opsional)
4. Klik tombol "Tambah"

### Mengubah Barang
1. Klik tombol "Edit" pada baris barang yang ingin diubah
2. Ubah data pada modal yang muncul
3. Klik "Simpan"

### Menghapus Barang
1. Klik tombol "Hapus" pada baris barang
2. Konfirmasi penghapusan

## API Endpoint

Aplikasi ini terhubung ke API dengan endpoint:
- `GET /barang` - Mengambil semua barang
- `GET /barang/{id}` - Mengambil detail barang
- `POST /barang` - Menambah barang baru
- `PUT /barang/{id}` - Mengupdate barang
- `DELETE /barang/{id}` - Menghapus barang

## kepentingan

Proyek ini dibuat untuk keperluan UTS Manajemen Inventori.
