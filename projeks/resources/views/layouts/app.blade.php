<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3ffe9">
    <title>@yield('title', 'GoGreen')</title>

    <style>
        :root {
            --green: #278b45;
            --green-dark: #176b34;
            --green-light: #e5f8d7;
            --lime: #c9f36a;
            --yellow: #fff4a8;
            --white: #ffffff;
            --text: #203c2a;
            --muted: #6c7d70;
            --border: #dcebd9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            min-height: 100vh;
            background: #f7fff2;
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        /* NAVBAR TEMPLATE */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .95);
            border-bottom: 1px solid #e5efdf;
            backdrop-filter: blur(12px);
        }

        .nav-inner {
            max-width: 1180px;
            min-height: 78px;
            margin: auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--green-dark);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 15px;
            background: var(--lime);
            display: grid;
            place-items: center;
            font-size: 25px;
        }

        .brand span span {
            color: #88bc36;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: #516556;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--green);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }


        /* WIDGET JAM DAN HARI */
        .time-chip {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-left: -10px;
            padding: 6px 16px 6px 7px;
            background: linear-gradient(135deg, #ffffff, var(--green-light));
            border: 1px solid #cfe8c0;
            border-radius: 16px;
            box-shadow: 0 6px 18px #278b4515;
            line-height: 1.2;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .time-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--lime);
            font-size: 21px;
        }

        .time-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .time-date {
            color: var(--muted);
            font-size: 11.5px;
            font-weight: 600;
        }

        .time-date strong {
            color: var(--green-dark);
            font-weight: 800;
        }

        .time-clock {
            display: flex;
            align-items: baseline;
            gap: 5px;
            color: var(--text);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .3px;
            font-variant-numeric: tabular-nums;
        }

        .time-clock .colon {
            font-style: normal;
            animation: blink 1s steps(1, end) infinite;
        }

        .time-clock .sec {
            color: var(--green);
            font-size: 15px;
        }

        .time-zone {
            align-self: center;
            padding: 2px 7px;
            border-radius: 20px;
            background: var(--green);
            color: white;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        @keyframes blink {
            50% { opacity: .25; }
        }

        .btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 21px;
            border: 0;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-outline {
            color: var(--green-dark);
            background: white;
            border: 1px solid #cfe5c9;
        }

        .btn-primary {
            color: white;
            background: var(--green);
            box-shadow: 0 5px 15px #278b4520;
        }

        .btn-primary:hover {
            background: var(--green-dark);
        }

        .btn-lime {
            background: var(--lime);
            color: #294522;
        }

        .menu-toggle {
            display: none;
            width: 43px;
            height: 43px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            color: var(--green-dark);
            font-size: 24px;
            cursor: pointer;
        }

        /* KOMPONEN UMUM */
        .container {
            width: min(1180px, calc(100% - 48px));
            margin-inline: auto;
        }

        .section {
            padding: 90px 0;
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 30px;
            background: var(--green-light);
            color: var(--green-dark);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .section-heading h2 {
            margin: 15px 0 12px;
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.2;
        }

        .section-heading p {
            color: var(--muted);
            line-height: 1.8;
        }

        /* LANDING PAGE */
        .hero {
            overflow: hidden;
            padding: 70px 0 85px;
            background:
                radial-gradient(circle at 85% 20%, #e4f8b8 0, transparent 25%),
                linear-gradient(135deg, #f7fff2, #effbe4);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            align-items: center;
            gap: 55px;
        }

        .hero h1 {
            margin: 23px 0;
            font-size: clamp(39px, 5.2vw, 66px);
            line-height: 1.08;
            letter-spacing: -2.5px;
        }

        .hero h1 span {
            color: var(--green);
        }

        .hero-description {
            max-width: 540px;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 28px;
        }

        .hero-note {
            margin-top: 25px;
            color: #617563;
            font-size: 13px;
        }

        .hero-visual {
            position: relative;
            min-height: 400px;
            display: grid;
            place-items: center;
        }

        .plant-card {
            width: min(100%, 430px);
            min-height: 370px;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden;
            border: 8px solid white;
            border-radius: 38px;
            background: linear-gradient(145deg, #d8f5b8, #a8df8c);
            box-shadow: 0 25px 65px #387b3220;
        }

        .plant-card::before,
        .plant-card::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: #ffffff35;
        }

        .plant-card::before {
            top: -70px;
            right: -45px;
        }

        .plant-card::after {
            bottom: -100px;
            left: -50px;
        }

        .plant-emoji {
            z-index: 1;
            font-size: clamp(120px, 17vw, 190px);
            filter: drop-shadow(0 15px 10px #2c6b2530);
            animation: float 4s ease-in-out infinite;
        }

        .floating-card {
            position: absolute;
            z-index: 2;
            padding: 14px 18px;
            background: white;
            border: 1px solid #e5f1de;
            border-radius: 16px;
            box-shadow: 0 10px 30px #274c2512;
            font-size: 13px;
            font-weight: 750;
        }

        .floating-one {
            top: 36px;
            left: -12px;
        }

        .floating-two {
            bottom: 35px;
            right: -12px;
        }

        .floating-card small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-weight: 500;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .benefit-card {
            padding: 30px;
            background: white;
            border: 1px solid #e3efde;
            border-radius: 22px;
            transition: .25s;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px #376a2810;
        }

        .benefit-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            background: #effadd;
            border-radius: 16px;
            font-size: 27px;
        }

        .benefit-card h3 {
            margin: 19px 0 10px;
            font-size: 19px;
        }

        .benefit-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .product-card {
            overflow: hidden;
            background: white;
            border: 1px solid #e3efde;
            border-radius: 22px;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px #376a2812;
        }

        .product-art {
            min-height: 205px;
            display: grid;
            place-items: center;
            background: #e9f8db;
            font-size: 82px;
        }

        .product-card:nth-child(2) .product-art {
            background: #fff3c9;
        }

        .product-card:nth-child(3) .product-art {
            background: #e0f4ec;
        }

        .product-info {
            padding: 23px;
        }

        .product-info h3 {
            margin-bottom: 8px;
        }

        .product-info p {
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .product-link {
            color: var(--green);
            font-size: 14px;
            font-weight: 800;
        }

        .cta {
            padding: 52px;
            border-radius: 30px;
            background: linear-gradient(120deg, #d9f5a8, #effbdc);
            text-align: center;
        }

        .cta h2 {
            margin-bottom: 12px;
            font-size: clamp(27px, 4vw, 39px);
        }

        .cta p {
            margin-bottom: 23px;
            color: #5b7055;
            line-height: 1.8;
        }

        /* LOGIN DAN REGISTER */
        .auth-section {
            min-height: calc(100vh - 150px);
            padding: 48px 20px 65px;
            display: grid;
            place-items: center;
            background:
                radial-gradient(circle at 10% 20%, #e2f6be 0, transparent 30%),
                radial-gradient(circle at 90% 80%, #fff0b8 0, transparent 28%),
                #f7fff2;
        }

        .auth-card {
            width: 100%;
            max-width: 450px;
            padding: 36px;
            background: white;
            border: 1px solid #e2eedc;
            border-radius: 26px;
            box-shadow: 0 18px 55px #3e71351a;
        }

        .auth-logo {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 21px;
            background: var(--lime);
            font-size: 32px;
        }

        .auth-card h1 {
            text-align: center;
            font-size: 30px;
            color: var(--green-dark);
        }

        .auth-subtitle {
            margin: 10px 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
        }

        .input-group input {
            width: 100%;
            min-height: 48px;
            padding: 13px 14px;
            border: 1px solid #d9e7d4;
            border-radius: 12px;
            background: #fbfef9;
            color: var(--text);
            outline: none;
            transition: .2s;
        }

        .input-group input:focus {
            border-color: #64ae55;
            box-shadow: 0 0 0 4px #8bd77320;
            background: white;
        }

        .input-group input::placeholder {
            color: #9aa99a;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 8px 0 22px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .terms input {
            margin-top: 4px;
            accent-color: var(--green);
        }

        .text-link {
            color: var(--green);
            font-weight: 750;
        }

        .text-link:hover {
            text-decoration: underline;
        }

        .auth-submit {
            width: 100%;
            min-height: 49px;
            border: 0;
            border-radius: 12px;
            background: var(--green);
            color: white;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .auth-submit:hover {
            background: var(--green-dark);
            transform: translateY(-1px);
        }

        .auth-bottom {
            margin-top: 23px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        .form-message {
            display: none;
            margin-bottom: 17px;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-message.error {
            display: block;
            color: #9b2828;
            background: #fff0ed;
            border: 1px solid #ffd6ce;
        }

        .form-message.success {
            display: block;
            color: #176b34;
            background: #effbe9;
            border: 1px solid #cce9be;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 76px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            padding: 5px;
            border: 0;
            background: transparent;
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        /* FOOTER */
        .footer {
            padding: 26px 24px;
            background: white;
            border-top: 1px solid #e5efdf;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            line-height: 1.8;
        }

        @media (max-width: 850px) {
            .menu-toggle {
                display: block;
            }

            .nav-inner {
                min-height: 72px;
                flex-wrap: wrap;
                gap: 12px;
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .nav-links {
                display: none;
                order: 3;
                flex-basis: 100%;
                align-items: stretch;
                flex-direction: column;
                gap: 0;
                padding: 8px 0;
            }

            .nav-links.open {
                display: flex;
            }

            .nav-links li a {
                display: block;
                padding: 13px 8px;
            }

            .nav-actions {
                margin-left: auto;
            }

            /* Widget waktu pindah ke baris sendiri di bawah navbar */
            .time-chip {
                order: 4;
                flex-basis: 100%;
                justify-content: center;
                margin-left: 0;
            }

            .nav-actions .btn {
                min-height: 40px;
                padding: 9px 13px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero-content {
                text-align: center;
            }

            .hero-description {
                margin-inline: auto;
            }

            .hero-actions {
                justify-content: center;
            }

            .hero-visual {
                min-height: 350px;
            }

            .plant-card {
                min-height: 320px;
            }

            .benefit-grid,
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .benefit-card:last-child,
            .product-card:last-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 560px) {
            .container {
                width: calc(100% - 32px);
            }

            .brand {
                font-size: 21px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
                font-size: 22px;
            }

            .nav-inner {
                padding-inline: 16px;
            }

            .nav-actions {
                gap: 6px;
            }

            .nav-actions .btn {
                padding: 9px 10px;
                font-size: 12px;
            }

            .time-icon {
                width: 34px;
                height: 34px;
                font-size: 18px;
            }

            .time-clock {
                font-size: 17px;
            }


            .hero {
                padding: 52px 0 65px;
            }

            .hero h1 {
                letter-spacing: -1.5px;
            }

            .hero-visual {
                min-height: 300px;
            }

            .plant-card {
                min-height: 280px;
                border-width: 6px;
                border-radius: 27px;
            }

            .floating-one {
                left: -4px;
            }

            .floating-two {
                right: -4px;
            }

            .section {
                padding: 65px 0;
            }

            .benefit-grid,
            .product-grid {
                grid-template-columns: 1fr;
            }

            .benefit-card:last-child,
            .product-card:last-child {
                grid-column: auto;
            }

            .cta {
                padding: 32px 20px;
            }

            .auth-section {
                padding: 30px 14px 45px;
            }

            .auth-card {
                padding: 27px 21px;
                border-radius: 22px;
            }

            .auth-card h1 {
                font-size: 27px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <nav class="nav-inner" aria-label="Navigasi utama">

            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon">🌿</span>
                <span>Go<span>Green</span></span>
            </a>

            <button
                class="menu-toggle"
                id="menuToggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navLinks">
                ☰
            </button>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#produk">
                        Produk
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#tentang">
                        Tentang
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#kontak">
                        Kontak
                    </a>
                </li>
            </ul>

           
<div class="nav-actions">

    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="btn btn-outline">
                Dashboard
            </a>
        @else
            <a href="{{ route('orders.index') }}" class="btn btn-outline">
                Riwayat Transaksi
            </a>
        @endif

        <span class="user-greeting">
            Halo, {{ auth()->user()->name }}
        </span>

        <a href="{{ route('logout') }}" class="btn btn-primary">
            Keluar
        </a>

    @else
        <a href="{{ route('login') }}" class="btn btn-outline">
            Masuk
        </a>

        <a href="{{ route('register') }}" class="btn btn-primary">
            Daftar
        </a>
    @endauth

</div>


            {{-- Widget jam dan hari (data dari API), di sebelah tombol Daftar --}}
            <div class="time-chip" id="timeWidget" title="Memuat waktu..." role="timer" aria-live="off">
                <div class="time-icon" id="timeIcon" aria-hidden="true">🕒</div>
                <div class="time-text">
                    <span class="time-date"><strong id="timeDay">Memuat</strong><span id="timeDate"></span></span>
                    <span class="time-clock">
                        <span><span id="timeH">--</span><i class="colon">:</i><span id="timeM">--</span></span>
                        <span class="sec" id="timeSec">:--</span>
                        <span class="time-zone" id="timeZone">WIB</span>
                    </span>
                </div>
            </div>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <p>🌱 <strong>GoGreen</strong> — Mulai dari langkah kecil untuk bumi yang lebih baik.</p>
        <p>&copy; {{ date('Y') }} GoGreen. Belajar hidup lebih ramah lingkungan.</p>
    </footer>

    <script>
        // Navbar responsif
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function () {
                const isOpen = navLinks.classList.toggle('open');

                menuToggle.setAttribute('aria-expanded', String(isOpen));
                menuToggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
                );
                menuToggle.textContent = isOpen ? '✕' : '☰';
            });

            navLinks.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    navLinks.classList.remove('open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
                    menuToggle.textContent = '☰';
                });
            });
        }

        // Jam, hari, dan tanggal: ambil dari API, fallback ke waktu perangkat
        (function () {
            const TZ = 'Asia/Jakarta'; // WIB. Ganti 'Asia/Makassar' (WITA) atau 'Asia/Jayapura' (WIT) jika perlu
            const ZONE_LABEL = { 'Asia/Jakarta': 'WIB', 'Asia/Makassar': 'WITA', 'Asia/Jayapura': 'WIT' };

            const widget = document.getElementById('timeWidget');
            if (!widget) return;

            const el = {
                icon: document.getElementById('timeIcon'),
                day: document.getElementById('timeDay'),
                date: document.getElementById('timeDate'),
                h: document.getElementById('timeH'),
                m: document.getElementById('timeM'),
                sec: document.getElementById('timeSec'),
                zone: document.getElementById('timeZone')
            };

            let offsetMs = 0; // selisih antara waktu API dan waktu perangkat

            const dayFormat = new Intl.DateTimeFormat('id-ID', { timeZone: TZ, weekday: 'long' });
            const dateFormat = new Intl.DateTimeFormat('id-ID', {
                timeZone: TZ, day: 'numeric', month: 'long', year: 'numeric'
            });
            const clockFormat = new Intl.DateTimeFormat('id-ID', {
                timeZone: TZ, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
            });

            function iconFor(hour) {
                if (hour >= 5 && hour < 11) return '🌤️';  // pagi
                if (hour >= 11 && hour < 15) return '☀️';  // siang
                if (hour >= 15 && hour < 18) return '🌇';  // sore
                return '🌙';                                // malam
            }

            function render() {
                const now = new Date(Date.now() + offsetMs);
                const parts = {};
                clockFormat.formatToParts(now).forEach(function (p) { parts[p.type] = p.value; });

                el.day.textContent = dayFormat.format(now);
                el.date.textContent = ', ' + dateFormat.format(now);
                el.h.textContent = parts.hour;
                el.m.textContent = parts.minute;
                el.sec.textContent = ':' + parts.second;
                el.icon.textContent = iconFor(parseInt(parts.hour, 10));
            }

            async function syncWithApi() {
                const controller = new AbortController();
                const timer = setTimeout(function () { controller.abort(); }, 5000);

                try {
                    const res = await fetch('https://worldtimeapi.org/api/timezone/' + TZ, {
                        signal: controller.signal
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const data = await res.json();

                    offsetMs = new Date(data.datetime).getTime() - Date.now();
                    el.zone.textContent = data.abbreviation || ZONE_LABEL[TZ] || '';
                    widget.title = 'Waktu dari API (' + (data.abbreviation || TZ) + ')';
                } catch (err) {
                    console.warn('API waktu gagal, memakai waktu perangkat:', err);
                    offsetMs = 0;
                    el.zone.textContent = ZONE_LABEL[TZ] || '';
                    widget.title = 'Waktu dari perangkat';
                } finally {
                    clearTimeout(timer);
                }
                render();
            }

            el.zone.textContent = ZONE_LABEL[TZ] || '';
            render();                          // tampil langsung dari waktu perangkat
            syncWithApi();                     // lalu dikoreksi oleh API
            setInterval(render, 1000);         // jam berjalan tiap detik tanpa request ulang
            setInterval(syncWithApi, 300000);  // sinkron ulang ke API tiap 5 menit
        })();

        // Tampilkan atau sembunyikan password
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.passwordToggle);

                if (!input) return;

                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                button.textContent = showPassword ? 'Sembunyikan' : 'Lihat';
                button.setAttribute(
                    'aria-label',
                    showPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });

        // Validasi kecocokan password saat mendaftar
        const registerForm = document.getElementById('registerForm');

        if (registerForm) {
            registerForm.addEventListener('submit', function (event) {
                const password = document.getElementById('password');
                const confirmation = document.getElementById('konfirmasi');
                const message = document.getElementById('formMessage');

                if (password.value.length < 8) {
                    event.preventDefault();
                    message.textContent = 'Password harus terdiri dari minimal 8 karakter.';
                    message.className = 'form-message error';
                    password.focus();
                    return;
                }

                if (password.value !== confirmation.value) {
                    event.preventDefault();
                    message.textContent = 'Konfirmasi password tidak cocok.';
                    message.className = 'form-message error';
                    confirmation.focus();
                    return;
                }

                // Jangan mengirim password ke tempat lain lewat JavaScript.
                // Form perlu diproses oleh backend Laravel.
            });
        }
    </script>

</body>
</html>