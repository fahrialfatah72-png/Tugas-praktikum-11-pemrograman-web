# Lab10Web — Praktikum 10 + 11

**Pemrograman Web**  
Integrasi PHP OOP, Framework Modular, Autentikasi & Manajemen Sesi

## Struktur Direktori

```
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── README.md
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   └── dashboard/
│       └── index.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Persiapan

### 1. Database
1. Buka phpMyAdmin
2. Import file `database.sql`  
   atau jalankan manual perintah di dalamnya.

### 2. Konfigurasi
Edit `config.php` jika perlu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // sesuaikan password MySQL kamu
define('DB_NAME', 'lab10web');
define('BASE_URL', '/Lab10Web'); // sesuaikan nama folder
```

### 3. Letakkan Project
- XAMPP: `C:\xampp\htdocs\Lab10Web`
- Laragon: `C:\laragon\www\Lab10Web`

### 4. Aktifkan mod_rewrite
Pastikan `mod_rewrite` aktif di Apache (biasanya sudah aktif di XAMPP/Laragon).

## Daftar Route

| Route                | Keterangan              | Proteksi     |
|----------------------|-------------------------|--------------|
| /artikel/index       | Daftar artikel          | Publik       |
| /artikel/tambah      | Tambah artikel          | Login        |
| /artikel/ubah        | Ubah artikel            | Login        |
| /artikel/hapus       | Hapus artikel           | Login        |
| /auth/register       | Registrasi pengguna     | Publik       |
| /auth/login          | Login                   | Publik       |
| /auth/logout         | Logout                  | -            |
| /dashboard/index     | Dashboard user          | Login        |

## Fitur Praktikum 11

- Registrasi dengan validasi + password hashing (`password_hash`)
- Login dengan `password_verify` + `session_regenerate_id`
- Logout (hapus session + cookie)
- Proteksi route menggunakan class `Auth`
- Navigasi dinamis berdasarkan status login
- Role user (default `user`, bisa diubah jadi `admin` di database)

## Akun Uji
Setelah registrasi, cek tabel `users` di phpMyAdmin.  
Kolom `password_hash` harus berisi hash (contoh: `$2y$10$...`), **bukan** password asli.

Untuk role admin (opsional):
```sql
UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
```

## Cara Menjalankan
1. Pastikan Apache + MySQL sudah running
2. Buka browser: `http://localhost/Lab10Web/artikel/index`
3. Registrasi → Login → Dashboard

## Catatan
- Ganti semua `BASE_URL` jika nama foldermu berbeda.
- Jangan commit password asli di repository.
- File ini siap dibuka langsung di VS Code.
