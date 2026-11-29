<?php
/**
 * helpers/functions.php
 * Kumpulan function umum yang dipakai banyak modul.
 */

/* ---------- Tampilan & format ---------- */

// Escaping output agar input pengguna tidak dijalankan sebagai HTML/JS
function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $maks = 50): string
{
    $teks = trim($teks);
    if (mb_strlen($teks) <= $maks) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $maks)) . '...';
}

/* ---------- URL & routing ---------- */

function base_url(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($dir, '/');
}

// Membuat tautan routing: url('barang/edit', ['id' => 3]) => .../index.php?page=barang/edit&id=3
function url(string $page = 'dashboard', array $params = []): string
{
    $query = http_build_query(array_merge(['page' => $page], $params));
    return base_url() . '/index.php?' . str_replace('%2F', '/', $query);
}

function redirect(string $tujuan): void
{
    header('Location: ' . $tujuan);
    exit;
}

// Menu aktif: sama jika segmen pertama rute sama (barang/list, barang/add => "barang")
function is_active(string $route, string $current): bool
{
    return explode('/', $route)[0] === explode('/', $current)[0];
}

/* ---------- Flash message (pesan sukses/gagal) ---------- */

function flash_set(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function flash_render(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $kelas = $f['tipe'] === 'success' ? 'alert-success' : 'alert-error';
    return '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ---------- Validasi & upload data barang ---------- */

function validasi_barang(array $d): array
{
    $err = [];
    if ($d['kategori'] === '' || mb_strlen($d['kategori']) > 30) {
        $err[] = 'Kategori wajib diisi (maksimal 30 karakter).';
    }
    if ($d['nama'] === '' || mb_strlen($d['nama']) > 30) {
        $err[] = 'Nama barang wajib diisi (maksimal 30 karakter).';
    }
    if (!is_numeric($d['harga_beli']) || $d['harga_beli'] < 0) {
        $err[] = 'Harga beli harus berupa angka dan tidak negatif.';
    }
    if (!is_numeric($d['harga_jual']) || $d['harga_jual'] < 0) {
        $err[] = 'Harga jual harus berupa angka dan tidak negatif.';
    }
    if (filter_var($d['stok'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $err[] = 'Stok harus berupa bilangan bulat tidak negatif.';
    }
    return $err;
}

function upload_gambar(array $file, ?string &$error = null): ?string
{
    $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($kode === UPLOAD_ERR_NO_FILE) {
        return null; // gambar bersifat opsional
    }
    if ($kode !== UPLOAD_ERR_OK) {
        $error = 'Upload gambar gagal.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran gambar maksimal 2 MB.';
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) || @getimagesize($file['tmp_name']) === false) {
        $error = 'File harus berupa gambar (jpg, png, gif, webp).';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../assets/img/' . $nama)) {
        $error = 'Gambar tidak dapat disimpan. Periksa izin folder assets/img.';
        return null;
    }
    return 'assets/img/' . $nama;
}

function hapus_gambar(?string $path): void
{
    if ($path && strpos($path, 'assets/img/') === 0 && strpos($path, '..') === false) {
        $file = __DIR__ . '/../' . $path;
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
