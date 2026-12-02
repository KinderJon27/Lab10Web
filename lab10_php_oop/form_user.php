<?php
/**
 * form_user.php — Integrasi Class Form dan Database (bagian 6 modul)
 * Form bertugas menghasilkan elemen input, Database bertugas menyimpan data.
 * Pemrosesan POST dilakukan di halaman aplikasi ini.
 */
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Database.php";

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$pesan    = "";
$pesanOk  = false;
$errors   = [];
$data     = ["nama" => "", "email" => ""];
$tampilNilai = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"]  = (isset($_POST["nama"]) && is_string($_POST["nama"])) ? trim($_POST["nama"]) : "";
    $data["email"] = (isset($_POST["email"]) && is_string($_POST["email"])) ? trim($_POST["email"]) : "";

    if ($data["nama"] === "") {
        $errors["nama"] = "Nama wajib diisi.";
    }
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email harus valid.";
    }

    if (!empty($errors)) {
        $pesan       = "Nama wajib diisi dan email harus valid.";
        $tampilNilai = true; // isian pengguna tidak dihapus
    } else {
        try {
            $db       = new Database();
            $pesanOk  = $db->insertUser($data["nama"], $data["email"]);
            $pesan    = $pesanOk ? "Data berhasil disimpan." : "Data gagal disimpan.";
            $tampilNilai = !$pesanOk;
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan       = "Terjadi kesalahan saat menyimpan data (email mungkin sudah terdaftar).";
            $tampilNilai = true;
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
if ($tampilNilai) {
    $form->setValues($data);
    $form->setErrors($errors);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}
        td{padding:4px 10px 4px 0;vertical-align:top}
        .ok{background:#e3f6e8;color:#14532d;padding:8px 12px;border-radius:4px}
        .gagal{background:#fde8ea;color:#7f1020;padding:8px 12px;border-radius:4px}
    </style>
</head>
<body>
<h2>Form Input User (OOP)</h2>

<?php if ($pesan !== ""): ?>
    <p class="<?= $pesanOk ? "ok" : "gagal" ?>"><?= e($pesan) ?></p>
<?php endif; ?>

<?php $form->displayForm(); ?>

<p>
    <a href="test_database.php">Lihat data pengguna</a> |
    <a href="index.php">Kembali ke aplikasi</a>
</p>
</body>
</html>
