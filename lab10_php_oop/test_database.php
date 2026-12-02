<?php
/**
 * test_database.php — Latihan 3: Class Database (bagian 5.3 modul)
 * 1. Database latihan_oop dan tabel users dibuat lewat database.sql
 * 2. Instansiasi class Database dan uji koneksi
 * 3. Membaca seluruh data user (getAllUsers)
 * 4. insert dan delete memakai prepared statement (insertUser, deleteUser)
 * 5. Menampilkan pesan berhasil/gagal
 * 6. Penjelasan mengapa input tidak boleh digabung langsung ke string SQL (di bawah halaman)
 */
require_once __DIR__ . "/class/Database.php";

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$koneksiPesan = "";
$koneksiOk    = false;
$pesan        = "";
$pesanOk      = true;
$users        = [];

try {
    $db = new Database();
    $koneksiOk    = true;
    $koneksiPesan = "Koneksi database berhasil.";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = (isset($_POST["aksi"]) && is_string($_POST["aksi"])) ? $_POST["aksi"] : "";

        try {
            if ($aksi === "tambah_uji") {
                // Data uji: email dibuat unik dari waktu sekarang
                $berhasil = $db->insertUser("Pengguna Uji", "uji" . time() . "@example.com");
                $pesan    = $berhasil ? "Data uji berhasil ditambahkan." : "Data uji gagal ditambahkan.";
                $pesanOk  = $berhasil;
            } elseif ($aksi === "hapus") {
                $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
                if ($id === false || $id < 1) {
                    $pesan   = "ID tidak valid.";
                    $pesanOk = false;
                } else {
                    $berhasil = $db->deleteUser($id);
                    $pesan    = $berhasil ? "Data berhasil dihapus." : "Data gagal dihapus.";
                    $pesanOk  = $berhasil;
                }
            }
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan   = "Operasi gagal diproses.";
            $pesanOk = false;
        }
    }

    $users = $db->getAllUsers();
} catch (RuntimeException $ex) {
    // Pesan dari class Database: "Koneksi database gagal."
    $koneksiPesan = $ex->getMessage() . " Periksa config.php dan pastikan MySQL sudah berjalan.";
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $koneksiOk    = false;
    $koneksiPesan = "Terjadi kesalahan saat mengakses database. Pastikan database.sql sudah diimpor.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Class Database</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}
        table{border-collapse:collapse;width:100%}
        th,td{border:1px solid #ccd;padding:6px 10px;text-align:left}
        th{background:#eef2f7}
        .ok{background:#e3f6e8;color:#14532d;padding:8px 12px;border-radius:4px}
        .gagal{background:#fde8ea;color:#7f1020;padding:8px 12px;border-radius:4px}
        .catatan{background:#fff8e1;padding:10px 14px;border-radius:4px}
        form{display:inline}
    </style>
</head>
<body>
<h2>Latihan 3 &mdash; Class Database</h2>

<p class="<?= $koneksiOk ? "ok" : "gagal" ?>"><?= e($koneksiPesan) ?></p>

<?php if ($pesan !== ""): ?>
    <p class="<?= $pesanOk ? "ok" : "gagal" ?>"><?= e($pesan) ?></p>
<?php endif; ?>

<?php if ($koneksiOk): ?>
    <h3>Data tabel users</h3>
    <?php if (empty($users)): ?>
        <p>Tabel users masih kosong.</p>
    <?php else: ?>
        <table>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u["id"] ?></td>
                    <td><?= e($u["nama"]) ?></td>
                    <td><?= e($u["email"]) ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Hapus data ini?');">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= (int) $u["id"] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <div style="margin:12px 0">
        <form method="post">
            <input type="hidden" name="aksi" value="tambah_uji">
            <button type="submit">Tambah data uji</button>
        </form>
        &nbsp;atau <a href="form_user.php">tambah pengguna lewat form</a>
    </div>
<?php endif; ?>

<div class="catatan">
    <strong>Mengapa input tidak boleh langsung digabung ke string SQL?</strong><br>
    Bila nilai dari pengguna digabung langsung (misalnya <code>"... WHERE email = '" . $email . "'"</code>),
    input seperti <code>' OR '1'='1</code> akan dianggap bagian dari perintah SQL sehingga penyerang dapat
    membaca, mengubah, atau menghapus data (SQL injection). Pada prepared statement, kerangka SQL dikirim
    lebih dulu dengan tanda <code>?</code>, lalu nilainya dikirim terpisah lewat <code>bind_param()</code>;
    nilai selalu diperlakukan sebagai data, bukan sebagai perintah.
</div>

<p><a href="index.php">&laquo; Kembali ke aplikasi</a></p>
</body>
</html>
