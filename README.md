# SIAKAD - Sistem Akademik Mahasiswa

PHP 8.3 (PDO) + MySQL 8 + Bootstrap 5.

## Fitur
- Admin: kelola mahasiswa, dosen, mata kuliah
- Dosen: input nilai mata kuliah yang diampu
- Mahasiswa: isi KRS (maks. 24 SKS), lihat KHS, IPS, IPK, cetak
- Keamanan: password di-hash, prepared statement, token CSRF, pembatasan per peran

## Struktur
    public/index.php   pintu masuk (document root)
    app/               logika dan halaman
    database/          schema.sql dan init.php

## Relasi database
    users 1--1 mahasiswa 1--* krs *--1 mata_kuliah *--1 dosen 1--1 users

## Menjalankan lokal (Docker)
    docker compose up --build
Buka http://localhost:8080. Akun: `admin` / `admin12345`, dosen `0001` / `demo12345`, mahasiswa `1001` / `demo12345`.

## Menjalankan lokal (XAMPP / Laragon)
1. Buat database `siakad`.
2. Di terminal, dari folder project, set `ADMIN_PASSWORD` lalu jalankan init:
   - PowerShell: `$env:ADMIN_PASSWORD="admin12345"; $env:DEMO_PASSWORD="demo12345"; php database/init.php`
   - Bash: `ADMIN_PASSWORD=admin12345 DEMO_PASSWORD=demo12345 php database/init.php`
3. `php -S localhost:8000 -t public`

Default koneksi: host 127.0.0.1, user root, tanpa password (ubah lewat variabel MYSQLHOST, MYSQLUSER, MYSQLPASSWORD, MYSQLDATABASE).

## Deploy ke Railway
1. Unggah isi folder ini ke repository GitHub (Dockerfile harus di root).
2. Di Railway: New Project > Deploy from GitHub repo.
3. Di project yang sama, tambahkan database MySQL.
4. Pada service web, tab Variables, isi (ganti `MySQL` bila nama service database berbeda):

       MYSQLHOST=${{MySQL.MYSQLHOST}}
       MYSQLPORT=${{MySQL.MYSQLPORT}}
       MYSQLUSER=${{MySQL.MYSQLUSER}}
       MYSQLPASSWORD=${{MySQL.MYSQLPASSWORD}}
       MYSQLDATABASE=${{MySQL.MYSQLDATABASE}}
       ADMIN_PASSWORD=<password kuat buatan sendiri>
       PERIODE=2026/2027 Ganjil

   `DEMO_PASSWORD` opsional, untuk data contoh.
5. Redeploy, lalu Settings > Networking > Generate Domain.

Catatan: akun awal hanya dibuat saat database masih kosong. Mengubah ADMIN_PASSWORD setelahnya tidak mengganti password; gunakan menu Ganti Password.

## Batasan
Belum ada jadwal kelas, persetujuan dosen wali, atau pembatasan percobaan login (hanya jeda 1 detik).
