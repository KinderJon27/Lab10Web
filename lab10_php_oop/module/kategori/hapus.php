<?php
/**
 * module/kategori/hapus.php — Hapus kategori
 * Dijalankan oleh router untuk route: kategori/hapus (hanya POST).
 * Artikel yang memakai kategori ini tidak ikut terhapus; kolom kategori_id menjadi NULL
 * (ON DELETE SET NULL pada database.sql).
 */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("kategori/index");
}

$id = filter_var(post_text("id"), FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    flash("error", "ID kategori tidak valid.");
    redirect("kategori/index");
}

$db = new Database();

if ($db->delete("kategori", ["id" => $id])) {
    flash("success", "Kategori berhasil dihapus.");
} else {
    flash("error", "Kategori tidak ditemukan atau sudah dihapus.");
}
redirect("kategori/index");
