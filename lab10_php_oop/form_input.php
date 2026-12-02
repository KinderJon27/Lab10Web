<?php
/**
 * form_input.php — Praktik class Form (bagian 4.2 modul) + Latihan 2
 *
 * Latihan 2 — Pengembangan Form:
 *  1. Field tanggal lahir (input type="date")
 *  2. Atribut required pada definisi field
 *  3. Nilai default untuk select dan textarea
 *  4. Halaman penerima POST: form_hasil.php (menampilkan data dengan escaping HTML)
 *  5. Checkbox "hobi" dapat mengirim beberapa nilai sekaligus
 */
require_once __DIR__ . "/class/Form.php";

$form = new Form("form_hasil.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true, "placeholder" => "nama@contoh.com"]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan",
], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",   "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu"   => "Hindu", "Budha" => "Budha",
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling",
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Jl. ..., Kel. ..., Kec. ..."]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:760px;margin:24px auto;padding:0 16px;line-height:1.5}
        td{padding:4px 10px 4px 0;vertical-align:top}
    </style>
</head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
<p><a href="index.php">&laquo; Kembali ke aplikasi</a></p>
</body>
</html>
