<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$https = ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || !empty($_SERVER['HTTPS']);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https]);
session_start();

$halaman = ['login','logout','beranda','mahasiswa','dosen','matakuliah','krs','khs','nilai','password'];
$p = is_string($_GET['p'] ?? null) ? $_GET['p'] : 'beranda';
if (!in_array($p, $halaman, true)) { http_response_code(404); exit('Halaman tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(400); exit('Sesi formulir kedaluwarsa, muat ulang halaman.');
}

// Sinkronkan sesi dengan database (akun yang dihapus langsung keluar)
if (isset($_SESSION['user'])) {
    $u = q('SELECT id, username, role FROM users WHERE id = ?', [$_SESSION['user']['id']])->fetch();
    if ($u) $_SESSION['user'] = $u; else unset($_SESSION['user']);
}

ob_start();
require __DIR__ . "/../app/pages/$p.php";
$konten = ob_get_clean();
require __DIR__ . '/../app/layout.php';
