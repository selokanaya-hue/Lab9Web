<?php
$errors = [];
$sukses = false;
$old = ['nama' => '', 'email' => '', 'pesan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($old['nama'] === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if (!validasiEmail($old['email'])) {      // memakai helper validasiEmail()
        $errors[] = 'Format email tidak valid.';
    }
    if ($old['pesan'] === '') {
        $errors[] = 'Pesan wajib diisi.';
    }
    $sukses = empty($errors);
}
?>
<section class="content">
    <h2>Kontak</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <?php if ($sukses): ?>
        <div class="alert alert-success">Terima kasih, <?= e($old['nama']) ?>. Pesan Anda: "<?= e(ringkasTeks($old['pesan'], 80)) ?>"</div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('kontak')) ?>">
        <?= csrf_field() ?>
        <label>Nama</label>
        <input type="text" name="nama" value="<?= e($old['nama']) ?>" required>
        <label>Email</label>
        <input type="text" name="email" value="<?= e($old['email']) ?>" required>
        <label>Pesan</label>
        <textarea name="pesan" rows="4" required><?= e($old['pesan']) ?></textarea>
        <button type="submit" class="btn">Kirim</button>
    </form>
</section>
