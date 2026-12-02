<?php
/**
 * form_hasil.php — Halaman penerima POST dari form_input.php (Latihan 2, langkah 4 dan 5)
 * Data dicetak ulang dengan escaping HTML. Validasi tetap dilakukan di sisi server.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function teks($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : "";
}

function daftar($key)
{
    if (!isset($_POST[$key]) || !is_array($_POST[$key])) {
        return [];
    }
    return array_values(array_filter($_POST[$key], "is_string"));
}

$agamaValid = ["Islam", "Kristen", "Katolik", "Hindu", "Budha"];
$hobiValid  = ["Membaca", "Coding", "Traveling"];

$adaPost = $_SERVER["REQUEST_METHOD"] === "POST";
$errors  = [];
$hobi    = [];

if ($adaPost) {
    $nama          = teks("nama");
    $email         = teks("email");
    $pass          = teks("pass");
    $tanggalLahir  = teks("tanggal_lahir");
    $jenisKelamin  = teks("jenis_kelamin");
    $agama         = teks("agama");
    $alamat        = teks("alamat");
    $hobi          = array_values(array_intersect(daftar("hobi"), $hobiValid));

    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }
    if ($pass === "") {
        $errors[] = "Password wajib diisi.";
    }
    $tgl = DateTime::createFromFormat("Y-m-d", $tanggalLahir);
    if (!$tgl || $tgl->format("Y-m-d") !== $tanggalLahir) {
        $errors[] = "Tanggal lahir tidak valid.";
    }
    if (!in_array($jenisKelamin, ["L", "P"], true)) {
        $errors[] = "Jenis kelamin wajib dipilih.";
    }
    if (!in_array($agama, $agamaValid, true)) {
        $errors[] = "Agama tidak valid.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Form</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}
        table{border-collapse:collapse}
        th,td{border:1px solid #ccd;padding:6px 10px;text-align:left;vertical-align:top}
        th{background:#eef2f7}
        .error{color:#b00020}
    </style>
</head>
<body>
<h2>Data yang Diterima</h2>

<?php if (!$adaPost): ?>
    <p>Belum ada data yang dikirim. Silakan isi formulir terlebih dahulu.</p>
<?php elseif (!empty($errors)): ?>
    <ul class="error">
        <?php foreach ($errors as $pesan): ?>
            <li><?= e($pesan) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <table>
        <tr><th>Nama</th><td><?= e($nama) ?></td></tr>
        <tr><th>Email</th><td><?= e($email) ?></td></tr>
        <tr><th>Password</th><td><em>diterima (tidak ditampilkan)</em></td></tr>
        <tr><th>Tanggal Lahir</th><td><?= e($tanggalLahir) ?></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= $jenisKelamin === "L" ? "Laki-laki" : "Perempuan" ?></td></tr>
        <tr><th>Agama</th><td><?= e($agama) ?></td></tr>
        <tr><th>Hobi</th><td><?= empty($hobi) ? "-" : e(implode(", ", $hobi)) ?></td></tr>
        <tr><th>Alamat</th><td><?= nl2br(e($alamat)) ?></td></tr>
    </table>
<?php endif; ?>

<p><a href="form_input.php">&laquo; Kembali ke form</a> | <a href="index.php">Kembali ke aplikasi</a></p>
</body>
</html>
