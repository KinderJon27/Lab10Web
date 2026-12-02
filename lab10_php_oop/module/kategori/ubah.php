<?php
/**
 * module/kategori/ubah.php — Ubah kategori
 * Dijalankan oleh router untuk route: kategori/ubah?id=...
 */
$db = new Database();

$rawId    = $_GET["id"] ?? ($routeId ?? "");
$id       = ($rawId !== "") ? filter_var($rawId, FILTER_VALIDATE_INT) : false;
$kategori = ($id !== false && $id > 0) ? $db->find("kategori", $id) : null;

if ($kategori === null) {
    flash("error", "Kategori tidak ditemukan.");
    redirect("kategori/index");
}

$data       = ["nama" => (string) $kategori["nama"]];
$errors     = [];
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"] = post_text("nama");

    if ($data["nama"] === "") {
        $errors["nama"] = "Nama kategori wajib diisi.";
    } elseif (str_len($data["nama"]) > 100) {
        $errors["nama"] = "Nama kategori maksimal 100 karakter.";
    } else {
        // Nama boleh sama dengan nama sendiri, tetapi tidak boleh sama dengan kategori lain
        foreach ($db->get("kategori", ["nama" => $data["nama"]]) as $lain) {
            if ((int) $lain["id"] !== $id) {
                $errors["nama"] = "Kategori dengan nama tersebut sudah ada.";
            }
        }
    }

    if (empty($errors)) {
        $db->update("kategori", ["nama" => $data["nama"]], ["id" => $id]);
        flash("success", "Kategori berhasil diperbarui.");
        redirect("kategori/index");
    }
    $pesanError = "Periksa kembali isian yang ditandai.";
}

$form = new Form($config["base_url"] . "kategori/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues($data);
$form->setErrors($errors);
?>
<h2>Ubah Kategori</h2>

<?php if ($pesanError !== ""): ?>
    <div class="alert alert-error"><?= e($pesanError) ?></div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= $baseUrl ?>kategori/index">&laquo; Kembali ke daftar kategori</a></p>
