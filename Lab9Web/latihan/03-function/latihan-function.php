<?php
require_once __DIR__ . '/helpers.php';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Latihan Function - Halaman 1</title></head>
<body>
<h2>Latihan Function (halaman 1)</h2>
<ul>
    <li>Konversi 37 &deg;C = <?= konversiCelciusKeFahrenheit(37) ?> &deg;F</li>
    <li>Nilai 78 &rarr; predikat <?= e(tentukanStatusNilai(78)) ?></li>
    <li>Total belanja 3 x Rp 15.000 = <?= e(formatRupiah(hitungTotal(15000, 3))) ?></li>
    <li>Diskon 10% dari Rp 200.000 = <?= e(formatRupiah(hitungDiskon(200000))) ?></li>
    <li>Diskon 15% dari Rp 200.000 = <?= e(formatRupiah(hitungDiskon(200000, 15))) ?></li>
</ul>
<p><a href="contoh-panggil.php">Ke halaman 2</a></p>
</body></html>
