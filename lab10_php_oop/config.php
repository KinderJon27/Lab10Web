<?php
/**
 * config.php
 * Konfigurasi koneksi database dan base_url aplikasi.
 * Disesuaikan untuk XAMPP Windows dengan MySQL Port 3307.
 */

// Deteksi otomatis base_url berdasarkan lokasi index.php di htdocs
$scriptDir = isset($_SERVER["SCRIPT_NAME"])
    ? str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"]))
    : "/lab10_php_oop";
$autoBaseUrl = rtrim($scriptDir, "/") . "/";

$config = [
    "host"     => "127.0.0.1",
    "port"     => 3307,
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    // Otomatis menyesuaikan folder di htdocs (mis. /lab10_php_oop/ atau /Lab10Web/lab10_php_oop/)
    "base_url" => $autoBaseUrl,
];
