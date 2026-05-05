<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portfolio Taupik Apriansyah')</title>
    <style>
        :root {
            --bg: #070816;
            --panel: rgba(255, 255, 255, .075);
            --panel-strong: rgba(255, 255, 255, .12);
            --text: #f7f7fb;
            --muted: #b9bdd6;
            --line: rgba(255, 255, 255, .16);
            --primary: #8b5cf6;
            --secondary: #4f46e5;
            --accent: #22d3ee;
            --danger: #fb7185;
            --success: #34d399;
            --shadow: 0 24px 80px rgba(0, 0, 0, .42);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--text);
            font-family: "Plus Jakarta Sans", Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 20% 10%, rgba(139, 92, 246, .35), transparent 32%),
                radial-gradient(circle at 80% 20%, rgba(34, 211, 238, .2), transparent 26%),
                linear-gradient(135deg, #070816 0%, #11122c 48%, #060714 100%);
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }
        button, input, textarea { font: inherit; }

        .container { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
        .nav {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
            background: rgba(7, 8, 22, .72);
            border-bottom: 1px solid var(--line);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 16px 0; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; letter-spacing: -.02em; }
        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 10px 28px rgba(139, 92, 246, .38);
        }
        .nav-links { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .nav-links a, .btn, .ghost-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 999px;
            padding: 10px 15px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .06);
            color: var(--text);
            transition: .2s ease;
            cursor: pointer;
        }
        .nav-links a:hover, .btn:hover, .ghost-btn:hover { transform: translateY(-1px); background: rgba(255, 255, 255, .12); }
        .btn { border: 0; background: linear-gradient(135deg, var(--primary), var(--secondary)); font-weight: 700; }
        .danger-btn { background: rgba(251, 113, 133, .16); border-color: rgba(251, 113, 133, .32); color: #fecdd3; }

        .hero { padding: 86px 0 44px; }
        .hero-grid { display: grid; grid-template-columns: 1.25fr .75fr; gap: 28px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: #d9d6ff; background: rgba(139, 92, 246, .14); border: 1px solid rgba(139, 92, 246, .3); padding: 8px 12px; border-radius: 999px; }
        h1 { margin: 18px 0 14px; font-size: clamp(42px, 6vw, 82px); line-height: .96; letter-spacing: -.06em; }
        h2 { margin: 0 0 14px; font-size: clamp(26px, 3vw, 42px); letter-spacing: -.04em; }
        h3 { margin: 0 0 10px; font-size: 20px; }
        p { color: var(--muted); line-height: 1.75; }
        .lead { font-size: clamp(16px, 1.6vw, 20px); max-width: 720px; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 28px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(20px);
        }
        .profile-card { padding: 26px; position: relative; overflow: hidden; }
        .profile-card::before {
            content: "";
            position: absolute;
            inset: -80px -60px auto auto;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(34, 211, 238, .32), transparent 66%);
        }
        .avatar {
            width: 124px;
            height: 124px;
            border-radius: 34px;
            display: grid;
            place-items: center;
            font-size: 46px;
            font-weight: 900;
            letter-spacing: -.08em;
            background: linear-gradient(135deg, rgba(139, 92, 246, .92), rgba(34, 211, 238, .7));
            box-shadow: 0 18px 44px rgba(79, 70, 229, .38);
        }
        .status { display: inline-flex; margin: 18px 0 12px; color: #bbf7d0; background: rgba(52, 211, 153, .12); border: 1px solid rgba(52, 211, 153, .25); padding: 8px 12px; border-radius: 999px; }
        .meta-list { display: grid; gap: 10px; margin-top: 18px; }
        .meta-item { display: flex; justify-content: space-between; gap: 14px; padding: 12px 0; border-top: 1px solid var(--line); color: var(--muted); }
        .meta-item strong { color: var(--text); }

        section { padding: 42px 0; }
        .section-head { display: flex; justify-content: space-between; align-items: end; gap: 18px; margin-bottom: 18px; }
        .section-head p { max-width: 680px; margin: 0; }
        .grid { display: grid; gap: 18px; }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .feature-card { padding: 22px; min-height: 184px; }
        .tag-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
        .tag { display: inline-flex; padding: 8px 11px; border-radius: 999px; color: #d6d9ff; background: rgba(255, 255, 255, .07); border: 1px solid var(--line); }

        .assignment-card { padding: 20px; display: flex; flex-direction: column; gap: 12px; }
        .assignment-meta { color: var(--muted); font-size: 14px; }
        .empty-state { padding: 26px; text-align: center; color: var(--muted); }

        .form-card { padding: 24px; }
        .field { display: grid; gap: 8px; margin-bottom: 14px; }
        label { color: #e6e8ff; font-weight: 700; }
        input, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 13px 14px;
            color: var(--text);
            background: rgba(255, 255, 255, .07);
            outline: none;
        }
        input:focus, textarea:focus { border-color: rgba(139, 92, 246, .8); box-shadow: 0 0 0 4px rgba(139, 92, 246, .14); }
        textarea { min-height: 120px; resize: vertical; }
        .alert { border-radius: 18px; padding: 14px 16px; margin: 18px 0; border: 1px solid var(--line); }
        .alert-success { color: #bbf7d0; background: rgba(52, 211, 153, .12); border-color: rgba(52, 211, 153, .3); }
        .alert-error { color: #fecdd3; background: rgba(251, 113, 133, .12); border-color: rgba(251, 113, 133, .3); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px; border-bottom: 1px solid var(--line); text-align: left; color: var(--muted); vertical-align: top; }
        th { color: var(--text); font-size: 13px; text-transform: uppercase; letter-spacing: .08em; }
        td strong { color: var(--text); }
        .footer { padding: 40px 0 54px; color: var(--muted); text-align: center; }

        .reveal { opacity: 0; transform: translateY(18px); transition: .6s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .word { display: inline-block; opacity: 0; transform: translateY(12px); animation: wordIn .55s ease forwards; }
        @keyframes wordIn { to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 860px) {
            .hero-grid, .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .nav-inner { align-items: flex-start; flex-direction: column; }
            .section-head { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="Portfolio Taupik Apriansyah">
                <span class="brand-mark">TA</span>
                <span>Taupik Apriansyah</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('home') }}#about">Profil</a>
                <a href="{{ route('home') }}#skills">Skill</a>
                <a href="{{ route('home') }}#assignments">Tugas</a>
                <a href="{{ route('admin.dashboard') }}">Admin</a>
                @if(session('admin_logged_in'))
                    <form method="POST" action="{{ route('admin.logout') }}" style="margin:0">
                        @csrf
                        <button class="ghost-btn danger-btn" type="submit">Logout</button>
                    </form>
                @endif
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali input:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">© {{ date('Y') }} Taupik Apriansyah. Portfolio akademik dan manajemen tugas.</div>
    </footer>

    <script>
        document.querySelectorAll('[data-animate-words]').forEach((el) => {
            const words = el.textContent.trim().split(' ');
            el.textContent = '';
            words.forEach((word, index) => {
                const span = document.createElement('span');
                span.className = 'word';
                span.style.animationDelay = `${index * 0.045}s`;
                span.textContent = word + ' ';
                el.appendChild(span);
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: .12 });

        document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
    </script>
</body>
</html>
