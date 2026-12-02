<?php
/**
 * module/artikel/hapus.php — Hapus artikel (Delete)
 * Dijalankan oleh router untuk route: artikel/hapus
 * Hanya menerima POST (dari tombol Hapus di daftar artikel), lalu kembali ke daftar.
 */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}

$id = filter_var(post_text("id"), FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    flash("error", "ID artikel tidak valid.");
    redirect("artikel/index");
}

$db = new Database();

if ($db->delete("artikel", ["id" => $id])) {
    flash("success", "Artikel berhasil dihapus.");
} else {
    flash("error", "Artikel tidak ditemukan atau sudah dihapus.");
}
redirect("artikel/index");
