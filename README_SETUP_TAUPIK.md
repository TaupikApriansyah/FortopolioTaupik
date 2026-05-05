# Setup Portfolio Taupik Apriansyah

## Status perbaikan
Project sudah disusun ulang dari template Laravel bawaan menjadi portfolio digital dengan:

- Halaman publik: `/` dan `/home`
- Halaman admin: `/adminporto`
- Login admin sederhana
- Upload file tugas khusus admin
- Daftar tugas di halaman publik
- Download file tugas oleh pengunjung
- Struktur MVC Laravel: controller, model, migration, dan Blade view terpisah

## Password admin

Password default:

```txt
admin123
```

Ubah di file `.env`:

```env
ADMIN_PASSWORD=password_baru
```

## Setup database MySQL

File `.env` sudah diarahkan ke MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webpage_taupik
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di phpMyAdmin atau MySQL:

```sql
CREATE DATABASE webpage_taupik;
```

Lalu jalankan:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Buka:

```txt
http://127.0.0.1:8000
http://127.0.0.1:8000/adminporto
```

## Catatan PHP extension

Laravel 12 memerlukan beberapa extension PHP aktif. Pastikan ini aktif di `php.ini`:

```ini
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=fileinfo
extension=xml
extension=dom
extension=xmlwriter
```

Jika memakai XAMPP, buka `php.ini`, hilangkan tanda `;` pada extension yang diperlukan, lalu restart Apache.

## Struktur penting

```txt
app/Http/Controllers/PortfolioController.php
app/Http/Controllers/AdminAssignmentController.php
app/Models/Assignment.php
database/migrations/2026_05_05_000000_create_assignments_table.php
resources/views/layouts/app.blade.php
resources/views/home.blade.php
resources/views/admin/login.blade.php
resources/views/admin/dashboard.blade.php
routes/web.php
public/uploads/assignments/
```
