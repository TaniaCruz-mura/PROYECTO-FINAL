<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GestorPro — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; background: #eafdff; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 252px;
            min-height: 100vh;
            background:
                linear-gradient(160deg, rgba(6,182,212,0.93) 0%, rgba(8,20,40,0.97) 50%, rgba(8,145,178,0.93) 100%),
                url('https://images.unsplash.com/photo-1557804506-669a67965ba0?w=400&q=80') center/cover no-repeat;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
        }
        .sidebar::before {
            content: '';
            position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(ellipse at center, rgba(34,211,238,0.2) 0%, transparent 60%);
            animation: rotateBg 18s linear infinite;
            pointer-events: none;
        }
        .sidebar::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0; height: 220px;
            background: linear-gradient(to top, rgba(34,211,238,0.25), transparent);
            pointer-events: none;
        }
        @keyframes rotateBg { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            position: relative; z-index: 2;
        }
        .logo-wrap { display: flex; align-items: center; gap: 12px; }

        /* NEW ANIMATED LOGO ICON — rocket/spark style */
        .logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #22d3ee, #0891b2);
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            position: relative;
            box-shadow: 0 0 20px rgba(34,211,238,0.7), 0 0 40px rgba(34,211,238,0.3);
            animation: logoGlow 2.5s ease-in-out infinite, logoFloat 3s ease-in-out infinite;
        }
        @keyframes logoGlow {
            0%, 100% { box-shadow: 0 0 18px rgba(34,211,238,0.6), 0 0 36px rgba(34,211,238,0.25); }
            50%       { box-shadow: 0 0 30px rgba(34,211,238,1), 0 0 60px rgba(34,211,238,0.6); }
        }
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50%       { transform: translateY(-3px) rotate(-3deg); }
        }
        .logo-icon::before {
            content: '';
            position: absolute; inset: -4px;
            border-radius: 16px;
            border: 1.5px solid rgba(34,211,238,0.5);
            animation: ringPulse 2.5s ease-out infinite;
        }
        @keyframes ringPulse {
            0%   { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.35); opacity: 0; }
        }

        /* Animated gradient text logo */
        .logo-text {
            font-family: 'Poppins', sans-serif;
            font-size: 21px; font-weight: 800; letter-spacing: -0.5px;
            background: linear-gradient(90deg, #fff, #67e8f9, #fff, #22d3ee, #fff);
            background-size: 300% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmerText 4s linear infinite;
            text-shadow: 0 0 30px rgba(34,211,238,0.4);
        }
        @keyframes shimmerText {
            0%   { background-position: 0% center; }
            100% { background-position: 300% center; }
        }
        .logo-sub {
            font-size: 11px; color: rgba(165,243,252,0.85); margin-top: 2px;
            letter-spacing: 0.3px; font-weight: 500;
        }

        .sidebar-section-label {
            font-size: 10px; font-weight: 700; color: rgba(34,211,238,0.9);
            text-transform: uppercase; letter-spacing: 1.5px;
            padding: 18px 20px 6px; position: relative; z-index: 2;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; color: rgba(255,255,255,0.75);
            font-size: 13.5px; font-weight: 500; text-decoration: none;
            transition: all 0.25s ease; border-left: 3px solid transparent;
            position: relative; z-index: 2;
        }
        .sidebar-link:hover {
            color: #fff; background: rgba(34,211,238,0.22);
            border-left-color: rgba(34,211,238,0.7); transform: translateX(4px);
        }
        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(34,211,238,0.4), rgba(34,211,238,0.05));
            border-left-color: #22d3ee; font-weight: 600;
            box-shadow: inset 0 0 20px rgba(34,211,238,0.15);
        }
        .sidebar-link.active .link-icon {
            color: #67e8f9;
            filter: drop-shadow(0 0 8px rgba(34,211,238,1));
        }
        .sidebar-link svg { width: 16px; height: 16px; flex-shrink: 0; transition: all 0.25s; }

        .orb { position: absolute; border-radius: 50%; opacity: 0.18; animation: floatOrb 6s ease-in-out infinite; pointer-events: none; z-index: 1; filter: blur(2px); }
        .orb-1 { width: 130px; height: 130px; background: #22d3ee; top: 12%; right: -35px; animation-delay: 0s; }
        .orb-2 { width: 90px;  height: 90px;  background: #06b6d4; top: 55%; left: -25px; animation-delay: 2s; }
        .orb-3 { width: 65px;  height: 65px;  background: #67e8f9; bottom: 20%; right: 10px; animation-delay: 4s; }
        @keyframes floatOrb { 0%,100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-16px) scale(1.08); } }

        .sidebar-user {
            position: absolute; bottom: 0; left: 0; right: 0; padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.25); backdrop-filter: blur(10px);
            z-index: 2; display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #22d3ee, #0891b2);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; flex-shrink: 0;
            box-shadow: 0 0 14px rgba(34,211,238,0.8);
        }

        /* ===== MAIN CONTENT WITH STUDENT BACKGROUND ===== */
        .main-content {
            flex: 1;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            background:
                linear-gradient(180deg, rgba(224,253,255,0.93) 0%, rgba(186,247,255,0.93) 100%),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200&q=80') center top/cover fixed no-repeat;
        }
        .main-content::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(34,211,238,0.12) 0%, transparent 45%),
                radial-gradient(circle at 80% 70%, rgba(103,232,249,0.15) 0%, transparent 45%);
            animation: bgPulse 8s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes bgPulse {
            0%, 100% { opacity: 0.6; }
            50%       { opacity: 1; }
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(34,211,238,0.25);
            height: 62px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; position: sticky; top: 0; z-index: 40;
            box-shadow: 0 2px 15px rgba(34,211,238,0.08);
        }
        .topbar-title {
            font-family: 'Poppins', sans-serif;
            font-size: 16px; font-weight: 700; color: #0e3a4a;
        }
        .topbar-right { display: flex; align-items: center; gap: 14px; }

        .notif-btn {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, #ecfeff, #cffafe);
            border: 1px solid #67e8f9;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; position: relative; transition: all 0.2s;
            box-shadow: 0 0 12px rgba(34,211,238,0.25);
        }
        .notif-btn:hover {
            background: linear-gradient(135deg, #22d3ee, #0891b2);
            box-shadow: 0 0 20px rgba(34,211,238,0.7);
        }
        .notif-btn:hover svg { stroke: #fff; }
        .notif-dot {
            position: absolute; top: 7px; right: 7px; width: 8px; height: 8px;
            background: #22d3ee; border-radius: 50%; border: 2px solid #fff;
            box-shadow: 0 0 8px #22d3ee;
            animation: blink 1.6s ease-in-out infinite;
        }
        @keyframes blink { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.4; transform: scale(0.8); } }

        .topbar-avatar {
            display: flex; align-items: center; gap: 9px; padding: 5px 12px 5px 5px;
            border-radius: 30px; cursor: pointer; transition: all 0.2s;
            border: 1px solid transparent; background: rgba(255,255,255,0.6);
        }
        .topbar-avatar:hover { background: #ecfeff; border-color: #67e8f9; box-shadow: 0 0 14px rgba(34,211,238,0.3); }
        .topbar-avatar-circle {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #22d3ee, #0891b2);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700;
            box-shadow: 0 0 14px rgba(34,211,238,0.6);
        }

        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; right: 0; top: calc(100% + 8px);
            background: #fff; border: 1px solid #cffafe; border-radius: 14px;
            min-width: 195px; box-shadow: 0 14px 35px rgba(34,211,238,0.25);
            display: none; z-index: 100; overflow: hidden; animation: dropIn 0.15s ease;
        }
        @keyframes dropIn { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
        .dropdown-menu.open { display: block; }
        .dropdown-menu a, .dropdown-menu button {
            display: flex; align-items: center; gap: 8px; width: 100%; text-align: left;
            padding: 11px 16px; font-size: 13px; color: #374151;
            text-decoration: none; background: none; border: none; cursor: pointer; transition: background 0.15s;
        }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: #ecfeff; color: #0891b2; }
        .dropdown-divider { border-top: 1px solid #f1f5f9; }
        .dropdown-danger { color: #dc2626 !important; }
        .dropdown-danger:hover { background: #fef2f2 !important; color: #dc2626 !important; }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 28px; position: relative; z-index: 1; }

        .flash-success {
            background: linear-gradient(90deg, #ecfdf5, #d1fae5);
            border: 1px solid #6ee7b7; color: #047857;
            padding: 12px 16px; border-radius: 12px; margin-bottom: 20px;
            font-size: 13.5px; display: flex; align-items: center; gap: 8px;
            box-shadow: 0 0 16px rgba(110,231,183,0.4);
            animation: slideDown 0.3s ease;
        }
        .flash-error {
            background: linear-gradient(90deg, #fef2f2, #fee2e2);
            border: 1px solid #fca5a5; color: #b91c1c;
            padding: 12px 16px; border-radius: 12px; margin-bottom: 20px;
            font-size: 13.5px; display: flex; align-items: center; gap: 8px;
            box-shadow: 0 0 16px rgba(252,165,165,0.4);
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        .page-content > * { animation: fadeUp 0.45s ease both; }
        .page-content > *:nth-child(1) { animation-delay: 0.05s; }
        .page-content > *:nth-child(2) { animation-delay: 0.10s; }
        .page-content > *:nth-child(3) { animation-delay: 0.15s; }
        .page-content > *:nth-child(4) { animation-delay: 0.20s; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }

        /* Glow utility classes for content cards (used by inner pages) */
        .glow-card {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(6px);
            box-shadow: 0 4px 20px rgba(34,211,238,0.15), 0 0 0 1px rgba(34,211,238,0.1);
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .glow-card:hover {
            box-shadow: 0 8px 32px rgba(34,211,238,0.3), 0 0 0 1px rgba(34,211,238,0.25);
            transform: translateY(-3px);
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #ecfeff; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(#22d3ee, #0891b2); border-radius: 10px; }
    </style>
</head>
<body>
<div style="display:flex;">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="sidebar-brand">
            <div class="logo-wrap">
                <div class="logo-icon">
                    <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2.4" viewBox="0 0 24 24">
                        <path d="M12 2l2.2 6.6L21 11l-6.8 2.4L12 20l-2.2-6.6L3 11l6.8-2.4z"/>
                    </svg>
                </div>
                <div>
                    <div class="logo-text">GestorPro</div>
                    <div class="logo-sub">Sistema de Proyectos</div>
                </div>
            </div>
        </div>

        <div class="sidebar-section-label">Gestión</div>

        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>

        <a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.index') ? 'active' : '' }}">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
            Proyectos
        </a>

        @can('crear proyecto')
        <a href="{{ route('projects.create') }}" class="sidebar-link {{ request()->routeIs('projects.create') ? 'active' : '' }}">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
            Nuevo Proyecto
        </a>
        @endcan

        <div class="sidebar-section-label">Tareas</div>

        <a href="{{ route('projects.index') }}" class="sidebar-link">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/><path d="M9 12l2 2 4-4"/></svg>
            Mis Tareas
        </a>

        <a href="{{ route('projects.index') }}?status=en_progreso" class="sidebar-link">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
            En Progreso
        </a>

        <div class="sidebar-section-label">Equipo</div>

        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Mi Perfil
        </a>

        @can('gestionar usuarios')
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            <svg class="link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            Administración
        </a>
        @endcan

        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div style="min-width:0;">
                <div style="font-size:12.5px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->name }}</div>
                <div style="font-size:11px;color:rgba(103,232,249,0.95);">{{ Auth::user()->getRoleNames()->first() ?? 'usuario' }}</div>
            </div>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main-content">

        <div class="topbar">
            <div style="display:flex;align-items:center;gap:10px;position:relative;z-index:1;">
                <div style="width:3px;height:22px;background:linear-gradient(to bottom,#22d3ee,#0891b2);border-radius:2px;box-shadow:0 0 8px rgba(34,211,238,0.8);"></div>
                <span class="topbar-title">{{ $title ?? 'Panel' }}</span>
            </div>
            <div class="topbar-right" style="position:relative;z-index:1;">
                <div class="notif-btn">
                    <svg width="16" height="16" fill="none" stroke="#0891b2" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0"/></svg>
                    <div class="notif-dot"></div>
                </div>

                <div class="dropdown">
                    <div class="topbar-avatar" onclick="document.getElementById('userMenu').classList.toggle('open')">
                        <div class="topbar-avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#0e3a4a;">{{ Auth::user()->name }}</div>
                            <div style="font-size:11px;color:#64748b;">{{ Auth::user()->email }}</div>
                        </div>
                        <svg width="14" height="14" fill="none" stroke="#0891b2" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </div>
                    <div class="dropdown-menu" id="userMenu">
                        <a href="{{ route('profile.edit') }}">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                            Mi Perfil
                        </a>
                        @can('gestionar usuarios')
                        <a href="{{ route('admin.users.index') }}">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            Administración
                        </a>
                        @endcan
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-danger">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="flash-success">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flash-error">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>

<script>
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('open'));
    }
});
setTimeout(() => {
    document.querySelectorAll('.flash-success, .flash-error').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>
</body>
</html>
