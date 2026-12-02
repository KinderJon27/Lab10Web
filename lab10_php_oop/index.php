<?php
/**
 * index.php — Front Controller / Router
 *
 * Semua permintaan masuk lewat file ini (lihat .htaccess).
 * Alur: baca PATH_INFO / REQUEST_URI -> pecah menjadi modul/halaman -> cocokkan dengan whitelist route
 *       -> tampilkan template header -> jalankan modul -> tampilkan template footer.
 */

ob_start();
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/config.php";

/* ------------------------------------------------------------------
 * Fungsi bantu yang dipakai bersama oleh template dan modul
 * ------------------------------------------------------------------ */

/** Escaping HTML untuk setiap nilai yang dicetak ke halaman. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

/** Menghitung panjang string UTF-8 dengan fallback jika ekstensi mbstring belum aktif di php.ini. */
function str_len($text)
{
    if (function_exists("mb_strlen")) {
        return mb_strlen((string) $text, "UTF-8");
    }
    return strlen((string) $text);
}

/** Memotong string panjang dengan fallback jika ekstensi mbstring belum aktif di php.ini. */
function str_truncate($text, $width = 80, $marker = "...")
{
    $text = (string) $text;
    if (function_exists("mb_strimwidth")) {
        return mb_strimwidth($text, 0, $width, $marker, "UTF-8");
    }
    if (strlen($text) <= $width) {
        return $text;
    }
    return substr($text, 0, max(0, $width - strlen($marker))) . $marker;
}

/** Menyimpan pesan sementara (flash) yang ditampilkan sekali di halaman berikutnya. */
function flash($type, $message)
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

/** Mengalihkan ke route aplikasi, mis. redirect("artikel/index"). */
function redirect($to)
{
    global $config;
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header("Location: " . $config["base_url"] . ltrim($to, "/"));
    exit;
}

/** Mengambil input POST bertipe teks (selalu string, sudah di-trim). */
function post_text($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : "";
}

/** Mengambil input POST berupa daftar (mis. checkbox), hanya berisi string. */
function post_list($key)
{
    if (!isset($_POST[$key]) || !is_array($_POST[$key])) {
        return [];
    }
    return array_values(array_filter($_POST[$key], "is_string"));
}

/* ------------------------------------------------------------------
 * Routing (mendukung PATH_INFO, ORIG_PATH_INFO, maupun REQUEST_URI)
 * ------------------------------------------------------------------ */

$baseUrl = e($config["base_url"]);

$path = $_SERVER["PATH_INFO"] ?? ($_SERVER["ORIG_PATH_INFO"] ?? "");
if ($path === "" && isset($_SERVER["REQUEST_URI"])) {
    $uriPath   = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "";
    $scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
    if ($scriptDir !== "" && strpos($uriPath, $scriptDir) === 0) {
        $path = substr($uriPath, strlen($scriptDir));
    } else {
        $path = $uriPath;
    }
    if (strpos($path, "/index.php") === 0) {
        $path = substr($path, strlen("/index.php"));
    }
}

$path     = trim($path, "/");
$segments = $path !== "" ? array_values(array_filter(explode("/", $path), "strlen")) : [];
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeId  = $segments[2] ?? null;

// Whitelist route: hanya route di sini yang boleh dijalankan.
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",

    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];

$routeKey = $module . "/" . $page;
// Mendukung format /modul/halaman maupun /modul/halaman/{id}
$validSegmentCount = count($segments) <= 2 || (count($segments) === 3 && ctype_digit((string) $routeId));
$found = $validSegmentCount && isset($routes[$routeKey]);

$pageTitle = $found ? ucfirst($module) . " - " . ucfirst($page) : "404 - Tidak ditemukan";

if (!$found) {
    http_response_code(404);
}

include __DIR__ . "/template/header.php";

if ($found) {
    ob_start();
    try {
        require $routes[$routeKey];
        ob_end_flush();
    } catch (Throwable $err) {
        ob_end_clean();
        error_log($err->getMessage());
        http_response_code(500);
        echo "<h2>Terjadi kesalahan</h2>";
        echo "<p>" . e($err->getMessage()) . "</p>";
        echo "<p>Pastikan MySQL berjalan di port <code>" . (int) ($config["port"] ?? 3306) . "</code> dan <code>database.sql</code> sudah diimpor.</p>";
    }
} else {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . $baseUrl . 'artikel/index">Kembali ke daftar artikel</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
