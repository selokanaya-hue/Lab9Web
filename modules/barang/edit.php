<?php
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    flash_set('error', 'ID barang tidak valid.');
    redirect(url('barang/list'));
}

$stmt = $conn->prepare('SELECT * FROM data_barang WHERE id_barang = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$barang = $stmt->get_result()->fetch_assoc();
if (!$barang) {
    flash_set('error', 'Data barang tidak ditemukan.');
    redirect(url('barang/list'));
}

$errors = [];
$old = [
    'kategori'   => $barang['kategori'],
    'nama'       => $barang['nama'],
    'harga_beli' => $barang['harga_beli'],
    'harga_jual' => $barang['harga_jual'],
    'stok'       => $barang['stok'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    $errors = array_merge($errors, validasi_barang($old));

    $gambarBaru = null;
    if (!$errors) {
        $gambarBaru = upload_gambar($_FILES['gambar'] ?? [], $errUpload);
        if ($errUpload) {
            $errors[] = $errUpload;
        }
    }

    if (!$errors) {
        $gambar = $gambarBaru ?? $barang['gambar'];
        $hb = (float) $old['harga_beli'];
        $hj = (float) $old['harga_jual'];
        $st = (int) $old['stok'];
        $upd = $conn->prepare('UPDATE data_barang SET kategori=?, nama=?, gambar=?, harga_beli=?, harga_jual=?, stok=? WHERE id_barang=?');
        $upd->bind_param('sssddii', $old['kategori'], $old['nama'], $gambar, $hb, $hj, $st, $id);
        $upd->execute();
        if ($gambarBaru !== null) {
            hapus_gambar($barang['gambar']); // hapus gambar lama
        }
        flash_set('success', 'Data barang berhasil diubah.');
        redirect(url('barang/list'));
    }
}
?>
<section class="content">
    <h2>Ubah Barang</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('barang/edit', ['id' => $id])) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Nama Barang</label>
        <input type="text" name="nama" maxlength="30" value="<?= e($old['nama']) ?>" required>
        <label>Kategori</label>
        <input type="text" name="kategori" maxlength="30" value="<?= e($old['kategori']) ?>" required>
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" step="any" value="<?= e((string) $old['harga_beli']) ?>" required>
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" step="any" value="<?= e((string) $old['harga_jual']) ?>" required>
        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= e((string) $old['stok']) ?>" required>
        <label>Gambar (kosongkan jika tidak diganti)</label>
        <?php if (!empty($barang['gambar'])): ?>
            <img src="<?= e(base_url() . '/' . $barang['gambar']) ?>" alt="" width="90"><br>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a class="btn btn-secondary" href="<?= e(url('barang/list')) ?>">Batal</a>
    </form>
</section>
