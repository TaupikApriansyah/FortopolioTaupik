@extends('layouts.app')

@section('title', 'Admin Portfolio')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <span class="eyebrow">Admin Panel</span>
                    <h1 data-animate-words>Kelola Tugas Portfolio</h1>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="ghost-btn danger-btn" type="submit">Logout Admin</button>
                </form>
            </div>

            @if(! $databaseReady)
                <div class="alert alert-error reveal">
                    Database belum siap. Buat database <strong>webpage_taupik</strong> di MySQL, pastikan <strong>.env</strong> sudah benar, lalu jalankan <strong>php artisan migrate</strong>.
                </div>
            @endif

            <div class="grid grid-2">
                <form class="card form-card reveal" method="POST" action="{{ route('admin.assignments.store') }}" enctype="multipart/form-data">
                    @csrf
                    <h3>Upload Tugas Baru</h3>
                    <p>File maksimal 10 MB. Bisa berupa PDF, dokumen, gambar, ZIP, atau format tugas lain.</p>

                    <div class="field">
                        <label for="title">Judul Tugas</label>
                        <input id="title" name="title" type="text" placeholder="Contoh: Tugas Pemrograman Web" value="{{ old('title') }}" required>
                    </div>

                    <div class="field">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" placeholder="Tulis deskripsi singkat tugas">{{ old('description') }}</textarea>
                    </div>

                    <div class="field">
                        <label for="file">File Tugas</label>
                        <input id="file" name="file" type="file" required>
                    </div>

                    <button class="btn" type="submit">Upload File</button>
                </form>

                <div class="card form-card reveal">
                    <h3>Catatan Admin</h3>
                    <p>
                        Panel ini menggunakan session sederhana. Untuk produksi, sebaiknya memakai sistem login Laravel resmi,
                        hashing password, validasi role, dan penyimpanan file dengan disk storage.
                    </p>
                    <div class="tag-row">
                        <span class="tag">Route: /adminporto</span>
                        <span class="tag">Upload aktif</span>
                        <span class="tag">Download publik</span>
                        <span class="tag">SQLite ready</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-head reveal">
                <div>
                    <span class="eyebrow">File List</span>
                    <h2>Daftar File Tugas</h2>
                </div>
                <p>Admin dapat menghapus file yang sudah tidak digunakan.</p>
            </div>

            <div class="card table-wrap reveal">
                @if($assignments->isEmpty())
                    <div class="empty-state">Belum ada file tugas.</div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>File</th>
                                <th>Waktu Upload</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $assignment)
                                <tr>
                                    <td>
                                        <strong>{{ $assignment->title }}</strong><br>
                                        {{ $assignment->description ?: 'Tidak ada deskripsi.' }}
                                    </td>
                                    <td>
                                        {{ $assignment->original_name }}<br>
                                        {{ number_format($assignment->file_size / 1024, 1) }} KB
                                    </td>
                                    <td>{{ $assignment->created_at?->format('d M Y H:i') }}</td>
                                    <td>
                                        <a class="ghost-btn" href="{{ route('assignments.download', $assignment) }}">Download</a>
                                        <form method="POST" action="{{ route('admin.assignments.destroy', $assignment) }}" style="display:inline" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ghost-btn danger-btn" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </section>
@endsection
