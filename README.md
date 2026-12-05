# SIAKAD - Sistem Akademik Mahasiswa

Aplikasi web untuk mengelola data akademik: data master, Kartu Rencana Studi (KRS), input nilai, dan Kartu Hasil Studi (KHS). Memiliki tiga peran pengguna: admin, dosen, dan mahasiswa.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

## Fitur
| Peran | Fitur |
|---|---|
| Admin | Kelola data mahasiswa, dosen, dan mata kuliah |
| Dosen | Input nilai untuk mata kuliah yang diampu |
| Mahasiswa | Isi KRS (maks. 24 SKS), lihat KHS, IPS, IPK, dan cetak |

Semua peran dapat mengganti password sendiri.

**Keamanan:** password di-hash, prepared statement, token CSRF, dan pembatasan akses per peran.

## Screenshot

### Login
![Halaman login](docs/screenshots/01-login.png)

### Admin
| Dashboard | Data Mahasiswa |
|---|---|
| ![Dashboard admin](docs/screenshots/02-dashboard-admin.png) | ![Data mahasiswa](docs/screenshots/03-data-mahasiswa.png) |

| Data Dosen | Data Mata Kuliah |
|---|---|
| ![Data dosen](docs/screenshots/04-data-dosen.png) | ![Data mata kuliah](docs/screenshots/05-data-matakuliah.png) |

### Mahasiswa
| Kartu Rencana Studi | Kartu Hasil Studi |
|---|---|
| ![KRS](docs/screenshots/06-krs.png) | ![KHS](docs/screenshots/07-khs.png) |

### Dosen
![Input nilai](docs/screenshots/08-input-nilai.png)

## Struktur
    public/index.php   pintu masuk (document root)
    app/               logika dan halaman
    database/          schema.sql dan init.php
    docker/            skrip start container
    docs/screenshots/  gambar untuk README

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
