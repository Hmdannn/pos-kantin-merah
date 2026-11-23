# Deploy CI4 ke InfinityFree (aldooktavian.infinityfree.io)

Panduan ini untuk mengatasi **403 Forbidden** dan memastikan struktur CI4 aman di shared hosting InfinityFree (document root: `htdocs`).

## Penyebab 403 yang paling umum di InfinityFree

1. **Tidak ada `index.php`/`.htaccess` yang valid di document root (`htdocs`)** - InfinityFree menampilkan 403 saat direktori tidak punya index.
2. **Directive `.htaccess` tidak diizinkan** - mis. `Options -Indexes`, `Options +FollowSymLinks`, `ServerSignature` dapat memicu 403/500 di shared hosting.
3. **Struktur upload salah** - file CI4 ada, tapi `index.php` tidak menunjuk ke `app/Config/Paths.php` dengan benar.
4. **Permission salah** - folder/file permission tidak sesuai (ideal: folder 755, file 644).

## Rekomendasi: Skenario A (paling aman untuk InfinityFree)

**Isi `public/` dipindahkan ke root `htdocs`, dan folder inti CI4 (`app`, `vendor`, `writable`, dll) diletakkan di `htdocs` juga (di luar akses publik lewat proteksi .htaccess).**

### Struktur akhir di `htdocs` (InfinityFree)

```
htdocs/
├── .htaccess                  <- dari public/.htaccess (WAJIB)
├── index.php                  <- dari public/index.php (WAJIB, sudah diperbaiki)
├── favicon.ico                <- dari public/
├── robots.txt                 <- dari public/
├── assets/                    <- dari public/assets/
├── uploads/                   <- dari public/uploads/ (jika ada)
├── app/                       <- folder app (JANGAN di dalam public)
├── vendor/                    <- folder vendor (WAJIB, hasil composer)
├── writable/                  <- folder writable (WAJIB, harus writable)
├── .env                       <- dibuat di server dari env.production.example (JANGAN commit)
└── (opsional, sebaiknya jangan di webroot) tests/, spark, composer.json, composer.lock
```

> **JANGAN** upload folder `.git/` ke hosting.

### Langkah upload Skenario A

1. Di lokal, pastikan `vendor/` ada (`composer install --no-dev` jika perlu).
2. Upload **isi** folder `public/` ke `htdocs/` (bukan folder public-nya).
3. Upload folder `app/`, `vendor/`, `writable/` ke `htdocs/` (sejajar dengan `index.php`).
4. Salin `env.production.example` menjadi `.env` di `htdocs/`, lalu isi `database.default.password` dan `encryption.key`.
5. Pastikan file `htdocs/.htaccess` adalah isi dari `public/.htaccess` repo ini (bukan root .htaccess repo).
6. Set permission: folder `755`, file `644`. Folder `writable/` dan subfoldernya harus writable (755/775 sesuai panel).

## Alternatif: Skenario B (seluruh project di htdocs)

Jika ingin upload seluruh project apa adanya ke `htdocs`:

```
htdocs/
├── .htaccess          <- dari ROOT repo (rewrite ke public/)
├── index.php          <- dari ROOT repo (fallback ke public/index.php)
├── app/
├── public/
│   ├── .htaccess      <- dari public/.htaccess repo
│   ├── index.php      <- dari public/index.php repo
│   └── assets/...
├── vendor/
├── writable/
├── .env
└── ...
```

Pastikan `htdocs/.htaccess` adalah root `.htaccess` dari repo ini (yang me-rewrite ke `public/`), **bukan** `public/.htaccess`.

## Konfigurasi `.env` produksi (aman)

Gunakan `env.production.example` sebagai template. Nilai minimum:

```env
CI_ENVIRONMENT = production
app.baseURL = 'http://aldooktavian.infinityfree.io/'
app.indexPage = ''

database.default.hostname = sql101.infinityfree.com
database.default.database = if0_43497466_kantin_merah_db
database.default.username = if0_43497466
database.default.password = 'ISI_PASSWORD_ASLI_DI_SERVER'
database.default.DBDriver = MySQLi
database.default.port = 3306

# Wajib: generate dengan "php spark key:generate --show"
encryption.key =
```

**Keamanan:** `.env` sudah di `.gitignore` dan dihapus dari tracking git (`git rm --cached .env`). Jangan pernah commit `.env` berisi password.

## Perbaikan yang diterapkan di repo

- **`public/.htaccess`**: hapus `ServerSignature Off` (berisiko di shared hosting), tambah `DirectoryIndex`, tambah proteksi `FilesMatch` untuk file sensitif, pertahankan tanpa `Options`.
- **`.htaccess` (root, Skenario B)**: rewrite aman ke `public/`, blokir akses sensitif (`.env`, `.git`, `app`, `vendor`, `writable`, dll) hanya di luar `/public/`.
- **`index.php` (root, Skenario B)**: fallback ke `public/index.php` atau bootstrap langsung.
- **`public/index.php`**: sudah punya deteksi kandidat `Paths.php` untuk beberapa struktur deploy (publik di public/, flat htdocs, subfolder).
- **`.env`**: dihapus dari git tracking; template produksi ditambahkan sebagai `env.production.example`.

## Checklist verifikasi jika masih 403

1. **Pastikan file ada di tempat yang benar**: `htdocs/index.php` dan `htdocs/.htaccess` harus ada. Tes dengan membuka `http://aldooktavian.infinityfree.io/index.php` langsung.
2. **Uji .htaccess minimal**: sementara rename `.htaccess` menjadi `.htaccess.bak`, lalu buat `.htaccess` baru berisi hanya:
   ```apache
   DirectoryIndex index.php
   ```
   Jika `/index.php` bisa dibuka tapi `/` masih 403, masalahnya di aturan rewrite/index. Kembalikan `.htaccess` asli setelah tes.
3. **Uji index.php murni**: buat file `htdocs/test.php` berisi `<?php echo 'ok';` lalu buka `/test.php`. Jika 403 juga, masalahnya permission/akun, bukan CI4.
4. **Cek permission**: folder 755, file 644. Jangan 777. `writable/` harus writable.
5. **Cek error log**: di panel InfinityFree/vista panel, buka Error Logs untuk melihat penyebab 403 sebenarnya.
6. **Cek apakah .htaccess ditolak**: jika setelah upload `.htaccess` situs jadi 500/403, hapus directive yang dicurigai. File di repo ini sudah menghindari `Options`, `ServerSignature`, `php_flag/php_value`.
7. **Pastikan `vendor/` ter-upload**: CI4 butuh `vendor/codeigniter4/framework/system`. Jika hilang, akan muncul error 503 dari `index.php`, bukan 403 - tapi tetap cek.
8. **Skenario campur**: jangan mencampur root `.htaccess` Skenario B dengan `index.php` Skenario A. Pilih satu skenario dan ikuti strukturnya persis.

## Catatan keamanan

- Jangan upload `.git/`, `.env`, `tests/`, `composer.lock` jika tidak perlu.
- `app/.htaccess` dan `writable/.htaccess` sudah memblokir akses langsung (Require all denied) - jangan hapus.
- Setelah deploy berhasil, set `CI_ENVIRONMENT = production` dan `logger.threshold = 4`.
- Ganti semua kredensial default/dev; pastikan `encryption.key` terisi.
