<?php
$hasil = $conn->query('SELECT COUNT(*) AS jumlah, COALESCE(SUM(stok),0) AS total_stok, COALESCE(SUM(harga_beli*stok),0) AS nilai FROM data_barang');
$ringkas = $hasil->fetch_assoc();
?>
<section class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang. Aplikasi ini adalah hasil refactoring CRUD Praktikum 8 ke struktur modular.</p>
    <div class="cards">
        <div class="card"><span>Jenis barang</span><strong><?= (int) $ringkas['jumlah'] ?></strong></div>
        <div class="card"><span>Total stok</span><strong><?= (int) $ringkas['total_stok'] ?></strong></div>
        <div class="card"><span>Nilai persediaan (harga beli)</span><strong><?= e(formatRupiah((float) $ringkas['nilai'])) ?></strong></div>
    </div>
    <p><a class="btn" href="<?= e(url('barang/list')) ?>">Kelola Data Barang</a></p>
</section>
