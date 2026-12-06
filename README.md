# SIM Leads PMB

Prototipe tugas kuliah Sistem Informasi untuk mencatat leads minat PMB Teknik Informatika Universitas XY. Ini bukan sistem resmi dan data seeder hanya data contoh.

## Kebutuhan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP `curl`, `pdo_sqlite`, dan `sqlite3` untuk pengembangan SQLite

## Menjalankan aplikasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Form publik tersedia di `/daftar`, login staf di `/login`, dan halaman rekap di `/rekap`.

Seeder membuat akun prototipe berikut (kata sandi awal keduanya `password`):

- Admin: `admin@contoh.test`
- Viewer: `viewer@contoh.test`

Ganti kata sandi contoh sebelum penggunaan selain lokal. Pendaftaran akun staf publik memang dinonaktifkan.

## Notifikasi

Mail memakai `MAIL_MAILER=log` secara bawaan; isi notifikasi dapat dilihat pada `storage/logs/laravel.log`. Untuk Mailtrap, atur `MAIL_MAILER=smtp` serta variabel SMTP terkait di `.env`.

Channel WhatsApp terpisah memakai endpoint generik yang menerima JSON `to` dan `message` dengan autentikasi Bearer. Isi `WHATSAPP_API_URL`, `WHATSAPP_API_KEY`, dan `WHATSAPP_ADMIN_TO` di `.env` sesuai gateway yang digunakan. Jika kunci API kosong, channel WhatsApp tidak dipanggil.

## Menguji

```powershell
php artisan test
```

Untuk memakai MySQL, atur `DB_CONNECTION=mysql` dan kredensial database di `.env`, lalu jalankan `php artisan migrate --seed`.
