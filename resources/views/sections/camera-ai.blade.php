<!-- Camera AI Page -->
    <section id="camera-ai" class="camera-ai-section py-32" aria-label="Halaman kamera AI">
        <div class="container mx-auto px-6">
            <div class="camera-ai-grid">
                <div class="reveal">
                    <span class="camera-kicker">Halaman Kamera</span>
                    <h2 class="camera-title">Live Camera <span>AI Page</span></h2>
                    <p class="camera-desc">
                        Halaman ini dibuat sebagai fitur tambahan pada web pribadi saya. Kamera digunakan sebagai demo interaktif sederhana untuk mata kuliah Kecerdasan Buatan. Setiap mahasiswa tetap memiliki web masing-masing sebagai tempat profil, dokumentasi belajar, dan pengumpulan tugas.
                    </p>
                    <div class="camera-action-row">
                        <button type="button" id="camera-start-btn" class="camera-action">Aktifkan Kamera</button>
                        <button type="button" id="camera-stop-btn" class="camera-action secondary">Matikan Kamera</button>
                        <button type="button" id="camera-capture-btn" class="camera-action secondary">Ambil Foto</button>
                    </div>
                    <p id="camera-status" class="camera-status">
                        Kamera belum aktif. Tekan tombol aktifkan kamera, lalu izinkan akses kamera dari browser.
                    </p>
                </div>

                <div class="camera-stage reveal">
                    <div class="camera-glow-orb" aria-hidden="true"></div>
                    <div id="camera-device" class="camera-device">
                        <video id="ai-camera-video" class="camera-video" autoplay playsinline muted></video>
                        <div class="camera-dark-layer" aria-hidden="true"></div>
                        <div id="camera-placeholder" class="camera-placeholder">
                            <div class="camera-placeholder-inner">
                                <div class="camera-placeholder-icon" aria-hidden="true">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                        <path d="M4 8C4 6.89543 4.89543 6 6 6H8.1L9.6 4H14.4L15.9 6H18C19.1046 6 20 6.89543 20 8V17C20 18.1046 19.1046 19 18 19H6C4.89543 19 4 18.1046 4 17V8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M12 15.5C13.933 15.5 15.5 13.933 15.5 12C15.5 10.067 13.933 8.5 12 8.5C10.067 8.5 8.5 10.067 8.5 12C8.5 13.933 10.067 15.5 12 15.5Z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-2">Preview Kamera</h3>
                                <p class="text-sm text-slate-400 leading-relaxed">Kamera akan muncul di area ini setelah akses disetujui.</p>
                            </div>
                        </div>
                        <canvas id="camera-particle-canvas" class="camera-particle-canvas" aria-hidden="true"></canvas>
                        <canvas id="camera-snapshot" class="camera-snapshot"></canvas>
                        <div class="camera-badge"><span class="camera-badge-dot"></span><span id="camera-live-label">Offline</span></div>
                        <div class="camera-pov">POV: Web pribadi untuk pengumpulan tugas Kecerdasan Buatan</div>
                        <div class="camera-scanline" aria-hidden="true"></div>
                    </div>
                </div>
            </div>

            <div class="camera-ai-notes reveal">
                <div class="camera-note-card">
                    <strong>Web Pribadi</strong>
                    <span>Halaman ini menjadi identitas digital pribadi sebagai mahasiswa.</span>
                </div>
                <div class="camera-note-card">
                    <strong>Demo Interaktif</strong>
                    <span>Kamera berjalan melalui izin browser memakai getUserMedia.</span>
                </div>
                <div class="camera-note-card">
                    <strong>Gestur Tangan</strong>
                    <span>Mengepal GALAXY · 1 SAYA TAUPIK · 2 KELAS J2023 · 4 LOVE · 5 HALO SEMUANYA.</span>
                </div>
            </div>
        </div>
    </section>
