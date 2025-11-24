<?php
/**
 * Handler untuk aksi form (tambah, edit, hapus)
 */

require_once 'api.php';

/**
 * Memproses aksi dari form
 */
function prosesAksi() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ['message' => '', 'type' => ''];
    }

    $action = $_POST['action'] ?? '';
    $message = '';
    $messageType = '';

    switch ($action) {
        case 'tambah':
            $result = tambahBarang($_POST, $_FILES['gambar'] ?? null);
            if ($result['code'] >= 200 && $result['code'] < 300) {
                $message = 'Barang berhasil ditambahkan!';
                $messageType = 'success';
            } else {
                $message = 'Gagal menambahkan barang: ' . ($result['response']['message'] ?? 'Error tidak diketahui');
                $messageType = 'error';
            }
            break;

        case 'edit':
            $id = $_POST['id'];
            $result = updateBarang($id, $_POST, $_FILES['gambar'] ?? null);
            if ($result['code'] >= 200 && $result['code'] < 300) {
                $message = 'Barang berhasil diperbarui!';
                $messageType = 'success';
            } else {
                $message = 'Gagal memperbarui barang: ' . ($result['response']['message'] ?? 'Error tidak diketahui');
                $messageType = 'error';
            }
            break;

        case 'hapus':
            $id = $_POST['id'];
            $result = hapusBarang($id);
            if ($result['code'] >= 200 && $result['code'] < 300) {
                $message = 'Barang berhasil dihapus!';
                $messageType = 'success';
            } else {
                $message = 'Gagal menghapus barang: ' . ($result['response']['message'] ?? 'Error tidak diketahui');
                $messageType = 'error';
            }
            break;
    }

    return ['message' => $message, 'type' => $messageType];
}
