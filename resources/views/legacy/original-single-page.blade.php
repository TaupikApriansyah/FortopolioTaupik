<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Pribadi | Taupik Apriansyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 76% 34%, rgba(255,111,55,0.07), transparent 28%),
                radial-gradient(circle at 70% 20%, rgba(99,102,241,0.09), transparent 32%),
                radial-gradient(circle at 82% 72%, rgba(168,85,247,0.06), transparent 34%),
                linear-gradient(180deg, #05050a 0%, #050509 50%, #050507 100%);
            overflow-x: hidden;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .text-gradient {
            background: linear-gradient(to right, #ffffff, #94a3b8, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .blob {
            filter: blur(80px);
            z-index: -1;
            transition: transform 0.2s ease-out; /* Untuk parallax mouse */
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        .profile-border {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.5), rgba(168, 85, 247, 0.5));
            padding: 2px;
        }
        /* Parallax Image Style */
        .parallax-img-container {
            overflow: hidden;
        }
        .parallax-img {
            height: 120%; /* Lebih tinggi untuk memberi ruang geser */
            object-fit: cover;
            transform: translateY(-10%);
            transition: transform 0.1s linear;
        }

        /* Assignment Section: adjusted to match this portfolio theme */
        .role-switch {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
        }
        .role-tab {
            padding: 0.85rem 1.35rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #94a3b8;
            transition: all 0.25s ease;
        }
        .role-tab:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }
        .role-tab.active {
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            box-shadow: 0 15px 35px rgba(79, 70, 229, 0.28);
        }
        .assignment-shell {
            position: relative;
            overflow: hidden;
            border-radius: 36px;
            background:
                radial-gradient(circle at top left, rgba(99, 102, 241, 0.18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.14), transparent 32%),
                rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .assignment-stat {
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 24px;
            padding: 1.25rem;
        }
        .assignment-panel {
            background: rgba(5, 5, 5, 0.36);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 28px;
            overflow: hidden;
        }
        .assignment-panel-head {
            padding: 1.4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
        }
        .assignment-panel-body {
            padding: 1.4rem;
        }
        .assignment-field {
            width: 100%;
            border-radius: 18px;
            padding: 1rem 1.1rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #ffffff;
            outline: none;
            transition: all 0.25s ease;
        }
        .assignment-field::placeholder {
            color: #64748b;
        }
        .assignment-field:focus {
            border-color: rgba(99, 102, 241, 0.8);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.14);
            background: rgba(255, 255, 255, 0.06);
        }
        .upload-zone {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 2rem;
            text-align: center;
            background:
                linear-gradient(135deg, rgba(79, 70, 229, 0.12), rgba(168, 85, 247, 0.08)),
                rgba(255, 255, 255, 0.035);
            border: 1.5px dashed rgba(129, 140, 248, 0.42);
            transition: all 0.25s ease;
        }
        .upload-zone.drag-over {
            border-color: #818cf8;
            transform: translateY(-3px);
            box-shadow: 0 24px 60px rgba(79, 70, 229, 0.18);
        }
        .upload-input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }
        .upload-icon {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            margin-inline: auto;
            background: rgba(99, 102, 241, 0.12);
            color: #818cf8;
            border: 1px solid rgba(129, 140, 248, 0.22);
        }
        .assignment-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 0.85rem;
            border-radius: 999px;
            background: rgba(99, 102, 241, 0.11);
            color: #a5b4fc;
            border: 1px solid rgba(129, 140, 248, 0.18);
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .assignment-step {
            display: flex;
            gap: 0.85rem;
            padding: 1rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .assignment-step-number {
            width: 32px;
            height: 32px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            font-weight: 900;
            font-size: 0.8rem;
        }
        .assignment-file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }
        .assignment-file-icon {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(99, 102, 241, 0.12);
            color: #818cf8;
            flex: 0 0 auto;
        }
        .assignment-remove {
            color: #64748b;
            transition: all 0.2s ease;
        }
        .assignment-remove:hover {
            color: #a5b4fc;
            transform: scale(1.08);
        }
        .assignment-table {
            overflow: hidden;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.03);
        }
        .assignment-table-row {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 0.8fr) auto;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }
        .assignment-table-row:last-child {
            border-bottom: 0;
        }
        .assignment-table-head {
            color: #94a3b8;
            font-size: 0.7rem;
            font-weight: 900;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.035);
        }
        .download-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.78rem 1rem;
            border-radius: 999px;
            background: rgba(99, 102, 241, 0.13);
            color: #c4b5fd;
            border: 1px solid rgba(129, 140, 248, 0.18);
            font-size: 0.78rem;
            font-weight: 800;
            transition: all 0.25s ease;
            white-space: nowrap;
        }
        .download-button:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #ffffff;
            transform: translateY(-2px);
        }
        .role-view.hidden {
            display: none;
        }
        @media (max-width: 768px) {
            .assignment-panel-head {
                flex-direction: column;
            }
            .assignment-table-row {
                grid-template-columns: 1fr;
                gap: 0.45rem;
            }
            .assignment-table-head {
                display: none;
            }
        }


        /* Advanced aesthetic parallax */
        .hero-stage {
            position: relative;
            isolation: isolate;
            background:
                radial-gradient(circle at 77% 40%, rgba(255, 111, 55, 0.07), transparent 20%),
                radial-gradient(circle at 71% 29%, rgba(99, 102, 241, 0.08), transparent 24%),
                radial-gradient(circle at 83% 65%, rgba(168, 85, 247, 0.05), transparent 26%),
                linear-gradient(135deg, rgba(6, 6, 12, 0.86), rgba(5, 5, 8, 0.96));
        }
        .hero-stage::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 82% 42%, rgba(255, 111, 55, 0.11), transparent 18%),
                radial-gradient(circle at 73% 31%, rgba(99, 102, 241, 0.10), transparent 22%),
                radial-gradient(circle at 66% 72%, rgba(124, 58, 237, 0.05), transparent 24%);
            opacity: 0.72;
            filter: blur(10px);
            z-index: 0;
            pointer-events: none;
        }
        .hero-stage::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(5,5,5,0.76) 0%, rgba(5,5,5,0.48) 34%, rgba(5,5,5,0.12) 60%, rgba(5,5,5,0.04) 100%);
            z-index: 0;
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 3;
            transform-style: preserve-3d;
            will-change: transform;
        }
        #hero-tag,
        #hero-title,
        #hero-desc,
        #bg-text-parallax,
        .parallax-img,
        .project-tilt,
        .magnetic-btn,
        #mobile-menu {
            will-change: transform;
        }
        #mobile-menu {
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .hero-layer {
            transition: transform 0.18s linear;
            will-change: transform;
        }
        .hero-decoration {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }
        .hero-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(8px);
            opacity: 0.9;
            will-change: transform;
        }
        .hero-orb-1 {
            width: 170px;
            height: 170px;
            top: 10%;
            right: 18%;
            background: radial-gradient(circle at center, rgba(99,102,241,0.28), rgba(99,102,241,0));
        }
        .hero-orb-2 {
            width: 220px;
            height: 240px;
            bottom: 8%;
            right: 2%;
            background: radial-gradient(circle at center, rgba(255,111,55,0.14), rgba(168,85,247,0.04), rgba(168,85,247,0));
        }
        .hero-orb-3 {
            width: 120px;
            height: 120px;
            top: 22%;
            left: 50%;
            background: radial-gradient(circle at center, rgba(255,186,120,0.08), rgba(255,255,255,0));
        }
        .hero-grid {
            position: absolute;
            inset: 8% 0 auto auto;
            right: 6%;
            width: min(36vw, 420px);
            height: min(36vw, 420px);
            border-radius: 50%;
            opacity: 0.12;
            background-image:
                linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: radial-gradient(circle at center, black 35%, transparent 78%);
            -webkit-mask-image: radial-gradient(circle at center, black 35%, transparent 78%);
            will-change: transform;
        }
        .hero-ring {
            position: absolute;
            border-radius: 9999px;
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: inset 0 0 24px rgba(255,255,255,0.02);
            will-change: transform;
        }
        .hero-ring-1 {
            width: 360px;
            height: 360px;
            top: 22%;
            right: 4%;
            transform: translateY(-50%);
        }
        .hero-ring-2 {
            width: 280px;
            height: 280px;
            top: 54%;
            right: 9%;
            transform: translateY(-50%);
        }
        .hero-ring-dot {
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(129,140,248,0.9), rgba(196,181,253,0.85));
            box-shadow: 0 0 14px rgba(129,140,248,0.34);
            top: 16%;
            right: 18%;
            will-change: transform;
        }
        .hero-spotlight {
            display: none !important;
        }
        .project-tilt {
            transform-style: preserve-3d;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease;
            will-change: transform;
        }
        .project-tilt .parallax-img {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), filter 0.35s ease;
            will-change: transform;
        }
        .project-tilt:hover {
            box-shadow: 0 28px 60px rgba(0,0,0,0.28);
        }
        .assignment-shell {
            will-change: transform;
            transition: transform 0.2s ease;
        }
        .magnetic-btn {
            will-change: transform;
            transition: transform 0.18s ease;
        }
        .parallax-soft {
            will-change: transform;
            transition: transform 0.16s linear;
        }
        @media (max-width: 1024px) {
            .hero-grid,
            .hero-ring,
            .hero-ring-dot {
                opacity: 0.12;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-layer,
            .hero-orb,
            .hero-grid,
            .hero-ring,
            .hero-ring-dot,
            .project-tilt,
            .project-tilt .parallax-img,
            .assignment-shell,
            .magnetic-btn,
            .parallax-soft,
            .blob {
                transition: none !important;
                animation: none !important;
            }
        }


        /* GlareHover: HTML/CSS/JS equivalent from the React component */
        .glare-hover {
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .glare-hover::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 4;
            pointer-events: none;
            background:
                linear-gradient(
                    var(--glare-angle, -30deg),
                    hsla(0, 0%, 0%, 0) 60%,
                    rgba(255, 255, 255, var(--glare-opacity, 0.28)) 70%,
                    hsla(0, 0%, 0%, 0) 100%
                );
            background-size: var(--glare-size, 300%) var(--glare-size, 300%);
            background-repeat: no-repeat;
            background-position: -100% -100%;
            opacity: 1;
            transition: background-position var(--glare-duration, 800ms) ease;
        }

        .glare-hover.is-glare-active::after {
            background-position: 100% 100%;
        }

        .glare-hover[data-glare-once="true"].has-played::after {
            background-position: -100% -100%;
        }

        .glare-hover > * {
            position: relative;
            z-index: 2;
        }

        .project-tilt.glare-hover::after,
        .assignment-panel.glare-hover::after,
        .assignment-stat.glare-hover::after,
        #contact .glare-hover::after {
            mix-blend-mode: screen;
        }

        .project-tilt.glare-hover {
            border-radius: 1rem;
        }

        .assignment-panel.glare-hover,
        .assignment-stat.glare-hover {
            transform: translateZ(0);
        }


        /* Refined About Section Layout */
        #about {
            position: relative;
            overflow: hidden;
        }

        #about::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 8% 35%, rgba(99,102,241,0.12), transparent 28%),
                radial-gradient(circle at 88% 72%, rgba(168,85,247,0.12), transparent 32%);
            pointer-events: none;
        }

        .about-grid-refined {
            position: relative;
            z-index: 2;
            align-items: center;
        }

        .profile-visual-wrap {
            position: relative;
            width: min(100%, 420px);
            margin-inline: auto;
        }

        .profile-card-refined {
            position: relative;
            width: 100%;
            max-width: 340px;
            height: 430px;
            margin-inline: auto;
            border-radius: 2.2rem;
            overflow: hidden;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow:
                0 32px 80px rgba(0,0,0,0.34),
                inset 0 1px 0 rgba(255,255,255,0.08);
        }

        .profile-card-refined img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(1);
            transform: scale(1.06);
            transition: filter 700ms ease, transform 700ms ease;
        }

        .profile-card-refined:hover img {
            filter: grayscale(0);
            transform: scale(1.1);
        }

        .profile-status-badge {
            position: absolute;
            left: 1.35rem;
            right: 1.35rem;
            bottom: 1.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.85rem 1rem;
            border-radius: 999px;
            background: rgba(5,5,5,0.58);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.12);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .profile-status-dot {
            width: 0.55rem;
            height: 0.55rem;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 16px rgba(34,197,94,0.8);
        }

        .about-floating-icon {
            position: absolute;
            width: 3.25rem;
            height: 3.25rem;
            border-radius: 1.15rem;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,0.09);
            box-shadow: 0 20px 45px rgba(0,0,0,0.26);
            z-index: 4;
        }

        .about-icon-code {
            top: -1.25rem;
            left: 0.5rem;
        }

        .about-icon-layout {
            right: 0.35rem;
            bottom: 4.25rem;
        }

        .about-copy-card {
            position: relative;
            max-width: 760px;
        }

        .about-copy-card h3 {
            max-width: 720px;
            letter-spacing: -0.035em;
        }

        .about-copy-card p {
            max-width: 680px;
        }

        .about-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.5rem;
            max-width: 760px;
        }

        .about-stat-card {
            position: relative;
            overflow: hidden;
            min-height: 140px;
            border-radius: 1.65rem;
            padding: 1.75rem;
            background:
                linear-gradient(135deg, rgba(255,255,255,0.055), rgba(255,255,255,0.025));
            border: 1px solid rgba(255,255,255,0.08);
        }

        .about-stat-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 18% 20%, rgba(99,102,241,0.14), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(168,85,247,0.12), transparent 35%);
            opacity: 0.8;
            pointer-events: none;
        }

        .about-stat-card > * {
            position: relative;
            z-index: 2;
        }

        @media (max-width: 1024px) {
            .profile-card-refined {
                max-width: 320px;
                height: 400px;
            }

            .about-copy-card {
                text-align: center;
                margin-inline: auto;
            }

            .about-copy-card p,
            .about-copy-card h3,
            .about-stats-grid {
                margin-inline: auto;
            }
        }

        @media (max-width: 640px) {
            .profile-card-refined {
                max-width: 280px;
                height: 360px;
            }

            .about-floating-icon {
                width: 2.85rem;
                height: 2.85rem;
            }

            .about-icon-layout {
                right: 0;
                bottom: 3.5rem;
            }

            .about-stats-grid {
                grid-template-columns: 1fr;
            }
        }


        /* Universal Portfolio Button: adapted from Uiverse.io by CristianMontoya98 */
        .portfolio-btn {
            min-width: 8.5rem;
            min-height: 2.9rem;
            padding: 0.85rem 1.35rem;
            margin: 0;
            background:
                linear-gradient(135deg, rgba(5, 5, 5, 0.98), rgba(17, 24, 39, 0.96));
            color: #ffffff;
            border: 1px solid rgba(129, 140, 248, 0.34);
            border-radius: 0.85rem;
            font-size: 0.82rem;
            line-height: 1;
            font-weight: 900;
            letter-spacing: 0.04em;
            cursor: pointer;
            position: relative;
            z-index: 1;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            text-decoration: none;
            box-shadow:
                0 18px 35px rgba(79, 70, 229, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            transition:
                color 0.45s ease,
                border-color 0.45s ease,
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .portfolio-btn:hover {
            color: #050505;
            border-color: rgba(255, 255, 255, 0.72);
            transform: translateY(-2px);
            box-shadow:
                0 24px 55px rgba(129, 140, 248, 0.22),
                0 0 26px rgba(168, 85, 247, 0.16);
        }

        .portfolio-btn::after {
            content: "";
            background: linear-gradient(135deg, #ffffff, #c7d2fe, #ddd6fe);
            position: absolute;
            z-index: -1;
            left: -20%;
            right: -20%;
            top: 0;
            bottom: 0;
            transform: skewX(-45deg) scale(0, 1);
            transform-origin: left center;
            transition: transform 0.5s ease;
        }

        .portfolio-btn:hover::after {
            transform: skewX(-45deg) scale(1, 1);
        }

        .portfolio-btn.btn-light {
            background: #ffffff;
            color: #050505;
            border-color: rgba(255, 255, 255, 0.5);
        }

        .portfolio-btn.btn-light:hover {
            color: #ffffff;
            border-color: rgba(129, 140, 248, 0.72);
        }

        .portfolio-btn.btn-light::after {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }

        .portfolio-btn.btn-compact {
            min-width: auto;
            min-height: 2.35rem;
            padding: 0.72rem 1.05rem;
            border-radius: 999px;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .portfolio-btn.btn-wide {
            min-width: 11.5rem;
            min-height: 3.3rem;
            border-radius: 1rem;
            font-size: 0.9rem;
        }

        .portfolio-btn.btn-tab {
            min-width: 6rem;
            min-height: 2.55rem;
            padding: 0.78rem 1.2rem;
            border-radius: 999px;
            background: rgba(5, 5, 5, 0.72);
            color: #94a3b8;
            box-shadow: none;
        }

        .portfolio-btn.btn-tab.active {
            color: #ffffff;
            border-color: rgba(129, 140, 248, 0.55);
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            box-shadow: 0 14px 34px rgba(79, 70, 229, 0.28);
        }

        .portfolio-btn.btn-tab.active::after {
            transform: skewX(-45deg) scale(0, 1);
        }

        .portfolio-btn.btn-tab:hover {
            color: #050505;
        }

        .portfolio-btn.btn-download {
            min-width: 7.8rem;
            min-height: 2.45rem;
            padding: 0.72rem 1rem;
            border-radius: 999px;
            font-size: 0.76rem;
        }

        @media (max-width: 640px) {
            .portfolio-btn {
                width: 100%;
            }

            .portfolio-btn.btn-compact,
            .portfolio-btn.btn-tab,
            .portfolio-btn.btn-download {
                width: auto;
            }
        }


        /* Space Gradient Button: adapted from Uiverse.io by StealthWorm */
        .space-btn {
            position: relative;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 13rem;
            overflow: hidden;
            height: 3rem;
            background-size: 300% 300%;
            cursor: pointer;
            backdrop-filter: blur(1rem);
            border-radius: 999px;
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            animation: gradient_301 5s ease infinite;
            border: double 4px transparent;
            background-image:
                linear-gradient(#111111, #111111),
                linear-gradient(
                    137.48deg,
                    #ffdb3b 10%,
                    #fe53bb 45%,
                    #8f51ea 67%,
                    #0044ff 87%
                );
            background-origin: border-box;
            background-clip: content-box, border-box;
            text-decoration: none;
            isolation: isolate;
        }

        .space-btn.nav-space-btn {
            width: 11rem;
            height: 2.65rem;
        }

        .space-btn.hero-space-btn {
            width: 13.5rem;
            height: 3.15rem;
        }

        .space-btn .space-stars-container {
            position: absolute;
            z-index: -1;
            width: 100%;
            height: 100%;
            overflow: hidden;
            transition: 0.5s;
            backdrop-filter: blur(1rem);
            border-radius: 999px;
        }

        .space-btn strong {
            position: relative;
            z-index: 2;
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            color: #ffffff;
            text-shadow: 0 0 4px white;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .space-btn .space-glow {
            position: absolute;
            display: flex;
            width: 12rem;
            z-index: -2;
        }

        .space-btn .space-circle {
            width: 100%;
            height: 30px;
            filter: blur(2rem);
            animation: pulse_3011 4s infinite;
            z-index: -1;
        }

        .space-btn .space-circle:nth-of-type(1) {
            background: rgba(254, 83, 186, 0.636);
        }

        .space-btn .space-circle:nth-of-type(2) {
            background: rgba(142, 81, 234, 0.704);
        }

        .space-btn:hover .space-stars-container {
            z-index: 1;
            background-color: #212121;
        }

        .space-btn:hover {
            transform: scale(1.08);
            box-shadow:
                0 18px 42px rgba(79, 70, 229, 0.28),
                0 0 28px rgba(254, 83, 186, 0.16);
        }

        .space-btn:active {
            border: double 4px #fe53bb;
            background-origin: border-box;
            background-clip: content-box, border-box;
            animation: none;
        }

        .space-btn:active .space-circle {
            background: #fe53bb;
        }

        .space-btn .space-stars {
            position: relative;
            background: transparent;
            width: 200rem;
            height: 200rem;
        }

        .space-btn .space-stars::after {
            content: "";
            position: absolute;
            top: -10rem;
            left: -100rem;
            width: 100%;
            height: 100%;
            animation: animStarRotate 90s linear infinite;
            background-image: radial-gradient(#ffffff 1px, transparent 1%);
            background-size: 50px 50px;
        }

        .space-btn .space-stars::before {
            content: "";
            position: absolute;
            top: 0;
            left: -50%;
            width: 170%;
            height: 500%;
            animation: animStar 60s linear infinite;
            background-image: radial-gradient(#ffffff 1px, transparent 1%);
            background-size: 50px 50px;
            opacity: 0.5;
        }

        @keyframes animStar {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-135rem);
            }
        }

        @keyframes animStarRotate {
            from {
                transform: rotate(360deg);
            }

            to {
                transform: rotate(0);
            }
        }

        @keyframes gradient_301 {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes pulse_3011 {
            0% {
                transform: scale(0.75);
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.7);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 10px rgba(0, 0, 0, 0);
            }

            100% {
                transform: scale(0.75);
                box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
            }
        }

        @media (max-width: 640px) {
            .space-btn,
            .space-btn.hero-space-btn {
                width: 100%;
            }

            .space-btn.nav-space-btn {
                width: 10rem;
            }
        }


        /* Opening CountUp Loader */
        body.is-opening {
            overflow: hidden;
        }

        .opening-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 18% 20%, rgba(99, 102, 241, 0.18), transparent 28%),
                radial-gradient(circle at 82% 78%, rgba(168, 85, 247, 0.16), transparent 32%),
                #050505;
            color: #ffffff;
            overflow: hidden;
            opacity: 1;
            visibility: visible;
            transition:
                opacity 850ms cubic-bezier(0.4, 0, 0.2, 1),
                visibility 850ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .opening-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .opening-bg-grid {
            position: absolute;
            inset: 0;
            opacity: 0.18;
            background-image:
                linear-gradient(rgba(255,255,255,0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.07) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: radial-gradient(circle at center, black 20%, transparent 72%);
            -webkit-mask-image: radial-gradient(circle at center, black 20%, transparent 72%);
            animation: openingGridMove 7s linear infinite;
        }

        .opening-orb {
            position: absolute;
            border-radius: 999px;
            filter: blur(54px);
            opacity: 0.7;
            animation: openingFloat 4s ease-in-out infinite;
        }

        .opening-orb-1 {
            width: 280px;
            height: 280px;
            left: 12%;
            top: 18%;
            background: rgba(79, 70, 229, 0.34);
        }

        .opening-orb-2 {
            width: 320px;
            height: 320px;
            right: 10%;
            bottom: 12%;
            background: rgba(168, 85, 247, 0.3);
            animation-delay: 1.2s;
        }

        .opening-content {
            position: relative;
            z-index: 3;
            width: min(92vw, 560px);
            padding: 3rem;
            text-align: center;
            border-radius: 2.4rem;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
            box-shadow:
                0 40px 120px rgba(0, 0, 0, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            transform: translateY(0) scale(1);
            animation: openingContentIn 700ms cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        .opening-kicker {
            margin-bottom: 1.1rem;
            color: #a5b4fc;
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.35em;
            text-transform: uppercase;
        }

        .opening-count-wrap {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            line-height: 0.85;
            margin-bottom: 1.6rem;
        }

        .opening-count {
            font-size: clamp(5rem, 14vw, 9rem);
            font-weight: 900;
            letter-spacing: -0.08em;
            color: #ffffff;
            text-shadow:
                0 0 28px rgba(129, 140, 248, 0.36),
                0 0 70px rgba(168, 85, 247, 0.18);
        }

        .opening-percent {
            margin-top: 0.8rem;
            margin-left: 0.45rem;
            color: #818cf8;
            font-size: clamp(1.4rem, 4vw, 2.4rem);
            font-weight: 900;
        }

        .opening-progress {
            width: 100%;
            height: 0.65rem;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .opening-progress-bar {
            width: 0%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #4f46e5, #8f51ea, #fe53bb);
            box-shadow: 0 0 28px rgba(129, 140, 248, 0.45);
        }

        .opening-caption {
            margin-top: 1rem;
            color: #94a3b8;
            font-size: 0.95rem;
        }

        body:not(.is-opening) main,
        body:not(.is-opening) nav,
        body:not(.is-opening) footer,
        body:not(.is-opening) #parallax-bg {
            animation: websiteEnter 900ms cubic-bezier(0.4, 0, 0.2, 1) both;
        }

        @keyframes openingGridMove {
            from {
                transform: translateY(0);
            }
            to {
                transform: translateY(-44px);
            }
        }

        @keyframes openingFloat {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(0, -18px, 0) scale(1.05);
            }
        }

        @keyframes openingContentIn {
            from {
                opacity: 0;
                transform: translateY(18px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes websiteEnter {
            from {
                opacity: 0;
                transform: translateY(18px);
                filter: blur(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @media (max-width: 640px) {
            .opening-content {
                padding: 2rem;
                border-radius: 1.8rem;
            }

            .opening-kicker {
                font-size: 0.65rem;
                letter-spacing: 0.22em;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .opening-bg-grid,
            .opening-orb,
            .opening-content,
            body:not(.is-opening) main,
            body:not(.is-opening) nav,
            body:not(.is-opening) footer,
            body:not(.is-opening) #parallax-bg {
                animation: none !important;
            }

            .opening-loader {
                transition: opacity 250ms ease, visibility 250ms ease;
            }
        }


        /* Opening Loader Refinement: no card, smoother, with FuzzyText canvas */
        .opening-loader {
            background:
                radial-gradient(circle at 50% 42%, rgba(99, 102, 241, 0.18), transparent 34%),
                radial-gradient(circle at 68% 68%, rgba(168, 85, 247, 0.12), transparent 30%),
                #050505;
            transition:
                opacity 1100ms cubic-bezier(0.16, 1, 0.3, 1),
                visibility 1100ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .opening-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .opening-content {
            position: relative;
            z-index: 3;
            width: min(92vw, 720px);
            padding: 0;
            text-align: center;
            border-radius: 0;
            background: transparent !important;
            border: 0 !important;
            backdrop-filter: none !important;
            box-shadow: none !important;
            transform: translateY(0) scale(1);
            animation: openingContentSoftIn 1000ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .opening-fuzzy {
            display: block;
            width: min(92vw, 720px);
            height: 130px;
            margin: 0 auto 0.6rem;
            opacity: 0.96;
        }

        .opening-count-wrap {
            margin-bottom: 1.35rem;
        }

        .opening-count {
            font-size: clamp(4.5rem, 12vw, 8.2rem);
            letter-spacing: -0.09em;
            text-shadow:
                0 0 26px rgba(129, 140, 248, 0.32),
                0 0 80px rgba(168, 85, 247, 0.16);
        }

        .opening-percent {
            color: #a5b4fc;
            opacity: 0.9;
        }

        .opening-progress {
            width: min(76vw, 460px);
            height: 0.35rem;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.07);
            border: 0;
            box-shadow: inset 0 0 12px rgba(0, 0, 0, 0.28);
        }

        .opening-progress-bar {
            width: 0%;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #d946ef);
            box-shadow:
                0 0 24px rgba(129, 140, 248, 0.5),
                0 0 44px rgba(217, 70, 239, 0.18);
            transition: width 80ms linear;
        }

        .opening-caption {
            margin-top: 1rem;
            color: #94a3b8;
            font-size: 0.82rem;
            letter-spacing: 0.28em;
            text-transform: uppercase;
        }

        .opening-noise {
            position: absolute;
            inset: 0;
            opacity: 0.055;
            pointer-events: none;
            background-image:
                radial-gradient(circle at 20% 30%, white 0 1px, transparent 1px),
                radial-gradient(circle at 80% 70%, white 0 1px, transparent 1px);
            background-size: 22px 22px, 34px 34px;
            animation: openingNoiseMove 900ms steps(4) infinite;
        }

        .opening-bg-grid {
            opacity: 0.12;
            mask-image: radial-gradient(circle at center, black 16%, transparent 68%);
            -webkit-mask-image: radial-gradient(circle at center, black 16%, transparent 68%);
            animation: openingGridMove 10s linear infinite;
        }

        .opening-orb {
            opacity: 0.52;
            filter: blur(70px);
            animation: openingFloat 6s ease-in-out infinite;
        }

        @keyframes openingContentSoftIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.985);
                filter: blur(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes openingNoiseMove {
            0% {
                transform: translate(0, 0);
            }
            25% {
                transform: translate(-1%, 1%);
            }
            50% {
                transform: translate(1%, -1%);
            }
            75% {
                transform: translate(-1%, -1%);
            }
            100% {
                transform: translate(0, 0);
            }
        }

        @media (max-width: 640px) {
            .opening-fuzzy {
                height: 96px;
                margin-bottom: 0.25rem;
            }

            .opening-caption {
                font-size: 0.68rem;
                letter-spacing: 0.18em;
            }
        }


        /* AnimatedList: HTML/CSS/JS version adjusted for this portfolio */
        .animated-list-shell {
            position: relative;
            width: 100%;
            border-radius: 1.75rem;
            overflow: hidden;
            background:
                radial-gradient(circle at 12% 0%, rgba(99,102,241,0.12), transparent 30%),
                rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .animated-list {
            max-height: 420px;
            overflow-y: auto;
            padding: 1rem;
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: #4f46e5 #120f17;
        }

        .animated-list::-webkit-scrollbar {
            width: 8px;
        }

        .animated-list::-webkit-scrollbar-track {
            background: #120f17;
            border-radius: 999px;
        }

        .animated-list::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #4f46e5, #7c3aed);
            border-radius: 999px;
        }

        .animated-list-item {
            opacity: 0;
            transform: translateY(18px) scale(0.96);
            margin-bottom: 0.9rem;
            cursor: pointer;
            transition:
                opacity 420ms cubic-bezier(0.16, 1, 0.3, 1),
                transform 420ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .animated-list-item.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .animated-list-card {
            position: relative;
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            border-radius: 1.25rem;
            background: rgba(17, 17, 17, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.07);
            transition:
                background 220ms ease,
                border-color 220ms ease,
                transform 220ms ease,
                box-shadow 220ms ease;
        }

        .animated-list-item:hover .animated-list-card,
        .animated-list-item.is-selected .animated-list-card {
            background:
                linear-gradient(135deg, rgba(79, 70, 229, 0.16), rgba(124, 58, 237, 0.14)),
                rgba(34, 34, 34, 0.9);
            border-color: rgba(129, 140, 248, 0.35);
            transform: translateY(-2px);
            box-shadow: 0 18px 42px rgba(79, 70, 229, 0.14);
        }

        .animated-list-icon {
            width: 2.9rem;
            height: 2.9rem;
            border-radius: 1rem;
            display: grid;
            place-items: center;
            color: #a5b4fc;
            background: rgba(99, 102, 241, 0.13);
            border: 1px solid rgba(129, 140, 248, 0.16);
            flex: 0 0 auto;
        }

        .animated-list-title {
            color: #ffffff;
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 0.2rem;
        }

        .animated-list-meta {
            color: #94a3b8;
            font-size: 0.82rem;
            line-height: 1.35;
        }

        .animated-list-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.3rem;
            height: 2.3rem;
            border-radius: 999px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 220ms ease, background 220ms ease;
        }

        .animated-list-item:hover .animated-list-action,
        .animated-list-item.is-selected .animated-list-action {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            transform: translateX(2px);
        }

        .animated-list-gradient {
            position: absolute;
            left: 0;
            right: 0;
            pointer-events: none;
            z-index: 5;
            transition: opacity 300ms ease;
        }

        .animated-list-gradient.top {
            top: 0;
            height: 50px;
            background: linear-gradient(to bottom, rgba(18, 15, 23, 0.95), transparent);
            opacity: 0;
        }

        .animated-list-gradient.bottom {
            bottom: 0;
            height: 90px;
            background: linear-gradient(to top, rgba(18, 15, 23, 0.96), transparent);
            opacity: 1;
        }

        .animated-list-empty {
            padding: 2rem;
            text-align: center;
            color: #94a3b8;
            border: 1px dashed rgba(255, 255, 255, 0.1);
            border-radius: 1.25rem;
            background: rgba(255, 255, 255, 0.025);
        }

        .animated-list-detail {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 1.25rem;
            background: rgba(79, 70, 229, 0.1);
            border: 1px solid rgba(129, 140, 248, 0.16);
            color: #cbd5e1;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        @media (max-width: 640px) {
            .animated-list-card {
                grid-template-columns: auto minmax(0, 1fr);
            }

            .animated-list-action {
                display: none;
            }
        }

        .evil-eye-wrap {
            position: absolute;
            right: clamp(-120px, -6vw, -56px);
            top: 50%;
            width: min(62vw, 820px);
            height: min(62vw, 820px);
            transform: translateY(-50%);
            z-index: 1;
            pointer-events: auto;
            opacity: 0.96;
            mix-blend-mode: screen;
            filter:
                drop-shadow(0 0 52px rgba(255, 111, 55, 0.34))
                drop-shadow(0 0 110px rgba(99, 102, 241, 0.24))
                drop-shadow(0 0 150px rgba(168, 85, 247, 0.15));
        }

        .evil-eye-wrap::before {
            content: "";
            position: absolute;
            inset: 4%;
            border-radius: 999px;
            background:
                radial-gradient(circle at center, rgba(255, 111, 55, 0.18), transparent 42%),
                radial-gradient(circle at center, rgba(99, 102, 241, 0.13), transparent 66%),
                radial-gradient(circle at center, rgba(168, 85, 247, 0.11), transparent 78%);
            filter: blur(42px);
            animation: evilAuraPulse 4.6s ease-in-out infinite;
            pointer-events: none;
        }

        .evil-eye-wrap::after {
            content: "";
            position: absolute;
            inset: 14%;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.075);
            box-shadow:
                inset 0 0 70px rgba(255, 111, 55, 0.10),
                0 0 100px rgba(99, 102, 241, 0.14);
            animation: evilRingDrift 9s linear infinite;
            pointer-events: none;
        }

        #evil-eye-canvas {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            display: block;
            opacity: 1;
        }

        @keyframes evilAuraPulse {
            0%, 100% {
                transform: scale(0.94);
                opacity: 0.72;
            }

            50% {
                transform: scale(1.08);
                opacity: 1;
            }
        }

        @keyframes evilRingDrift {
            from {
                transform: rotate(0deg) scale(0.98);
            }

            to {
                transform: rotate(360deg) scale(0.98);
            }
        }

        @media (max-width: 1024px) {
            .evil-eye-wrap {
                right: 50%;
                top: 56%;
                transform: translate(50%, -50%);
                width: min(88vw, 590px);
                height: min(88vw, 590px);
                opacity: 0.58;
            }
        }

        @media (max-width: 640px) {
            .evil-eye-wrap {
                top: 61%;
                width: min(112vw, 450px);
                height: min(112vw, 450px);
                opacity: 0.42;
            }
        }


        /* EvilEye final proportion adjustment */
        .evil-eye-wrap {
            right: clamp(-78px, -4vw, -36px) !important;
            top: 42% !important;
            width: min(54vw, 700px) !important;
            height: min(54vw, 700px) !important;
            transform: translateY(-50%) !important;
            opacity: 0.94 !important;
        }

        .evil-eye-wrap::before {
            inset: 6% !important;
        }

        .evil-eye-wrap::after {
            inset: 16% !important;
        }

        @media (max-width: 1024px) {
            .evil-eye-wrap {
                right: 50% !important;
                top: 54% !important;
                transform: translate(50%, -50%) !important;
                width: min(82vw, 540px) !important;
                height: min(82vw, 540px) !important;
                opacity: 0.52 !important;
            }
        }

        @media (max-width: 640px) {
            .evil-eye-wrap {
                top: 58% !important;
                width: min(100vw, 420px) !important;
                height: min(100vw, 420px) !important;
                opacity: 0.38 !important;
            }
        }


        /* Folder Hover Visual: adapted from Uiverse.io by Cobp */
        .folder-showcase {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 230px;
            border-radius: 1.75rem;
            background:
                radial-gradient(circle at 25% 20%, rgba(99, 102, 241, 0.16), transparent 32%),
                radial-gradient(circle at 75% 80%, rgba(168, 85, 247, 0.12), transparent 34%),
                rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .folder-showcase::before {
            content: "";
            position: absolute;
            inset: -40%;
            background:
                conic-gradient(from 180deg, transparent, rgba(99,102,241,0.16), rgba(255,111,55,0.12), transparent);
            animation: folderAuraSpin 12s linear infinite;
            opacity: 0.65;
        }

        .folder-card {
            position: relative;
            width: 15rem;
            height: 10rem;
            cursor: pointer;
            transform-origin: bottom;
            perspective: 1500px;
            z-index: 3;
            transform: scale(0.92);
        }

        .folder-back {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            transform-origin: top;
            border-radius: 1rem;
            border-top-left-radius: 0;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            transition: all 300ms ease;
            box-shadow: 0 18px 38px rgba(79,70,229,0.18);
        }

        .folder-back::after {
            content: "";
            position: absolute;
            bottom: 99%;
            left: 0;
            width: 5rem;
            height: 1rem;
            background: #4f46e5;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .folder-back::before {
            content: "";
            position: absolute;
            top: -15px;
            left: 75.5px;
            width: 1rem;
            height: 1rem;
            background: #4f46e5;
            clip-path: polygon(0 35%, 0% 100%, 50% 100%);
        }

        .folder-paper {
            position: absolute;
            inset: 0.25rem;
            border-radius: 1rem;
            transform-origin: bottom;
            transition: transform 300ms ease;
        }

        .folder-paper.paper-1 {
            background: rgba(226, 232, 240, 0.88);
        }

        .folder-paper.paper-2 {
            background: rgba(203, 213, 225, 0.9);
        }

        .folder-paper.paper-3 {
            background: rgba(148, 163, 184, 0.86);
        }

        .folder-front {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 156px;
            transform-origin: bottom;
            border-radius: 1rem;
            border-top-right-radius: 0;
            background: linear-gradient(to top, #ff6f37, #f97316);
            transition: all 300ms ease;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
        }

        .folder-front::after {
            content: "";
            position: absolute;
            bottom: 99%;
            right: 0;
            width: 146px;
            height: 16px;
            background: #f97316;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .folder-front::before {
            content: "";
            position: absolute;
            top: -10px;
            right: 142px;
            width: 0.75rem;
            height: 0.75rem;
            background: #f97316;
            clip-path: polygon(100% 14%, 50% 100%, 100% 100%);
        }

        .folder-front-label {
            position: relative;
            z-index: 2;
            padding: 1rem;
            color: #fff;
        }

        .folder-front-label strong {
            display: block;
            font-size: 0.8rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .folder-front-label span {
            display: block;
            margin-top: 0.25rem;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.72rem;
        }

        .folder-showcase:hover .folder-back {
            box-shadow: 0 28px 52px rgba(0,0,0,0.22);
        }

        .folder-showcase:hover .paper-3 {
            transform: rotateX(-20deg);
        }

        .folder-showcase:hover .paper-2 {
            transform: rotateX(-30deg);
        }

        .folder-showcase:hover .paper-1 {
            transform: rotateX(-38deg);
        }

        .folder-showcase:hover .folder-front {
            transform: rotateX(-46deg) translateY(1px);
            box-shadow:
                inset 0 20px 40px rgba(251, 146, 60, 0.56),
                inset 0 -20px 40px rgba(194, 65, 12, 0.55),
                0 28px 54px rgba(249, 115, 22, 0.16);
        }

        .folder-caption {
            position: absolute;
            bottom: 1.1rem;
            z-index: 4;
            color: rgba(255, 255, 255, 0.35);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        @keyframes folderAuraSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }


        /* Social Icon Hover: adapted from Uiverse.io by wilsondesouza */
        .social-hover-list {
            list-style: none;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.8rem;
            margin: 2rem 0 0;
            padding: 0;
        }

        .social-hover-list .icon-content {
            position: relative;
        }

        .social-hover-list .tooltip {
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            color: #fff;
            padding: 6px 10px;
            border-radius: 0.55rem;
            opacity: 0;
            visibility: hidden;
            font-size: 0.78rem;
            font-weight: 700;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .social-hover-list .icon-content:hover .tooltip {
            opacity: 1;
            visibility: visible;
            top: -50px;
        }

        .social-hover-list .icon-link {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 3.15rem;
            height: 3.15rem;
            border-radius: 50%;
            color: #cbd5e1;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.11);
            transition: all 0.3s ease-in-out;
        }

        .social-hover-list .icon-link:hover {
            color: white;
            box-shadow: 0 18px 42px rgba(0,0,0,0.18);
            transform: translateY(-3px);
        }

        .social-hover-list .icon-link svg {
            position: relative;
            z-index: 2;
            width: 1.45rem;
            height: 1.45rem;
        }

        .social-hover-list .filled {
            position: absolute;
            inset: auto 0 0 0;
            width: 100%;
            height: 0;
            background-color: #000;
            transition: all 0.3s ease-in-out;
            z-index: 1;
        }

        .social-hover-list .icon-link:hover .filled {
            height: 100%;
        }

        .social-hover-list .icon-link[data-social="linkedin"] .filled,
        .social-hover-list .icon-link[data-social="linkedin"] ~ .tooltip {
            background-color: #0274b3;
        }

        .social-hover-list .icon-link[data-social="github"] .filled,
        .social-hover-list .icon-link[data-social="github"] ~ .tooltip {
            background-color: #24262a;
        }

        .social-hover-list .icon-link[data-social="instagram"] .filled,
        .social-hover-list .icon-link[data-social="instagram"] ~ .tooltip {
            background: linear-gradient(45deg, #405de6, #5b51db, #b33ab4, #c135b4, #e1306c, #fd1f1f);
        }

        .social-hover-list .icon-link[data-social="youtube"] .filled,
        .social-hover-list .icon-link[data-social="youtube"] ~ .tooltip {
            background-color: #ff0000;
        }


        /* Requested refinement: social icons moved into Home hero area */
        .home-social-wrap {
            position: relative;
            z-index: 30;
            width: fit-content;
            margin-top: 1.15rem;
        }

        .hero-social-list {
            justify-content: flex-start;
            margin: 0;
            gap: 0.75rem;
        }

        .hero-social-list .icon-link {
            background: rgba(255, 255, 255, 0.055);
            border-color: rgba(255, 255, 255, 0.09);
            box-shadow: none;
        }

        .hero-social-list .icon-link:hover {
            box-shadow:
                0 16px 36px rgba(0, 0, 0, 0.22),
                0 0 24px rgba(129, 140, 248, 0.16);
        }

        @media (max-width: 640px) {
            .home-social-wrap {
                width: 100%;
            }

            .hero-social-list {
                justify-content: center;
            }
        }

        /* Requested refinement: Evil Eye without card/frame, more natural in the hero */
        .evil-eye-wrap {
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .evil-eye-wrap::after {
            display: none !important;
        }

        .evil-eye-wrap::before {
            inset: -2% !important;
            background:
                radial-gradient(circle at center, rgba(255, 111, 55, 0.09), transparent 40%),
                radial-gradient(circle at center, rgba(99, 102, 241, 0.07), transparent 64%),
                radial-gradient(circle at center, rgba(168, 85, 247, 0.05), transparent 80%) !important;
            filter: blur(58px) !important;
            opacity: 0.56;
        }


        /* Evil Eye clipping fix */
        #home {
            overflow: visible !important;
        }

        .evil-eye-wrap {
            overflow: visible !important;
            right: clamp(0px, 2vw, 28px) !important;
            top: 50% !important;
            width: min(62vw, 820px) !important;
            height: min(62vw, 820px) !important;
            transform: translateY(-50%) !important;
        }

        #evil-eye-canvas {
            overflow: visible !important;
        }

        @media (max-width: 1024px) {
            .evil-eye-wrap {
                right: 50% !important;
                top: 56% !important;
                transform: translate(50%, -50%) !important;
                width: min(90vw, 660px) !important;
                height: min(90vw, 660px) !important;
            }
        }

        @media (max-width: 640px) {
            .evil-eye-wrap {
                top: 60% !important;
                width: min(100vw, 520px) !important;
                height: min(100vw, 520px) !important;
            }
        }

        #evil-eye-canvas {
            background: transparent !important;
            mix-blend-mode: screen;
        }

    

        /* Hell theme override */
        body {
            background:
                radial-gradient(circle at 76% 34%, rgba(255, 74, 29, 0.16), transparent 22%),
                radial-gradient(circle at 70% 18%, rgba(255, 123, 0, 0.14), transparent 24%),
                radial-gradient(circle at 84% 72%, rgba(170, 21, 7, 0.12), transparent 28%),
                linear-gradient(180deg, #0f0303 0%, #130404 32%, #120606 68%, #090202 100%) !important;
        }
        .glass {
            background: rgba(34, 8, 6, 0.34) !important;
            border: 1px solid rgba(255, 109, 56, 0.10) !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.03);
        }
        .text-gradient {
            background: linear-gradient(to right, #fff7ed, #fb923c, #ef4444) !important;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .role-tab.active,
        .portfolio-btn.btn-tab.active {
            background: linear-gradient(135deg, #991b1b, #dc2626, #f97316) !important;
            box-shadow: 0 15px 35px rgba(220, 38, 38, 0.28) !important;
        }
        .assignment-shell {
            background:
                radial-gradient(circle at top left, rgba(255, 74, 29, 0.12), transparent 28%),
                radial-gradient(circle at bottom right, rgba(153, 27, 27, 0.14), transparent 32%),
                rgba(30, 8, 7, 0.34) !important;
            border: 1px solid rgba(255, 115, 64, 0.10) !important;
        }
        .assignment-stat,
        .assignment-panel,
        .assignment-step,
        .assignment-file-item,
        .animated-list-card,
        .about-stat-card,
        .folder-showcase {
            background: rgba(26, 8, 8, 0.50) !important;
            border-color: rgba(255, 109, 56, 0.10) !important;
        }
        .assignment-pill,
        .download-button,
        .upload-icon,
        .animated-list-icon,
        .assignment-file-icon {
            background: rgba(127, 29, 29, 0.24) !important;
            color: #fdba74 !important;
            border-color: rgba(251, 146, 60, 0.18) !important;
        }
        .assignment-field:focus {
            border-color: rgba(249, 115, 22, 0.7) !important;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.12) !important;
        }
        .upload-zone {
            background:
                linear-gradient(135deg, rgba(127, 29, 29, 0.18), rgba(249, 115, 22, 0.10)),
                rgba(255, 255, 255, 0.02) !important;
            border-color: rgba(249, 115, 22, 0.34) !important;
        }
        .hero-stage {
            background:
                radial-gradient(circle at 77% 40%, rgba(255, 74, 29, 0.15), transparent 16%),
                radial-gradient(circle at 70% 28%, rgba(251, 146, 60, 0.12), transparent 20%),
                radial-gradient(circle at 85% 64%, rgba(153, 27, 27, 0.14), transparent 22%),
                linear-gradient(135deg, rgba(21, 3, 3, 0.94), rgba(13, 3, 3, 0.98)) !important;
        }
        .hero-stage::before {
            background:
                radial-gradient(circle at 84% 42%, rgba(255, 74, 29, 0.22), transparent 14%),
                radial-gradient(circle at 74% 28%, rgba(255, 144, 31, 0.16), transparent 18%),
                radial-gradient(circle at 66% 74%, rgba(127, 29, 29, 0.16), transparent 22%) !important;
            opacity: 0.84 !important;
            filter: blur(14px) !important;
        }
        .hero-stage::after {
            background:
                linear-gradient(90deg, rgba(8, 2, 2, 0.88) 0%, rgba(9, 2, 2, 0.58) 34%, rgba(9, 2, 2, 0.16) 64%, rgba(9, 2, 2, 0.06) 100%) !important;
        }
        .hero-orb-1 {
            background: radial-gradient(circle at center, rgba(255, 61, 26, 0.28), rgba(255,61,26,0)) !important;
        }
        .hero-orb-2 {
            background: radial-gradient(circle at center, rgba(255, 140, 0, 0.20), rgba(127,29,29,0.06), rgba(127,29,29,0)) !important;
        }
        .hero-orb-3 {
            background: radial-gradient(circle at center, rgba(255, 196, 122, 0.10), rgba(255,255,255,0)) !important;
        }
        .hero-grid {
            opacity: 0.10 !important;
            background-image:
                linear-gradient(rgba(255, 115, 64, 0.10) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 115, 64, 0.10) 1px, transparent 1px) !important;
        }
        .hero-ring {
            border: 1px solid rgba(255, 115, 64, 0.10) !important;
            box-shadow: inset 0 0 24px rgba(255, 115, 64, 0.04) !important;
        }
        .hero-ring-dot {
            background: linear-gradient(135deg, #fb923c, #ef4444) !important;
            box-shadow: 0 0 14px rgba(239,68,68,0.34) !important;
        }
        .portfolio-btn {
            background: linear-gradient(135deg, rgba(22, 4, 4, 0.98), rgba(36, 7, 7, 0.96)) !important;
            border: 1px solid rgba(249, 115, 22, 0.30) !important;
            box-shadow: 0 18px 35px rgba(127, 29, 29, 0.16), inset 0 1px 0 rgba(255,255,255,0.06) !important;
        }
        .portfolio-btn:hover {
            color: #1b0705 !important;
            border-color: rgba(255, 196, 122, 0.72) !important;
            box-shadow: 0 24px 55px rgba(185, 28, 28, 0.22), 0 0 26px rgba(249, 115, 22, 0.14) !important;
        }
        .portfolio-btn::after {
            background: linear-gradient(135deg, #fff7ed, #fdba74, #f97316) !important;
        }
        .portfolio-btn.btn-light {
            background: linear-gradient(135deg, #fff7ed, #fdba74) !important;
            color: #2b0b09 !important;
            border-color: rgba(251, 146, 60, 0.5) !important;
        }
        .portfolio-btn.btn-light::after {
            background: linear-gradient(135deg, #b91c1c, #ef4444, #fb923c) !important;
        }
        .space-btn {
            background-image:
                linear-gradient(#1b0908, #1b0908),
                linear-gradient(137.48deg, #fff7ed 5%, #fb923c 28%, #ef4444 54%, #b91c1c 78%, #7f1d1d 100%) !important;
            box-shadow: 0 16px 32px rgba(127, 29, 29, 0.18);
        }
        .space-btn .space-circle:nth-of-type(1) { background: rgba(249, 115, 22, 0.65) !important; }
        .space-btn .space-circle:nth-of-type(2) { background: rgba(220, 38, 38, 0.60) !important; }
        .space-btn:hover {
            box-shadow: 0 18px 42px rgba(185, 28, 28, 0.28), 0 0 28px rgba(249,115,22,0.18) !important;
        }
        .opening-loader {
            background:
                radial-gradient(circle at 22% 20%, rgba(255, 74, 29, 0.18), transparent 28%),
                radial-gradient(circle at 82% 78%, rgba(153, 27, 27, 0.16), transparent 32%),
                radial-gradient(circle at 52% 42%, rgba(251, 146, 60, 0.12), transparent 30%),
                #090202 !important;
        }
        .opening-orb-1 { background: rgba(255, 74, 29, 0.26) !important; }
        .opening-orb-2 { background: rgba(185, 28, 28, 0.24) !important; }
        .opening-percent,
        .opening-kicker { color: #fdba74 !important; }
        .opening-progress-bar {
            background: linear-gradient(90deg, #991b1b, #ef4444, #f97316) !important;
            box-shadow: 0 0 24px rgba(239,68,68,0.42), 0 0 44px rgba(249,115,22,0.18) !important;
        }
        .opening-count {
            text-shadow: 0 0 26px rgba(249,115,22,0.24), 0 0 80px rgba(220,38,38,0.16) !important;
        }
        .social-hover-list .icon-link {
            background: rgba(33, 10, 8, 0.48) !important;
            border-color: rgba(255, 115, 64, 0.12) !important;
        }
        .evil-eye-wrap::before {
            background:
                radial-gradient(circle at center, rgba(255, 74, 29, 0.14), transparent 38%),
                radial-gradient(circle at center, rgba(255, 144, 31, 0.09), transparent 56%),
                radial-gradient(circle at center, rgba(127, 29, 29, 0.08), transparent 74%) !important;
            filter: blur(66px) !important;
            opacity: 0.68 !important;
        }
        .about-stat-card::before,
        .folder-showcase::before {
            background:
                radial-gradient(circle at 18% 20%, rgba(255,74,29,0.12), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(249,115,22,0.10), transparent 35%) !important;
        }
        .text-slate-500, .text-slate-400, .text-slate-600 {
            color: #bca6a1 !important;
        }

    

        /* Hero name bug fix */
        .hero-name-title {
            line-height: 1.06 !important;
            letter-spacing: -0.045em;
            overflow: visible !important;
            max-width: 100%;
        }
        .hero-name-first,
        .hero-name-gradient {
            display: inline-block;
            vertical-align: baseline;
            padding-bottom: 0.08em;
        }
        .hero-name-gradient {
            background: linear-gradient(95deg, #fff7ed 0%, #fdba74 34%, #f97316 62%, #ef4444 100%) !important;
            background-clip: text !important;
            -webkit-background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            color: #fb923c !important;
            text-shadow: none !important;
            filter: drop-shadow(0 0 18px rgba(249, 115, 22, 0.14));
        }
        @supports not (-webkit-background-clip: text) {
            .hero-name-gradient {
                background: none !important;
                color: #fb923c !important;
            }
        }
        @media (max-width: 640px) {
            .hero-name-title {
                line-height: 1.08 !important;
                letter-spacing: -0.035em;
            }
            .hero-name-first,
            .hero-name-gradient {
                display: block;
            }
        }

    

        /* Final background refinement: cleaner hell theme */
        body {
            background:
                radial-gradient(900px 520px at 84% 18%, rgba(239, 68, 68, 0.11), transparent 46%),
                radial-gradient(760px 460px at 16% 86%, rgba(249, 115, 22, 0.08), transparent 44%),
                radial-gradient(520px 320px at 78% 62%, rgba(127, 29, 29, 0.10), transparent 50%),
                linear-gradient(180deg, #070202 0%, #0b0202 34%, #100404 72%, #060101 100%) !important;
        }

        .glass {
            background: rgba(20, 6, 5, 0.34) !important;
            border: 1px solid rgba(255, 123, 63, 0.08) !important;
            backdrop-filter: blur(12px);
        }

        #parallax-bg .blob {
            opacity: 0.6;
            filter: blur(110px);
        }

        .hero-stage {
            background:
                radial-gradient(720px 340px at 78% 34%, rgba(239, 68, 68, 0.12), transparent 32%),
                radial-gradient(580px 300px at 72% 22%, rgba(249, 115, 22, 0.09), transparent 30%),
                radial-gradient(520px 260px at 86% 68%, rgba(127, 29, 29, 0.12), transparent 34%),
                linear-gradient(135deg, rgba(11, 2, 2, 0.96) 0%, rgba(16, 4, 4, 0.95) 48%, rgba(9, 2, 2, 0.98) 100%) !important;
        }

        .hero-stage::before {
            background:
                radial-gradient(460px 220px at 80% 38%, rgba(255, 78, 34, 0.14), transparent 34%),
                radial-gradient(520px 240px at 73% 28%, rgba(251, 146, 60, 0.10), transparent 36%),
                radial-gradient(560px 300px at 74% 74%, rgba(127, 29, 29, 0.11), transparent 40%) !important;
            opacity: 0.78 !important;
            filter: blur(18px) !important;
        }

        .hero-stage::after {
            background:
                linear-gradient(90deg, rgba(7, 2, 2, 0.90) 0%, rgba(8, 2, 2, 0.68) 32%, rgba(9, 2, 2, 0.28) 58%, rgba(8, 2, 2, 0.10) 100%) !important;
        }

        .hero-orb {
            filter: blur(14px);
            opacity: 0.72;
        }

        .hero-orb-1 {
            background: radial-gradient(circle at center, rgba(220, 38, 38, 0.22), rgba(220, 38, 38, 0)) !important;
        }

        .hero-orb-2 {
            background: radial-gradient(circle at center, rgba(249, 115, 22, 0.16), rgba(127, 29, 29, 0.03), rgba(127, 29, 29, 0)) !important;
        }

        .hero-orb-3 {
            background: radial-gradient(circle at center, rgba(255, 214, 170, 0.07), rgba(255, 255, 255, 0)) !important;
        }

        .hero-grid {
            opacity: 0.07 !important;
            background-image:
                linear-gradient(rgba(255, 137, 76, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 137, 76, 0.08) 1px, transparent 1px) !important;
        }

        .hero-ring {
            border: 1px solid rgba(255, 123, 63, 0.08) !important;
            box-shadow: inset 0 0 22px rgba(255, 123, 63, 0.03) !important;
        }

        .hero-ring-dot {
            background: linear-gradient(135deg, #fdba74, #ef4444) !important;
            box-shadow: 0 0 12px rgba(249, 115, 22, 0.26) !important;
        }

        .evil-eye-wrap::before {
            background:
                radial-gradient(circle at center, rgba(255, 78, 34, 0.13), transparent 38%),
                radial-gradient(circle at center, rgba(249, 115, 22, 0.08), transparent 56%),
                radial-gradient(circle at center, rgba(127, 29, 29, 0.07), transparent 74%) !important;
            filter: blur(62px) !important;
            opacity: 0.60 !important;
        }

    

        /* Hell fog effect */
        .fog-scene {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .fog-layer {
            position: absolute;
            inset: auto -12% 0 -12%;
            height: 34vh;
            opacity: 0.34;
            filter: blur(38px);
            will-change: transform, opacity;
            background:
                radial-gradient(50% 80% at 12% 100%, rgba(255, 210, 170, 0.11), transparent 68%),
                radial-gradient(46% 76% at 34% 100%, rgba(255, 146, 88, 0.10), transparent 66%),
                radial-gradient(42% 72% at 58% 100%, rgba(255, 108, 56, 0.11), transparent 68%),
                radial-gradient(48% 80% at 82% 100%, rgba(132, 22, 22, 0.14), transparent 70%);
            mix-blend-mode: screen;
        }

        .fog-layer.layer-back {
            bottom: -3vh;
            height: 32vh;
            opacity: 0.18;
            filter: blur(58px);
            animation: driftFogBack 30s ease-in-out infinite alternate;
        }

        .fog-layer.layer-mid {
            bottom: 6vh;
            height: 28vh;
            opacity: 0.22;
            filter: blur(44px);
            animation: driftFogMid 22s ease-in-out infinite alternate;
        }

        .fog-layer.layer-front {
            bottom: 12vh;
            height: 24vh;
            opacity: 0.14;
            filter: blur(34px);
            animation: driftFogFront 18s ease-in-out infinite alternate;
        }

        .hero-fog {
            position: absolute;
            inset: auto -8% -2% -4%;
            height: 38%;
            pointer-events: none;
            overflow: hidden;
            z-index: 2;
        }

        .hero-fog::before,
        .hero-fog::after {
            content: "";
            position: absolute;
            inset: auto 0 0 0;
            height: 100%;
            background:
                radial-gradient(42% 78% at 14% 100%, rgba(255, 202, 164, 0.10), transparent 72%),
                radial-gradient(34% 60% at 40% 100%, rgba(255, 126, 69, 0.10), transparent 68%),
                radial-gradient(38% 62% at 68% 100%, rgba(143, 24, 24, 0.13), transparent 72%),
                radial-gradient(32% 54% at 92% 100%, rgba(255, 165, 94, 0.08), transparent 74%);
            mix-blend-mode: screen;
        }

        .hero-fog::before {
            opacity: 0.20;
            filter: blur(34px);
            animation: driftFogMid 18s ease-in-out infinite alternate;
        }

        .hero-fog::after {
            opacity: 0.12;
            filter: blur(52px);
            animation: driftFogBack 26s ease-in-out infinite alternate;
        }

        @keyframes driftFogBack {
            0% {
                transform: translate3d(-2%, 0, 0) scaleX(1);
            }
            50% {
                transform: translate3d(2%, -1%, 0) scaleX(1.03);
            }
            100% {
                transform: translate3d(5%, 0, 0) scaleX(1.06);
            }
        }

        @keyframes driftFogMid {
            0% {
                transform: translate3d(0, 0, 0) scaleX(1);
            }
            50% {
                transform: translate3d(-3%, -2%, 0) scaleX(1.04);
            }
            100% {
                transform: translate3d(3%, 0, 0) scaleX(1.08);
            }
        }

        @keyframes driftFogFront {
            0% {
                transform: translate3d(2%, 0, 0) scaleX(1.02);
            }
            50% {
                transform: translate3d(-2%, -2%, 0) scaleX(1.06);
            }
            100% {
                transform: translate3d(4%, 0, 0) scaleX(1.1);
            }
        }

        @media (max-width: 768px) {
            .fog-layer.layer-back {
                height: 24vh;
            }

            .fog-layer.layer-mid {
                height: 21vh;
                bottom: 4vh;
            }

            .fog-layer.layer-front {
                height: 18vh;
                bottom: 8vh;
            }

            .hero-fog {
                height: 26%;
                bottom: -1%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .fog-layer,
            .hero-fog::before,
            .hero-fog::after {
                animation: none !important;
            }
        }


        /* Background Stability Patch
           Eye devil dan GSAP tetap normal.
           Bagian yang distabilkan hanya background agar first load dan scroll tidak terasa berat. */
        #parallax-bg {
            display: none !important;
        }

        .fog-scene,
        .hero-fog {
            display: none !important;
        }

        body {
            background-attachment: fixed !important;
        }

        .hero-stage::before {
            opacity: 0.58 !important;
            filter: blur(6px) !important;
        }

        .hero-stage::after {
            opacity: 0.92 !important;
        }

        .hero-orb,
        .hero-grid,
        .hero-ring,
        .hero-ring-dot,
        .blob,
        .fog-layer {
            animation: none !important;
            transition: none !important;
            will-change: auto !important;
        }

        .hero-decoration .parallax-soft {
            transform: none !important;
        }

        #parallax-bg .blob {
            filter: none !important;
        }

        @media (max-width: 768px) {
            body {
                background-attachment: scroll !important;
            }
        }


        /* Cinematic scroll section: adjusted to Taupik portfolio theme and content */
        .cinematic-scroll {
            position: relative;
            min-height: 100vh;
            background: #070202;
            overflow: hidden;
            isolation: isolate;
        }

        .cinematic-pin {
            position: relative;
            height: 100vh;
            overflow: hidden;
            background:
                radial-gradient(820px 480px at 78% 35%, rgba(239, 68, 68, 0.14), transparent 58%),
                radial-gradient(620px 360px at 20% 78%, rgba(249, 115, 22, 0.08), transparent 56%),
                linear-gradient(135deg, #070202 0%, #120404 54%, #050101 100%);
        }

        .cinematic-topbar {
            position: absolute;
            left: clamp(1.25rem, 5vw, 5.5rem);
            right: clamp(1.25rem, 5vw, 5.5rem);
            top: 1.7rem;
            z-index: 12;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            pointer-events: none;
        }

        .cinematic-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            color: #fff7ed;
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .cinematic-brand-mark {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 999px;
            background: repeating-conic-gradient(from 0deg, #ef4444 0 9deg, transparent 9deg 18deg);
            filter: drop-shadow(0 0 14px rgba(239, 68, 68, 0.42));
        }

        .cinematic-caption {
            color: rgba(255, 247, 237, 0.72);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .cinematic-progress {
            position: absolute;
            left: clamp(1.25rem, 5vw, 5.5rem);
            right: clamp(1.25rem, 5vw, 5.5rem);
            top: 5rem;
            z-index: 12;
            height: 2px;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255, 247, 237, 0.08);
        }

        .cinematic-progress-fill {
            display: block;
            width: 100%;
            height: 100%;
            transform: scaleX(0);
            transform-origin: left center;
            background: linear-gradient(90deg, #ef4444, #fb923c, #fff7ed);
            box-shadow: 0 0 18px rgba(249, 115, 22, 0.34);
        }

        .cinematic-track {
            position: relative;
            z-index: 4;
            display: flex;
            height: 100vh;
            width: max-content;
            will-change: transform;
        }

        .cinematic-panel {
            position: relative;
            min-width: 100vw;
            height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 0.92fr) minmax(320px, 1.08fr);
            gap: clamp(2rem, 5vw, 6rem);
            align-items: center;
            padding: clamp(7.5rem, 11vh, 9rem) clamp(1.25rem, 5vw, 5.5rem) clamp(3rem, 7vh, 5rem);
            overflow: hidden;
        }

        .cinematic-panel.dark {
            color: #fff7ed;
            background:
                radial-gradient(650px 360px at 72% 42%, rgba(239, 68, 68, 0.13), transparent 56%),
                radial-gradient(460px 280px at 18% 78%, rgba(249, 115, 22, 0.06), transparent 60%),
                #070202;
        }

        .cinematic-panel.focus {
            color: #fff7ed;
            background:
                radial-gradient(620px 310px at 48% 46%, rgba(249, 115, 22, 0.10), transparent 58%),
                radial-gradient(620px 360px at 84% 76%, rgba(127, 29, 29, 0.16), transparent 60%),
                linear-gradient(135deg, #050101 0%, #110303 100%);
        }

        .cinematic-panel.redscape {
            color: #fff7ed;
            background:
                radial-gradient(760px 380px at 50% 38%, rgba(239, 68, 68, 0.14), transparent 62%),
                radial-gradient(640px 300px at 70% 80%, rgba(249, 115, 22, 0.08), transparent 58%),
                linear-gradient(135deg, #060101 0%, #140303 100%);
        }

        .cinematic-panel.cream {
            color: #180604;
            background:
                radial-gradient(560px 320px at 88% 28%, rgba(239, 68, 68, 0.10), transparent 56%),
                radial-gradient(460px 260px at 16% 78%, rgba(249, 115, 22, 0.11), transparent 58%),
                linear-gradient(135deg, #fff7ed 0%, #f3e7d6 100%);
        }

        .cinematic-copy {
            position: relative;
            z-index: 4;
            max-width: 700px;
        }

        .cinematic-step {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1.2rem;
            color: #fb923c;
            font-size: 0.76rem;
            font-weight: 900;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .cinematic-step::before {
            content: "";
            width: 2.6rem;
            height: 2px;
            border-radius: 999px;
            background: currentColor;
        }

        .cinematic-title {
            margin: 0;
            color: inherit;
            font-size: clamp(3rem, 7vw, 7.2rem);
            line-height: 0.9;
            letter-spacing: -0.075em;
            font-weight: 950;
        }

        .cinematic-panel.cream .cinematic-title {
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: 500;
            letter-spacing: -0.09em;
        }

        .cinematic-desc {
            max-width: 540px;
            margin-top: 1.4rem;
            color: rgba(255, 247, 237, 0.68);
            font-size: clamp(0.98rem, 1.4vw, 1.18rem);
            line-height: 1.7;
        }

        .cinematic-panel.cream .cinematic-desc {
            color: rgba(24, 6, 4, 0.66);
        }

        .cinematic-visual {
            position: relative;
            z-index: 3;
            min-height: min(56vh, 540px);
            display: grid;
            place-items: center;
        }

        .arc-orbit {
            position: absolute;
            width: min(46vw, 620px);
            height: min(46vw, 620px);
            border-radius: 999px;
            border: 1px solid rgba(251, 146, 60, 0.10);
            transform: rotate(-14deg);
        }

        .arc-orbit::before,
        .arc-orbit::after {
            content: "";
            position: absolute;
            border-radius: 999px;
        }

        .arc-orbit::before {
            inset: 28%;
            border: 1px solid rgba(239, 68, 68, 0.18);
            box-shadow: inset 0 0 34px rgba(239, 68, 68, 0.08);
        }

        .arc-orbit::after {
            width: 0.65rem;
            height: 0.65rem;
            top: 18%;
            right: 23%;
            background: #fb923c;
            box-shadow: 0 0 22px rgba(249, 115, 22, 0.7);
        }

        .curve-line {
            position: absolute;
            width: min(48vw, 680px);
            height: 10rem;
            border-top: 4px solid rgba(251, 146, 60, 0.90);
            border-radius: 50%;
            transform: rotate(-4deg) translateY(-18px);
            filter: drop-shadow(0 0 16px rgba(249, 115, 22, 0.30));
        }

        .curve-line::after {
            content: "";
            position: absolute;
            left: 6%;
            top: -0.55rem;
            width: 1rem;
            height: 1rem;
            border-radius: 999px;
            background: #ef4444;
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.55);
        }

        .story-mini-card {
            position: relative;
            width: min(38vw, 430px);
            min-height: 265px;
            padding: 1.35rem;
            border-radius: 2rem;
            background: rgba(255, 247, 237, 0.04);
            border: 1px solid rgba(255, 247, 237, 0.09);
            backdrop-filter: blur(16px);
            box-shadow: 0 32px 100px rgba(0, 0, 0, 0.34);
            transform: translateY(72px) rotate(-2deg);
        }

        .story-mini-card h4 {
            color: #fff7ed;
            font-size: 1rem;
            font-weight: 900;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .story-mini-card p {
            margin-top: 5.2rem;
            color: rgba(255, 247, 237, 0.64);
            line-height: 1.6;
        }

        .story-tag-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
            margin-top: 1.1rem;
        }

        .story-tag-row span {
            padding: 0.45rem 0.7rem;
            border-radius: 999px;
            color: #fdba74;
            background: rgba(127, 29, 29, 0.24);
            border: 1px solid rgba(251, 146, 60, 0.18);
            font-size: 0.66rem;
            font-weight: 900;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .scroll-focus-visual {
            position: relative;
            width: min(48vw, 720px);
            min-height: 440px;
            display: grid;
            place-items: center;
        }

        .scroll-focus-word {
            position: relative;
            z-index: 3;
            color: rgba(255, 247, 237, 0.93);
            font-size: clamp(3.4rem, 8vw, 8rem);
            font-weight: 950;
            letter-spacing: -0.09em;
            line-height: 0.85;
            text-align: center;
        }

        .scroll-focus-word span {
            display: block;
            color: #fb923c;
        }

        .scroll-focus-line {
            position: absolute;
            width: 82%;
            height: 3px;
            top: 50%;
            left: 9%;
            background: linear-gradient(90deg, transparent, #fb923c, #ef4444, transparent);
            transform: rotate(-9deg);
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.34);
        }

        .scroll-focus-card {
            position: absolute;
            right: 6%;
            bottom: 5%;
            max-width: 260px;
            padding: 1rem;
            border-radius: 1.4rem;
            color: rgba(255, 247, 237, 0.72);
            background: rgba(8, 2, 2, 0.70);
            border: 1px solid rgba(255, 247, 237, 0.10);
            font-size: 0.82rem;
            line-height: 1.55;
        }

        .redscape-frame {
            position: relative;
            width: min(50vw, 760px);
            aspect-ratio: 16 / 7;
            overflow: hidden;
            border-radius: 1.7rem;
            border: 1px solid rgba(255, 247, 237, 0.10);
            background:
                linear-gradient(150deg, rgba(255, 247, 237, 0.90) 0 16%, transparent 16% 100%),
                radial-gradient(340px 160px at 28% 44%, rgba(239, 68, 68, 0.95), transparent 62%),
                radial-gradient(420px 180px at 68% 36%, rgba(255, 247, 237, 0.85), transparent 65%),
                radial-gradient(380px 180px at 78% 66%, rgba(12, 12, 14, 0.95), transparent 64%),
                linear-gradient(135deg, #ef4444, #111111 58%, #fff7ed);
            box-shadow: 0 36px 120px rgba(0, 0, 0, 0.38);
        }

        .redscape-frame::before {
            content: "";
            position: absolute;
            left: -10%;
            right: -10%;
            top: 50%;
            height: 5px;
            background: #1b0504;
            transform: rotate(-7deg);
            box-shadow: 0 12px 0 rgba(239, 68, 68, 0.74);
        }

        .redscape-frame::after {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.16;
            background-image:
                linear-gradient(90deg, rgba(255,255,255,0.8) 1px, transparent 1px),
                linear-gradient(rgba(255,255,255,0.8) 1px, transparent 1px);
            background-size: 20px 20px;
            mix-blend-mode: overlay;
        }

        .redscape-card-row {
            position: absolute;
            left: 50%;
            bottom: clamp(1.5rem, 6vh, 4rem);
            z-index: 4;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            width: min(56vw, 760px);
            transform: translateX(-50%);
        }

        .redscape-info-card {
            padding: 1rem;
            border-radius: 1.2rem;
            background: rgba(8, 2, 2, 0.76);
            border: 1px solid rgba(255, 247, 237, 0.09);
            color: rgba(255, 247, 237, 0.72);
            font-size: 0.8rem;
            line-height: 1.45;
        }

        .light-grid-visual {
            position: relative;
            width: min(44vw, 620px);
            min-height: 430px;
            border-radius: 2rem;
            background:
                linear-gradient(rgba(24, 6, 4, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(24, 6, 4, 0.045) 1px, transparent 1px),
                rgba(255, 255, 255, 0.38);
            background-size: 42px 42px;
            border: 1px solid rgba(24, 6, 4, 0.08);
            box-shadow: 0 30px 90px rgba(24, 6, 4, 0.10);
            overflow: hidden;
        }

        .light-grid-card {
            position: absolute;
            padding: 1rem;
            border-radius: 1.25rem;
            background: rgba(255, 255, 255, 0.76);
            border: 1px solid rgba(24, 6, 4, 0.08);
            color: #180604;
            box-shadow: 0 20px 46px rgba(24, 6, 4, 0.08);
        }

        .light-grid-card strong {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.82rem;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .light-grid-card span {
            color: rgba(24, 6, 4, 0.58);
            font-size: 0.78rem;
        }

        .light-card-one {
            top: 16%;
            left: 9%;
            width: 235px;
        }

        .light-card-two {
            top: 39%;
            right: 9%;
            width: 250px;
        }

        .light-card-three {
            left: 19%;
            bottom: 13%;
            width: 290px;
        }

        .target-mark {
            position: absolute;
            right: 18%;
            bottom: 18%;
            width: 112px;
            height: 112px;
            border-radius: 999px;
            background:
                repeating-radial-gradient(circle at center, rgba(239,68,68,0.90) 0 4px, transparent 4px 14px);
            opacity: 0.52;
        }

        .audience-layout {
            position: relative;
            width: min(44vw, 660px);
            min-height: 430px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .audience-card {
            min-height: 172px;
            padding: 1.15rem;
            border-radius: 1.45rem;
            background: rgba(255, 255, 255, 0.66);
            border: 1px solid rgba(24, 6, 4, 0.08);
            color: #180604;
        }

        .audience-card:nth-child(2) {
            transform: translateY(52px);
        }

        .audience-card:nth-child(3) {
            transform: translateY(-18px);
        }

        .audience-card strong {
            display: block;
            font-size: 1.15rem;
            margin-bottom: 0.55rem;
        }

        .audience-card p {
            color: rgba(24, 6, 4, 0.58);
            font-size: 0.9rem;
            line-height: 1.55;
        }

        .cinematic-panel .cinematic-copy,
        .cinematic-panel .cinematic-visual {
            opacity: 0.62;
            transform: translateY(20px) scale(0.985);
            transition: opacity 450ms ease, transform 450ms ease;
        }

        .cinematic-panel.is-active .cinematic-copy,
        .cinematic-panel.is-active .cinematic-visual {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .cinematic-side-rail {
            position: absolute;
            left: clamp(1.1rem, 3vw, 2.4rem);
            top: 50%;
            z-index: 12;
            display: grid;
            gap: 0.7rem;
            transform: translateY(-50%);
        }

        .cinematic-dot {
            width: 0.42rem;
            height: 1.3rem;
            border-radius: 999px;
            background: rgba(255, 247, 237, 0.18);
            transition: height 260ms ease, background 260ms ease;
        }

        .cinematic-dot.active {
            height: 2.7rem;
            background: #fb923c;
            box-shadow: 0 0 16px rgba(249, 115, 22, 0.46);
        }

        @media (max-width: 1024px) {
            .cinematic-panel {
                grid-template-columns: 1fr;
                gap: 2rem;
                align-content: center;
                padding-top: 7rem;
                padding-bottom: 3rem;
            }

            .cinematic-copy {
                max-width: 780px;
            }

            .cinematic-visual {
                min-height: 34vh;
            }

            .story-mini-card,
            .redscape-frame,
            .light-grid-visual,
            .audience-layout,
            .scroll-focus-visual {
                width: min(82vw, 720px);
            }

            .arc-orbit,
            .curve-line {
                width: min(82vw, 640px);
            }

            .redscape-card-row {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .cinematic-topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.45rem;
                top: 1.2rem;
            }

            .cinematic-caption {
                font-size: 0.64rem;
            }

            .cinematic-panel {
                padding-inline: 1.15rem;
                padding-top: 8rem;
            }

            .cinematic-title {
                font-size: clamp(2.65rem, 15vw, 4.8rem);
            }

            .cinematic-desc {
                font-size: 0.92rem;
            }

            .cinematic-side-rail {
                display: none;
            }

            .story-mini-card {
                width: 88vw;
                min-height: 220px;
            }

            .scroll-focus-visual,
            .redscape-frame {
                width: 88vw;
                min-height: 280px;
            }

            .redscape-frame {
                aspect-ratio: 4 / 3;
            }

            .light-grid-visual,
            .audience-layout {
                width: 88vw;
                min-height: 340px;
            }

            .light-card-one,
            .light-card-two,
            .light-card-three {
                position: relative;
                inset: auto;
                width: auto;
                margin: 0.75rem;
            }

            .target-mark {
                right: 1rem;
                bottom: 1rem;
                width: 86px;
                height: 86px;
            }

            .audience-layout {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }

            .audience-card,
            .audience-card:nth-child(2),
            .audience-card:nth-child(3) {
                min-height: auto;
                transform: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cinematic-track,
            .cinematic-panel .cinematic-copy,
            .cinematic-panel .cinematic-visual {
                transition: none !important;
                transform: none !important;
            }
        }


        /* AI assignment portal refinement: remove white section and keep dark cinematic theme */
        .cinematic-panel.cream {
            color: #fff7ed !important;
            background:
                radial-gradient(720px 360px at 78% 34%, rgba(239, 68, 68, 0.14), transparent 58%),
                radial-gradient(560px 320px at 16% 78%, rgba(249, 115, 22, 0.08), transparent 56%),
                linear-gradient(135deg, #070202 0%, #130404 56%, #050101 100%) !important;
        }

        .cinematic-panel.cream .cinematic-title {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-weight: 950 !important;
            letter-spacing: -0.075em !important;
        }

        .cinematic-panel.cream .cinematic-desc {
            color: rgba(255, 247, 237, 0.68) !important;
        }

        .light-grid-visual {
            background:
                linear-gradient(rgba(251, 146, 60, 0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(251, 146, 60, 0.055) 1px, transparent 1px),
                rgba(20, 6, 5, 0.72) !important;
            border: 1px solid rgba(251, 146, 60, 0.12) !important;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.34) !important;
        }

        .light-grid-card,
        .audience-card {
            background: rgba(24, 7, 6, 0.78) !important;
            border: 1px solid rgba(251, 146, 60, 0.14) !important;
            color: #fff7ed !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.24) !important;
        }

        .light-grid-card span,
        .audience-card p {
            color: rgba(255, 247, 237, 0.62) !important;
        }

        .target-mark {
            background: repeating-radial-gradient(circle at center, rgba(249, 115, 22, 0.9) 0 4px, transparent 4px 14px) !important;
            opacity: 0.46 !important;
        }

        .assignment-field option {
            color: #180604;
            background: #fff7ed;
        }

        /* AI Flow Scroll: animation style inspired by the uploaded landscape scrolling reference */
        .ai-flow-scroll {
            background: #070202 !important;
        }

        .ai-flow-pin {
            background:
                radial-gradient(760px 420px at 74% 30%, rgba(239, 68, 68, 0.14), transparent 62%),
                radial-gradient(620px 360px at 18% 78%, rgba(249, 115, 22, 0.10), transparent 58%),
                linear-gradient(135deg, #070202 0%, #120304 54%, #050101 100%) !important;
        }

        .ai-flow-pin::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(7,2,2,0.82) 0%, rgba(7,2,2,0.42) 36%, rgba(7,2,2,0.10) 68%, rgba(7,2,2,0.26) 100%),
                radial-gradient(circle at 52% 56%, rgba(255, 247, 237, 0.05), transparent 42%);
        }

        .ai-flow-track,
        .ai-flow-topbar,
        .cinematic-progress,
        .cinematic-side-rail {
            position: relative;
            z-index: 5;
        }

        .ai-flow-topbar {
            pointer-events: none;
        }

        .ai-flow-nav {
            display: flex;
            gap: clamp(1rem, 3vw, 2.7rem);
            color: rgba(255, 247, 237, 0.74);
            font-size: 0.68rem;
            font-weight: 900;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .ai-flow-panel {
            grid-template-columns: minmax(0, 0.92fr) minmax(320px, 1.08fr) !important;
            background:
                radial-gradient(780px 390px at 78% 36%, rgba(239, 68, 68, 0.11), transparent 60%),
                radial-gradient(560px 320px at 28% 82%, rgba(249, 115, 22, 0.08), transparent 58%),
                linear-gradient(135deg, #070202 0%, #120304 58%, #050101 100%) !important;
        }

        .ai-flow-panel::before,
        .ai-flow-panel::after {
            content: "";
            position: absolute;
            pointer-events: none;
        }

        .ai-flow-panel::before {
            inset: 0;
            background:
                linear-gradient(rgba(255, 247, 237, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 247, 237, 0.03) 1px, transparent 1px);
            background-size: 54px 54px;
            mask-image: radial-gradient(circle at 68% 42%, black 0%, transparent 66%);
            -webkit-mask-image: radial-gradient(circle at 68% 42%, black 0%, transparent 66%);
            opacity: 0.32;
            z-index: 1;
        }

        .ai-flow-panel::after {
            left: 0;
            right: 0;
            bottom: -1px;
            height: 28%;
            z-index: 2;
            background:
                radial-gradient(52% 78% at 12% 100%, rgba(255, 165, 94, 0.08), transparent 72%),
                radial-gradient(42% 64% at 50% 100%, rgba(127, 29, 29, 0.16), transparent 72%),
                linear-gradient(to top, rgba(5, 1, 1, 0.86), transparent);
        }

        .ai-flow-copy {
            z-index: 6;
        }

        .ai-flow-title {
            color: #fff7ed !important;
            text-transform: none;
            text-shadow: 0 0 34px rgba(249, 115, 22, 0.12);
        }

        .massive-title {
            font-size: clamp(5rem, 12vw, 11rem) !important;
            letter-spacing: -0.105em !important;
        }

        .ai-flow-copy .cinematic-desc {
            color: rgba(255, 247, 237, 0.68) !important;
            max-width: 600px;
        }

        .ai-flow-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1.4rem;
            min-height: 2.7rem;
            padding: 0.75rem 1.15rem;
            border-radius: 999px;
            color: #1a0503;
            background: linear-gradient(135deg, #fff7ed, #fdba74, #f97316);
            border: 1px solid rgba(255, 247, 237, 0.34);
            font-size: 0.74rem;
            font-weight: 950;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-decoration: none;
            box-shadow: 0 18px 44px rgba(249, 115, 22, 0.18);
        }

        .ai-flow-visual {
            min-height: min(62vh, 600px) !important;
            z-index: 5;
        }

        .ai-scene {
            position: relative;
            width: min(54vw, 820px);
            height: min(62vh, 600px);
            min-height: 420px;
            overflow: hidden;
            border-radius: 2.2rem;
            background:
                radial-gradient(520px 280px at 68% 30%, rgba(249, 115, 22, 0.16), transparent 64%),
                radial-gradient(520px 300px at 28% 80%, rgba(127, 29, 29, 0.18), transparent 68%),
                linear-gradient(160deg, rgba(21, 5, 6, 0.80), rgba(7, 2, 2, 0.42));
            border: 1px solid rgba(255, 247, 237, 0.09);
            box-shadow: 0 42px 120px rgba(0, 0, 0, 0.38);
        }

        .ai-scene::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.24;
            background:
                linear-gradient(rgba(255,255,255,0.075) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.055) 1px, transparent 1px);
            background-size: 38px 38px;
            mask-image: radial-gradient(circle at center, black 0%, transparent 74%);
            -webkit-mask-image: radial-gradient(circle at center, black 0%, transparent 74%);
        }

        .ai-scene::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(5, 1, 1, 0.72), transparent 44%);
            pointer-events: none;
        }

        .ai-flow-bg,
        .ai-cloud,
        .ai-bird {
            position: absolute;
            pointer-events: none;
        }

        .ai-flow-bg {
            inset: 0;
            z-index: 2;
            overflow: hidden;
        }

        .ai-cloud {
            width: 180px;
            height: 46px;
            border-radius: 999px;
            background:
                radial-gradient(circle at 18% 60%, rgba(255, 247, 237, 0.30), transparent 30%),
                radial-gradient(circle at 38% 34%, rgba(255, 247, 237, 0.36), transparent 32%),
                radial-gradient(circle at 62% 55%, rgba(255, 247, 237, 0.28), transparent 34%);
            filter: blur(1px);
            opacity: 0.42;
            animation: aiCloudDrift 18s ease-in-out infinite alternate;
        }

        .cloud-one { right: 14%; top: 18%; }
        .cloud-two { right: 34%; top: 32%; transform: scale(0.72); animation-delay: -5s; }

        .ai-bird {
            color: rgba(255, 247, 237, 0.70);
            font-size: 2.1rem;
            font-weight: 900;
            letter-spacing: 0.4rem;
            animation: aiBirdMove 9s ease-in-out infinite alternate;
        }

        .bird-one { right: 20%; top: 28%; }
        .bird-two { right: 34%; top: 21%; transform: scale(0.72); animation-delay: -3s; }

        .ai-sun {
            position: absolute;
            width: 190px;
            height: 190px;
            right: 15%;
            top: 12%;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(251, 146, 60, 0.72), rgba(239, 68, 68, 0.18) 48%, transparent 72%);
            filter: blur(1px);
            animation: aiPulse 5s ease-in-out infinite;
        }

        .ai-orbit-ring {
            position: absolute;
            right: 9%;
            top: 8%;
            width: 270px;
            height: 270px;
            border-radius: 999px;
            border: 1px solid rgba(251, 146, 60, 0.18);
            box-shadow: inset 0 0 45px rgba(239, 68, 68, 0.08);
            animation: aiSlowSpin 22s linear infinite;
        }

        .ai-mountain {
            position: absolute;
            bottom: 14%;
            clip-path: polygon(50% 0, 100% 100%, 0 100%);
            filter: drop-shadow(0 -20px 60px rgba(249, 115, 22, 0.08));
        }

        .mountain-back {
            width: 72%;
            height: 46%;
            left: 22%;
            background: linear-gradient(135deg, #4b1514, #220808 64%, #100303);
            opacity: 0.92;
        }

        .mountain-mid {
            width: 56%;
            height: 36%;
            left: 4%;
            background: linear-gradient(135deg, #7f1d1d, #2b0a08 62%, #120404);
            opacity: 0.98;
        }

        .mountain-front {
            width: 88%;
            height: 32%;
            left: 8%;
            bottom: 0;
            background: linear-gradient(135deg, #1b0504, #090202 72%);
            clip-path: polygon(0 38%, 16% 20%, 34% 44%, 48% 22%, 68% 40%, 86% 24%, 100% 46%, 100% 100%, 0 100%);
            opacity: 1;
        }

        .ai-code-river {
            position: absolute;
            left: 26%;
            right: 2%;
            bottom: 2%;
            height: 28%;
            border-radius: 50% 0 0 0;
            background:
                repeating-linear-gradient(90deg, rgba(255, 247, 237, 0.16) 0 2px, transparent 2px 18px),
                linear-gradient(100deg, rgba(249, 115, 22, 0.55), rgba(239, 68, 68, 0.08), transparent);
            transform: skewX(-18deg) rotate(-4deg);
            filter: drop-shadow(0 0 22px rgba(249, 115, 22, 0.22));
            animation: aiDataMove 2.8s linear infinite;
        }

        .ai-student-card,
        .ai-chip,
        .floating-file,
        .lab-screen,
        .ai-note-card,
        .submit-file-card,
        .submit-gate,
        .submit-check,
        .dashboard-panel {
            position: absolute;
            z-index: 4;
        }

        .ai-student-card {
            left: 8%;
            bottom: 13%;
            width: 250px;
            padding: 1rem;
            border-radius: 1.4rem;
            background: rgba(7, 2, 2, 0.72);
            border: 1px solid rgba(255, 247, 237, 0.12);
            backdrop-filter: blur(14px);
        }

        .ai-student-card strong,
        .ai-student-card small {
            display: block;
        }

        .ai-student-card strong {
            color: #fff7ed;
            font-size: 0.88rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .ai-student-card small {
            margin-top: 0.35rem;
            color: rgba(255, 247, 237, 0.56);
            line-height: 1.45;
        }

        .student-avatar {
            display: block;
            width: 36px;
            height: 36px;
            margin-bottom: 0.7rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #fff7ed, #fb923c, #ef4444);
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.28);
        }

        .ai-chip {
            display: grid;
            place-items: center;
            width: 64px;
            height: 64px;
            border-radius: 1.1rem;
            color: #fff7ed;
            background: rgba(127, 29, 29, 0.34);
            border: 1px solid rgba(251, 146, 60, 0.18);
            font-weight: 950;
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.22);
            animation: aiFloat 4.8s ease-in-out infinite;
        }

        .chip-one { right: 26%; bottom: 24%; }
        .chip-two { right: 12%; bottom: 42%; animation-delay: -1.4s; }
        .chip-three { right: 42%; top: 20%; animation-delay: -2.7s; }

        .data-waterfall {
            position: absolute;
            top: -10%;
            bottom: 8%;
            width: 15%;
            border-radius: 999px;
            background:
                repeating-linear-gradient(180deg, rgba(255,255,255,0.54) 0 2px, rgba(255,255,255,0.04) 2px 12px),
                linear-gradient(180deg, rgba(255,247,237,0.72), rgba(249,115,22,0.20), rgba(239,68,68,0.06));
            filter: blur(0.3px) drop-shadow(0 0 22px rgba(249, 115, 22, 0.30));
            opacity: 0.82;
            animation: aiWaterFall 1.8s linear infinite;
        }

        .waterfall-one { left: 13%; }
        .waterfall-two { left: 28%; width: 11%; opacity: 0.56; animation-delay: -0.4s; }
        .waterfall-three { right: 13%; width: 13%; opacity: 0.66; animation-delay: -0.9s; }

        .code-rock {
            position: absolute;
            bottom: 0;
            z-index: 3;
            background: linear-gradient(135deg, #220808, #090202);
            border: 1px solid rgba(255,247,237,0.06);
        }

        .rock-left {
            left: -4%;
            width: 34%;
            height: 42%;
            border-radius: 0 2rem 0 0;
            clip-path: polygon(0 22%, 70% 0, 100% 100%, 0 100%);
        }

        .rock-right {
            right: -3%;
            width: 36%;
            height: 48%;
            border-radius: 2rem 0 0 0;
            clip-path: polygon(30% 0, 100% 26%, 100% 100%, 0 100%);
        }

        .floating-file {
            width: 180px;
            padding: 0.9rem;
            border-radius: 1.1rem;
            background: rgba(7, 2, 2, 0.68);
            border: 1px solid rgba(255, 247, 237, 0.12);
            color: #fff7ed;
            backdrop-filter: blur(12px);
            animation: aiFloat 4.6s ease-in-out infinite;
        }

        .floating-file strong,
        .floating-file span {
            display: block;
        }

        .floating-file strong {
            font-size: 0.8rem;
            letter-spacing: 0.12em;
        }

        .floating-file span {
            margin-top: 0.35rem;
            color: rgba(255,247,237,0.58);
            font-size: 0.78rem;
        }

        .file-one { left: 10%; top: 14%; }
        .file-two { right: 14%; top: 32%; animation-delay: -1.6s; }
        .file-three { left: 42%; bottom: 13%; animation-delay: -2.8s; }

        .lab-screen {
            left: 18%;
            top: 18%;
            width: 52%;
            height: 54%;
            padding: 1.2rem;
            border-radius: 1.8rem;
            background: rgba(7, 2, 2, 0.76);
            border: 1px solid rgba(255, 247, 237, 0.12);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.08), 0 32px 90px rgba(0,0,0,0.30);
        }

        .screen-line {
            height: 10px;
            margin-bottom: 0.7rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #fb923c, rgba(239,68,68,0.18));
        }

        .screen-line.wide { width: 84%; }
        .screen-line.mid { width: 62%; }
        .screen-line.short { width: 38%; }

        .model-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.7rem;
            margin-top: 1.2rem;
        }

        .model-grid span {
            height: 58px;
            border-radius: 0.9rem;
            background:
                radial-gradient(circle at center, rgba(251,146,60,0.70), rgba(239,68,68,0.12) 48%, rgba(255,247,237,0.04));
            animation: aiPulse 3.2s ease-in-out infinite;
        }

        .model-grid span:nth-child(2n) { animation-delay: -1.1s; }

        .neural-orbit {
            position: absolute;
            border-radius: 999px;
            border: 1px solid rgba(251, 146, 60, 0.20);
            animation: aiSlowSpin 18s linear infinite;
        }

        .orbit-a { right: 10%; top: 20%; width: 260px; height: 260px; }
        .orbit-b { right: 17%; top: 31%; width: 155px; height: 155px; animation-direction: reverse; }

        .neural-node {
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: #fb923c;
            box-shadow: 0 0 24px rgba(249, 115, 22, 0.68);
            animation: aiPulse 2.4s ease-in-out infinite;
        }

        .node-a { right: 15%; top: 26%; }
        .node-b { right: 31%; bottom: 24%; animation-delay: -0.8s; }
        .node-c { right: 8%; bottom: 32%; animation-delay: -1.5s; }

        .ai-note-card {
            padding: 0.75rem 1rem;
            border-radius: 999px;
            color: #fff7ed;
            background: rgba(127, 29, 29, 0.38);
            border: 1px solid rgba(251, 146, 60, 0.18);
            font-size: 0.8rem;
            font-weight: 900;
            letter-spacing: 0.06em;
        }

        .note-a { left: 12%; bottom: 13%; }
        .note-b { right: 12%; bottom: 12%; }

        .submit-road {
            position: absolute;
            left: 10%;
            right: 8%;
            bottom: 24%;
            height: 28%;
            border-top: 4px solid rgba(251, 146, 60, 0.68);
            border-radius: 50%;
            transform: rotate(-8deg);
            filter: drop-shadow(0 0 18px rgba(249,115,22,0.28));
        }

        .submit-road::after {
            content: "";
            position: absolute;
            left: 7%;
            right: 7%;
            top: 18px;
            border-top: 2px dashed rgba(255,247,237,0.28);
        }

        .submit-gate {
            right: 12%;
            bottom: 28%;
            width: 150px;
            height: 150px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            border: 2px solid rgba(251, 146, 60, 0.42);
            background: rgba(7, 2, 2, 0.68);
            box-shadow: inset 0 0 36px rgba(249, 115, 22, 0.10), 0 0 42px rgba(249,115,22,0.16);
        }

        .submit-gate span {
            color: #fdba74;
            font-size: 0.76rem;
            font-weight: 950;
            letter-spacing: 0.18em;
        }

        .submit-file-card {
            left: 16%;
            bottom: 34%;
            width: 220px;
            padding: 1rem;
            border-radius: 1.2rem;
            background: rgba(7, 2, 2, 0.76);
            border: 1px solid rgba(255, 247, 237, 0.12);
            animation: aiSubmitMove 5.2s ease-in-out infinite;
        }

        .submit-file-card strong,
        .submit-file-card span {
            display: block;
        }

        .submit-file-card strong {
            color: #fff7ed;
            font-size: 0.92rem;
        }

        .submit-file-card span {
            margin-top: 0.3rem;
            color: rgba(255,247,237,0.56);
            font-size: 0.8rem;
        }

        .submit-check {
            right: 17.5%;
            bottom: 40.5%;
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            color: #160503;
            background: linear-gradient(135deg, #fff7ed, #fdba74);
            font-size: 1.6rem;
            font-weight: 950;
            animation: aiPulse 2.6s ease-in-out infinite;
        }

        .particle-dot {
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #fb923c;
            box-shadow: 0 0 18px rgba(249,115,22,0.8);
            z-index: 4;
            animation: aiFloat 4s ease-in-out infinite;
        }

        .dot-a { left: 22%; top: 28%; }
        .dot-b { left: 54%; top: 35%; animation-delay: -1.4s; }
        .dot-c { right: 22%; top: 20%; animation-delay: -2.5s; }

        .dashboard-panel {
            padding: 1rem;
            border-radius: 1.35rem;
            background: rgba(7, 2, 2, 0.74);
            border: 1px solid rgba(255, 247, 237, 0.12);
            box-shadow: 0 26px 70px rgba(0,0,0,0.25);
        }

        .main-panel {
            left: 13%;
            top: 16%;
            width: 58%;
            height: 54%;
        }

        .main-panel strong {
            display: block;
            color: #fff7ed;
            margin-bottom: 1rem;
            font-size: 1rem;
            letter-spacing: 0.10em;
            text-transform: uppercase;
        }

        .dashboard-bar {
            height: 14px;
            margin-bottom: 0.85rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #fb923c, rgba(239,68,68,0.18));
            animation: aiDashboardFill 4s ease-in-out infinite;
            transform-origin: left center;
        }

        .bar-one { width: 84%; }
        .bar-two { width: 66%; animation-delay: -0.9s; }
        .bar-three { width: 48%; animation-delay: -1.8s; }

        .stat-one { right: 11%; top: 18%; width: 190px; }
        .stat-two { right: 18%; top: 43%; width: 210px; }
        .stat-three { left: 22%; bottom: 14%; width: 220px; }

        .dashboard-panel small,
        .dashboard-panel span {
            display: block;
        }

        .dashboard-panel small {
            color: rgba(255,247,237,0.56);
            font-size: 0.76rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .dashboard-panel span {
            margin-top: 0.35rem;
            color: #fdba74;
            font-weight: 950;
        }

        @keyframes aiCloudDrift {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to { transform: translate3d(-42px, 10px, 0) scale(1.04); }
        }

        @keyframes aiBirdMove {
            from { transform: translate3d(0, 0, 0); opacity: 0.45; }
            to { transform: translate3d(-58px, 12px, 0); opacity: 0.82; }
        }

        @keyframes aiPulse {
            0%, 100% { transform: scale(1); opacity: 0.82; }
            50% { transform: scale(1.06); opacity: 1; }
        }

        @keyframes aiSlowSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes aiDataMove {
            from { background-position: 0 0, 0 0; }
            to { background-position: 80px 0, 0 0; }
        }

        @keyframes aiWaterFall {
            from { background-position: 0 0, 0 0; }
            to { background-position: 0 46px, 0 0; }
        }

        @keyframes aiFloat {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, -15px, 0); }
        }

        @keyframes aiSubmitMove {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(-1deg); }
            50% { transform: translate3d(138px, -20px, 0) rotate(2deg); }
        }

        @keyframes aiDashboardFill {
            0%, 100% { transform: scaleX(0.62); }
            50% { transform: scaleX(1); }
        }

        @media (max-width: 1024px) {
            .ai-flow-nav {
                display: none;
            }

            .ai-flow-panel {
                grid-template-columns: 1fr !important;
            }

            .ai-scene {
                width: min(88vw, 760px);
                height: 42vh;
                min-height: 330px;
            }

            .ai-flow-visual {
                min-height: 38vh !important;
            }

            .massive-title {
                font-size: clamp(4.4rem, 16vw, 8rem) !important;
            }
        }

        @media (max-width: 640px) {
            .ai-flow-panel {
                padding-inline: 1rem !important;
            }

            .ai-scene {
                width: 92vw;
                height: 35vh;
                min-height: 270px;
                border-radius: 1.5rem;
            }

            .ai-flow-button {
                width: 100%;
            }

            .ai-student-card,
            .floating-file,
            .submit-file-card,
            .dashboard-panel {
                transform: scale(0.78);
                transform-origin: center;
            }

            .ai-student-card { left: 2%; bottom: 8%; }
            .floating-file { width: 150px; }
            .file-one { left: 4%; top: 10%; }
            .file-two { right: 2%; top: 28%; }
            .file-three { left: 32%; bottom: 8%; }
            .lab-screen { left: 7%; top: 18%; width: 70%; height: 56%; }
            .orbit-a, .orbit-b, .neural-node, .ai-note-card { display: none; }
            .submit-gate { right: 3%; bottom: 22%; transform: scale(0.78); transform-origin: center; }
            .submit-file-card { left: 2%; bottom: 28%; }
            .main-panel { left: 4%; top: 14%; width: 70%; }
            .stat-one, .stat-two, .stat-three { right: 2%; width: 160px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .ai-cloud,
            .ai-bird,
            .ai-sun,
            .ai-orbit-ring,
            .ai-code-river,
            .ai-chip,
            .data-waterfall,
            .floating-file,
            .model-grid span,
            .neural-orbit,
            .neural-node,
            .submit-file-card,
            .submit-check,
            .particle-dot,
            .dashboard-bar {
                animation: none !important;
            }
        }

    

        /* Personal website copy and layout refinement */
        .ai-flow-topbar {
            display: grid !important;
            grid-template-columns: minmax(220px, 1fr) auto !important;
            align-items: center !important;
            gap: 1.5rem !important;
        }

        .ai-flow-topbar .cinematic-caption {
            display: none !important;
        }

        .ai-flow-nav {
            justify-self: end;
            max-width: min(720px, 54vw);
            padding: 0.72rem 1rem;
            border-radius: 999px;
            background: rgba(14, 3, 3, 0.44);
            border: 1px solid rgba(255, 247, 237, 0.08);
            backdrop-filter: blur(14px);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
            gap: clamp(0.8rem, 2.2vw, 1.8rem) !important;
            white-space: nowrap;
        }

        .cinematic-brand {
            white-space: nowrap;
            letter-spacing: 0.18em !important;
        }

        .cinematic-progress {
            top: 5.95rem !important;
            opacity: 0.55;
        }

        .cinematic-panel {
            padding-top: clamp(8rem, 12vh, 9.5rem) !important;
        }

        .cinematic-copy.ai-flow-copy {
            max-width: 680px;
        }

        .cinematic-step {
            color: #fdba74 !important;
            letter-spacing: 0.22em !important;
        }

        #cinematic-scroll .ai-flow-title {
            letter-spacing: -0.065em;
        }

        .ai-student-card strong {
            letter-spacing: 0.03em;
        }

        @media (max-width: 1024px) {
            .ai-flow-topbar {
                grid-template-columns: 1fr !important;
                align-items: start !important;
            }

            .ai-flow-nav {
                display: none !important;
            }

            .cinematic-progress {
                top: 4.9rem !important;
            }
        }

        @media (max-width: 640px) {
            .cinematic-brand {
                font-size: 0.68rem !important;
                letter-spacing: 0.12em !important;
            }

            .cinematic-progress {
                top: 4.35rem !important;
            }
        }


        /* Final clean-up: tidy personal AI story section */
        #cinematic-scroll {
            overflow-x: clip !important;
        }

        #cinematic-scroll .ai-flow-topbar,
        #cinematic-scroll .ai-flow-nav,
        #cinematic-scroll .cinematic-side-rail,
        #cinematic-scroll .cinematic-step {
            display: none !important;
        }

        #cinematic-scroll .cinematic-progress {
            top: 1.25rem !important;
            left: clamp(1.25rem, 5vw, 5.5rem) !important;
            right: clamp(1.25rem, 5vw, 5.5rem) !important;
            height: 1px !important;
            opacity: 0.42 !important;
        }

        #cinematic-scroll .cinematic-panel,
        #cinematic-scroll .ai-flow-panel {
            grid-template-columns: minmax(340px, 0.88fr) minmax(420px, 1.12fr) !important;
            gap: clamp(2rem, 4.5vw, 5.5rem) !important;
            align-items: center !important;
            padding: clamp(4.5rem, 8vh, 6rem) clamp(1.75rem, 6vw, 6.25rem) clamp(3rem, 7vh, 5rem) !important;
        }

        #cinematic-scroll .cinematic-copy,
        #cinematic-scroll .cinematic-copy.ai-flow-copy {
            width: min(100%, 620px) !important;
            max-width: 620px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #cinematic-scroll .cinematic-title,
        #cinematic-scroll .ai-flow-title,
        #cinematic-scroll .massive-title {
            font-size: clamp(3rem, 5.6vw, 6.25rem) !important;
            line-height: 1.02 !important;
            letter-spacing: -0.062em !important;
            max-width: 650px !important;
            overflow: visible !important;
        }

        #cinematic-scroll .cinematic-desc,
        #cinematic-scroll .ai-flow-copy .cinematic-desc {
            width: min(100%, 560px) !important;
            max-width: 560px !important;
            margin-top: 1.25rem !important;
            color: rgba(255, 247, 237, 0.72) !important;
            font-size: clamp(1rem, 1.18vw, 1.14rem) !important;
            line-height: 1.68 !important;
        }

        #cinematic-scroll .ai-flow-button {
            margin-top: 1.25rem !important;
            min-height: 2.85rem !important;
            padding-inline: 1.25rem !important;
        }

        #cinematic-scroll .ai-flow-visual {
            min-height: min(56vh, 560px) !important;
            display: grid !important;
            place-items: center !important;
        }

        #cinematic-scroll .ai-scene {
            width: min(48vw, 760px) !important;
            height: min(56vh, 560px) !important;
            min-height: 380px !important;
            border-radius: 2rem !important;
        }

        #cinematic-scroll .ai-student-card {
            left: 7% !important;
            bottom: 9% !important;
        }

        #cinematic-scroll .ai-chip {
            transform: scale(0.92) !important;
        }

        @media (max-width: 1024px) {
            #cinematic-scroll .cinematic-panel,
            #cinematic-scroll .ai-flow-panel {
                grid-template-columns: 1fr !important;
                align-content: center !important;
                padding-top: 4.5rem !important;
                gap: 1.8rem !important;
            }

            #cinematic-scroll .cinematic-copy,
            #cinematic-scroll .cinematic-copy.ai-flow-copy {
                width: min(100%, 760px) !important;
                max-width: 760px !important;
            }

            #cinematic-scroll .cinematic-title,
            #cinematic-scroll .ai-flow-title,
            #cinematic-scroll .massive-title {
                font-size: clamp(2.8rem, 8vw, 5.2rem) !important;
            }

            #cinematic-scroll .cinematic-desc,
            #cinematic-scroll .ai-flow-copy .cinematic-desc {
                max-width: 680px !important;
            }

            #cinematic-scroll .ai-scene {
                width: min(88vw, 760px) !important;
                height: min(42vh, 420px) !important;
                min-height: 310px !important;
            }
        }

        @media (max-width: 640px) {
            #cinematic-scroll .cinematic-progress {
                top: 0.9rem !important;
                left: 1rem !important;
                right: 1rem !important;
            }

            #cinematic-scroll .cinematic-panel,
            #cinematic-scroll .ai-flow-panel {
                padding: 3rem 1rem 2.25rem !important;
            }

            #cinematic-scroll .cinematic-title,
            #cinematic-scroll .ai-flow-title,
            #cinematic-scroll .massive-title {
                font-size: clamp(2.35rem, 11.5vw, 3.8rem) !important;
                letter-spacing: -0.05em !important;
            }

            #cinematic-scroll .cinematic-desc,
            #cinematic-scroll .ai-flow-copy .cinematic-desc {
                font-size: 0.94rem !important;
                line-height: 1.62 !important;
            }

            #cinematic-scroll .ai-flow-button {
                width: 100% !important;
            }

            #cinematic-scroll .ai-scene {
                width: 92vw !important;
                height: 34vh !important;
                min-height: 255px !important;
                border-radius: 1.45rem !important;
            }
        }

    

        /* Camera AI Page: inspired by particle webcam website reference */
        .ai-flow-nav,
        .cinematic-step {
            display: none !important;
        }

        .ai-flow-topbar {
            grid-template-columns: 1fr !important;
        }

        .ai-flow-title.massive-title,
        .ai-flow-title {
            max-width: 920px;
        }

        .camera-ai-section {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(900px 520px at 78% 18%, rgba(239, 68, 68, 0.12), transparent 48%),
                radial-gradient(760px 460px at 18% 90%, rgba(249, 115, 22, 0.09), transparent 46%),
                linear-gradient(180deg, rgba(8, 2, 2, 0.88), rgba(13, 3, 3, 0.96));
        }

        .camera-ai-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 137, 76, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 137, 76, 0.05) 1px, transparent 1px);
            background-size: 38px 38px;
            opacity: 0.18;
            mask-image: radial-gradient(circle at center, black 12%, transparent 72%);
            -webkit-mask-image: radial-gradient(circle at center, black 12%, transparent 72%);
            pointer-events: none;
        }

        .camera-ai-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.25fr);
            gap: 4rem;
            align-items: center;
        }

        .camera-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            color: #fdba74;
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            margin-bottom: 1.2rem;
        }

        .camera-kicker::before {
            content: "";
            width: 34px;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, #ef4444, #f97316);
        }

        .camera-title {
            color: #fff7ed;
            font-size: clamp(2.6rem, 7vw, 6.6rem);
            line-height: 0.92;
            letter-spacing: -0.07em;
            font-weight: 900;
            margin-bottom: 1.5rem;
        }

        .camera-title span {
            display: block;
            background: linear-gradient(95deg, #fff7ed 0%, #fdba74 38%, #f97316 68%, #ef4444 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .camera-desc {
            max-width: 640px;
            color: #bca6a1;
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .camera-action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.9rem;
            margin-bottom: 1rem;
        }

        .camera-action {
            min-height: 3rem;
            padding: 0.9rem 1.25rem;
            border-radius: 999px;
            border: 1px solid rgba(249, 115, 22, 0.32);
            background: rgba(26, 8, 8, 0.62);
            color: #fff7ed;
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            transition: transform 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        .camera-action:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #991b1b, #ef4444, #f97316);
            border-color: rgba(255, 247, 237, 0.42);
        }

        .camera-action.secondary {
            color: #fdba74;
            background: rgba(255, 255, 255, 0.035);
        }

        .camera-status {
            color: #bca6a1;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .camera-stage {
            position: relative;
            min-height: 560px;
            display: grid;
            place-items: center;
        }

        .camera-glow-orb {
            position: absolute;
            width: 58%;
            aspect-ratio: 1;
            border-radius: 999px;
            background: radial-gradient(circle at center, rgba(249, 115, 22, 0.22), rgba(239, 68, 68, 0.08), transparent 68%);
            filter: blur(22px);
            opacity: 0.78;
            animation: cameraOrbFloat 7s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .camera-device {
            position: relative;
            width: min(100%, 760px);
            aspect-ratio: 16 / 10;
            border-radius: 2rem;
            overflow: hidden;
            background: rgba(5, 1, 1, 0.78);
            border: 1px solid rgba(255, 137, 76, 0.14);
            box-shadow:
                0 48px 120px rgba(0, 0, 0, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .camera-device::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 18% 18%, rgba(255, 247, 237, 0.08), transparent 22%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.04), transparent 42%);
            pointer-events: none;
            z-index: 4;
        }

        .camera-video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
            opacity: 0;
            transition: opacity 0.45s ease;
            filter: contrast(1.04) saturate(0.9) brightness(0.82);
        }

        .camera-device.camera-on .camera-video {
            opacity: 0.74;
        }

        .camera-dark-layer {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(5, 1, 1, 0.88), rgba(5, 1, 1, 0.30), rgba(5, 1, 1, 0.74)),
                radial-gradient(circle at 50% 50%, rgba(249, 115, 22, 0.13), transparent 46%);
            z-index: 1;
            pointer-events: none;
        }

        .camera-placeholder {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: grid;
            place-items: center;
            text-align: center;
            color: #fff7ed;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }

        .camera-device.camera-on .camera-placeholder {
            opacity: 0;
            visibility: hidden;
        }

        .camera-placeholder-inner {
            width: min(78%, 420px);
            padding: 2rem;
            border-radius: 1.6rem;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 137, 76, 0.12);
            backdrop-filter: blur(14px);
        }

        .camera-placeholder-icon {
            width: 4rem;
            height: 4rem;
            display: grid;
            place-items: center;
            border-radius: 1.2rem;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.34), rgba(249, 115, 22, 0.24));
            color: #fdba74;
        }

        .camera-particle-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            mix-blend-mode: screen;
            pointer-events: none;
        }

        .camera-badge {
            position: absolute;
            top: 1.1rem;
            right: 1.1rem;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 0.95rem;
            border-radius: 999px;
            background: rgba(5, 1, 1, 0.58);
            border: 1px solid rgba(255, 137, 76, 0.14);
            color: #fdba74;
            font-size: 0.7rem;
            font-weight: 900;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            backdrop-filter: blur(12px);
        }

        .camera-badge-dot {
            width: 0.52rem;
            height: 0.52rem;
            border-radius: 999px;
            background: #ef4444;
            box-shadow: 0 0 16px rgba(239, 68, 68, 0.8);
        }

        .camera-device.camera-on .camera-badge-dot {
            background: #22c55e;
            box-shadow: 0 0 16px rgba(34, 197, 94, 0.8);
        }

        .camera-scanline {
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            opacity: 0.12;
            background-image: linear-gradient(rgba(255,255,255,0.14) 1px, transparent 1px);
            background-size: 100% 6px;
        }

        .camera-snapshot {
            display: none;
        }

        @keyframes cameraOrbFloat {
            0% { transform: translate3d(-4%, 2%, 0) scale(0.96); }
            100% { transform: translate3d(5%, -3%, 0) scale(1.06); }
        }

        @media (max-width: 1024px) {
            .camera-ai-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }

            .camera-stage {
                min-height: 420px;
            }
        }

        @media (max-width: 640px) {
            .camera-ai-section {
                padding-top: 6rem;
                padding-bottom: 6rem;
            }

            .camera-stage {
                min-height: 360px;
            }

            .camera-device {
                aspect-ratio: 9 / 14;
                border-radius: 1.6rem;
            }

            .camera-action-row,
            .camera-action {
                width: 100%;
            }
        }


        /* Camera gesture refinement: large particle field, small camera preview below */
        .camera-device {
            width: min(100%, 880px) !important;
            aspect-ratio: 16 / 11 !important;
            min-height: 520px;
        }

        .camera-particle-canvas {
            inset: 0 0 7.8rem 0 !important;
            width: 100% !important;
            height: auto !important;
            z-index: 3 !important;
        }

        .camera-video {
            inset: auto auto 1rem 50% !important;
            width: min(34%, 220px) !important;
            min-width: 156px;
            height: 118px !important;
            object-fit: cover;
            transform: translateX(-50%) scaleX(-1) !important;
            opacity: 0.18;
            z-index: 6;
            border-radius: 1.15rem;
            border: 1px solid rgba(255, 137, 76, 0.24);
            background: rgba(5, 1, 1, 0.72);
            box-shadow:
                0 18px 45px rgba(0, 0, 0, 0.38),
                0 0 28px rgba(249, 115, 22, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            transition: opacity 0.18s ease, transform 0.18s ease;
        }

        .camera-device.camera-on .camera-video {
            opacity: 0.82 !important;
        }

        .camera-scanline {
            inset: 0 0 7.8rem 0 !important;
        }

        @media (max-width: 640px) {
            .camera-device {
                min-height: 560px;
            }

            .camera-particle-canvas,
            .camera-scanline {
                inset: 0 0 7.2rem 0 !important;
            }

            .camera-video {
                width: 176px !important;
                min-width: 176px;
                height: 102px !important;
                bottom: 0.85rem !important;
            }
        }

    
        /* Navbar logo + responsive refinement */
        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 0.78rem;
            min-width: 0;
            color: #ffffff;
            text-decoration: none;
        }

        .brand-logo-img {
            width: 44px;
            height: 44px;
            flex: 0 0 auto;
            border-radius: 999px;
            object-fit: cover;
            background: rgba(8, 2, 2, 0.9);
            border: 1px solid rgba(249, 115, 22, 0.32);
            box-shadow:
                0 0 18px rgba(249, 115, 22, 0.16),
                0 10px 26px rgba(0, 0, 0, 0.32);
        }

        .brand-text {
            display: inline-flex;
            flex-direction: column;
            line-height: 1.05;
            min-width: 0;
        }

        .brand-name {
            font-size: 0.95rem;
            font-weight: 900;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .brand-subtitle {
            margin-top: 0.22rem;
            color: #fb923c;
            font-size: 0.58rem;
            font-weight: 800;
            letter-spacing: 0.20em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .brand-short {
            display: none;
        }

        .mobile-menu-panel {
            margin: 0.75rem 1.5rem 0;
            border-radius: 1.25rem;
            background: rgba(12, 3, 3, 0.92);
            border: 1px solid rgba(249, 115, 22, 0.16);
            backdrop-filter: blur(18px);
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.34);
            overflow: hidden;
        }

        .mobile-menu-panel a {
            display: block;
            padding: 0.95rem 1rem;
            color: #f8fafc;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .mobile-menu-panel a:last-child {
            border-bottom: 0;
        }

        .mobile-menu-panel a:hover {
            color: #fdba74;
            background: rgba(249, 115, 22, 0.08);
        }

        @media (max-width: 1180px) {
            #navbar .container {
                max-width: 100%;
            }

            #navbar .hidden.md\:flex {
                gap: 1.25rem;
            }

            #navbar .nav-space-btn {
                width: 9.8rem;
            }
        }

        @media (max-width: 768px) {
            #navbar {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }

            .brand-logo-img {
                width: 40px;
                height: 40px;
            }

            .brand-name {
                font-size: 0.78rem;
                letter-spacing: 0.12em;
            }

            .brand-subtitle {
                font-size: 0.5rem;
                letter-spacing: 0.14em;
            }

            .hero-name-title {
                font-size: clamp(3rem, 14vw, 5rem) !important;
            }

            #home .container {
                padding-left: 1.15rem;
                padding-right: 1.15rem;
            }

            .hero-layer.flex.flex-col,
            .hero-layer.flex.flex-wrap {
                width: 100%;
            }

            .camera-ai-grid {
                grid-template-columns: 1fr !important;
            }

            .assignment-shell {
                border-radius: 1.4rem;
            }
        }

        @media (max-width: 430px) {
            .brand-full {
                display: none;
            }

            .brand-short {
                display: inline;
            }

            .brand-subtitle {
                display: none;
            }

            .brand-logo-img {
                width: 36px;
                height: 36px;
            }

            .mobile-menu-panel {
                margin-left: 1rem;
                margin-right: 1rem;
            }

            .camera-title,
            .cinematic-title,
            #projects h3,
            #assignments h3,
            #contact h2 {
                font-size: clamp(2rem, 10vw, 3rem) !important;
            }
        }


        /* Final cleanup and responsive fixes */
        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        img, video, canvas, svg {
            max-width: 100%;
        }

        .brand-subtitle {
            display: none !important;
        }

        .container,
        .hero-content,
        .camera-stage,
        .camera-device,
        .assignment-shell,
        .about-stats-grid,
        .contact-grid {
            min-width: 0;
        }

        #home .container {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(320px, 0.92fr);
            align-items: center;
            gap: clamp(2rem, 4vw, 4rem);
        }

        .camera-action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .camera-action {
            flex: 1 1 180px;
            justify-content: center;
            text-align: center;
        }

        .camera-desc,
        .camera-status,
        #hero-desc,
        #about p,
        #projects p,
        #assignments p,
        #contact p {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        @media (max-width: 1100px) {
            #navbar .hidden.md\:flex {
                display: none !important;
            }

            #menu-btn {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                flex: 0 0 auto;
            }

            #home .container,
            .camera-ai-grid {
                grid-template-columns: 1fr !important;
            }

            .evil-eye-wrap {
                width: min(100%, 560px) !important;
                margin-inline: auto;
            }
        }

        @media (min-width: 1101px) {
            #menu-btn {
                display: none !important;
            }

            #mobile-menu {
                display: none !important;
            }
        }

        @media (max-width: 900px) {
            #home {
                min-height: auto;
                padding-top: 6.5rem;
                padding-bottom: 4rem;
            }

            #home .container {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .hero-name-title {
                font-size: clamp(2.7rem, 13vw, 4.8rem) !important;
                line-height: 0.95 !important;
                word-break: break-word;
            }

            #bg-text-parallax {
                display: none !important;
            }

            #projects,
            #about,
            #assignments,
            #contact,
            .camera-ai-section,
            #cinematic-scroll {
                padding-top: 5rem !important;
                padding-bottom: 5rem !important;
            }

            .camera-title,
            .cinematic-title,
            #projects h3,
            #assignments h3,
            #about h3,
            #contact h2 {
                font-size: clamp(2rem, 8.8vw, 3.2rem) !important;
                line-height: 1.05 !important;
            }

            .about-stats-grid {
                grid-template-columns: 1fr !important;
            }
        }

        @media (max-width: 640px) {
            #navbar .container {
                padding-left: 0.9rem !important;
                padding-right: 0.9rem !important;
                gap: 0.75rem;
            }

            .brand-link {
                max-width: calc(100vw - 4.8rem);
                gap: 0.6rem;
            }

            .brand-logo-img {
                width: 36px !important;
                height: 36px !important;
            }

            .brand-name {
                font-size: 0.76rem !important;
                letter-spacing: 0.1em !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .camera-action {
                flex: 1 1 100%;
            }

            .camera-stage {
                padding: 1rem !important;
                border-radius: 1.5rem !important;
            }

            .camera-device {
                min-height: 340px !important;
                border-radius: 1.5rem !important;
            }

            .assignment-shell {
                padding: 1rem !important;
                border-radius: 1.25rem !important;
            }

            .mobile-menu-panel {
                margin: 0.65rem 0.85rem 0 !important;
            }

            .mobile-menu-panel a {
                padding: 0.9rem !important;
                font-size: 0.75rem !important;
            }
        }


        /* Final scroll story + evil eye bug fixes */
        .cinematic-step {
            display: none !important;
        }

        #cinematic-scroll,
        #cinematic-scroll * {
            box-sizing: border-box;
        }

        .cinematic-copy,
        .ai-flow-copy,
        .cinematic-visual,
        .ai-flow-visual {
            min-width: 0;
        }

        .ai-flow-title,
        .cinematic-title {
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .cinematic-desc {
            overflow-wrap: anywhere;
        }

        #evil-eye-wrap {
            aspect-ratio: 1 / 1;
            contain: layout paint;
            flex-shrink: 0;
        }

        #evil-eye-canvas {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }

        @media (max-width: 900px) {
            #cinematic-scroll {
                min-height: auto !important;
                overflow: visible !important;
                background:
                    radial-gradient(620px 360px at 78% 18%, rgba(239, 68, 68, 0.12), transparent 58%),
                    linear-gradient(180deg, #070202 0%, #100303 100%) !important;
            }

            .cinematic-pin,
            .ai-flow-pin {
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                background: transparent !important;
            }

            .cinematic-track,
            .ai-flow-track {
                width: 100% !important;
                height: auto !important;
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 1rem !important;
                transform: none !important;
                will-change: auto !important;
            }

            .cinematic-panel,
            .ai-flow-panel {
                width: 100% !important;
                min-width: 0 !important;
                min-height: auto !important;
                height: auto !important;
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
                padding: 4.5rem 1rem 3rem !important;
                border-bottom: 1px solid rgba(255, 247, 237, 0.07);
                overflow: hidden !important;
            }

            .cinematic-topbar,
            .cinematic-progress,
            .cinematic-side-rail,
            .ai-flow-nav,
            .cinematic-caption {
                display: none !important;
            }

            .cinematic-copy,
            .ai-flow-copy {
                max-width: 100% !important;
                text-align: left !important;
                z-index: 6 !important;
            }

            .cinematic-title,
            .ai-flow-title,
            .massive-title {
                font-size: clamp(2.4rem, 12vw, 4.2rem) !important;
                line-height: 0.96 !important;
                letter-spacing: -0.055em !important;
            }

            .cinematic-desc {
                max-width: 100% !important;
                margin-top: 1rem !important;
                font-size: 0.98rem !important;
                line-height: 1.65 !important;
            }

            .cinematic-visual,
            .ai-flow-visual {
                width: 100% !important;
                min-height: 300px !important;
                max-height: none !important;
                display: grid !important;
                place-items: center !important;
                transform: none !important;
            }

            .ai-scene,
            .ai-scene-mountain,
            .ai-scene-waterfall,
            .ai-scene-lab,
            .ai-scene-submit,
            .ai-scene-dashboard {
                width: min(100%, 520px) !important;
                min-height: 300px !important;
                transform: none !important;
            }

            .redscape-card-row,
            .scroll-focus-card {
                position: relative !important;
                width: 100% !important;
                left: auto !important;
                right: auto !important;
                bottom: auto !important;
                transform: none !important;
                grid-template-columns: 1fr !important;
            }

            .ai-flow-button {
                width: 100% !important;
                justify-content: center !important;
                text-align: center !important;
            }
        }

        @media (max-width: 640px) {
            #cinematic-scroll .cinematic-panel,
            #cinematic-scroll .ai-flow-panel {
                padding-left: 0.9rem !important;
                padding-right: 0.9rem !important;
            }

            #cinematic-scroll .cinematic-visual,
            #cinematic-scroll .ai-flow-visual {
                min-height: 260px !important;
            }

            #cinematic-scroll .ai-student-card,
            #cinematic-scroll .floating-file,
            #cinematic-scroll .ai-note-card,
            #cinematic-scroll .dashboard-panel,
            #cinematic-scroll .submit-file-card {
                transform: scale(0.88) !important;
                transform-origin: center !important;
            }
        }

    </style>
</head>
<body class="text-slate-300 antialiased is-opening">

    <!-- Opening CountUp Loader -->
    <div id="opening-loader" class="opening-loader" aria-label="Loading website">
        <div class="opening-bg-grid"></div>
        <div class="opening-noise"></div>
        <div class="opening-orb opening-orb-1"></div>
        <div class="opening-orb opening-orb-2"></div>

        <div class="opening-content">
            <canvas
                id="opening-fuzzy"
                class="opening-fuzzy"
                data-text="TAUPIK"
                data-base-intensity="0.2"
                data-hover-intensity="0.5"
                aria-label="TAUPIK">
            </canvas>

            <div class="opening-count-wrap">
                <span id="opening-count" class="opening-count">0</span>
                <span class="opening-percent">%</span>
            </div>

            <div class="opening-progress" aria-hidden="true">
                <div id="opening-progress-bar" class="opening-progress-bar"></div>
            </div>

            <p class="opening-caption">Loading personal website</p>
        </div>
    </div>


    <!-- Ornamen Latar Belakang (Mouse Parallax) -->
    <div id="parallax-bg" class="fixed top-0 left-0 w-full h-full pointer-events-none overflow-hidden">
        <div class="blob absolute top-[-10%] left-[-10%] w-[560px] h-[560px] bg-red-600/10 rounded-full" data-speed="20"></div>
        <div class="blob absolute top-[5%] right-[6%] w-[440px] h-[440px] bg-orange-500/10 rounded-full" data-speed="-18"></div>
        <div class="blob absolute bottom-[-10%] right-[-10%] w-[560px] h-[560px] bg-red-900/10 rounded-full" data-speed="-30"></div>
    </div>

    <div class="fog-scene" aria-hidden="true">
        <div class="fog-layer layer-back"></div>
        <div class="fog-layer layer-mid"></div>
        <div class="fog-layer layer-front"></div>
    </div>

    <!-- Navbar -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-500 py-6">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="#home" class="brand-link" aria-label="Taupik Apriansyah Home">
                <img class="brand-logo-img" src="data:image/png;base64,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" alt="Logo Taupik">
                <span class="brand-text">
                    <span class="brand-name"><span class="brand-full">Taupik Apriansyah</span><span class="brand-short">Taupik</span></span>
                    
                </span>
            </a>
            
            <div class="hidden md:flex gap-7 items-center">
                <a href="#home" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Beranda</a>
                <a href="#about" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Tentang</a>
                <a href="#projects" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Materi</a>
                <a href="#assignments" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Tugas</a>
                <a href="#camera-ai" class="text-sm font-medium hover:text-orange-400 transition-colors uppercase tracking-widest">Kamera</a>
                <a href="#contact" class="space-btn nav-space-btn magnetic-btn">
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

            <!-- Mobile Toggle -->
            <button class="md:hidden text-white" id="menu-btn" aria-label="Buka menu navigasi" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    
        <div id="mobile-menu" class="mobile-menu-panel hidden md:hidden">
            <a href="#home" class="mobile-nav-link">Beranda</a>
            <a href="#about" class="mobile-nav-link">Tentang</a>
            <a href="#projects" class="mobile-nav-link">Materi</a>
            <a href="#assignments" class="mobile-nav-link">Tugas</a>
            <a href="#camera-ai" class="mobile-nav-link">Kamera</a>
            <a href="#contact" class="mobile-nav-link">Kontak</a>
        </div>
</nav>

    <!-- Hero Section with Scroll Parallax -->
    <section id="home" class="min-h-screen flex items-center pt-20 relative hero-stage">
        <div class="hero-spotlight"></div>
        <div class="hero-decoration" aria-hidden="true">
            <div class="hero-orb hero-orb-1 parallax-soft" data-depth="18"></div>
            <div class="hero-orb hero-orb-2 parallax-soft" data-depth="28"></div>
            <div class="hero-orb hero-orb-3 parallax-soft" data-depth="12"></div>
            <div class="hero-grid parallax-soft" data-depth="14"></div>
            <div class="hero-ring hero-ring-1 parallax-soft" data-depth="10"></div>
            <div class="hero-ring hero-ring-2 parallax-soft" data-depth="16"></div>
            <div class="hero-ring-dot parallax-soft" data-depth="22"></div>
        </div>
        <div class="container mx-auto px-6">
            <div class="max-w-4xl relative z-20 hero-content" id="hero-content">
                <h2 id="hero-tag" data-depth="10" class="hero-layer text-orange-400 font-semibold tracking-[0.4em] uppercase mb-6 reveal">MATA KULIAH KECERDASAN BUATAN</h2>
                <h1 id="hero-title" data-depth="22" class="hero-layer hero-name-title text-5xl md:text-8xl font-bold text-white mb-8 reveal" aria-label="Taupik Apriansyah">
                    <span class="hero-name-first">Taupik</span>
                    <span class="hero-name-gradient text-gradient">Apriansyah</span>
                </h1>
                <p id="hero-desc" data-depth="14" class="hero-layer text-lg md:text-xl text-slate-400 max-w-2xl mb-6 leading-relaxed reveal">
                    Website ini adalah ruang digital pribadi saya sebagai mahasiswa STMIK Mardira Indonesia kelas J2023. Halaman ini saya gunakan untuk memperkenalkan diri, menampilkan proses belajar, dan mengelola pengumpulan tugas mata kuliah Kecerdasan Buatan.
                </p>
                <div data-depth="13" class="hero-layer reveal flex flex-wrap gap-3 mb-10">
                    <span class="assignment-pill">Web Pribadi AI</span>
                    <span class="assignment-pill">Pengumpulan Tugas AI</span>
                    <span class="assignment-pill">Kelas J2023</span>
                </div>
                <div data-depth="18" class="hero-layer flex flex-col sm:flex-row gap-5 reveal">
                    <a href="#assignments" class="space-btn hero-space-btn magnetic-btn">
                    <strong>Lihat Pengumpulan Tugas</strong>
                    <div class="space-stars-container">
                        <div class="space-stars"></div>
                    </div>
                    <div class="space-glow">
                        <div class="space-circle"></div>
                        <div class="space-circle"></div>
                    </div>
                </a>
                    </div>
                <div data-depth="12" class="hero-layer reveal home-social-wrap">
                    <ul class="social-hover-list hero-social-list" aria-label="Social media links">
                        <li class="icon-content">
                            <a href="https://linkedin.com/" aria-label="LinkedIn" data-social="linkedin" class="icon-link">
                                <div class="filled"></div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>
                                </svg>
                            </a>
                            <div class="tooltip">LinkedIn</div>
                        </li>
                        <li class="icon-content">
                            <a href="https://www.github.com/" aria-label="GitHub" data-social="github" class="icon-link">
                                <div class="filled"></div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8"/>
                                </svg>
                            </a>
                            <div class="tooltip">GitHub</div>
                        </li>
                        <li class="icon-content">
                            <a href="https://www.instagram.com/" aria-label="Instagram" data-social="instagram" class="icon-link">
                                <div class="filled"></div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
                                </svg>
                            </a>
                            <div class="tooltip">Instagram</div>
                        </li>
                        <li class="icon-content">
                            <a href="https://youtube.com/" aria-label="Youtube" data-social="youtube" class="icon-link">
                                <div class="filled"></div>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z"/>
                                </svg>
                            </a>
                            <div class="tooltip">Youtube</div>
                        </li>
                    </ul>
                </div>
                </div>
            </div>


            <!-- EvilEye Main Hero Visual -->
            <div class="evil-eye-wrap reveal" id="evil-eye-wrap" aria-hidden="true">
                <canvas id="evil-eye-canvas"></canvas>
            </div>

            <!-- Decorative Large Text Background -->
            <div class="absolute right-[-5%] bottom-[10%] text-[20vw] font-black text-white/[0.02] select-none whitespace-nowrap hidden lg:block tracking-tighter" id="bg-text-parallax" class="parallax-soft">
                CREATIVE
            </div>
        </div>
    </section>


    <!-- Cinematic Scroll Section: alur pengenalan web pribadi dan pengumpulan tugas -->
    <section id="cinematic-scroll" class="cinematic-scroll ai-flow-scroll" aria-label="Alur animasi website pribadi Taupik Apriansyah">
        <div class="cinematic-pin ai-flow-pin">
            <div class="cinematic-topbar ai-flow-topbar">
                <div class="cinematic-brand">
                    <span class="cinematic-brand-mark" aria-hidden="true"></span>
                    Taupik Apriansyah
                </div>
                <div class="ai-flow-nav" aria-hidden="true">
                    <span>Profil</span>
                    <span>Identitas</span>
                    <span>Belajar AI</span>
                    <span>Web Tugas</span>
                    <span>Kumpulkan</span>
                </div>
                <div class="cinematic-caption" aria-hidden="true"></div>
            </div>

            <div class="cinematic-progress" aria-hidden="true">
                <span class="cinematic-progress-fill"></span>
            </div>

            <div class="cinematic-side-rail" aria-hidden="true">
                <span class="cinematic-dot active"></span>
                <span class="cinematic-dot"></span>
                <span class="cinematic-dot"></span>
                <span class="cinematic-dot"></span>
                <span class="cinematic-dot"></span>
            </div>

            <div class="cinematic-track ai-flow-track">
                <article class="cinematic-panel ai-flow-panel ai-flow-intro is-active">
                    <div class="ai-flow-bg" aria-hidden="true">
                        <span class="ai-cloud cloud-one"></span>
                        <span class="ai-cloud cloud-two"></span>
                        <span class="ai-bird bird-one">⌁</span>
                        <span class="ai-bird bird-two">⌁</span>
                    </div>
                    <div class="cinematic-copy ai-flow-copy">
                        <span class="cinematic-step">Bagian 01</span>
                        <h2 class="cinematic-title ai-flow-title massive-title">Pengenalan Saya</h2>
                        <p class="cinematic-desc">
                            Website ini saya rancang sebagai halaman pribadi untuk menampilkan identitas saya, mencatat proses belajar, dan menjadi tempat saya mengelola tugas mata kuliah Kecerdasan Buatan.
                        </p>
                        <a href="#assignments" class="ai-flow-button">Buka Area Tugas</a>
                    </div>
                    <div class="cinematic-visual ai-flow-visual" aria-hidden="true">
                        <div class="ai-scene ai-scene-mountain">
                            <div class="ai-sun"></div>
                            <div class="ai-orbit-ring"></div>
                            <div class="ai-mountain mountain-back"></div>
                            <div class="ai-mountain mountain-mid"></div>
                            <div class="ai-mountain mountain-front"></div>
                            <div class="ai-code-river"></div>
                            <div class="ai-student-card">
                                <span class="student-avatar"></span>
                                <strong>Taupik Apriansyah</strong>
                                <small>STMIK Mardira Indonesia · J2023</small>
                            </div>
                            <div class="ai-chip chip-one">AI</div>
                            <div class="ai-chip chip-two">ML</div>
                            <div class="ai-chip chip-three">DATA</div>
                        </div>
                    </div>
                </article>

                <article class="cinematic-panel ai-flow-panel ai-flow-brief">
                    <div class="cinematic-copy ai-flow-copy">
                        <span class="cinematic-step">Bagian 02</span>
                        <h2 class="cinematic-title ai-flow-title">Identitas</h2>
                        <p class="cinematic-desc">
                            Saya adalah mahasiswa aktif STMIK Mardira Indonesia kelas J2023. Web ini menampilkan identitas akademik, minat belajar, dan tugas yang saya kerjakan selama perkuliahan.
                        </p>
                    </div>
                    <div class="cinematic-visual ai-flow-visual" aria-hidden="true">
                        <div class="ai-scene ai-scene-waterfall">
                            <div class="data-waterfall waterfall-one"></div>
                            <div class="data-waterfall waterfall-two"></div>
                            <div class="data-waterfall waterfall-three"></div>
                            <div class="code-rock rock-left"></div>
                            <div class="code-rock rock-right"></div>
                            <div class="floating-file file-one">
                                <strong>PROFIL</strong>
                                <span>Identitas Saya</span>
                            </div>
                            <div class="floating-file file-two">
                                <strong>KELAS</strong>
                                <span>J2023</span>
                            </div>
                            <div class="floating-file file-three">
                                <strong>KAMPUS</strong>
                                <span>STMIK Mardira</span>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="cinematic-panel ai-flow-panel ai-flow-learn">
                    <div class="cinematic-copy ai-flow-copy">
                        <span class="cinematic-step">Bagian 03</span>
                        <h2 class="cinematic-title ai-flow-title">Belajar AI</h2>
                        <p class="cinematic-desc">
                            Pada mata kuliah Kecerdasan Buatan, saya belajar konsep agen cerdas, data, model, logika, dan penerapan AI sederhana. Hasil belajar tersebut saya tampilkan dalam bentuk tugas dan project.
                        </p>
                    </div>
                    <div class="cinematic-visual ai-flow-visual" aria-hidden="true">
                        <div class="ai-scene ai-scene-lab">
                            <div class="lab-screen">
                                <div class="screen-line wide"></div>
                                <div class="screen-line mid"></div>
                                <div class="screen-line short"></div>
                                <div class="model-grid">
                                    <span></span><span></span><span></span><span></span><span></span><span></span>
                                </div>
                            </div>
                            <div class="neural-orbit orbit-a"></div>
                            <div class="neural-orbit orbit-b"></div>
                            <div class="neural-node node-a"></div>
                            <div class="neural-node node-b"></div>
                            <div class="neural-node node-c"></div>
                            <div class="ai-note-card note-a">Catatan AI</div>
                            <div class="ai-note-card note-b">Project Tugas</div>
                        </div>
                    </div>
                </article>

                <article class="cinematic-panel ai-flow-panel ai-flow-submit">
                    <div class="cinematic-copy ai-flow-copy">
                        <span class="cinematic-step">Bagian 04</span>
                        <h2 class="cinematic-title ai-flow-title">Web Tugas</h2>
                        <p class="cinematic-desc">
                            Web ini menjadi halaman pribadi saya untuk menyimpan profil, menampilkan proses belajar, dan mengumpulkan tugas sesuai arahan mata kuliah. Semua konten di dalamnya ditulis dari sudut pandang saya sebagai pemilik web.
                        </p>
                    </div>
                    <div class="cinematic-visual ai-flow-visual" aria-hidden="true">
                        <div class="ai-scene ai-scene-submit">
                            <div class="submit-road"></div>
                            <div class="submit-gate">
                                <span>SUBMIT</span>
                            </div>
                            <div class="submit-file-card">
                                <strong>Tugas_AI_Taupik.pdf</strong>
                                <span>Siap dikumpulkan</span>
                            </div>
                            <div class="submit-check">✓</div>
                            <div class="particle-dot dot-a"></div>
                            <div class="particle-dot dot-b"></div>
                            <div class="particle-dot dot-c"></div>
                        </div>
                    </div>
                </article>

                <article class="cinematic-panel ai-flow-panel ai-flow-review">
                    <div class="cinematic-copy ai-flow-copy">
                        <span class="cinematic-step">Bagian 05</span>
                        <h2 class="cinematic-title ai-flow-title">Kumpulkan</h2>
                        <p class="cinematic-desc">
                            Area tugas digunakan untuk melihat daftar tugas, mengunduh file instruksi, dan mengunggah jawaban pribadi. Versi ini masih berupa simulasi front-end untuk kebutuhan tugas kuliah.
                        </p>
                    </div>
                    <div class="cinematic-visual ai-flow-visual" aria-hidden="true">
                        <div class="ai-scene ai-scene-dashboard">
                            <div class="dashboard-panel main-panel">
                                <strong>Web Tugas Saya</strong>
                                <div class="dashboard-bar bar-one"></div>
                                <div class="dashboard-bar bar-two"></div>
                                <div class="dashboard-bar bar-three"></div>
                            </div>
                            <div class="dashboard-panel stat-one">
                                <small>Profil</small>
                                <span>Pribadi</span>
                            </div>
                            <div class="dashboard-panel stat-two">
                                <small>Mata Kuliah</small>
                                <span>AI</span>
                            </div>
                            <div class="dashboard-panel stat-three">
                                <small>Submit</small>
                                <span>Tugas</span>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>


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
                            <img id="profile-img" src="images/propile.jpeg" alt="Professional Profile">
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
                        Saya membuat website ini sebagai identitas digital pribadi sekaligus media pengumpulan tugas mata kuliah Kecerdasan Buatan. Halaman ini memuat profil saya, dokumentasi project AI, daftar tugas, dan form simulasi untuk mengunggah jawaban.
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


    <!-- Project Section with Scroll Image Parallax -->
    <section id="projects" class="py-32">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-end mb-16 reveal">
                <div>
                    <h2 class="text-orange-400 font-bold tracking-widest mb-2 uppercase">Dokumentasi Belajar</h2>
                    <h3 class="text-4xl md:text-5xl font-bold text-white">Project dan Tugas AI Saya</h3>
                </div>
                <div class="hidden md:block">
                    <a href="#" class="text-white hover:text-orange-400 transition-all font-semibold">Lihat Semua →</a>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">
                <!-- Project 1 -->
                <div class="reveal group cursor-pointer project-tilt glare-hover" data-glare data-tilt-depth="10" style="--glare-opacity: 0.22; --glare-angle: -30deg; --glare-size: 300%; --glare-duration: 800ms;">
                    <div class="parallax-img-container relative overflow-hidden rounded-2xl mb-6 aspect-video glass border border-white/10">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800" alt="Tugas AI 1" class="parallax-img w-full transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <p class="text-orange-400 text-xs font-bold mb-2 uppercase tracking-widest">Konsep Dasar AI</p>
                    <h4 class="text-xl font-bold text-white mb-2">Tugas 1 - Pengenalan AI</h4>
                    <p class="text-slate-500 text-sm">Tugas awal dapat berisi konsep agen cerdas, contoh penerapan AI, dan ringkasan manfaat AI dalam kehidupan sehari-hari.</p>
                </div>

                <!-- Project 2 -->
                <div class="reveal group cursor-pointer project-tilt glare-hover" data-glare data-tilt-depth="10" style="--glare-opacity: 0.22; --glare-angle: -30deg; --glare-size: 300%; --glare-duration: 800ms; transition-delay: 100ms;">
                    <div class="parallax-img-container relative overflow-hidden rounded-2xl mb-6 aspect-video glass border border-white/10">
                        <img src="https://images.unsplash.com/photo-1551288049-bbda6462674a?auto=format&fit=crop&q=80&w=800" alt="Tugas AI 2" class="parallax-img w-full transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <p class="text-orange-400 text-xs font-bold mb-2 uppercase tracking-widest">Machine Learning</p>
                    <h4 class="text-xl font-bold text-white mb-2">Tugas 2 - Dataset dan Model</h4>
                    <p class="text-slate-500 text-sm">Tugas lanjutan dapat mengarahkan mahasiswa untuk memahami dataset, fitur, label, training, testing, dan evaluasi model sederhana.</p>
                </div>

                <!-- Project 3 -->
                <div class="reveal group cursor-pointer project-tilt glare-hover" data-glare data-tilt-depth="10" style="--glare-opacity: 0.22; --glare-angle: -30deg; --glare-size: 300%; --glare-duration: 800ms; transition-delay: 200ms;">
                    <div class="parallax-img-container relative overflow-hidden rounded-2xl mb-6 aspect-video glass border border-white/10">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=800" alt="Tugas AI 3" class="parallax-img w-full transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <p class="text-orange-400 text-xs font-bold mb-2 uppercase tracking-widest">Evaluasi Model</p>
                    <h4 class="text-xl font-bold text-white mb-2">Tugas 3 - Analisis Hasil AI</h4>
                    <p class="text-slate-500 text-sm">Saya dapat mengumpulkan laporan hasil percobaan, interpretasi akurasi, confusion matrix, atau evaluasi performa model.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Camera AI Page -->
    <section id="camera-ai" class="camera-ai-section py-32" aria-label="Halaman kamera AI">
        <div class="container mx-auto px-6">
            <div class="camera-ai-grid">
                <div class="reveal">
                    <span class="camera-kicker">Kamera AI</span>
                    <h2 class="camera-title">Kamera <span>AI Interaktif</span></h2>
                    <p class="camera-desc">
                        Halaman kamera ini saya buat sebagai fitur interaktif pada web pribadi saya. Partikel akan merespons gestur tangan untuk menampilkan efek visual yang dinamis, sehingga demo Kecerdasan Buatan terasa lebih hidup dan personal.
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
                        <div class="camera-scanline" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>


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


    <!-- Contact Section -->
    <section id="contact" class="py-32 relative">
        <div class="container mx-auto px-6">
            <div class="glass p-10 md:p-20 rounded-[40px] border border-white/10 text-center reveal glare-hover" data-glare>
                <h2 class="text-4xl md:text-6xl font-bold text-white mb-8">Web Pribadi Saya <br> Siap Digunakan</h2>
                <p class="text-slate-400 mb-12 max-w-xl mx-auto text-lg">
                    Website ini saya gunakan sebagai prototype web pribadi untuk pengenalan diri, dokumentasi belajar, dan pengumpulan tugas mata kuliah Kecerdasan Buatan. Untuk versi produksi, fitur dapat dikembangkan dengan database dan penyimpanan file permanen.
                </p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="mailto:contact@example.com" class="portfolio-btn btn-wide magnetic-btn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <span class="font-bold tracking-wider">EMAIL SAYA</span>
                    </a>
                    <a href="#" class="portfolio-btn btn-wide magnetic-btn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        <span class="font-bold tracking-wider">PROFIL KELAS</span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="py-12 border-t border-white/5">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
            <p>© 2026 Taupik Apriansyah. Website Pribadi Mahasiswa STMIK Mardira Indonesia.</p>
            <div class="flex space-x-8 mt-6 md:mt-0">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- GSAP ScrollTrigger untuk efek scrolling yang lebih halus -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>

    <script>


        // --- FuzzyText Canvas Version ---
        function initFuzzyTextCanvas(canvas, options = {}) {
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const text = options.text || canvas.dataset.text || 'PORTFOLIO';
            const baseIntensity = Number(options.baseIntensity ?? canvas.dataset.baseIntensity ?? 0.2);
            const hoverIntensity = Number(options.hoverIntensity ?? canvas.dataset.hoverIntensity ?? 0.5);
            const fuzzRange = Number(options.fuzzRange ?? 30);
            const fps = Number(options.fps ?? 60);
            const color = options.color || '#ffffff';
            const gradient = options.gradient || ['#fff7ed', '#fb923c', '#ef4444'];
            const enableHover = options.enableHover ?? true;

            let animationFrameId;
            let lastFrameTime = 0;
            let isHovering = false;
            let currentIntensity = baseIntensity;
            let targetIntensity = baseIntensity;

            const draw = () => {
                const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
                const displayWidth = Math.max(1, Math.floor(canvas.clientWidth));
                const displayHeight = Math.max(1, Math.floor(canvas.clientHeight));

                canvas.width = displayWidth * dpr;
                canvas.height = displayHeight * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const fontSize = Math.min(displayWidth / Math.max(text.length * 0.58, 1), displayHeight * 0.72);
                const fontFamily = window.getComputedStyle(canvas).fontFamily || 'Plus Jakarta Sans, sans-serif';
                const font = `900 ${fontSize}px ${fontFamily}`;

                const offscreen = document.createElement('canvas');
                const offCtx = offscreen.getContext('2d');

                offscreen.width = displayWidth;
                offscreen.height = displayHeight;

                offCtx.font = font;
                offCtx.textAlign = 'center';
                offCtx.textBaseline = 'middle';

                const grad = offCtx.createLinearGradient(0, 0, displayWidth, 0);
                gradient.forEach((item, index) => {
                    grad.addColorStop(index / (gradient.length - 1), item);
                });

                offCtx.fillStyle = gradient.length ? grad : color;
                offCtx.fillText(text, displayWidth / 2, displayHeight / 2);

                return { offscreen, displayWidth, displayHeight };
            };

            let rendered = draw();

            const animate = (timestamp) => {
                if (timestamp - lastFrameTime < 1000 / fps) {
                    animationFrameId = requestAnimationFrame(animate);
                    return;
                }

                lastFrameTime = timestamp;
                targetIntensity = isHovering ? hoverIntensity : baseIntensity;
                currentIntensity += (targetIntensity - currentIntensity) * 0.12;

                ctx.clearRect(0, 0, rendered.displayWidth, rendered.displayHeight);

                for (let y = 0; y < rendered.displayHeight; y++) {
                    const dx = Math.floor(currentIntensity * (Math.random() - 0.5) * fuzzRange);
                    ctx.drawImage(
                        rendered.offscreen,
                        0,
                        y,
                        rendered.displayWidth,
                        1,
                        dx,
                        y,
                        rendered.displayWidth,
                        1
                    );
                }

                animationFrameId = requestAnimationFrame(animate);
            };

            if (enableHover) {
                canvas.addEventListener('mouseenter', () => {
                    isHovering = true;
                });

                canvas.addEventListener('mouseleave', () => {
                    isHovering = false;
                });
            }

            const handleResize = () => {
                rendered = draw();
            };

            window.addEventListener('resize', handleResize);
            animationFrameId = requestAnimationFrame(animate);

            return () => {
                cancelAnimationFrame(animationFrameId);
                window.removeEventListener('resize', handleResize);
            };
        }

        const openingFuzzyCanvas = document.getElementById('opening-fuzzy');
        if (openingFuzzyCanvas) {
            initFuzzyTextCanvas(openingFuzzyCanvas, {
                text: 'TAUPIK',
                baseIntensity: 0.2,
                hoverIntensity: 0.5,
                fuzzRange: 28,
                gradient: ['#fff7ed', '#fb923c', '#ef4444']
            });
        }

        // --- Opening CountUp Loader ---
        (() => {
            const loader = document.getElementById('opening-loader');
            const countEl = document.getElementById('opening-count');
            const progressBar = document.getElementById('opening-progress-bar');

            if (!loader || !countEl || !progressBar) return;

            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const duration = prefersReducedMotion ? 250 : 1650;
            const from = 0;
            const to = 100;
            const start = performance.now();

            const easeOutCubic = (t) => t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

            const finishOpening = () => {
                countEl.textContent = '100';
                progressBar.style.width = '100%';

                setTimeout(() => {
                    loader.classList.add('is-hidden');
                    document.body.classList.remove('is-opening');
                }, prefersReducedMotion ? 120 : 650);
            };

            const animateCount = (now) => {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const eased = easeOutCubic(progress);
                const value = Math.round(from + (to - from) * eased);

                countEl.textContent = value.toLocaleString('en-US');
                progressBar.style.width = `${value}%`;

                if (progress < 1) {
                    requestAnimationFrame(animateCount);
                } else {
                    finishOpening();
                }
            };

            requestAnimationFrame(animateCount);
        })();


        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // --- 1. Smooth scroll effects and lightweight parallax ---
        const blobs = document.querySelectorAll('.blob');
        const bgText = document.getElementById('bg-text-parallax');
        const magneticButtons = document.querySelectorAll('.magnetic-btn');
        const projectTiltCards = document.querySelectorAll('.project-tilt');
        const parallaxImages = document.querySelectorAll('.parallax-img');
        const nav = document.getElementById('navbar');
        const heroTag = document.getElementById('hero-tag');
        const heroTitle = document.getElementById('hero-title');
        const heroDesc = document.getElementById('hero-desc');
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

        const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

        const applyParallaxImageTransform = (img) => {
            const rect = img.parentElement.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            const hoverX = Number(img.dataset.hoverX || 0);
            const hoverY = Number(img.dataset.hoverY || 0);
            const hoverScale = Number(img.dataset.hoverScale || 1.06);

            if (rect.top < windowHeight && rect.bottom > 0) {
                const progress = (windowHeight - rect.top) / (windowHeight + rect.height);
                const scrollOffset = (progress - 0.5) * 28;
                img.style.transform = `translate3d(${hoverX}px, ${scrollOffset + hoverY}px, 0) scale(${hoverScale})`;
            } else {
                img.style.transform = `translate3d(${hoverX}px, ${hoverY}px, 0) scale(${hoverScale})`;
            }
        };

        let isScrollTicking = false;
        const updateScrollEffects = () => {
            const scrolled = window.pageYOffset || document.documentElement.scrollTop || 0;
            const heroProgress = clamp(scrolled / Math.max(window.innerHeight, 1), 0, 1);

            if (heroTag) {
                heroTag.style.transform = `translate3d(0, ${heroProgress * 8}px, 0)`;
                heroTag.style.opacity = `${1 - heroProgress * 0.15}`;
            }
            if (heroTitle) {
                heroTitle.style.transform = `translate3d(0, ${heroProgress * 22}px, 0)`;
            }
            if (heroDesc) {
                heroDesc.style.transform = `translate3d(0, ${heroProgress * 14}px, 0)`;
                heroDesc.style.opacity = `${1 - heroProgress * 0.12}`;
            }
            if (bgText) {
                bgText.style.transform = `translate3d(${heroProgress * -120}px, 0, 0)`;
                bgText.style.opacity = `${Math.max(0, 0.02 * (1 - heroProgress * 1.2))}`;
            }

            if (nav) {
                if (scrolled > 50) {
                    nav.classList.add('glass', 'py-4');
                    nav.classList.remove('py-6');
                } else {
                    nav.classList.remove('glass', 'py-4');
                    nav.classList.add('py-6');
                }
            }

            parallaxImages.forEach(applyParallaxImageTransform);
            isScrollTicking = false;
        };

        const requestScrollUpdate = () => {
            if (isScrollTicking) return;
            isScrollTicking = true;
            requestAnimationFrame(updateScrollEffects);
        };

        window.addEventListener('scroll', requestScrollUpdate, { passive: true });
        window.addEventListener('resize', requestScrollUpdate, { passive: true });
        requestScrollUpdate();

        // Background blob movement is disabled to keep the website lighter.
        blobs.forEach(blob => {
            blob.style.transform = 'translate3d(0,0,0)';
        });

        // --- 2. Reveal Animation on Scroll (Observer fallback) ---
        // Jika GSAP ScrollTrigger berhasil dimuat, animasi .reveal akan ditangani oleh GSAP di bagian bawah script.
        const revealElements = document.querySelectorAll('.reveal');
        const useGsapReveal = Boolean(window.gsap && window.ScrollTrigger && !reduceMotion);

        if (!useGsapReveal) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, { threshold: 0.15 });

            revealElements.forEach(el => revealObserver.observe(el));
        }

        // --- 3. Profile Hover Effect ---
        const profileContainer = document.getElementById('profile-container');
        const profileImg = document.getElementById('profile-img');

        if (profileContainer && profileImg && !reduceMotion) {
            let profileFrame = null;
            profileContainer.addEventListener('mousemove', (e) => {
                const rect = profileContainer.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;

                if (profileFrame) cancelAnimationFrame(profileFrame);
                profileFrame = requestAnimationFrame(() => {
                    profileImg.style.transform = `scale(1.08) translate(${x * 12}px, ${y * 12}px)`;
                });
            });

            profileContainer.addEventListener('mouseleave', () => {
                profileImg.style.transform = 'scale(1.08) translate(0, 0)';
            });
        }

        // --- 4. Project Tilt Parallax ---
        if (!reduceMotion) {
            projectTiltCards.forEach(card => {
                const image = card.querySelector('.parallax-img');
                const overlay = card.querySelector('.parallax-img-container');
                let tiltFrame = null;

                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const px = (e.clientX - rect.left) / rect.width - 0.5;
                    const py = (e.clientY - rect.top) / rect.height - 0.5;

                    if (tiltFrame) cancelAnimationFrame(tiltFrame);
                    tiltFrame = requestAnimationFrame(() => {
                        const rotateY = px * 7;
                        const rotateX = py * -5;
                        card.style.transform = `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;

                        if (image) {
                            image.dataset.hoverX = String(px * -8);
                            image.dataset.hoverY = String(py * -8);
                            image.dataset.hoverScale = '1.08';
                            applyParallaxImageTransform(image);
                        }

                        if (overlay) {
                            overlay.style.boxShadow = `${px * -12}px ${py * -12}px 24px rgba(99,102,241,0.10)`;
                        }
                    });
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1200px) rotateX(0deg) rotateY(0deg) translateY(0px)';
                    if (image) {
                        image.dataset.hoverX = '0';
                        image.dataset.hoverY = '0';
                        image.dataset.hoverScale = '1.06';
                        applyParallaxImageTransform(image);
                    }
                    if (overlay) {
                        overlay.style.boxShadow = 'none';
                    }
                });
            });
        }

        // --- 5. Magnetic Buttons ---
        if (!reduceMotion) {
            magneticButtons.forEach(button => {
                let buttonFrame = null;
                button.addEventListener('mousemove', (e) => {
                    const rect = button.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;

                    if (buttonFrame) cancelAnimationFrame(buttonFrame);
                    buttonFrame = requestAnimationFrame(() => {
                        button.style.transform = `translate(${x * 6}px, ${y * 5}px)`;
                    });
                });

                button.addEventListener('mouseleave', () => {
                    button.style.transform = 'translate(0, 0)';
                });
            });
        }

        // --- 6. Mobile Menu ---
        if (menuBtn && mobileMenu) {
            const toggleMobileMenu = () => {
                const isHidden = mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', String(isHidden));
            };

            menuBtn.addEventListener('click', toggleMobileMenu);
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    menuBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // --- EvilEye Canvas Version ---
        function initEvilEyeCanvas() {
            const canvas = document.getElementById('evil-eye-canvas');
            const wrap = document.getElementById('evil-eye-wrap');
            if (!canvas || !wrap || reduceMotion) return;

            const ctx = canvas.getContext('2d');
            const config = {
                eyeColor: '#ff4d1f',
                intensity: 1.9,
                pupilSize: 0.64,
                irisWidth: 0.3,
                glowIntensity: 0.56,
                scale: 0.96,
                noiseScale: 1.3,
                pupilFollow: 1,
                flameSpeed: 1.22,
                backgroundColor: '#120404'
            };

            const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
            let width = 0;
            let height = 0;
            let dpr = 1;
            let animationFrameId;

            const hexToRgb = (hex) => {
                const normalized = hex.replace('#', '');
                return {
                    r: parseInt(normalized.slice(0, 2), 16),
                    g: parseInt(normalized.slice(2, 4), 16),
                    b: parseInt(normalized.slice(4, 6), 16)
                };
            };

            const eye = hexToRgb(config.eyeColor);
            const bg = hexToRgb(config.backgroundColor);

            const resize = () => {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                const cssWidth = wrap.clientWidth || wrap.offsetWidth || parseFloat(getComputedStyle(wrap).width) || 520;
                const cssHeight = wrap.clientHeight || wrap.offsetHeight || cssWidth;
                width = Math.max(1, Math.round(cssWidth));
                height = Math.max(1, Math.round(cssHeight));
                canvas.width = Math.round(width * dpr);
                canvas.height = Math.round(height * dpr);
                canvas.style.width = '100%';
                canvas.style.height = '100%';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            };

            const pseudoNoise = (x, y, t) => {
                return (
                    Math.sin(x * 12.9898 + y * 78.233 + t * 0.9) *
                    Math.sin(x * 4.898 + y * 37.719 + t * 1.2)
                );
            };

            const draw = (time) => {
                const t = time * 0.001 * config.flameSpeed;
                animationFrameId = requestAnimationFrame(draw);

                mouse.x += (mouse.tx - mouse.x) * 0.07;
                mouse.y += (mouse.ty - mouse.y) * 0.07;

                ctx.clearRect(0, 0, width, height);

                const cx = width / 2;
                const cy = height / 2;
                const radius = Math.min(width / 3.95, height / 2.25) * config.scale;
                const pupilX = cx + mouse.x * radius * 0.12 * config.pupilFollow;
                const pupilY = cy + mouse.y * radius * 0.12 * config.pupilFollow;

                const bgGradient = ctx.createRadialGradient(cx, cy, radius * 0.1, cx, cy, radius * 1.7);
                bgGradient.addColorStop(0, `rgba(${bg.r}, ${bg.g}, ${bg.b}, 0.035)`);
                bgGradient.addColorStop(0.45, 'rgba(99, 102, 241, 0.025)');
                bgGradient.addColorStop(1, 'rgba(0, 0, 0, 0)');
                ctx.fillStyle = bgGradient;
                ctx.beginPath();
                ctx.arc(cx, cy, radius * 1.75, 0, Math.PI * 2);
                ctx.fill();

                // Flame-like outer glow
                for (let i = 0; i < 140; i++) {
                    const angle = (i / 90) * Math.PI * 2;
                    const noise = pseudoNoise(Math.cos(angle) * config.noiseScale, Math.sin(angle) * config.noiseScale, t);
                    const flameLength = radius * (1.08 + Math.abs(noise) * 0.25);
                    const x1 = cx + Math.cos(angle) * radius * 0.72;
                    const y1 = cy + Math.sin(angle) * radius * 0.32;
                    const x2 = cx + Math.cos(angle) * flameLength;
                    const y2 = cy + Math.sin(angle) * flameLength * 0.5;

                    const alpha = 0.04 + Math.abs(noise) * 0.08 * config.intensity;
                    ctx.strokeStyle = `rgba(${eye.r}, ${eye.g}, ${eye.b}, ${alpha})`;
                    ctx.lineWidth = 2.75;
                    ctx.beginPath();
                    ctx.moveTo(x1, y1);
                    ctx.quadraticCurveTo(
                        cx + Math.cos(angle + noise * 0.2) * radius * 0.96,
                        cy + Math.sin(angle + noise * 0.2) * radius * 0.44,
                        x2,
                        y2
                    );
                    ctx.stroke();
                }

                // Eye body
                const eyeGradient = ctx.createRadialGradient(cx, cy, radius * 0.1, cx, cy, radius * 1.12);
                eyeGradient.addColorStop(0, `rgba(${eye.r}, ${eye.g}, ${eye.b}, ${0.24 * config.intensity})`);
                eyeGradient.addColorStop(0.38, `rgba(${eye.r}, ${eye.g}, ${eye.b}, ${0.18 * config.intensity})`);
                eyeGradient.addColorStop(0.72, `rgba(${eye.r}, ${eye.g}, ${eye.b}, ${0.06 * config.glowIntensity * 5})`);
                eyeGradient.addColorStop(1, 'rgba(0,0,0,0)');

                ctx.save();
                ctx.translate(cx, cy);
                ctx.scale(1.5, 0.55);
                ctx.fillStyle = eyeGradient;
                ctx.beginPath();
                ctx.arc(0, 0, radius, 0, Math.PI * 2);
                ctx.fill();

                ctx.strokeStyle = `rgba(${eye.r}, ${eye.g}, ${eye.b}, 0.72)`;
                ctx.lineWidth = 2.45;
                ctx.beginPath();
                ctx.arc(0, 0, radius * 0.82, 0, Math.PI * 2);
                ctx.stroke();

                ctx.strokeStyle = 'rgba(255,255,255,0.08)';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.arc(0, 0, radius * 0.94, 0, Math.PI * 2);
                ctx.stroke();
                ctx.restore();

                // Iris rings
                ctx.save();
                ctx.translate(cx, cy);
                ctx.scale(1, 0.78);

                const irisRadius = radius * (0.39 + config.irisWidth * 0.32);
                const irisGradient = ctx.createRadialGradient(mouse.x * 5, mouse.y * 5, irisRadius * 0.08, 0, 0, irisRadius);
                irisGradient.addColorStop(0, 'rgba(255,255,255,0.72)');
                irisGradient.addColorStop(0.12, `rgba(${eye.r}, ${eye.g}, ${eye.b}, 0.92)`);
                irisGradient.addColorStop(0.58, `rgba(${eye.r}, ${eye.g}, ${eye.b}, 0.48)`);
                irisGradient.addColorStop(1, 'rgba(0,0,0,0.4)');

                ctx.fillStyle = irisGradient;
                ctx.beginPath();
                ctx.arc(mouse.x * radius * 0.1, mouse.y * radius * 0.1, irisRadius, 0, Math.PI * 2);
                ctx.fill();

                for (let i = 0; i < 50; i++) {
                    const angle = (i / 34) * Math.PI * 2 + t * 0.18;
                    const noise = pseudoNoise(Math.cos(angle) * 2, Math.sin(angle) * 2, t);
                    ctx.strokeStyle = `rgba(255,255,255,${0.05 + Math.abs(noise) * 0.08})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(
                        Math.cos(angle) * irisRadius * 0.28 + mouse.x * radius * 0.1,
                        Math.sin(angle) * irisRadius * 0.28 + mouse.y * radius * 0.1
                    );
                    ctx.lineTo(
                        Math.cos(angle) * irisRadius * (0.86 + noise * 0.08) + mouse.x * radius * 0.1,
                        Math.sin(angle) * irisRadius * (0.86 + noise * 0.08) + mouse.y * radius * 0.1
                    );
                    ctx.stroke();
                }
                ctx.restore();

                // Pupil
                ctx.save();
                ctx.translate(pupilX, pupilY);
                ctx.scale(1, 1.35);
                ctx.fillStyle = 'rgba(0,0,0,0.88)';
                ctx.beginPath();
                ctx.arc(0, 0, radius * 0.12 * config.pupilSize + 15, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = 'rgba(255,255,255,0.7)';
                ctx.beginPath();
                ctx.arc(-radius * 0.04, -radius * 0.08, radius * 0.025, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            };

            const onMouseMove = (event) => {
                const rect = canvas.getBoundingClientRect();
                if (!rect.width || !rect.height) return;
                mouse.tx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
                mouse.ty = ((event.clientY - rect.top) / rect.height) * 2 - 1;
            };

            const onMouseLeave = () => {
                mouse.tx = 0;
                mouse.ty = 0;
            };

            let resizeFrame = null;
            const requestResize = () => {
                if (resizeFrame) cancelAnimationFrame(resizeFrame);
                resizeFrame = requestAnimationFrame(() => {
                    resize();
                    if (window.ScrollTrigger) {
                        window.ScrollTrigger.refresh();
                    }
                });
            };

            const wrapObserver = 'ResizeObserver' in window ? new ResizeObserver(requestResize) : null;
            resize();
            wrapObserver?.observe(wrap);
            window.addEventListener('resize', requestResize);
            window.addEventListener('orientationchange', requestResize);
            wrap.addEventListener('mousemove', onMouseMove);
            wrap.addEventListener('mouseleave', onMouseLeave);
            animationFrameId = requestAnimationFrame(draw);

            return () => {
                cancelAnimationFrame(animationFrameId);
                if (resizeFrame) cancelAnimationFrame(resizeFrame);
                wrapObserver?.disconnect();
                window.removeEventListener('resize', requestResize);
                window.removeEventListener('orientationchange', requestResize);
                wrap.removeEventListener('mousemove', onMouseMove);
                wrap.removeEventListener('mouseleave', onMouseLeave);
            };
        }

        initEvilEyeCanvas();


        // --- 11. Assignment Role Simulation ---
        const roleTabs = document.querySelectorAll('[data-role]');
        const adminView = document.getElementById('admin-view');
        const userView = document.getElementById('user-view');
        const uploadZone = document.getElementById('upload-zone');
        const assignmentInput = document.getElementById('assignment-files');
        const assignmentForm = document.getElementById('assignment-form');
        const assignmentTitle = document.getElementById('assignment-title');
        const assignmentDeadline = document.getElementById('assignment-deadline');
        const assignmentNote = document.getElementById('assignment-note');
        const adminAssignmentList = document.getElementById('admin-assignment-list');
        const userAssignmentList = document.getElementById('user-assignment-list') || document.getElementById('animated-assignment-list');
        const adminAssignmentCount = document.getElementById('admin-assignment-count');
        const taskTotalCount = document.getElementById('task-total-count');
        const submissionCount = document.getElementById('submission-count');
        const submissionForm = document.getElementById('submission-form');
        const studentName = document.getElementById('student-name');
        const studentId = document.getElementById('student-id');
        const submissionAssignment = document.getElementById('submission-assignment');
        const submissionFileInput = document.getElementById('submission-file');
        const submissionNote = document.getElementById('submission-note');
        const submissionList = document.getElementById('submission-list');

        let selectedAssignmentFiles = [];
        let publishedAssignments = [];
        let selectedSubmissionFile = null;
        let submittedAssignments = [];

        const setAssignmentRole = (role) => {
            roleTabs.forEach((tab) => {
                tab.classList.toggle('active', tab.dataset.role === role);
            });

            if (adminView) adminView.classList.toggle('hidden', role !== 'admin');
            if (userView) userView.classList.toggle('hidden', role !== 'user');
        };

        roleTabs.forEach((tab) => {
            tab.addEventListener('click', () => setAssignmentRole(tab.dataset.role));
        });

        const formatFileSize = (bytes) => {
            if (bytes === 0) return '0 B';
            const units = ['B', 'KB', 'MB', 'GB'];
            const index = Math.floor(Math.log(bytes) / Math.log(1024));
            return `${(bytes / Math.pow(1024, index)).toFixed(index === 0 ? 0 : 1)} ${units[index]}`;
        };

        const emptyAssignmentState = (text) => `
            <div class="rounded-2xl border border-white/10 p-5 text-center text-slate-500 text-sm">
                ${text}
            </div>
        `;

        const renderSubmissionOptions = () => {
            if (!submissionAssignment) return;

            const currentValue = submissionAssignment.value;

            if (!publishedAssignments.length) {
                submissionAssignment.innerHTML = '<option value="">Belum ada tugas</option>';
                return;
            }

            submissionAssignment.innerHTML = `
                <option value="">Pilih tugas yang akan dikumpulkan</option>
                ${publishedAssignments.map((item, index) => `<option value="${index}">${item.title}</option>`).join('')}
            `;

            if (currentValue && Number(currentValue) < publishedAssignments.length) {
                submissionAssignment.value = currentValue;
            }
        };

        const renderSubmissions = () => {
            renderSubmissionOptions();

            if (submissionCount) {
                submissionCount.textContent = submittedAssignments.length;
            }

            if (!submissionList) return;

            if (!submittedAssignments.length) {
                submissionList.innerHTML = emptyAssignmentState('Belum ada pengumpulan jawaban.');
                return;
            }

            submissionList.innerHTML = submittedAssignments.map((item) => `
                <div class="assignment-file-item">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="assignment-file-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M14 2H7C5.89543 2 5 2.89543 5 4V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V7L14 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M14 2V7H19" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-white truncate">${item.studentName}</p>
                            <p class="text-xs text-slate-500 truncate">${item.assignmentTitle} • ${item.studentId || '-'}</p>
                            <p class="text-xs text-slate-500 truncate">${item.fileName} • ${formatFileSize(item.fileSize)}</p>
                        </div>
                    </div>
                    <a class="download-button portfolio-btn btn-download" href="${item.url}" download="${item.fileName}">Lihat</a>
                </div>
            `).join('');
        };


        // --- AnimatedList HTML Version for Assignment User View ---
        const animatedAssignmentList = document.getElementById('animated-assignment-list');
        const animatedListTopGradient = document.getElementById('animated-list-top-gradient');
        const animatedListBottomGradient = document.getElementById('animated-list-bottom-gradient');
        const animatedListDetail = document.getElementById('animated-list-detail');
        let animatedSelectedIndex = -1;

        const updateAnimatedListGradients = () => {
            if (!animatedAssignmentList || !animatedListTopGradient || !animatedListBottomGradient) return;

            const { scrollTop, scrollHeight, clientHeight } = animatedAssignmentList;
            const bottomDistance = scrollHeight - (scrollTop + clientHeight);

            animatedListTopGradient.style.opacity = Math.min(scrollTop / 50, 1);
            animatedListBottomGradient.style.opacity = scrollHeight <= clientHeight ? 0 : Math.min(bottomDistance / 50, 1);
        };

        const selectAnimatedAssignment = (index) => {
            if (!publishedAssignments[index] || !animatedAssignmentList) return;

            animatedSelectedIndex = index;

            animatedAssignmentList.querySelectorAll('.animated-list-item').forEach((item) => {
                item.classList.toggle('is-selected', Number(item.dataset.index) === index);
            });

            const selected = publishedAssignments[index];

            if (animatedListDetail) {
                animatedListDetail.classList.remove('hidden');
                animatedListDetail.innerHTML = `
                    <strong class="text-white">${selected.title}</strong><br>
                    <span class="text-slate-400">${selected.note || 'Tidak ada catatan tambahan.'}</span><br>
                    <span class="text-slate-500">Deadline: ${selected.deadline || '-'}</span>
                `;
            }
        };

        const renderAnimatedAssignmentList = () => {
            if (!animatedAssignmentList) return;

            if (!publishedAssignments.length) {
                animatedAssignmentList.innerHTML = `
                    <div class="animated-list-empty">
                        Belum ada tugas yang ditambahkan.
                    </div>
                `;

                if (animatedListDetail) {
                    animatedListDetail.classList.add('hidden');
                }

                updateAnimatedListGradients();
                return;
            }

            animatedAssignmentList.innerHTML = publishedAssignments.map((item, index) => `
                <div class="animated-list-item" data-index="${index}" style="transition-delay:${Math.min(index * 60, 360)}ms">
                    <div class="animated-list-card">
                        <div class="animated-list-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M14 2H7C5.89543 2 5 2.89543 5 4V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V7L14 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M14 2V7H19" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="animated-list-title truncate">${item.title}</div>
                            <div class="animated-list-meta truncate">${item.fileName} • ${formatFileSize(item.fileSize)} • Deadline: ${item.deadline || '-'}</div>
                        </div>
                        <a class="animated-list-action" href="${item.url}" download="${item.fileName}" aria-label="Download ${item.fileName}">
                            ↓
                        </a>
                    </div>
                </div>
            `).join('');

            requestAnimationFrame(() => {
                animatedAssignmentList.querySelectorAll('.animated-list-item').forEach((item) => {
                    item.classList.add('is-visible');
                });
            });

            animatedAssignmentList.querySelectorAll('.animated-list-item').forEach((item) => {
                const index = Number(item.dataset.index);

                item.addEventListener('mouseenter', () => {
                    selectAnimatedAssignment(index);
                });

                item.addEventListener('click', (event) => {
                    if (event.target.closest('a')) return;
                    selectAnimatedAssignment(index);
                });
            });

            if (animatedSelectedIndex >= publishedAssignments.length) {
                animatedSelectedIndex = publishedAssignments.length - 1;
            }

            if (animatedSelectedIndex >= 0) {
                selectAnimatedAssignment(animatedSelectedIndex);
            }

            updateAnimatedListGradients();
        };

        if (animatedAssignmentList) {
            animatedAssignmentList.addEventListener('scroll', updateAnimatedListGradients);

            animatedAssignmentList.addEventListener('keydown', (event) => {
                if (!publishedAssignments.length) return;

                if (event.key === 'ArrowDown' || (event.key === 'Tab' && !event.shiftKey)) {
                    event.preventDefault();
                    animatedSelectedIndex = Math.min(animatedSelectedIndex + 1, publishedAssignments.length - 1);
                    selectAnimatedAssignment(animatedSelectedIndex);
                    animatedAssignmentList
                        .querySelector(`[data-index="${animatedSelectedIndex}"]`)
                        ?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }

                if (event.key === 'ArrowUp' || (event.key === 'Tab' && event.shiftKey)) {
                    event.preventDefault();
                    animatedSelectedIndex = Math.max(animatedSelectedIndex - 1, 0);
                    selectAnimatedAssignment(animatedSelectedIndex);
                    animatedAssignmentList
                        .querySelector(`[data-index="${animatedSelectedIndex}"]`)
                        ?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                }

                if (event.key === 'Enter' && animatedSelectedIndex >= 0) {
                    event.preventDefault();
                    const assignment = publishedAssignments[animatedSelectedIndex];
                    if (assignment?.url) {
                        const link = document.createElement('a');
                        link.href = assignment.url;
                        link.download = assignment.fileName;
                        link.click();
                    }
                }
            });
        }


        const renderAssignments = () => {
            if (!adminAssignmentList || !userAssignmentList || !adminAssignmentCount || !taskTotalCount) return;

            adminAssignmentCount.textContent = publishedAssignments.length;
            taskTotalCount.textContent = publishedAssignments.length;
            renderSubmissions();

            if (!publishedAssignments.length) {
                adminAssignmentList.innerHTML = emptyAssignmentState('Belum ada tugas.');
                renderAnimatedAssignmentList();
                return;
            }

            adminAssignmentList.innerHTML = publishedAssignments.map((item, index) => `
                <div class="assignment-file-item">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="assignment-file-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M14 2H7C5.89543 2 5 2.89543 5 4V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V7L14 2Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="M14 2V7H19" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-white truncate">${item.title}</p>
                            <p class="text-xs text-slate-500 truncate">${item.fileName}</p>
                        </div>
                    </div>
                    <button class="assignment-remove" type="button" data-admin-remove="${index}" aria-label="Hapus tugas">✕</button>
                </div>
            `).join('');

            userAssignmentList.innerHTML = `
                <div class="assignment-table-row assignment-table-head">
                    <div>Tugas</div>
                    <div>File</div>
                    <div>Deadline</div>
                    <div>Aksi</div>
                </div>
                ${publishedAssignments.map((item) => `
                    <div class="assignment-table-row">
                        <div class="min-w-0">
                            <h5 class="font-bold text-white truncate">${item.title}</h5>
                            <p class="text-sm text-slate-500 truncate">${item.note || 'Tidak ada catatan tambahan.'}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm text-white truncate">${item.fileName}</p>
                            <p class="text-xs text-slate-500">${formatFileSize(item.fileSize)}</p>
                        </div>
                        <div class="text-sm text-slate-500">${item.deadline || '-'}</div>
                        <a class="download-button portfolio-btn btn-download magnetic-btn" href="${item.url}" download="${item.fileName}">
                            Download
                            <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                `).join('')}
            `;

            document.querySelectorAll('[data-admin-remove]').forEach((button) => {
                button.addEventListener('click', () => {
                    const index = Number(button.dataset.adminRemove);
                    URL.revokeObjectURL(publishedAssignments[index].url);
                    publishedAssignments.splice(index, 1);
                    renderAssignments();
                });
            });
        };

        const addSelectedAssignmentFiles = (fileList) => {
            selectedAssignmentFiles = Array.from(fileList);
        };

        if (uploadZone && assignmentInput) {
            assignmentInput.addEventListener('change', () => {
                addSelectedAssignmentFiles(assignmentInput.files);
            });

            ['dragenter', 'dragover'].forEach((eventName) => {
                uploadZone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    uploadZone.classList.add('drag-over');
                });
            });

            ['dragleave', 'drop'].forEach((eventName) => {
                uploadZone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    uploadZone.classList.remove('drag-over');
                });
            });

            uploadZone.addEventListener('drop', (event) => {
                addSelectedAssignmentFiles(event.dataTransfer.files);
            });
        }

        if (assignmentForm) {
            assignmentForm.addEventListener('submit', (event) => {
                event.preventDefault();

                const title = assignmentTitle.value.trim();
                const deadline = assignmentDeadline.value;
                const note = assignmentNote.value.trim();

                if (!title) {
                    alert('Judul tugas wajib diisi.');
                    return;
                }

                if (!selectedAssignmentFiles.length) {
                    alert('Pilih minimal satu file terlebih dahulu.');
                    return;
                }

                selectedAssignmentFiles.forEach((file) => {
                    publishedAssignments.push({
                        title,
                        deadline,
                        note,
                        fileName: file.name,
                        fileSize: file.size,
                        fileType: file.type || 'unknown',
                        url: URL.createObjectURL(file)
                    });
                });

                selectedAssignmentFiles = [];
                assignmentInput.value = '';
                assignmentTitle.value = '';
                assignmentDeadline.value = '';
                assignmentNote.value = '';

                renderAssignments();
                alert('Tugas AI berhasil dipublikasikan. Mahasiswa sekarang bisa melihat, download, dan mengumpulkan jawaban.');
            });
        }

        if (submissionFileInput) {
            submissionFileInput.addEventListener('change', () => {
                selectedSubmissionFile = submissionFileInput.files?.[0] || null;
            });
        }

        if (submissionForm) {
            submissionForm.addEventListener('submit', (event) => {
                event.preventDefault();

                const name = studentName.value.trim();
                const identity = studentId.value.trim();
                const assignmentIndex = Number(submissionAssignment.value);
                const note = submissionNote.value.trim();
                const assignment = publishedAssignments[assignmentIndex];

                if (!name) {
                    alert('Nama mahasiswa wajib diisi.');
                    return;
                }

                if (!assignment) {
                    alert('Pilih tugas yang akan dikumpulkan.');
                    return;
                }

                if (!selectedSubmissionFile) {
                    alert('Pilih file jawaban terlebih dahulu.');
                    return;
                }

                submittedAssignments.push({
                    studentName: name,
                    studentId: identity,
                    assignmentTitle: assignment.title,
                    note,
                    fileName: selectedSubmissionFile.name,
                    fileSize: selectedSubmissionFile.size,
                    fileType: selectedSubmissionFile.type || 'unknown',
                    url: URL.createObjectURL(selectedSubmissionFile),
                    submittedAt: new Date().toLocaleString('id-ID')
                });

                selectedSubmissionFile = null;
                submissionForm.reset();
                renderSubmissions();
                alert('Jawaban berhasil dikumpulkan pada simulasi portal tugas AI.');
            });
        }

        renderAssignments();
        renderSubmissions();

        // --- 12. GSAP ScrollTrigger Enhancement ---
        (() => {
            const canUseGsap = Boolean(window.gsap && window.ScrollTrigger && !reduceMotion);
            if (!canUseGsap) return;

            gsap.registerPlugin(ScrollTrigger);

            // Reveal lebih halus untuk elemen yang masuk viewport.
            gsap.utils.toArray('.reveal').forEach((el, index) => {
                gsap.fromTo(
                    el,
                    {
                        autoAlpha: 0,
                        y: 54,
                        scale: 0.985,
                        filter: 'blur(8px)'
                    },
                    {
                        autoAlpha: 1,
                        y: 0,
                        scale: 1,
                        filter: 'blur(0px)',
                        duration: 0.95,
                        ease: 'power3.out',
                        delay: Math.min(index * 0.025, 0.16),
                        overwrite: 'auto',
                        scrollTrigger: {
                            trigger: el,
                            start: 'top 86%',
                            toggleActions: 'play none none reverse'
                        }
                    }
                );
            });

            // Hero terasa cinematic saat halaman mulai digulir.
            gsap.to('.hero-content', {
                yPercent: -7,
                opacity: 0.82,
                ease: 'none',
                scrollTrigger: {
                    trigger: '#home',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true
                }
            });

            // Visual evil eye ikut bergerak pelan agar tidak statis.
            gsap.to('#evil-eye-wrap', {
                yPercent: 7,
                scale: 0.95,
                opacity: 0.76,
                ease: 'none',
                scrollTrigger: {
                    trigger: '#home',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Ornamen hero bergerak berbeda kedalaman.
            gsap.utils.toArray('.hero-decoration .parallax-soft').forEach((item) => {
                const depth = Number(item.dataset.depth || 12);
                gsap.to(item, {
                    y: depth * -1.4,
                    x: depth * 0.7,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '#home',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true
                    }
                });
            });

            // Project card muncul dengan efek depth ringan.
            gsap.utils.toArray('.project-tilt').forEach((card) => {
                gsap.fromTo(
                    card,
                    {
                        autoAlpha: 0,
                        y: 72,
                        rotateX: 5,
                        transformPerspective: 1200
                    },
                    {
                        autoAlpha: 1,
                        y: 0,
                        rotateX: 0,
                        duration: 1,
                        ease: 'power3.out',
                        overwrite: 'auto',
                        scrollTrigger: {
                            trigger: card,
                            start: 'top 82%',
                            toggleActions: 'play none none reverse'
                        }
                    }
                );
            });

            // About card dan assignment section terasa punya lapisan kedalaman.
            gsap.to('#about .profile-visual-wrap', {
                y: -36,
                ease: 'none',
                scrollTrigger: {
                    trigger: '#about',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            gsap.to('#assignments .assignment-shell', {
                y: -46,
                ease: 'none',
                scrollTrigger: {
                    trigger: '#assignments',
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1
                }
            });

            // Contact card masuk lebih lembut saat mendekati akhir halaman.
            gsap.fromTo(
                '#contact .glass',
                {
                    autoAlpha: 0,
                    y: 80,
                    scale: 0.965,
                    filter: 'blur(8px)'
                },
                {
                    autoAlpha: 1,
                    y: 0,
                    scale: 1,
                    filter: 'blur(0px)',
                    duration: 1,
                    ease: 'power3.out',
                    overwrite: 'auto',
                    scrollTrigger: {
                        trigger: '#contact',
                        start: 'top 78%',
                        toggleActions: 'play none none reverse'
                    }
                }
            );

            // Pastikan kalkulasi posisi tetap akurat setelah opening loader selesai.
            const openingLoader = document.getElementById('opening-loader');
            if (openingLoader) {
                openingLoader.addEventListener('transitionend', () => ScrollTrigger.refresh(), { once: true });
            }
        })();


        // --- 13. Responsive horizontal story section ---
        (() => {
            const canUseGsap = Boolean(window.gsap && window.ScrollTrigger && !reduceMotion);
            const story = document.getElementById('cinematic-scroll');
            const pin = story?.querySelector('.cinematic-pin');
            const track = story?.querySelector('.cinematic-track');
            const panels = story ? Array.from(story.querySelectorAll('.cinematic-panel')) : [];
            const fill = story?.querySelector('.cinematic-progress-fill');
            const dots = story ? Array.from(story.querySelectorAll('.cinematic-dot')) : [];

            if (!story || !pin || !track || panels.length < 2) return;

            const setActivePanel = (progress = 0) => {
                const safeProgress = Math.min(1, Math.max(0, progress));
                const activeIndex = Math.min(panels.length - 1, Math.max(0, Math.round(safeProgress * (panels.length - 1))));

                panels.forEach((panel, index) => {
                    panel.classList.toggle('is-active', index === activeIndex);
                });

                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === activeIndex);
                });

                if (fill) {
                    fill.style.transform = `scaleX(${safeProgress})`;
                }
            };

            const resetStoryForStaticLayout = () => {
                if (canUseGsap) {
                    gsap.set(track, { clearProps: 'transform' });
                    gsap.set([
                        '#cinematic-scroll .curve-line',
                        '#cinematic-scroll .redscape-frame',
                        '#cinematic-scroll .ai-cloud',
                        '#cinematic-scroll .ai-mountain',
                        '#cinematic-scroll .data-waterfall',
                        '#cinematic-scroll .lab-screen',
                        '#cinematic-scroll .dashboard-panel'
                    ], { clearProps: 'all' });
                } else {
                    track.style.transform = '';
                }
                setActivePanel(0);
            };

            if (!canUseGsap) {
                resetStoryForStaticLayout();
                return;
            }

            const mm = gsap.matchMedia();

            mm.add('(min-width: 901px)', () => {
                resetStoryForStaticLayout();

                const getDistance = () => {
                    const scrollDistance = Math.max(0, track.scrollWidth - window.innerWidth);
                    return Math.max(window.innerHeight * (panels.length - 1), scrollDistance);
                };

                const storyTimeline = gsap.timeline({
                    scrollTrigger: {
                        trigger: story,
                        start: 'top top',
                        end: () => `+=${getDistance()}`,
                        scrub: 1,
                        pin,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                        onRefresh: (self) => setActivePanel(self.progress),
                        onUpdate: (self) => setActivePanel(self.progress)
                    }
                });

                storyTimeline.to(track, {
                    x: () => -(track.scrollWidth - window.innerWidth),
                    ease: 'none'
                });

                const sideEffects = [
                    gsap.to('#cinematic-scroll .curve-line', {
                        x: 110,
                        rotate: 2,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${window.innerHeight}`,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    }),
                    gsap.to('#cinematic-scroll .redscape-frame', {
                        scale: 1.08,
                        rotate: -1.5,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${getDistance()}`,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    }),
                    gsap.to('#cinematic-scroll .ai-cloud', {
                        x: -90,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${getDistance()}`,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    }),
                    gsap.to('#cinematic-scroll .ai-mountain', {
                        x: -70,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${getDistance()}`,
                            scrub: 1.2,
                            invalidateOnRefresh: true
                        }
                    }),
                    gsap.to('#cinematic-scroll .data-waterfall', {
                        yPercent: -8,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${getDistance()}`,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    }),
                    gsap.to('#cinematic-scroll .lab-screen, #cinematic-scroll .dashboard-panel', {
                        y: -26,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: story,
                            start: 'top top',
                            end: () => `+=${getDistance()}`,
                            scrub: 1,
                            invalidateOnRefresh: true
                        }
                    })
                ];

                setActivePanel(0);

                return () => {
                    storyTimeline.scrollTrigger?.kill();
                    storyTimeline.kill();
                    sideEffects.forEach((effect) => {
                        effect.scrollTrigger?.kill();
                        effect.kill();
                    });
                    resetStoryForStaticLayout();
                };
            });

            mm.add('(max-width: 900px)', () => {
                resetStoryForStaticLayout();
                return () => resetStoryForStaticLayout();
            });

            let refreshTimer = null;
            const safeRefresh = () => {
                clearTimeout(refreshTimer);
                refreshTimer = setTimeout(() => {
                    ScrollTrigger.refresh();
                    resetStoryForStaticLayout();
                }, 180);
            };

            window.addEventListener('resize', safeRefresh);
            window.addEventListener('orientationchange', safeRefresh);

            setActivePanel(0);
        })();

        // --- 14. Camera AI Page + hand gesture particles ---
        (() => {
            const device = document.getElementById('camera-device');
            const video = document.getElementById('ai-camera-video');
            const snapshotCanvas = document.getElementById('camera-snapshot');
            const statusText = document.getElementById('camera-status');
            const liveLabel = document.getElementById('camera-live-label');
            const startBtn = document.getElementById('camera-start-btn');
            const stopBtn = document.getElementById('camera-stop-btn');
            const captureBtn = document.getElementById('camera-capture-btn');
            const canvas = document.getElementById('camera-particle-canvas');
            const stage = document.getElementById('camera-ai');

            if (!device || !video || !statusText || !startBtn || !stopBtn || !captureBtn || !canvas || !stage) return;

            const ctx = canvas.getContext('2d');
            let cameraStream = null;
            let gestureRaf = null;
            let particleRaf = null;
            let handsReady = false;
            let handsModel = null;
            let running = false;
            let width = 0;
            let height = 0;
            let dpr = 1;
            const particleCount = window.innerWidth < 768 ? 280 : 520;
            let particles = [];
            let gestureCount = 0;
            let gestureLabel = 'Siaga';
            let handVisible = false;
            let smoothHandX = 0;
            let smoothHandY = 0;
            let handTargetX = 0;
            let handTargetY = 0;
            let currentMode = -1;
            let staticBasePoints = [];
            let staticScale = 1;
            let lastMode = null;
            let lastStatusMessage = '';
            let stageVisible = true;
            let lastStatusRender = '';
            let lastLabelRender = '';
            let previousMode = -1;
            let modeTransitionStart = 0;
            const transitionDuration = 780;
            let gestureHoldMode = 5;
            let gestureHistory = [];
            let noHandFrames = 0;

            const MODE_INFO = {
                '-1': 'SIAGA',
                0: 'GALAXY',
                1: 'GUYS',
                2: 'J2023',
                4: 'LOVE',
                5: 'HALO',
                3: 'TIDAK DIPAKAI'
            };

            const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

            const setCameraStatus = (message, active = false) => {
                lastStatusMessage = message;
                const suffix = active ? ` Gestur aktif: ${gestureCount} · ${gestureLabel}.` : '';
                const renderedStatus = `${message}${suffix}`;
                const renderedLabel = active ? `Online · ${gestureLabel}` : 'Offline';

                if (lastStatusRender !== renderedStatus) {
                    statusText.textContent = renderedStatus;
                    lastStatusRender = renderedStatus;
                }

                device.classList.toggle('camera-on', active);

                if (liveLabel && lastLabelRender !== renderedLabel) {
                    liveLabel.textContent = renderedLabel;
                    lastLabelRender = renderedLabel;
                }
            };

            const resizeCanvas = () => {
                const rect = canvas.getBoundingClientRect();
                width = Math.max(1, Math.floor(rect.width));
                height = Math.max(1, Math.floor(rect.height));
                dpr = Math.min(window.devicePixelRatio || 1, 1.5);
                canvas.width = width * dpr;
                canvas.height = height * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                if (!smoothHandX) {
                    smoothHandX = width * 0.66;
                    smoothHandY = height * 0.52;
                    handTargetX = smoothHandX;
                    handTargetY = smoothHandY;
                }
                particles = Array.from({ length: particleCount }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: 0,
                    vy: 0,
                    size: Math.random() * 1.35 + 1.15,
                    alpha: Math.random() * 0.26 + 0.72,
                    seed: Math.random() * Math.PI * 2,
                    orbitScale: Math.random() * 0.8 + 0.2,
                    px: 0,
                    py: 0,
                    color: ['rgba(255,247,237,0.95)', 'rgba(253,186,116,0.92)', 'rgba(239,68,68,0.82)'][Math.floor(Math.random() * 3)]
                })).map((p) => ({ ...p, px: p.x, py: p.y }));
                rebuildModeTargets(currentMode);
            };

            const getDynamicCenter = () => {
                const fallbackX = width * 0.66;
                const fallbackY = height * 0.52;
                handTargetX = handVisible ? clamp(handTargetX, width * 0.18, width * 0.86) : fallbackX;
                handTargetY = handVisible ? clamp(handTargetY, height * 0.22, height * 0.78) : fallbackY;
                smoothHandX += (handTargetX - smoothHandX) * 0.56;
                smoothHandY += (handTargetY - smoothHandY) * 0.56;
                return { x: smoothHandX || fallbackX, y: smoothHandY || fallbackY };
            };

            const createTextBasePoints = (text) => {
                const off = document.createElement('canvas');
                const offCtx = off.getContext('2d');
                off.width = Math.max(width, 1);
                off.height = Math.max(height, 1);
                const fontSize = Math.max(34, Math.min(width / Math.max(text.length * 0.64, 3.0), height * 0.18));
                offCtx.clearRect(0, 0, off.width, off.height);
                offCtx.font = `900 ${fontSize}px Plus Jakarta Sans, sans-serif`;
                offCtx.textAlign = 'center';
                offCtx.textBaseline = 'middle';
                offCtx.fillStyle = '#ffffff';
                offCtx.fillText(text, off.width / 2, off.height / 2);
                const data = offCtx.getImageData(0, 0, off.width, off.height).data;
                const step = window.innerWidth < 768 ? 6 : 4;
                const points = [];
                for (let y = 0; y < off.height; y += step) {
                    for (let x = 0; x < off.width; x += step) {
                        const index = (y * off.width + x) * 4 + 3;
                        if (data[index] > 100) {
                            points.push({ x: x - off.width / 2, y: y - off.height / 2 });
                        }
                    }
                }
                const maxX = points.reduce((m, p) => Math.max(m, Math.abs(p.x)), 1);
                const maxY = points.reduce((m, p) => Math.max(m, Math.abs(p.y)), 1);
                const scale = Math.min((width * 0.42) / maxX, (height * 0.30) / maxY, 1.2);
                staticScale = scale;
                return points;
            };

            const createHeartBasePoints = () => {
                const points = [];
                for (let t = 0; t < Math.PI * 2; t += 0.02) {
                    const x = 16 * Math.pow(Math.sin(t), 3);
                    const y = -(13 * Math.cos(t) - 5 * Math.cos(2 * t) - 2 * Math.cos(3 * t) - Math.cos(4 * t));
                    points.push({ x: x * 6.6, y: y * 6.6 });
                }
                const maxX = points.reduce((m, p) => Math.max(m, Math.abs(p.x)), 1);
                const maxY = points.reduce((m, p) => Math.max(m, Math.abs(p.y)), 1);
                staticScale = Math.min((width * 0.25) / maxX, (height * 0.25) / maxY, 1.1);
                return points;
            };

            const rebuildModeTargets = (mode) => {
                currentMode = mode;
                if (mode === -1 || mode === 0) {
                    staticBasePoints = [];
                    staticScale = 1;
                }
                if (mode === 1) staticBasePoints = createTextBasePoints('GUYS');
                if (mode === 2) staticBasePoints = createTextBasePoints('J2023');
                                if (mode === 4) staticBasePoints = createHeartBasePoints();
                if (mode === 5) staticBasePoints = createTextBasePoints('HALO');
            };

            const getStaticTarget = (particleIndex, center) => {
                const point = staticBasePoints[particleIndex % staticBasePoints.length] || { x: 0, y: 0 };
                return {
                    x: center.x + point.x * staticScale,
                    y: center.y + point.y * staticScale
                };
            };


            const easeOutCubic = (t) => 1 - Math.pow(1 - clamp(t, 0, 1), 3);
            const easeInOutSine = (t) => -(Math.cos(Math.PI * clamp(t, 0, 1)) - 1) / 2;

            const getGalaxyTarget = (particle, index, center, time) => {
                const orbitRadius = (0.18 + particle.orbitScale * 0.92) * Math.min(width, height) * 0.22;
                const arm = index % 4;
                const armOffset = arm * ((Math.PI * 2) / 4);
                const swirl = particle.orbitScale * 2.25;
                const angle = particle.seed + time * 0.0034 + armOffset + swirl;
                return {
                    x: center.x + Math.cos(angle) * orbitRadius,
                    y: center.y + Math.sin(angle) * orbitRadius * 0.64
                };
            };


            const getScatterTarget = (particle, time) => {
                const wanderX = (Math.sin(time * 0.00085 + particle.seed * 5.4) * 0.5 + 0.5) * width;
                const wanderY = (Math.cos(time * 0.00105 + particle.seed * 6.1) * 0.5 + 0.5) * height;
                return {
                    x: wanderX,
                    y: wanderY
                };
            };

            const getModeTarget = (mode, particle, index, center, time) => {
                if (mode === -1) {
                    return getScatterTarget(particle, time);
                }
                if (mode === 0) {
                    return getGalaxyTarget(particle, index, center, time);
                }
                const jitterX = Math.sin(time * 0.003 + particle.seed * 8.0) * (1.8 + particle.orbitScale * 3.2);
                const jitterY = Math.cos(time * 0.0034 + particle.seed * 6.0) * (1.8 + particle.orbitScale * 3.2);
                const target = getStaticTarget(index, center);
                return {
                    x: target.x + jitterX,
                    y: target.y + jitterY
                };
            };

            const drawBackgroundWave = (time, center) => {
                const pulse = Math.sin(time * 0.0023) * 0.5 + 0.5;
                const grad = ctx.createLinearGradient(0, center.y, width, center.y);
                grad.addColorStop(0, 'rgba(249, 115, 22, 0)');
                grad.addColorStop(0.5, `rgba(249, 115, 22, ${0.15 + pulse * 0.12})`);
                grad.addColorStop(1, 'rgba(249, 115, 22, 0)');
                ctx.strokeStyle = grad;
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                for (let x = 0; x <= width; x += 16) {
                    const y = center.y + Math.sin(x * 0.025 + time * 0.0045) * 10;
                    if (x === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                ctx.stroke();
            };

            const drawParticles = (time) => {
                if (!stageVisible) {
                    particleRaf = requestAnimationFrame(drawParticles);
                    return;
                }
                ctx.fillStyle = 'rgba(5, 1, 1, 0.16)';
                ctx.fillRect(0, 0, width, height);
                const center = getDynamicCenter();
                drawBackgroundWave(time, center);

                if (currentMode !== lastMode) {
                    rebuildModeTargets(currentMode);
                    lastMode = currentMode;
                }

                const rawTransition = modeTransitionStart ? Math.min(1, (time - modeTransitionStart) / transitionDuration) : 1;
                const transitionProgress = easeInOutSine(rawTransition);
                const transitionActive = rawTransition < 1 && previousMode !== currentMode;

                const galaxyBlend = currentMode === 0
                    ? 1
                    : previousMode === 0 && transitionActive
                        ? 1 - transitionProgress
                        : 0;

                if (galaxyBlend > 0.001) {
                    const glow = ctx.createRadialGradient(center.x, center.y, 0, center.x, center.y, Math.min(width, height) * 0.34);
                    glow.addColorStop(0, `rgba(255, 244, 232, ${0.34 * galaxyBlend})`);
                    glow.addColorStop(0.10, `rgba(254, 215, 170, ${0.30 * galaxyBlend})`);
                    glow.addColorStop(0.28, `rgba(251, 146, 60, ${0.22 * galaxyBlend})`);
                    glow.addColorStop(0.52, `rgba(249, 115, 22, ${0.15 * galaxyBlend})`);
                    glow.addColorStop(0.78, `rgba(239, 68, 68, ${0.10 * galaxyBlend})`);
                    glow.addColorStop(1, 'rgba(249, 115, 22, 0)');
                    ctx.fillStyle = glow;
                    ctx.beginPath();
                    ctx.arc(center.x, center.y, Math.min(width, height) * 0.34, 0, Math.PI * 2);
                    ctx.fill();

                    const coreGlow = ctx.createRadialGradient(center.x, center.y, 0, center.x, center.y, Math.min(width, height) * 0.06);
                    coreGlow.addColorStop(0, `rgba(255,255,255,${0.95 * galaxyBlend})`);
                    coreGlow.addColorStop(0.35, `rgba(255,237,213,${0.68 * galaxyBlend})`);
                    coreGlow.addColorStop(1, 'rgba(251,146,60,0)');
                    ctx.fillStyle = coreGlow;
                    ctx.beginPath();
                    ctx.arc(center.x, center.y, Math.min(width, height) * 0.06, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.globalAlpha = 1;
                }

                particles.forEach((particle, index) => {
                    particle.px = particle.x;
                    particle.py = particle.y;

                    const target = getModeTarget(currentMode, particle, index, center, time);
                    let tx = target.x;
                    let ty = target.y;

                    if (transitionActive) {
                        const fromTarget = getModeTarget(previousMode, particle, index, center, time);
                        tx = fromTarget.x + (target.x - fromTarget.x) * transitionProgress;
                        ty = fromTarget.y + (target.y - fromTarget.y) * transitionProgress;
                    }

                    const attract = currentMode === -1 ? 0.028 : currentMode === 0 ? 0.062 : 0.082;
                    const damping = currentMode === -1 ? 0.92 : currentMode === 0 ? 0.82 : 0.81;
                    particle.vx += (tx - particle.x) * attract;
                    particle.vy += (ty - particle.y) * attract;
                    particle.vx *= damping;
                    particle.vy *= damping;
                    particle.x += particle.vx;
                    particle.y += particle.vy;

                    ctx.globalAlpha = particle.alpha * 0.24;
                    ctx.strokeStyle = currentMode === 0 || (transitionActive && previousMode === 0) ? ['rgba(255,247,237,0.96)','rgba(253,186,116,0.92)','rgba(249,115,22,0.88)','rgba(239,68,68,0.82)'][index % 4] : particle.color;
                    ctx.lineWidth = Math.max(1.05, particle.size * 0.9);
                    ctx.beginPath();
                    ctx.moveTo(particle.px, particle.py);
                    ctx.lineTo(particle.x, particle.y);
                    ctx.stroke();

                    const glowRadius = particle.size * 2.1;
                    ctx.globalAlpha = particle.alpha * 0.18;
                    ctx.fillStyle = currentMode === 0 || (transitionActive && previousMode === 0) ? ['rgba(255,247,237,0.96)','rgba(253,186,116,0.92)','rgba(249,115,22,0.88)','rgba(239,68,68,0.82)'][index % 4] : particle.color;
                    ctx.beginPath();
                    ctx.arc(particle.x, particle.y, glowRadius, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.globalAlpha = particle.alpha;
                    ctx.fillStyle = currentMode === 0 || (transitionActive && previousMode === 0) ? ['rgba(255,247,237,0.96)','rgba(253,186,116,0.92)','rgba(249,115,22,0.88)','rgba(239,68,68,0.82)'][index % 4] : particle.color;
                    ctx.beginPath();
                    ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
                    ctx.fill();
                });

                ctx.globalAlpha = 1;
                particleRaf = requestAnimationFrame(drawParticles);
            };


            const getMajorityGesture = () => {
                if (!gestureHistory.length) return -1;
                const counts = new Map();
                gestureHistory.forEach((value) => counts.set(value, (counts.get(value) || 0) + 1));
                let winner = gestureHistory[gestureHistory.length - 1];
                let best = 0;
                counts.forEach((value, key) => {
                    if (value > best) {
                        best = value;
                        winner = key;
                    }
                });
                return best >= 4 ? winner : null;
            };

            const classifyGesture = (landmarks, handednessLabel = 'Right') => {
                const extended = (tip, pip, mcp) => landmarks[tip].y < landmarks[pip].y - 0.035 && landmarks[pip].y < landmarks[mcp].y - 0.005;
                const curled = (tip, pip) => landmarks[tip].y > landmarks[pip].y - 0.005;
                const indexOpen = extended(8, 6, 5);
                const middleOpen = extended(12, 10, 9);
                const ringOpen = extended(16, 14, 13);
                const pinkyOpen = extended(20, 18, 17);

                const thumbTip = landmarks[4];
                const thumbIp = landmarks[3];
                const thumbMcp = landmarks[2];
                const thumbOpen = handednessLabel === 'Right'
                    ? thumbTip.x < thumbIp.x - 0.035 && thumbIp.x < thumbMcp.x - 0.005
                    : thumbTip.x > thumbIp.x + 0.035 && thumbIp.x > thumbMcp.x + 0.005;
                const thumbFolded = handednessLabel === 'Right'
                    ? thumbTip.x > thumbIp.x - 0.005
                    : thumbTip.x < thumbIp.x + 0.005;

                const openCount = [indexOpen, middleOpen, ringOpen, pinkyOpen, thumbOpen].filter(Boolean).length;
                const allCurled = curled(8, 6) && curled(12, 10) && curled(16, 14) && curled(20, 18);

                if (allCurled && thumbFolded) return 0;
                if (indexOpen && !middleOpen && !ringOpen && !pinkyOpen && !thumbOpen) return 1;
                if (indexOpen && middleOpen && !ringOpen && !pinkyOpen) return 2;
                if (indexOpen && middleOpen && ringOpen && !pinkyOpen) return 3;
                if (indexOpen && middleOpen && ringOpen && pinkyOpen && !thumbOpen) return 4;
                if (openCount >= 5 || (indexOpen && middleOpen && ringOpen && pinkyOpen && thumbOpen)) return 5;
                if (openCount === 0) return 0;
                return openCount;
            };

            const updateGestureState = (count) => {
                const rawCount = Number.isFinite(count) ? count : -1;

                if (rawCount === -1) {
                    const nextMode = -1;
                    const nextLabel = MODE_INFO['-1'];
                    const hasChanged = nextMode !== currentMode || gestureLabel !== nextLabel;
                    gestureCount = 0;
                    gestureLabel = nextLabel;
                    if (hasChanged) {
                        previousMode = currentMode;
                        currentMode = nextMode;
                        lastMode = null;
                        modeTransitionStart = performance.now();
                    }
                    setCameraStatus('Kamera aktif. Partikel masih bebas. Tunjukkan gestur tangan agar partikel membentuk pola.', true);
                    return;
                }

                if (rawCount === 3) {
                    gestureCount = 3;
                    gestureLabel = MODE_INFO[3];
                    setCameraStatus('Gestur 3 jari tidak dipakai. Coba mengepal, 1, 2, 4, atau 5 jari.', true);
                    return;
                }

                const nextMode = rawCount === 0 ? 0 : rawCount;
                const nextLabel = MODE_INFO[nextMode] || MODE_INFO[gestureHoldMode] || 'HALO';
                const hasChanged = nextMode !== currentMode || rawCount !== gestureCount || nextLabel !== gestureLabel;

                gestureCount = rawCount;
                gestureLabel = nextLabel;
                gestureHoldMode = nextMode;

                if (hasChanged) {
                    previousMode = currentMode;
                    currentMode = nextMode;
                    lastMode = null;
                    modeTransitionStart = performance.now();
                }

                setCameraStatus(lastStatusMessage || 'Kamera aktif. Preview sudah tersambung ke halaman ini.', true);
            };

            const handleHandResults = (results) => {
                if (!results || !results.multiHandLandmarks || !results.multiHandLandmarks.length) {
                    handVisible = false;
                    noHandFrames += 1;
                    gestureHistory = [];
                    if (noHandFrames >= 2) {
                        updateGestureState(-1);
                    }
                    return;
                }

                noHandFrames = 0;
                const landmarks = results.multiHandLandmarks[0];
                const handedness = results.multiHandedness?.[0]?.label || 'Right';
                const palm = [0, 5, 9, 13, 17].reduce((acc, index) => ({
                    x: acc.x + landmarks[index].x,
                    y: acc.y + landmarks[index].y
                }), { x: 0, y: 0 });
                handTargetX = width - (palm.x / 5) * width;
                handTargetY = (palm.y / 5) * height;
                handVisible = true;

                const classified = classifyGesture(landmarks, handedness);
                gestureHistory.push(classified);
                if (gestureHistory.length > 7) gestureHistory.shift();
                const stableGesture = getMajorityGesture();
                if (stableGesture !== null) {
                    updateGestureState(stableGesture);
                }
            };

            const initHands = async () => {
                if (handsReady) return true;
                if (!window.Hands) {
                    setCameraStatus('Library gestur tangan belum termuat. Pastikan koneksi internet aktif.', false);
                    return false;
                }
                handsModel = new window.Hands({
                    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`
                });
                handsModel.setOptions({
                    maxNumHands: 1,
                    modelComplexity: 0,
                    minDetectionConfidence: 0.55,
                    minTrackingConfidence: 0.55
                });
                handsModel.onResults(handleHandResults);
                handsReady = true;
                return true;
            };

            const runGestureLoop = async () => {
                if (!running || !cameraStream || !handsModel) return;
                try {
                    if (video.readyState >= 2) {
                        await handsModel.send({ image: video });
                    }
                } catch (error) {
                    // Keep loop alive even if one frame fails.
                }
                gestureRaf = requestAnimationFrame(runGestureLoop);
            };

            const startCamera = async () => {
                try {
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        setCameraStatus('Browser ini belum mendukung akses kamera. Gunakan Chrome, Edge, atau browser modern lain.');
                        return;
                    }
                    if (cameraStream) {
                        setCameraStatus('Kamera sudah aktif.', true);
                        return;
                    }
                    const handsOk = await initHands();
                    if (!handsOk) return;

                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: 'user',
                            width: { ideal: 480 },
                            height: { ideal: 360 }
                        },
                        audio: false
                    });
                    video.srcObject = cameraStream;
                    await video.play();
                    running = true;
                    handVisible = false;
                    gestureHistory = [];
                    noHandFrames = 0;
                    updateGestureState(-1);
                    modeTransitionStart = performance.now();
                    setCameraStatus('Kamera aktif. Partikel masih berantakan. Arahkan tangan ke kamera untuk memunculkan gestur. Gunakan mengepal = GALAXY, 1 GUYS, 2 J2023, 4 LOVE, 5 HALO. Gestur 3 jari tidak dipakai.', true);
                    cancelAnimationFrame(gestureRaf);
                    gestureRaf = requestAnimationFrame(runGestureLoop);
                } catch (error) {
                    let message = 'Kamera belum bisa diaktifkan. Pastikan izin kamera sudah diberikan.';
                    if (error && error.name === 'NotAllowedError') message = 'Akses kamera ditolak. Izinkan kamera dari pengaturan browser, lalu coba lagi.';
                    if (error && error.name === 'NotFoundError') message = 'Kamera tidak ditemukan di perangkat ini.';
                    if (location.protocol !== 'https:' && location.hostname !== 'localhost' && location.protocol !== 'file:') {
                        message += ' Untuk hasil stabil, jalankan melalui localhost atau HTTPS.';
                    }
                    setCameraStatus(message, false);
                }
            };

            const stopCamera = () => {
                running = false;
                cancelAnimationFrame(gestureRaf);
                if (cameraStream) {
                    cameraStream.getTracks().forEach((track) => track.stop());
                    cameraStream = null;
                }
                video.srcObject = null;
                handVisible = false;
                gestureCount = 0;
                gestureLabel = 'Siaga';
                currentMode = -1;
                previousMode = -1;
                gestureHistory = [];
                setCameraStatus('Kamera dimatikan.', false);
            };

            const captureCamera = () => {
                if (!cameraStream || !snapshotCanvas) {
                    setCameraStatus('Aktifkan kamera terlebih dahulu sebelum mengambil foto.', false);
                    return;
                }
                const widthSnap = video.videoWidth || 1280;
                const heightSnap = video.videoHeight || 720;
                snapshotCanvas.width = widthSnap;
                snapshotCanvas.height = heightSnap;
                const snapCtx = snapshotCanvas.getContext('2d');
                snapCtx.save();
                snapCtx.translate(widthSnap, 0);
                snapCtx.scale(-1, 1);
                snapCtx.drawImage(video, 0, 0, widthSnap, heightSnap);
                snapCtx.restore();
                const link = document.createElement('a');
                link.download = 'kamera-ai-gesture-halo.png';
                link.href = snapshotCanvas.toDataURL('image/png');
                link.click();
                setCameraStatus('Foto berhasil diambil dan diunduh.', true);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    stageVisible = entry.isIntersecting;
                });
            }, { threshold: 0.12 });
            observer.observe(stage);

            window.addEventListener('resize', resizeCanvas);
            startBtn.addEventListener('click', startCamera);
            stopBtn.addEventListener('click', stopCamera);
            captureBtn.addEventListener('click', captureCamera);
            resizeCanvas();
            setCameraStatus('Kamera belum aktif. Tekan tombol aktifkan kamera. Sebelum ada gestur, partikel akan tetap berantakan. Gestur: mengepal = GALAXY, 1 GUYS, 2 J2023, 4 LOVE, 5 HALO. Gestur 3 jari tidak dipakai.', false);
            particleRaf = requestAnimationFrame(drawParticles);
        })();


        // --- 15. Layout refresh guard for inspect/devtools resize ---
        (() => {
            let layoutRefreshTimer = null;
            const refreshLayout = () => {
                clearTimeout(layoutRefreshTimer);
                layoutRefreshTimer = setTimeout(() => {
                    if (window.ScrollTrigger) ScrollTrigger.refresh();
                    window.dispatchEvent(new Event('portfolio:layout-refresh'));
                }, 220);
            };

            window.addEventListener('resize', refreshLayout);
            window.addEventListener('orientationchange', refreshLayout);
        })();


    </script>
</body>
</html>