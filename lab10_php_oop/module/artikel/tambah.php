<?php
/**
 * module/artikel/tambah.php — Tambah artikel (Create)
 * Dijalankan oleh router untuk route: artikel/tambah
 *
 * Form dibuat dengan class Form, data disimpan dengan class Database (prepared statement).
 * Validasi server-side dilakukan di sini; bila gagal, isian pengguna tetap ditampilkan.
 */
$db = new Database();

// Pilihan kategori diambil dari database: [id => nama]
$pilihanKategori = [];
foreach ($db->get("kategori", [], "nama") as $kat) {
    $pilihanKategori[$kat["id"]] = $kat["nama"];
}
$pilihanStatus = ["draft" => "Draft", "publish" => "Publish"];
$pilihanTag    = ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "Web" => "Web"];

// Nilai awal form
$data = [
    "judul"       => "",
    "kategori_id" => "",
    "status"      => "draft",
    "tag"         => [],
    "isi"         => "",
];
$errors     = [];
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["judul"]       = post_text("judul");
    $data["kategori_id"] = post_text("kategori_id");
    $data["status"]      = post_text("status");
    $data["tag"]         = array_values(array_intersect(post_list("tag"), array_keys($pilihanTag)));
    $data["isi"]         = post_text("isi");

    // Validasi server-side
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
        $berhasil = $db->insert("artikel", [
            "judul"       => $data["judul"],
            "kategori_id" => (int) $data["kategori_id"],
            "status"      => $data["status"],
            "tag"         => implode(",", $data["tag"]),
            "isi"         => $data["isi"],
        ]);

        if ($berhasil) {
            flash("success", "Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        }
        $pesanError = "Artikel gagal disimpan.";
    } else {
        $pesanError = "Periksa kembali isian yang ditandai.";
    }
}

// Membangun form dengan class Form
$form = new Form($config["base_url"] . "artikel/tambah", "Simpan Artikel");
$form->addField("judul", "Judul", "text", [], ["required" => true, "placeholder" => "Judul artikel"]);
$form->addField("kategori_id", "Kategori", "select", $pilihanKategori, ["required" => true, "placeholder" => "-- Pilih kategori --"]);
$form->addField("status", "Status", "radio", $pilihanStatus, ["required" => true]);
$form->addField("tag", "Tag", "checkbox", $pilihanTag);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
$form->setValues($data);
$form->setErrors($errors);
?>
<h2>Tambah Artikel</h2>

<?php if ($pesanError !== ""): ?>
    <div class="alert alert-error"><?= e($pesanError) ?></div>
<?php endif; ?>

<?php if (empty($pilihanKategori)): ?>
    <div class="alert alert-error">
        Belum ada kategori. <a href="<?= $baseUrl ?>kategori/tambah">Tambahkan kategori</a> terlebih dahulu.
    </div>
<?php endif; ?>

<?php $form->displayForm(); ?>
<p><a href="<?= $baseUrl ?>artikel/index">&laquo; Kembali ke daftar artikel</a></p>
