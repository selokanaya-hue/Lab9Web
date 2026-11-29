<?php
$pageTitle   = $pageTitle ?? 'Aplikasi PHP Modular';
$currentPage = $currentPage ?? 'dashboard';
$menu = [
    'dashboard'   => 'Dashboard',
    'barang/list' => 'Data Barang',
    'profil'      => 'Profil',
    'kontak'      => 'Kontak',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Lab9Web</title>
    <link rel="stylesheet" href="<?= e(base_url()) ?>/assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Praktikum 9 Pemrograman Web - Data Barang (database latihan1)</p>
    </header>
    <nav>
        <?php foreach ($menu as $route => $label): ?>
            <a href="<?= e(url($route)) ?>" class="<?= is_active($route, $currentPage) ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <main>
        <?= flash_render() ?>
