<?php
/**
 * Halaman utama aplikasi Manajemen Barang
 */

require_once 'actions.php';

// Proses aksi form
$result = prosesAksi();
$message = $result['message'];
$messageType = $result['type'];

// Ambil semua barang
$barangList = getSemuaBarang();

// Include header
include 'templates/header.php';
?>

<?php if ($message): ?>
    <div class="message <?php echo $messageType; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php include 'templates/form_tambah.php'; ?>

<?php include 'templates/tabel_barang.php'; ?>

<?php include 'templates/modal_edit.php'; ?>

<?php include 'templates/footer.php'; ?>
