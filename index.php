<?php
/**
 * index.php - titik masuk aplikasi sekaligus router (whitelist).
 */
session_start();
ob_start(); // agar header('Location') tetap bisa dipakai di dalam modul

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// Daftar rute yang BOLEH diakses (whitelist)
$routes = [
    'dashboard'   => __DIR__ . '/views/dashboard.php',
    'profil'      => __DIR__ . '/views/profil.php',
    'kontak'      => __DIR__ . '/views/kontak.php',
    'barang/list' => __DIR__ . '/modules/barang/list.php',
    'barang/add'  => __DIR__ . '/modules/barang/add.php',
    'barang/edit' => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
];

$titles = [
    'dashboard'     => 'Dashboard',
    'profil'        => 'Profil',
    'kontak'        => 'Kontak',
    'barang/list'   => 'Data Barang',
    'barang/add'    => 'Tambah Barang',
    'barang/edit'   => 'Ubah Barang',
    'barang/delete' => 'Hapus Barang',
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $currentPage = '404';
    $pageTitle   = '404 - Tidak ditemukan';
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $currentPage = $page;
    $pageTitle   = $titles[$page];
    $contentFile = $routes[$page];
}

require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';
