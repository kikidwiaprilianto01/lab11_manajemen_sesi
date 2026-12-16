# Lab11Web – PHP OOP, Framework Modular, dan Autentikasi

Project Praktikum 10 (PHP OOP dan Framework Modular) yang dilanjutkan pada
Praktikum 11 dengan fitur **registrasi, login, logout, session, dan hak akses (role)**.
Struktur Praktikum 10 (class, module, template, routing whitelist) dipertahankan;
Praktikum 11 hanya menambah class `Auth`, modul `auth/`, `dashboard/`, `profil/`,
`admin/`, dan memperluas class `Database`.

## Struktur direktori

```
lab10_php_oop/
├── .htaccess                 URL rewrite -> index.php/<path>, blokir akses langsung ke folder internal
├── config.php                base_url + konfigurasi database
├── index.php                 front controller: session, router whitelist, proteksi route
├── class/
│   ├── Database.php          koneksi MySQLi, CRUD artikel, + findUserByEmail/registerUser/getUsers  [diubah P11]
│   ├── Form.php              pembangun form HTML
│   └── Auth.php              check/user/requireLogin/requireRole                                    [BARU P11]
├── module/
│   ├── artikel/              index, tambah, ubah, hapus                                             [P10]
│   ├── auth/                 register, login, logout                                                [BARU P11]
│   ├── dashboard/index.php                                                                          [BARU P11]
│   ├── profil/index.php                                                                             [BARU P11]
│   └── admin/kelola.php      khusus role admin                                                      [BARU P11]
├── template/
│   ├── header.php  sidebar.php (menu sesuai status login)  footer.php
├── assets/style.css
└── database/
    ├── lab10_php_oop.sql          skema lengkap (instalasi baru)
    └── migrasi_praktikum11.sql    migrasi dari database Praktikum 10
```

## Konfigurasi database

`config.php` mengembalikan array:

| Kunci | Default | Keterangan |
|---|---|---|
| `base_url` | `/lab10_php_oop` | Awalan URL project (tanpa `/` di akhir). Kosongkan jika memakai virtual host. |
| `db.host` | `localhost` | |
| `db.username` | `root` | |
| `db.password` | *(kosong)* | |
| `db.db_name` | `latihan_oop` | Dibuat oleh `database/lab10_php_oop.sql`. |

## Perubahan skema `users`

Praktikum 10: `id`, `nama`, `email`. Praktikum 11 menambahkan `password_hash` dan `role`
serta indeks UNIQUE pada `email`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED, PK, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) NOT NULL | |
| `email` | VARCHAR(100) NOT NULL, **UNIQUE** | |
| `password_hash` | VARCHAR(255) NOT NULL | hasil `password_hash()`; password asli tidak pernah disimpan |
| `role` | VARCHAR(20) NOT NULL, default `'user'` | `user` atau `admin` |

Tabel kosong cukup memakai:

```sql
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);
```

Tabel yang sudah berisi data dimigrasi bertahap (kolom hash dibuat nullable dulu, hash akun
lama diisi, baru diubah menjadi NOT NULL). Langkah lengkap ada di
`database/migrasi_praktikum11.sql`.

## Daftar route

URL berbentuk `/<modul>/<halaman>`, mis. `http://localhost/lab10_php_oop/auth/login`.
Route tanpa path (`/`) dialihkan ke `artikel/index`. Route yang tidak ada di whitelist
menghasilkan **404**.

| Route | Akses | Keterangan |
|---|---|---|
| `artikel/index` | publik | Daftar artikel (tombol ubah/hapus hanya tampil jika login) |
| `artikel/tambah` | login | Tambah artikel |
| `artikel/ubah?id=` | login | Ubah artikel |
| `artikel/hapus` | login (POST) | Hapus artikel; permintaan GET tidak menghapus |
| `auth/register` | publik | Registrasi akun (role selalu `user`) |
| `auth/login` | publik | Login |
| `auth/logout` | – | Hapus session dan cookie session |
| `dashboard/index` | login | Dashboard |
| `profil/index` | login | Nama, email, dan role dari session |
| `admin/kelola` | login + role `admin` | Daftar pengguna; role `user` mendapat **403** |

Pemeriksaan akses dilakukan di sisi server oleh router (`$protectedRoutes` dan
`$roleRoutes` di `index.php`), bukan hanya dengan menyembunyikan menu.

## Akun uji

Password tidak ditulis di repository. Akun dibuat sendiri lewat halaman registrasi
dengan password pilihan sendiri (minimal 8 karakter).

| Email contoh | Role | Cara membuat |
|---|---|---|
| `user@example.com` | `user` | Registrasi biasa di `/auth/register` |
| `admin@example.com` | `admin` | Registrasi biasa, lalu jalankan di phpMyAdmin (SQL di bawah), lalu login ulang |

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

Formulir registrasi publik tidak memiliki pilihan role; field `role` yang dikirim
manual diabaikan server dan role selalu diisi `user`.

## Fitur keamanan

- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Semua query yang menerima input memakai *prepared statement*.
- `session_regenerate_id(true)` setelah login; cookie session `HttpOnly` dan `SameSite=Lax`.
- Hanya `id`, `nama`, `email`, `role` yang disimpan di session (tanpa password/hash).
- Pesan gagal login bersifat umum, sehingga tidak membocorkan apakah sebuah email terdaftar.
- Semua data pengguna ditampilkan dengan `htmlspecialchars()`.
- Router memakai whitelist; path file tidak pernah dibentuk dari input URL.
- Penghapusan artikel hanya lewat POST.
- `.htaccess` memblokir akses langsung ke `class/`, `module/`, `template/`, `database/`, dan `config.php`.


| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | ✔ |
| 2 | Registrasi data kosong / email tidak valid | Validasi server menolak | ✔ |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | ✔ |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" | ✔ |
| 5 | Registrasi valid | Data tersimpan; `password_hash` berupa hash (`$2y$...`) | ✔ |
| 6 | Login password salah | Ditolak dengan pesan umum | ✔ |
| 7 | Login benar | Session dibuat dan dashboard terbuka | ✔ |
| 8 | Dashboard tanpa login | Dialihkan ke halaman login | ✔ |
| 9 | Refresh dashboard | Status login tetap aktif | ✔ |
| 10 | Logout lalu akses dashboard | Session berakhir; akses ditolak | ✔ |
| 11 | Route tak terdaftar | Router menampilkan 404 | ✔ |
| 12 | Role `user` membuka `admin/kelola` | Server menolak dengan 403 | ✔ |
| 12.2 | Role `admin` membuka `admin/kelola` | Daftar pengguna tampil | ✔ |
