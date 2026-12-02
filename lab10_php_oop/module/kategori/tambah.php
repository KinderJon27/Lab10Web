<?php
/**
 * module/kategori/tambah.php — Tambah kategori
 * Dijalankan oleh router untuk route: kategori/tambah
 */
$db = new Database();

$data       = ["nama" => ""];
$errors     = [];
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"] = post_text("nama");

    if ($data["nama"] === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    } elseif (str_len($data["nama"]) > 100) {
        $errors["nama"] = "Nama kategori maksimal 100 karakter.";
    } elseif ($db->get("kategori", ["nama" => $data["nama"]])) {
        $errors["nama"] = "Kategori dengan nama tersebut sudah ada.";
    }

    if (empty($errors)) {
        if ($db->insert("kategori", ["nama" => $data["nama"]])) {
            flash("success", "Kategori berhasil ditambahkan.");
            redirect("kategori/index");
        }
        $pesanError = "Kategori gagal disimpan.";
    } else {
        $pesanError = "Periksa kembali isian yang ditandai.";
    }
}

$form = new Form($config["base_url"] . "kategori/tambah", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "placeholder" => "Contoh: Pemrograman"]);
$form->setValues($data);
$form->setErrors($errors);
?>
<h2>Tambah Kategori</h2>

<?php if ($pesanError !== ""): ?>
    <div class="alert alert-error"><?= e($pesanError) ?></div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= $baseUrl ?>kategori/index">&laquo; Kembali ke daftar kategori</a></p>
