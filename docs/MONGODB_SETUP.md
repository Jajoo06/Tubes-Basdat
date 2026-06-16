# MongoDB Setup (Windows) for this Laravel project

Ringkasan singkat langkah yang diperlukan untuk menjalankan aplikasi ini dengan MongoDB pada Windows.

1) Pasang MongoDB Server
- Download MongoDB Community Server dari https://www.mongodb.com/try/download/community dan jalankan installer MSI, atau gunakan Chocolatey:

```powershell
choco install mongodb -y
```

2) Pasang ekstensi PHP `mongodb`
- Jika memakai WSL atau Linux: jalankan `pecl install mongodb` lalu tambahkan `extension=mongodb` di `php.ini`.
- Di Windows (PHP native): download DLL dari https://windows.php.net/downloads/pecl/releases/mongodb/ sesuai versi PHP (VC, x86/x64, TS/NTS), taruh file `php_mongodb.dll` di folder `ext`, lalu aktifkan di `php.ini` dengan:

```
extension=mongodb
```

- Restart server PHP (php-fpm/Apache/IIS) setelah mengubah `php.ini`.

3) Paket PHP untuk Laravel (sudah ditambahkan ke `composer.json`)
- Paket yang diperlukan: `jenssegers/mongodb` (model MongoDB untuk Laravel). Jika belum terinstal lokal, jalankan:

```bash
composer update
```

4) Konfigurasi environment
- Di file `.env` atur koneksi:

```
DB_CONNECTION=mongodb
MONGO_DSN=           # optional, contoh: mongodb://user:pass@host:27017/dbname
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=tubes
DB_USERNAME=
DB_PASSWORD=
DB_AUTHENTICATION_DATABASE=admin
```

5) Cache config dan uji koneksi

```bash
php artisan config:clear
php artisan config:cache

# Coba lewat tinker (harusnya tidak error jika ekstensi terpasang dan koneksi benar)
php artisan tinker
>>> \App\Models\User::first()
```

6) Catatan penting
- Pastikan ekstensi PHP `mongodb` benar-benar terpasang; tanpa ekstensi Laravel tidak bisa terhubung ke MongoDB. Cek `php -m | findstr mongodb`.
- Migrations SQL tidak berlaku untuk MongoDB — jika Anda memiliki data di database SQL, lakukan ekspor/import atau gunakan tools migrasi khusus.
- Jika memilih `MONGO_DSN`, itu akan mengoverride host/port/database pada koneksi yang kami konfigurasikan.

Butuh saya juga tambahkan langkah migrasi data dari MySQL/Postgres ke MongoDB? (ya/tidak)
