<?php
require __DIR__ . '/../akun.php';
halaman_akun('mahasiswa', 'nim', 'Mahasiswa', [
    'nim'=>['NIM','text'], 'nama'=>['Nama','text'], 'prodi'=>['Program Studi','text'], 'angkatan'=>['Angkatan','number'],
]);
