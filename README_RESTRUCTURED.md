# Webpage Taupik, Struktur Laravel Rapi

Project ini sudah dirapikan agar route, controller, model, view, database, dan upload file lebih mudah di-debug.

## Route utama

| Route | Fungsi | Akses |
|---|---|---|
| `/` | redirect ke `/home` | publik |
| `/home` | halaman portfolio dan form pengumpulan jawaban | publik |
| `/adminporto` | pintu login admin | admin |
| `/admin` | dashboard admin untuk upload dan kelola tugas | wajib login dari `/adminporto` |
| `/assignments/{assignment}/download` | download file tugas | publik |
| `/submissions` | submit jawaban tugas | publik |

## Struktur penting

```text
app/
  Http/
    Controllers/
      PageController.php
      Admin/
        AuthController.php
        AssignmentController.php
    Middleware/
      AdminPortoMiddleware.php
  Models/
    Assignment.php
    Submission.php

resources/views/
  pages/home.blade.php
  admin/login.blade.php
  admin/dashboard.blade.php
  legacy/original-single-page.blade.php

routes/web.php
database/migrations/
  2026_05_05_000001_create_assignments_table.php
  2026_05_05_000002_create_submissions_table.php
config/admin.php
```

## Cara menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Lalu buka:

```text
http://127.0.0.1:8000/home
http://127.0.0.1:8000/adminporto
```

## Password admin

Default password ada di `.env`:

```env
ADMIN_PORTO_PASSWORD=adminporto123
```

Ubah password tersebut sebelum dipakai serius.

## Catatan teknis

- Upload tugas hanya dapat dilakukan setelah login melalui `/adminporto`.
- File tugas disimpan di `storage/app/private/assignments`.
- File jawaban disimpan di `storage/app/private/submissions`.
- Download file tugas dan jawaban dilayani melalui controller, bukan direct public folder.
- Halaman lama tetap disimpan di `resources/views/legacy/original-single-page.blade.php` sebagai backup.
