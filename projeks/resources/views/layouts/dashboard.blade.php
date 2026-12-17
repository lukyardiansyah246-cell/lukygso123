
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | GoGreen</title>

    <style>
        :root {
            --green: #278b45;
            --dark-green: #176b34;
            --lime: #d7f59c;
            --bg: #f5faef;
            --white: #fff;
            --text: #25402d;
            --muted: #7a8a7c;
            --border: #e5eddf;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        .dashboard-layout {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: 260px;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            background: white;
            border-right: 1px solid var(--border);
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 35px 7px;
            color: var(--dark-green);
            font-size: 24px;
            font-weight: 850;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--lime);
            border-radius: 14px;
            font-size: 25px;
        }

        .sidebar-label {
            margin: 0 0 12px 10px;
            color: #96a294;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .sidebar-menu {
            display: grid;
            gap: 7px;
            list-style: none;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 12px;
            color: #68796b;
            font-size: 14px;
            font-weight: 650;
            transition: .2s;
        }

        .sidebar-menu a:hover {
            background: #f3f9ed;
            color: var(--green);
        }

        .sidebar-menu a.active {
            background: #e9f8dc;
            color: var(--dark-green);
            font-weight: 800;
        }

        .menu-icon {
            width: 24px;
            text-align: center;
            font-size: 19px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-tip {
            margin: 20px 0;
            padding: 18px;
            border-radius: 18px;
            background: linear-gradient(140deg, #e7f8cd, #fff7c8);
        }

        .sidebar-tip .tip-icon {
            font-size: 28px;
        }

        .sidebar-tip h4 {
            margin: 10px 0 6px;
        }

        .sidebar-tip p {
            color: #6e7d5f;
            font-size: 12px;
            line-height: 1.7;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 5px 5px;
            border-top: 1px solid var(--border);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            background: var(--lime);
            color: var(--dark-green);
            font-size: 18px;
            font-weight: 800;
        }

        .user-info {
            min-width: 0;
            flex: 1;
        }

        .user-info strong {
            display: block;
            overflow: hidden;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-info small {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: 1px solid #f0d9d0;
            border-radius: 12px;
            background: #fff7f3;
            color: #a44c37;
            font-weight: 750;
        }

        .logout-button:hover {
            background: #ffebe3;
        }

        .main-area {
            min-height: 100vh;
            margin-left: 260px;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: 80px;
            padding: 15px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            background: #ffffffed;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .topbar h2 {
            font-size: 20px;
        }

        .topbar p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .online-badge {
            padding: 9px 13px;
            border-radius: 30px;
            background: #e8f8df;
            color: var(--dark-green);
            font-size: 12px;
            font-weight: 750;
        }

        .mobile-menu {
            display: none;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            font-size: 22px;
        }

        .dashboard-content {
            width: min(1400px, 100%);
            padding: 30px 35px 45px;
            margin: auto;
        }

        .welcome-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 34px;
            border-radius: 25px;
            background: linear-gradient(120deg, #d8f5a9, #f6fbdc);
        }

        .welcome-banner h1 {
            margin: 14px 0 12px;
            font-size: clamp(26px, 3vw, 36px);
            letter-spacing: -.8px;
        }

        .welcome-banner p {
            max-width: 520px;
            color: #64785b;
            font-size: 14px;
            line-height: 1.8;
        }

        .welcome-label {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            background: #ffffffa8;
            color: var(--dark-green);
            font-size: 11px;
            font-weight: 850;
        }

        .welcome-illustration {
            flex-shrink: 0;
            font-size: clamp(65px, 9vw, 115px);
            filter: drop-shadow(0 12px 10px #35672c1c);
        }

        .section-title {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin: 30px 0 17px;
        }

        .section-title h2 {
            font-size: 20px;
        }

        .section-title p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            min-width: 0;
            padding: 23px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px #315a2410;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #eff9e5;
            border-radius: 15px;
            font-size: 25px;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: #fff5d7;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: #e4f5ef;
        }

        .stat-card small {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-card h3 {
            margin: 22px 0 6px;
            font-size: 28px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(230px, .8fr);
            gap: 20px;
            margin-top: 22px;
        }

        .panel {
            padding: 24px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
        }

        .panel h3 {
            margin-bottom: 8px;
            font-size: 17px;
        }

        .panel-description {
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px 0;
            border-top: 1px solid #eef2e9;
        }

        .activity-item:first-of-type {
            border-top: 0;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: #eaf7dd;
            font-size: 21px;
        }

        .activity-item:nth-of-type(3) .activity-icon {
            background: #fff3d0;
        }

        .activity-item:nth-of-type(4) .activity-icon {
            background: #e4f5ef;
        }

        .activity-item strong {
            font-size: 13px;
        }

        .activity-item p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .goal-card {
            padding: 20px;
            margin-bottom: 14px;
            border-radius: 16px;
            background: #f3f9eb;
        }

        .goal-card:nth-of-type(2) {
            background: #fff8df;
        }

        .goal-card h4 {
            margin-bottom: 7px;
            font-size: 13px;
        }

        .goal-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .goal-progress {
            height: 7px;
            margin-top: 13px;
            overflow: hidden;
            border-radius: 20px;
            background: #dfe9d7;
        }

        .goal-progress span {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: var(--green);
        }

        .flash-message {
            padding: 14px 17px;
            margin-bottom: 20px;
            border: 1px solid #cfe9c3;
            border-radius: 13px;
            background: #edfae5;
            color: #176b34;
            font-size: 13px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 1100px) {
            .sidebar {
                width: 230px;
            }

            .main-area {
                margin-left: 230px;
            }

            .dashboard-content {
                padding: 25px 22px 35px;
            }

            .topbar {
                padding-inline: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-card h3 {
                margin-top: 12px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 90;
                display: block;
                background: #18351f70;
            }

            .main-area {
                margin-left: 0;
            }

            .mobile-menu {
                display: block;
                flex-shrink: 0;
            }

            .topbar {
                padding: 13px 16px;
                min-height: 72px;
            }

            .topbar h2 {
                font-size: 17px;
            }

            .topbar p {
                font-size: 11px;
            }

            .online-badge {
                display: none;
            }

            .dashboard-content {
                padding: 20px 15px 30px;
            }

            .welcome-banner {
                padding: 25px 20px;
                gap: 8px;
            }

            .welcome-banner p {
                font-size: 12px;
            }

            .welcome-illustration {
                font-size: 58px;
            }

            .section-title h2 {
                font-size: 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                display: grid;
                grid-template-columns: 1fr auto;
                align-items: center;
            }

            .stat-top {
                grid-column: 2;
                grid-row: 1 / 3;
            }

            .stat-card h3 {
                grid-column: 1;
                grid-row: 1;
                margin: 0 0 5px;
            }

            .stat-card p {
                grid-column: 1;
                grid-row: 2;
            }

            .stat-card .stat-top small {
                display: none;
            }

            .panel {
                padding: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="dashboard-layout">

    <aside class="sidebar" id="sidebar">

        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-icon">🌿</span>
            <span>GoGreen</span>
        </a>

        <p class="sidebar-label">MENU UTAMA</p>

        <ul class="sidebar-menu">

            {{-- MENU DASHBOARD --}}
            <li>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>
            </li>

            {{-- MENU PRODUK --}}
            <li>
                <a href="{{ route('products.index') }}"
                   class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <span class="menu-icon">🛍️</span>
                    Produk
                </a>
            </li>

            {{-- MENU AKTIVITAS --}}
            <li>
                <a href="{{ route('dashboard') }}#aktivitas">
                    <span class="menu-icon">🌱</span>
                    Aktivitas Hijau
                </a>
            </li>

            {{-- MENU TARGET --}}
            <li>
                <a href="{{ route('dashboard') }}#target">
                    <span class="menu-icon">🎯</span>
                    Target Lingkungan
                </a>
            </li>

            {{-- MENU PROFIL --}}
            <li>
                <a href="{{ route('dashboard') }}#profil">
                    <span class="menu-icon">👤</span>
                    Profil Saya
                </a>
            </li>

        </ul>

        <div class="sidebar-bottom">

            <div class="sidebar-tip">
                <div class="tip-icon">🌍</div>
                <h4>Tips Hari Ini</h4>
                <p>
                    Bawa botol minum sendiri untuk membantu
                    mengurangi sampah plastik sekali pakai.
                </p>
            </div>

            <div class="sidebar-user" id="profil">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </div>

            </div>

            {{-- TOMBOL LOGOUT --}}
            <form action="{{ route('logout') }}" method="GET"
                  style="margin-top:14px;">
                @csrf

                <button type="submit" class="logout-button">
                    ↪ Keluar dari Akun
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-area">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div style="display:flex;align-items:center;gap:13px;">

                <button
                    type="button"
                    class="mobile-menu"
                    id="sidebarToggle"
                    aria-label="Buka sidebar"
                    aria-expanded="false"
                    aria-controls="sidebar">
                    ☰
                </button>

                <div>
                    <h2>@yield('page-heading', 'Dashboard')</h2>
                    <p>Ruang hijau digitalmu, setiap hari.</p>
                </div>

            </div>

            <div class="topbar-right">
                <span class="online-badge">● Akun aktif</span>
                <span style="font-size:23px;">🌿</span>
            </div>

        </header>

        {{-- KONTEN UTAMA --}}
        <main class="dashboard-content">

            @if (session('success'))
                <div class="flash-message" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

{{-- JAVASCRIPT SIDEBAR --}}
<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function setSidebar(open) {
        sidebar.classList.toggle('open', open);
        sidebarOverlay.classList.toggle('show', open);

        sidebarToggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        sidebarToggle.setAttribute(
            'aria-label',
            open ? 'Tutup sidebar' : 'Buka sidebar'
        );

        sidebarToggle.textContent = open ? '✕' : '☰';
    }

    sidebarToggle.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('open'));
    });

    sidebarOverlay.addEventListener('click', function () {
        setSidebar(false);
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 760) {
                setSidebar(false);
            }
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            setSidebar(false);
        }
    });
</script>

</body>
</html>
