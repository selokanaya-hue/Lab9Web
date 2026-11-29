<?php
require_once __DIR__ . '/helpers.php';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Latihan Function - Halaman 2</title></head>
<body>
<h2>Latihan Function (halaman 2)</h2>
<p>Harga: <?= e(formatRupiah(150000)) ?></p>
<p>Uji escaping: <?= e('<script>alert("uji")</script>') ?></p>
<p>Nilai 92 &rarr; <?= e(tentukanStatusNilai(92)) ?></p>
<p><a href="latihan-function.php">Ke halaman 1</a></p>
</body></html>
