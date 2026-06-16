# Requirement Mapping — D'lia Crepes

Dokumen ini memetakan requirement utama ke file implementasi.

| Requirement | Implementasi |
|---|---|
| Laravel 10 + MySQL | `composer.json`, `.env.example`, `config/database.php` |
| Website publik | `routes/web.php`, `app/Http/Controllers/Frontend/*`, `resources/views/frontend/*` |
| Homepage lengkap | `resources/views/frontend/pages/home.blade.php` |
| Menu produk dinamis | `Frontend/ProductController@index`, `frontend/products/index.blade.php` |
| Search/filter/sorting | `Frontend/ProductController@index` |
| Detail produk + WhatsApp | `Frontend/ProductController@show`, `frontend/products/show.blade.php` |
| Admin login | `Admin/AuthController`, `admin/auth/login.blade.php` |
| Middleware admin | `app/Http/Middleware/EnsureUserIsAdmin.php`, `app/Http/Kernel.php` |
| Dashboard admin | `Admin/DashboardController`, `admin/dashboard/index.blade.php` |
| CRUD produk | `Admin/ProductController`, `ProductRequest`, views admin products |
| CRUD kategori | `Admin/CategoryController`, `CategoryRequest`, views admin categories |
| Website settings | `WebsiteSetting`, `Admin/SettingController`, settings view |
| Upload gambar | `Storage::disk('public')`, form multipart |
| Seeder default | `database/seeders/DatabaseSeeder.php` |
| UI/UX responsif | Bootstrap 5 + custom CSS di layout |
| SweetAlert2 delete/success | `admin/layouts/app.blade.php` dan `frontend/layouts/app.blade.php` |
| AOS animation | `frontend/layouts/app.blade.php` |
