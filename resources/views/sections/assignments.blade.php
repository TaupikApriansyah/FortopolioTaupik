<!-- Assignment Section -->
    <section id="assignments" class="py-32 bg-[#080808]/50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 mb-12 reveal">
                <div class="max-w-3xl">
                    <h2 class="text-orange-400 font-bold tracking-widest mb-2 uppercase">Assignment Center Pribadi</h2>
                    <h3 class="text-4xl md:text-5xl font-bold text-white mb-5">Pengumpulan Tugas Saya</h3>
                    <p class="text-slate-400 leading-relaxed">
                        Bagian ini disiapkan sebagai tempat pengumpulan tugas pribadi untuk mata kuliah Kecerdasan Buatan. Saya dapat menampilkan daftar tugas, mengunggah file jawaban, dan menyimpan catatan tugas dalam bentuk simulasi front-end.
                    </p>
                </div>

                <div class="role-switch p-2 rounded-full flex items-center gap-2 w-fit">
                    <button type="button" class="role-tab portfolio-btn btn-tab active" data-role="admin">Tugas</button>
                    <button type="button" class="role-tab portfolio-btn btn-tab" data-role="user">Kumpulkan</button>
                </div>

                    <div class="folder-showcase reveal">
                        <div class="folder-card">
                            <div class="folder-back"></div>
                            <div class="folder-paper paper-3"></div>
                            <div class="folder-paper paper-2"></div>
                            <div class="folder-paper paper-1"></div>
                            <div class="folder-front">
                                <div class="folder-front-label">
                                    <strong>File Tugas</strong>
                                    <span>File Pribadi</span>
                                </div>
                            </div>
                        </div>
                        <p class="folder-caption">Hover folder</p>
                    </div>

            </div>

            <div class="assignment-shell p-5 md:p-8 reveal">
                <div class="grid md:grid-cols-4 gap-5 mb-8">
                    <div class="assignment-stat glare-hover" data-glare>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-bold mb-2">Status</p>
                        <h4 class="text-2xl font-bold text-white">Aktif</h4>
                    </div>
                    <div class="assignment-stat glare-hover" data-glare>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-bold mb-2">Total Tugas</p>
                        <h4 class="text-2xl font-bold text-white"><span id="task-total-count">0</span> File</h4>
                    </div>
                    <div class="assignment-stat glare-hover" data-glare>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-bold mb-2">Pengumpulan</p>
                        <h4 class="text-2xl font-bold text-white"><span id="submission-count">0</span> File</h4>
                    </div>
                    <div class="assignment-stat glare-hover" data-glare>
                        <p class="text-xs text-slate-500 uppercase tracking-widest font-bold mb-2">Fungsi Utama</p>
                        <h4 class="text-2xl font-bold text-white">Download & Submit</h4>
                    </div>
                </div>

                <!-- Admin View -->
                <div id="admin-view" class="role-view">
                    <div class="grid xl:grid-cols-12 gap-6">
                        <aside class="xl:col-span-4 assignment-panel glare-hover" data-glare>
                            <div class="assignment-panel-head">
                                <div>
                                    <h4 class="text-2xl font-bold text-white">Alur Tambah Tugas</h4>
                                    <p class="text-sm text-slate-500 mt-1">Alur pengelolaan tugas pribadi.</p>
                                </div>
                                <span class="assignment-pill">Tugas</span>
                            </div>
                            <div class="assignment-panel-body space-y-3">
                                <div class="assignment-step">
                                    <div class="assignment-step-number">1</div>
                                    <div>
                                        <h5 class="font-bold text-white mb-1">Isi detail tugas</h5>
                                        <p class="text-sm text-slate-500">Tulis judul, deadline, instruksi, dan format jawaban.</p>
                                    </div>
                                </div>
                                <div class="assignment-step">
                                    <div class="assignment-step-number">2</div>
                                    <div>
                                        <h5 class="font-bold text-white mb-1">Upload file tugas</h5>
                                        <p class="text-sm text-slate-500">Pilih soal, materi, dataset, template, atau file pendukung.</p>
                                    </div>
                                </div>
                                <div class="assignment-step">
                                    <div class="assignment-step-number">3</div>
                                    <div>
                                        <h5 class="font-bold text-white mb-1">Simpan ke web pribadi</h5>
                                        <p class="text-sm text-slate-500">File akan muncul di daftar tugas dan dapat diunduh kembali saat dibutuhkan.</p>
                                    </div>
                                </div>
                            </div>
                        </aside>

                        <div class="xl:col-span-5 assignment-panel glare-hover" data-glare>
                            <div class="assignment-panel-head">
                                <div>
                                    <h4 class="text-2xl font-bold text-white">Upload File Tugas</h4>
                                    <p class="text-sm text-slate-500 mt-1">Form ini digunakan untuk menambahkan file tugas, instruksi, atau jawaban ke website pribadi.</p>
                                </div>
                            </div>

                            <div class="assignment-panel-body">
                                <form id="assignment-form" class="space-y-5">
                                    <div>
                                        <label for="assignment-title" class="block text-sm font-bold mb-2 text-white">Judul Tugas</label>
                                        <input id="assignment-title" class="assignment-field" type="text" placeholder="Contoh: Tugas 1 - Pengenalan Kecerdasan Buatan">
                                    </div>

                                    <div>
                                        <label for="assignment-deadline" class="block text-sm font-bold mb-2 text-white">Deadline</label>
                                        <input id="assignment-deadline" class="assignment-field" type="date">
                                    </div>

                                    <div>
                                        <label for="assignment-note" class="block text-sm font-bold mb-2 text-white">Catatan Tugas</label>
                                        <textarea id="assignment-note" class="assignment-field min-h-[110px] resize-none" placeholder="Tulis instruksi, format file, dan ketentuan pengumpulan."></textarea>
                                    </div>

                                    <div class="upload-zone" id="upload-zone">
                                        <input class="upload-input" id="assignment-files" type="file" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.png,.jpg,.jpeg,.html,.css,.js">
                                        <div class="relative pointer-events-none">
                                            <div class="upload-icon mb-5">
                                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M12 16V4M12 4L7 9M12 4L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M20 16.5V18C20 19.1046 19.1046 20 18 20H6C4.89543 20 4 19.1046 4 18V16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            </div>
                                            <h5 class="text-xl font-bold text-white mb-2">Klik atau drag file tugas</h5>
                                            <p class="text-sm text-slate-500">Upload soal, materi, dataset, atau template jawaban.</p>
                                        </div>
                                    </div>

                                    <button type="submit" class="portfolio-btn btn-wide w-full">
                                        Simpan Tugas
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="xl:col-span-3 assignment-panel glare-hover" data-glare>
                            <div class="assignment-panel-head">
                                <div>
                                    <h4 class="text-2xl font-bold text-white">Tugas Terbit</h4>
                                    <p class="text-sm text-slate-500 mt-1">Daftar tugas yang sudah ditambahkan.</p>
                                </div>
                                <span id="admin-assignment-count" class="assignment-pill">0</span>
                            </div>
                            <div id="admin-assignment-list" class="assignment-panel-body space-y-3">
                                <div class="rounded-2xl border border-white/10 p-5 text-center text-slate-500 text-sm">
                                    Belum ada tugas.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User View -->
                <div id="user-view" class="role-view hidden">
                    <div class="grid xl:grid-cols-12 gap-6">
                        <div class="xl:col-span-7 assignment-panel glare-hover" data-glare>
                            <div class="assignment-panel-head">
                                <div>
                                    <h4 class="text-2xl md:text-3xl font-bold text-white">Daftar Tugas Saya</h4>
                                    <p class="text-slate-500 mt-2">
                                        Saya dapat melihat daftar tugas, mengunduh file instruksi, membaca deadline, lalu mengumpulkan jawaban pada form di sebelah kanan.
                                    </p>
                                </div>
                                <span class="assignment-pill">Download</span>
                            </div>

                            <div class="assignment-panel-body">
                                <div class="animated-list-shell">
                                    <div id="animated-assignment-list" class="animated-list" tabindex="0" aria-label="Daftar tugas Kecerdasan Buatan">
                                        <div class="animated-list-empty">
                                            Belum ada tugas yang ditambahkan.
                                        </div>
                                    </div>
                                    <div class="animated-list-gradient top" id="animated-list-top-gradient"></div>
                                    <div class="animated-list-gradient bottom" id="animated-list-bottom-gradient"></div>
                                </div>
                                <div id="animated-list-detail" class="animated-list-detail hidden">
                                    Pilih salah satu tugas untuk melihat detail singkat.
                                </div>
                            </div>
                        </div>

                        <div class="xl:col-span-5 assignment-panel glare-hover" data-glare>
                            <div class="assignment-panel-head">
                                <div>
                                    <h4 class="text-2xl md:text-3xl font-bold text-white">Kumpulkan Jawaban</h4>
                                    <p class="text-slate-500 mt-2">
                                        Form ini adalah simulasi front-end untuk mengunggah jawaban tugas pribadi.
                                    </p>
                                </div>
                                <span class="assignment-pill">Submit</span>
                            </div>

                            <div class="assignment-panel-body">
                                <form id="submission-form" class="space-y-5">
                                    <div>
                                        <label for="student-name" class="block text-sm font-bold mb-2 text-white">Nama Mahasiswa</label>
                                        <input id="student-name" class="assignment-field" type="text" placeholder="Contoh: Taupik Apriansyah">
                                    </div>

                                    <div>
                                        <label for="student-id" class="block text-sm font-bold mb-2 text-white">NIM / Kelas</label>
                                        <input id="student-id" class="assignment-field" type="text" placeholder="Contoh: J2023">
                                    </div>

                                    <div>
                                        <label for="submission-assignment" class="block text-sm font-bold mb-2 text-white">Pilih Tugas</label>
                                        <select id="submission-assignment" class="assignment-field">
                                            <option value="">Belum ada tugas</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="submission-file" class="block text-sm font-bold mb-2 text-white">File Jawaban</label>
                                        <input id="submission-file" class="assignment-field" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.png,.jpg,.jpeg,.html,.css,.js">
                                    </div>

                                    <div>
                                        <label for="submission-note" class="block text-sm font-bold mb-2 text-white">Catatan Mahasiswa</label>
                                        <textarea id="submission-note" class="assignment-field min-h-[100px] resize-none" placeholder="Contoh: Jawaban tugas sudah saya lampirkan."></textarea>
                                    </div>

                                    <button type="submit" class="portfolio-btn btn-wide w-full">
                                        Kumpulkan Jawaban
                                    </button>
                                </form>

                                <div class="mt-6">
                                    <h5 class="font-bold text-white mb-3">Riwayat Pengumpulan</h5>
                                    <div id="submission-list" class="space-y-3">
                                        <div class="rounded-2xl border border-white/10 p-5 text-center text-slate-500 text-sm">
                                            Belum ada pengumpulan jawaban.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-slate-600 mt-6 leading-relaxed">
                    Catatan: versi ini masih simulasi front-end. Agar pengumpulan tersimpan permanen, fitur perlu dihubungkan ke login, backend, database, dan penyimpanan file.
                </p>
            </div>
        </div>
    </section>
