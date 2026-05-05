@extends('layouts.app')

@section('title', 'Admin | Taupik Apriansyah')

@section('content')
<section class="admin-page">
    <div class="container mx-auto px-6">
        <div class="admin-shell p-6 md:p-10">
            <div class="relative z-10 grid lg:grid-cols-[0.85fr_1.15fr] gap-10 items-center">
                <div>
                    <p class="camera-kicker">Admin Panel</p>
                    <h1 class="camera-title">Dashboard <span>Taupik</span></h1>
                    <p class="camera-desc mb-8">
                        Halaman admin ini disiapkan sebagai pusat navigasi untuk mengecek halaman utama, kamera AI, dan pengumpulan tugas. Untuk versi produksi, bagian ini bisa dikembangkan dengan login, database, dan manajemen file tugas.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('home') }}" class="admin-route-pill">/home</a>
                        <a href="{{ route('camera') }}" class="admin-route-pill">/kamera-ai</a>
                        <a href="{{ route('assignments') }}" class="admin-route-pill">/pengumpulan-tugas</a>
                        <a href="{{ route('admin.assignments') }}" class="admin-route-pill">/admin/tugas</a>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="admin-card sm:col-span-2 flex flex-col sm:flex-row items-center gap-5">
                        <img src="{{ asset('assets/images/logo-taupik-bulet.png') }}" alt="Logo Taupik" class="admin-logo-preview">
                        <div>
                            <strong>Brand Website</strong>
                            <span>Logo, tema devil eye, partikel, dan nuansa AI sudah masuk ke struktur Laravel.</span>
                        </div>
                    </div>

                    <div class="admin-card">
                        <strong>Frontend Terpisah</strong>
                        <span>CSS ada di <code>resources/css/app.css</code> dan JavaScript ada di <code>resources/js/app.js</code>.</span>
                    </div>

                    <div class="admin-card">
                        <strong>Blade Rapi</strong>
                        <span>Layout, partial, dan section sudah dipisah supaya lebih mudah debug.</span>
                    </div>

                    <div class="admin-card">
                        <strong>Route Aktif</strong>
                        <span>/home, /about, /projects, /kamera-ai, /pengumpulan-tugas, /contact, dan /admin.</span>
                    </div>

                    <div class="admin-card">
                        <strong>Next Step</strong>
                        <span>Tambahkan autentikasi admin, tabel tugas, upload file, dan penyimpanan database.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
