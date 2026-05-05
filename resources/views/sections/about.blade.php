<!-- About Section -->
    <section id="about" class="py-32 bg-[#080808]/50">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 xl:gap-24 about-grid-refined">
                <!-- Refined Profile Picture Section -->
                <div class="reveal">
                    <div class="profile-visual-wrap" id="profile-container">
                        <div class="absolute -inset-8 bg-gradient-to-tr from-red-500/10 to-orange-500/10 rounded-[3rem] blur-3xl opacity-80"></div>

                        <div class="about-floating-icon about-icon-code animate-float" style="animation-delay: 0.4s">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="about-floating-icon about-icon-layout animate-float" style="animation-delay: 1.4s">
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="profile-card-refined glare-hover" data-glare style="--glare-opacity: 0.2; --glare-angle: -28deg; --glare-size: 320%; --glare-duration: 850ms;">
                            <img id="profile-img" src="{{ asset('assets/images/propile.jpeg') }}" alt="Professional Profile">
                            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>
                            <div class="profile-status-badge">
                                <span class="profile-status-dot"></span>
Mahasiswa aktif J2023
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal about-copy-card">
                    <h2 class="text-orange-400 font-bold tracking-widest mb-4 uppercase">Pengenalan Saya</h2>
                    <h3 class="text-3xl md:text-4xl font-bold text-white mb-6 leading-tight">
                        Web pribadi untuk profil, proses belajar, dan pengumpulan tugas Kecerdasan Buatan.
                    </h3>
                    <p class="text-slate-400 leading-relaxed mb-10">
                        Saya membuat website ini sebagai identitas digital pribadi sekaligus media pengumpulan tugas mata kuliah Kecerdasan Buatan. Setiap mahasiswa memiliki web masing-masing, sehingga halaman ini dibuat dari sudut pandang saya sebagai pemilik web. Isinya mencakup profil singkat, materi atau project AI, daftar tugas, dan form simulasi untuk mengunggah jawaban.
                    </p>

                    <div class="about-stats-grid">
                        <div class="about-stat-card glare-hover" data-glare style="--glare-opacity: 0.16; --glare-angle: -30deg; --glare-size: 280%; --glare-duration: 750ms;">
                            <div class="text-4xl md:text-5xl font-bold text-white mb-3">AI</div>
                            <p class="text-sm text-slate-500 uppercase tracking-widest font-semibold">Kecerdasan Buatan</p>
                        </div>
                        <div class="about-stat-card glare-hover" data-glare style="--glare-opacity: 0.16; --glare-angle: -30deg; --glare-size: 280%; --glare-duration: 750ms;">
                            <div class="text-4xl md:text-5xl font-bold text-white mb-3">J2023</div>
                            <p class="text-sm text-slate-500 uppercase tracking-widest font-semibold">Kelas Mahasiswa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
