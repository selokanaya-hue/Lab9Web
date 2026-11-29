<?php
// Penghapusan hanya lewat POST + token CSRF, bukan lewat URL GET.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<section class="content"><h2>405 - Metode tidak diizinkan</h2>'
       . '<p>Penghapusan data harus melalui tombol Hapus.</p>'
       . '<a class="btn" href="' . e(url('barang/list')) . '">Kembali</a></section>';
    return;
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    flash_set('error', 'Token keamanan tidak valid.');
    redirect(url('barang/list'));
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    flash_set('error', 'ID barang tidak valid.');
    redirect(url('barang/list'));
}

$cari = $conn->prepare('SELECT gambar FROM data_barang WHERE id_barang = ?');
$cari->bind_param('i', $id);
$cari->execute();
$row = $cari->get_result()->fetch_assoc();

if (!$row) {
    flash_set('error', 'Data barang tidak ditemukan.');
    redirect(url('barang/list'));
}

$hapus = $conn->prepare('DELETE FROM data_barang WHERE id_barang = ?');
$hapus->bind_param('i', $id);
$hapus->execute();
hapus_gambar($row['gambar']);

flash_set('success', 'Barang berhasil dihapus.');
redirect(url('barang/list'));
