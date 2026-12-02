<?php
/**
 * module/kategori/index.php — Daftar kategori
 * Dijalankan oleh router untuk route: kategori/index
 */
$db = new Database();
$daftarKategori = $db->get("kategori", [], "nama");
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= $baseUrl ?>kategori/tambah">Tambah Kategori</a></p>

<?php if (empty($daftarKategori)): ?>
    <p>Belum ada kategori.</p>
<?php else: ?>
    <div class="scroll">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($daftarKategori as $no => $row): ?>
                <tr>
                    <td><?= $no + 1 ?></td>
                    <td><?= e($row["nama"]) ?></td>
                    <td class="aksi">
                        <a href="<?= $baseUrl ?>kategori/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>
                        <form method="post" action="<?= $baseUrl ?>kategori/hapus"
                              onsubmit="return confirm('Hapus kategori ini? Artikel pada kategori ini akan menjadi tanpa kategori.');">
                            <input type="hidden" name="id" value="<?= (int) $row["id"] ?>">
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
