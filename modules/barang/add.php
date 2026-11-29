<?php
$errors = [];
$old = ['kategori' => '', 'nama' => '', 'harga_beli' => '', 'harga_jual' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    $errors = array_merge($errors, validasi_barang($old));

    $gambar = null;
    if (!$errors) {
        $gambar = upload_gambar($_FILES['gambar'] ?? [], $errUpload);
        if ($errUpload) {
            $errors[] = $errUpload;
        }
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)');
        $hb = (float) $old['harga_beli'];
        $hj = (float) $old['harga_jual'];
        $st = (int) $old['stok'];
        $stmt->bind_param('sssddi', $old['kategori'], $old['nama'], $gambar, $hb, $hj, $st);
        $stmt->execute();
        flash_set('success', 'Barang berhasil ditambahkan.');
        redirect(url('barang/list'));
    }
}
?>
<section class="content">
    <h2>Tambah Barang</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('barang/add')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Nama Barang</label>
        <input type="text" name="nama" maxlength="30" value="<?= e($old['nama']) ?>" required>
        <label>Kategori</label>
        <input type="text" name="kategori" maxlength="30" value="<?= e($old['kategori']) ?>" required>
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" step="any" value="<?= e($old['harga_beli']) ?>" required>
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" step="any" value="<?= e($old['harga_jual']) ?>" required>
        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= e($old['stok']) ?>" required>
        <label>Gambar (opsional, maks. 2 MB)</label>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn btn-secondary" href="<?= e(url('barang/list')) ?>">Batal</a>
    </form>
</section>
