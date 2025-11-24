<!-- Daftar Barang -->
<div class="table-section">
    <h2>Daftar Barang</h2>
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($barangList)): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data barang</td>
                </tr>
            <?php else: ?>
                <?php foreach ($barangList as $barang): ?>
                    <tr>
                        <td>
                            <?php if (!empty($barang['gambar'])): ?>
                                <img src="<?php echo IMG_URL . htmlspecialchars($barang['gambar']); ?>" alt="Gambar" class="barang-img">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($barang['nama_barang'] ?? '-'); ?></td>
                        <td>Rp <?php echo number_format($barang['harga'] ?? 0, 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($barang['stok'] ?? 0); ?></td>
                        <td><?php echo htmlspecialchars($barang['deskripsi'] ?? '-'); ?></td>
                        <td class="actions">
                            <button class="btn-edit" onclick="editBarang(<?php echo htmlspecialchars(json_encode($barang)); ?>)">Edit</button>
                            <form method="POST" style="display: inline;" onsubmit="return konfirmasiHapus()">
                                <input type="hidden" name="action" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $barang['id'] ?? $barang['nama_barang'] ?? ''; ?>">
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
