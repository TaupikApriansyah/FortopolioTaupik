<!-- Navbar -->
<nav id="navbar" class="fixed w-full z-50 transition-all duration-500 py-6">
    <div class="container mx-auto px-6 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tighter text-white inline-flex items-center gap-2">
            <span class="inline-block w-9 h-9 rounded-full overflow-hidden border border-orange-400/30 hidden sm:inline-block">
                <img src="{{ asset('assets/images/logo-taupik-bulet.png') }}" alt="Logo Taupik" class="w-full h-full object-cover">
            </span>
            TAUPIK<span class="text-red-500">.</span>
        </a>

        <div class="hidden md:flex gap-7 items-center">
            <a href="{{ route('home') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Beranda</a>
            <a href="{{ route('about') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Tentang</a>
            <a href="{{ route('projects') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Materi</a>
            <a href="{{ route('assignments') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Tugas</a>
            <a href="{{ route('camera') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Kamera</a>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Admin</a>
            <a href="{{ route('contact') }}" class="space-btn nav-space-btn magnetic-btn">
                <strong>Hubungi Saya</strong>
                <div class="space-stars-container">
                    <div class="space-stars"></div>
                </div>
                <div class="space-glow">
                    <div class="space-circle"></div>
                    <div class="space-circle"></div>
                </div>
            </a>
        </div>

        <button class="md:hidden text-white" id="menu-btn" aria-label="Buka menu" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
    </div>
</nav>

<div id="mobile-menu" class="mobile-menu-panel hidden">
    <a class="mobile-nav-link" href="{{ route('home') }}">Beranda</a>
    <a class="mobile-nav-link" href="{{ route('about') }}">Tentang</a>
    <a class="mobile-nav-link" href="{{ route('projects') }}">Materi</a>
    <a class="mobile-nav-link" href="{{ route('assignments') }}">Tugas</a>
    <a class="mobile-nav-link" href="{{ route('camera') }}">Kamera</a>
    <a class="mobile-nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
    <a class="mobile-nav-link" href="{{ route('contact') }}">Kontak</a>
</div>
