<?php
// Membuat tabel + akun awal. Aman dijalankan berulang. Hanya untuk terminal.
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/../app/bootstrap.php';

for ($i = 1; ; $i++) {               // tunggu database siap
    try { db(); break; }
    catch (PDOException $ex) { if ($i >= 30) throw $ex; sleep(2); }
}
foreach (array_filter(array_map('trim', explode(';', file_get_contents(__DIR__ . '/schema.sql')))) as $sql) db()->exec($sql);

if ((int)q('SELECT COUNT(*) FROM users')->fetchColumn() > 0) exit("Database sudah berisi data.\n");

$admin = env('ADMIN_PASSWORD');
if (strlen($admin) < 8) { fwrite(STDERR, "Set ADMIN_PASSWORD (minimal 8 karakter).\n"); exit(1); }
$akun = function (string $user, string $pw, string $role): string {
    q('INSERT INTO users (username,password,role) VALUES (?,?,?)', [$user, password_hash($pw, PASSWORD_DEFAULT), $role]);
    return db()->lastInsertId();
};
db()->beginTransaction();
$akun('admin', $admin, 'admin');

$demo = env('DEMO_PASSWORD');        // opsional: data contoh
if (strlen($demo) >= 8) {
    q('INSERT INTO dosen (user_id,nidn,nama) VALUES (?,?,?)', [$akun('0001', $demo, 'dosen'), '0001', 'Dosen Contoh']);
    $d = db()->lastInsertId();
    q('INSERT INTO mahasiswa (user_id,nim,nama,prodi,angkatan) VALUES (?,?,?,?,?)',
        [$akun('1001', $demo, 'mahasiswa'), '1001', 'Mahasiswa Contoh', 'Teknik Informatika', 2023]);
    foreach ([['TI101','Basis Data',3],['TI102','Pemrograman Web',3],['TI103','Rekayasa Perangkat Lunak',2]] as $mk) {
        q('INSERT INTO mata_kuliah (kode,nama,sks,dosen_id) VALUES (?,?,?,?)', [...$mk, $d]);
    }
}
db()->commit();
echo "Database siap.\n";
