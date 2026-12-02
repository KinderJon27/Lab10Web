<?php
/**
 * module/artikel/index.php — Daftar artikel (Read)
 * Dijalankan oleh router untuk route: artikel/index
 */
$db = new Database();
$daftarArtikel = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a class="btn" href="<?= $baseUrl ?>artikel/tambah">Tambah Artikel</a></p>

<?php if (empty($daftarArtikel)): ?>
    <p>Belum ada artikel. Silakan tambahkan artikel pertama Anda.</p>
<?php else: ?>
    <div class="scroll">
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tag</th>
                    <th>Isi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($daftarArtikel as $no => $row): ?>
                <tr>
                    <td><?= $no + 1 ?></td>
                    <td><?= e($row["judul"]) ?></td>
                    <td><?= e($row["kategori"] ?? "-") ?></td>
                    <td><?= e(ucfirst($row["status"])) ?></td>
                    <td><?= e($row["tag"] !== "" ? $row["tag"] : "-") ?></td>
                    <td><?= e(str_truncate($row["isi"], 80, "...")) ?></td>
                    <td class="aksi">
                        <a href="<?= $baseUrl ?>artikel/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>
                        <form method="post" action="<?= $baseUrl ?>artikel/hapus"
                              onsubmit="return confirm('Hapus artikel ini?');">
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
