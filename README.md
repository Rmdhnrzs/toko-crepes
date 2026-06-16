# D'lia Crepes — Laravel 10 Catalog & Admin Panel

Project ini adalah website katalog produk dinamis untuk brand **D'lia Crepes** menggunakan **Laravel 10**, **MySQL**, Blade, Bootstrap 5, AOS, dan SweetAlert2.

## Fitur Utama

### Website Publik
- Homepage profesional dengan hero section, CTA, keunggulan, produk populer, kategori, testimoni, dan kontak.
- Halaman menu dinamis dari database.
- Search produk berdasarkan nama.
- Filter kategori.
- Sorting harga terendah, harga tertinggi, terbaru, populer/best seller.
- Detail produk dengan tombol pesan WhatsApp otomatis.
- Halaman tentang kami.
- Halaman kontak dengan data dari website settings.

### Admin Panel
- Login admin sederhana dan aman menggunakan Auth Laravel.
- Dashboard ringkasan total produk, kategori, produk tersedia/tidak tersedia, best seller, dan produk terbaru.
- CRUD produk lengkap.
- CRUD kategori lengkap.
- Pengaturan konten website: brand, tagline, WhatsApp, alamat, jam operasional, sosial media, logo, banner, footer.
- Upload gambar produk, logo, dan banner menggunakan Laravel Storage.
- Preview gambar saat upload.
- Konfirmasi hapus menggunakan SweetAlert2.
- Tampilan responsif untuk desktop, tablet, dan mobile.

## Teknologi

- Laravel 10
- MySQL
- Blade Template
- Bootstrap 5 CDN
- Bootstrap Icons CDN
- AOS Animation CDN
- SweetAlert2 CDN
- Laravel Storage
- Laravel Request Validation
- Middleware `auth` dan `admin`

## Cara Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

Buka website:

```txt
http://127.0.0.1:8000
```

## Konfigurasi Database `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dlia_crepes
DB_USERNAME=root
DB_PASSWORD=
```

Buat database terlebih dahulu di MySQL:

```sql
CREATE DATABASE dlia_crepes;
```

## Akun Admin Default

```txt
URL      : /admin/login
Email    : admin@dliacrepes.com
Password : password123
```

## Route Publik

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Homepage |
| GET | `/menu` | Daftar produk |
| GET | `/menu/{slug}` | Detail produk |
| GET | `/tentang-kami` | Tentang brand |
| GET | `/kontak` | Kontak |

## Route Admin

| Method | URL | Fungsi |
|---|---|---|
| GET | `/admin/login` | Form login admin |
| POST | `/admin/login` | Proses login |
| POST | `/admin/logout` | Logout |
| GET | `/admin/dashboard` | Dashboard admin |
| Resource | `/admin/products` | CRUD produk |
| Resource | `/admin/categories` | CRUD kategori |
| GET/PUT | `/admin/settings` | Pengaturan website |

## Struktur Project Penting

```txt
app/
  Http/
    Controllers/
      Frontend/
      Admin/
    Middleware/
    Requests/
  Models/
resources/
  views/
    frontend/
    admin/
routes/
  web.php
database/
  migrations/
  seeders/
public/
  images/
```

## Deployment Sederhana

1. Upload project ke hosting/VPS.
2. Arahkan document root ke folder `public`.
3. Jalankan `composer install --optimize-autoloader --no-dev`.
4. Set `.env` production.
5. Jalankan:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

6. Pastikan permission folder berikut writable:

```txt
storage/
bootstrap/cache/
```

## Catatan

Project ini tidak menyertakan folder `vendor`, sehingga tetap ringan. Jalankan `composer install` setelah extract zip.
