# Kedai Kita: Secure Containerized Application

Aplikasi pemesanan makanan dan minuman berbasis web (PHP Native + MySQL) yang dikemas dengan Docker dan diberi pengamanan dasar. Proyek UAS Cloud Computing, lanjutan dari proyek UTS.

## Fitur

- Daftar menu dan pemesanan pelanggan (Dine In / Take Away), tanpa login
- Panel admin: pesanan, metering, billing (wajib login)
- REST API menu dan pesanan
- Login dengan password ter-hash, 2 role (`admin` dan `kasir`), pencatatan kejadian keamanan

## Cara menjalankan

Syarat: Docker Desktop.

1. Salin `.env.example` menjadi `.env`, lalu isi password sendiri.
2. Jalankan:

```
docker compose up -d --build
```

3. Tunggu sekitar 30 detik sampai database siap, lalu buka http://localhost:8080

Menghentikan: `docker compose down`. Menghapus database juga: `docker compose down -v`.

## Akun demo

| Username | Password | Akses |
|---|---|---|
| admin | PasswordAdminBaru | Semua halaman admin |
| kasir | PasswordKasirBaru | Hanya halaman pesanan |

Halaman login: http://localhost:8080/admin/login.php

## Pengamanan yang diterapkan

- Authentication: login memakai `password_hash` dan `password_verify`
- Authorization (RBAC): role `admin` dan `kasir`; akses ditolak dicatat
- Least privilege: aplikasi memakai user database `kafe_app` (hanya SELECT, INSERT, UPDATE, DELETE), bukan `root`
- Secret management: kredensial dibaca dari environment variable (`.env`), tidak ada di kode
- Container security: berjalan sebagai non-root (`www-data`), image diperbarui, `.dockerignore`, port database tidak dibuka ke luar, vulnerability scan dengan Docker Scout
- API: `POST`, `PUT`, `DELETE` menu hanya untuk admin; data pesanan hanya untuk admin dan kasir
- Monitoring: login berhasil, login gagal, dan akses ditolak tercatat di tabel `security_log`

## Struktur proyek

```
admin/        halaman admin (login, dashboard, pesanan, metering, billing)
api/          REST API menu dan pesanan
*.php         halaman pelanggan (index, menu, pesan, proses_pesan)
Dockerfile, docker-compose.yml, buat_user_db.sh, init.sql
```

## Catatan

Proyek ini untuk pembelajaran, bukan sistem tingkat production.