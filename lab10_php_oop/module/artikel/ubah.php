<?php
/**
 * module/artikel/ubah.php — Ubah artikel (Update)
 * Dijalankan oleh router untuk route: artikel/ubah?id=...
 */
$db = new Database();

// id diambil dari query string dan divalidasi sebagai bilangan bulat positif
$rawId   = $_GET["id"] ?? ($routeId ?? "");
$id      = ($rawId !== "") ? filter_var($rawId, FILTER_VALIDATE_INT) : false;
$artikel = ($id !== false && $id > 0) ? $db->find("artikel", $id) : null;

if ($artikel === null) {
    flash("error", "Artikel tidak ditemukan.");
    redirect("artikel/index");
}

$pilihanKategori = [];
foreach ($db->get("kategori", [], "nama") as $kat) {
    $pilihanKategori[$kat["id"]] = $kat["nama"];
}
$pilihanStatus = ["draft" => "Draft", "publish" => "Publish"];
$pilihanTag    = ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "Web" => "Web"];

// Nilai awal form = data dari database
$data = [
    "judul"       => (string) $artikel["judul"],
    "kategori_id" => (string) ($artikel["kategori_id"] ?? ""),
    "status"      => (string) $artikel["status"],
    "tag"         => $artikel["tag"] !== "" ? explode(",", $artikel["tag"]) : [],
    "isi"         => (string) $artikel["isi"],
];
$errors     = [];
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"]       = post_text("judul");
    $data["kategori_id"] = post_text("kategori_id");
    $data["status"]      = post_text("status");
    $data["tag"]         = array_values(array_intersect(post_list("tag"), array_keys($pilihanTag)));
    $data["isi"]         = post_text("isi");

    if ($data["judul"] === "") {
        $errors["judul"] = "Judul wajib diisi.";
    } elseif (str_len($data["judul"]) > 150) {
        $errors["judul"] = "Judul maksimal 150 karakter.";
    }
    if (!array_key_exists($data["kategori_id"], $pilihanKategori)) {
        $errors["kategori_id"] = "Kategori wajib dipilih dari daftar yang tersedia.";
    }
    if (!array_key_exists($data["status"], $pilihanStatus)) {
        $errors["status"] = "Status wajib dipilih.";
    }
    if ($data["isi"] === "") {
        $errors["isi"] = "Isi artikel wajib diisi.";
    }

    if (empty($errors)) {
        $db->update("artikel", [
            "judul"       => $data["judul"],
            "kategori_id" => (int) $data["kategori_id"],
            "status"      => $data["status"],
            "tag"         => implode(",", $data["tag"]),
            "isi"         => $data["isi"],
        ], ["id" => $id]);

        flash("success", "Artikel berhasil diperbarui.");
        redirect("artikel/index");
    }
    $pesanError = "Periksa kembali isian yang ditandai.";
}

$form = new Form($config["base_url"] . "artikel/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("judul", "Judul", "text", [], ["required" => true, "placeholder" => "Judul artikel"]);
$form->addField("kategori_id", "Kategori", "select", $pilihanKategori, ["required" => true, "placeholder" => "-- Pilih kategori --"]);
$form->addField("status", "Status", "radio", $pilihanStatus, ["required" => true]);
$form->addField("tag", "Tag", "checkbox", $pilihanTag);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
$form->setValues($data);
$form->setErrors($errors);
?>
<h2>Ubah Artikel</h2>

<?php if ($pesanError !== ""): ?>
    <div class="alert alert-error"><?= e($pesanError) ?></div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= $baseUrl ?>artikel/index">&laquo; Kembali ke daftar artikel</a></p>
