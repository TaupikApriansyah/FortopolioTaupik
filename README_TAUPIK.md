# Website Taupik Laravel

Project ini sudah dimasukkan ke struktur Laravel dan dipisah agar mudah di-debug.

## Route utama

- `/` akan redirect ke `/home`
- `/home` = halaman utama lengkap
- `/about` = section tentang
- `/projects` = materi dan project
- `/kamera-ai` = halaman kamera AI dan partikel gesture
- `/pengumpulan-tugas` = assignment center
- `/contact` = halaman kontak
- `/admin` = dashboard admin sederhana
- `/admin/tugas` = pintasan admin ke halaman pengumpulan tugas

## Struktur penting

```text
app/Http/Controllers/PageController.php
routes/web.php
resources/views/layouts/app.blade.php
resources/views/partials/
resources/views/sections/
resources/views/pages/
resources/css/app.css
resources/js/app.js
public/assets/images/
```

## Cara menjalankan

```bash
composer install
npm install
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000/home`.

## Catatan kamera

Fitur kamera lebih stabil jika dijalankan melalui `localhost` atau hosting HTTPS. Browser bisa menolak akses kamera jika halaman dibuka dari file langsung.
