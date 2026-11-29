<?php
/**
 * config/database.php
 * Satu-satunya tempat koneksi database dikelola (MySQLi, sama seperti Praktikum 8).
 * Dimuat dengan require_once dari index.php.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'latihan1';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Detail error tidak ditampilkan ke pengguna, hanya dicatat di log server
    error_log($e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}
