@extends('layouts.app')

@section('title', 'Portfolio Taupik Apriansyah')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Digital Portfolio · STMIK Mardira Indonesia</span>
                <h1 data-animate-words>Taupik Apriansyah</h1>
                <p class="lead">
                    Portfolio digital modern untuk menampilkan identitas akademik, keterampilan teknologi,
                    proyek, serta daftar tugas yang dapat diunduh secara langsung oleh pengunjung.
                </p>
                <div class="hero-actions">
                    <a class="btn" href="#assignments">Lihat Tugas</a>
                    <a class="ghost-btn" href="{{ route('admin.dashboard') }}">Masuk Admin</a>
                </div>
            </div>

            <div class="card profile-card reveal">
                <div class="avatar">TA</div>
                <span class="status">Available for learning projects</span>
                <h3>Mahasiswa Sistem Informasi</h3>
                <p>
                    Fokus pada pengembangan web, desain antarmuka, dokumentasi proyek,
                    dan pengelolaan tugas berbasis digital.
                </p>
                <div class="meta-list">
                    <div class="meta-item"><span>NIM</span><strong>23110528</strong></div>
                    <div class="meta-item"><span>Kelas</span><strong>J2023</strong></div>
                    <div class="meta-item"><span>Kampus</span><strong>STMIK Mardira Indonesia</strong></div>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <span class="eyebrow">Profile Summary</span>
                    <h2>Tentang Portfolio</h2>
                </div>
                <p>
                    Website ini dibuat dengan Laravel agar struktur folder lebih rapi,
                    alur halaman lebih jelas, dan fitur admin dapat dikembangkan tanpa mengganggu halaman publik.
                </p>
            </div>

            <div class="grid grid-3">
                <div class="card feature-card reveal">
                    <h3>Clean Structure</h3>
                    <p>Route, controller, model, migration, dan Blade view dipisahkan agar mudah dibaca dan mudah diperbaiki.</p>
                </div>
                <div class="card feature-card reveal">
                    <h3>Admin Upload</h3>
                    <p>Admin dapat mengunggah file tugas melalui halaman khusus <strong>/adminporto</strong> setelah login.</p>
                </div>
                <div class="card feature-card reveal">
                    <h3>Public Download</h3>
                    <p>Pengunjung dapat melihat daftar tugas dan mengunduh file tanpa masuk ke halaman admin.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <span class="eyebrow">Tech Stack</span>
                    <h2>Keahlian Utama</h2>
                </div>
                <p>Bagian ini dapat disesuaikan lagi dengan skill asli, sertifikat, dan proyek yang sudah dikerjakan.</p>
            </div>

            <div class="card feature-card reveal">
                <div class="tag-row">
                    <span class="tag">Laravel</span>
                    <span class="tag">PHP</span>
                    <span class="tag">MySQL / SQLite</span>
                    <span class="tag">HTML</span>
                    <span class="tag">CSS</span>
                    <span class="tag">JavaScript</span>
                    <span class="tag">UI Design</span>
                    <span class="tag">File Management</span>
                </div>
            </div>
        </div>
    </section>

    <section id="assignments">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <span class="eyebrow">Assignment Center</span>
                    <h2>Daftar Tugas</h2>
                </div>
                <p>File yang tampil di sini berasal dari upload admin. Tombol download akan aktif jika file tersedia.</p>
            </div>

            @if(! $databaseReady)
                <div class="alert alert-error reveal">
                    Database belum tersambung. Buat database <strong>webpage_taupik</strong>, sesuaikan file <strong>.env</strong>, lalu jalankan <strong>php artisan migrate</strong>.
                </div>
            @endif

            @if($assignments->isEmpty())
                <div class="card empty-state reveal">
                    Belum ada tugas yang diupload. Masuk ke <strong>/adminporto</strong> untuk menambahkan file pertama.
                </div>
            @else
                <div class="grid grid-3">
                    @foreach($assignments as $assignment)
                        <article class="card assignment-card reveal">
                            <div>
                                <h3>{{ $assignment->title }}</h3>
                                <p>{{ $assignment->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
                            </div>
                            <div class="assignment-meta">
                                {{ $assignment->original_name }} · {{ number_format($assignment->file_size / 1024, 1) }} KB
                            </div>
                            <a class="btn" href="{{ route('assignments.download', $assignment) }}">Download</a>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
