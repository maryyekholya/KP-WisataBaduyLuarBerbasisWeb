<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') – Cheppy Farm</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --g50:#f0faf4; --g100:#d2f0e0; --g200:#a5e1c2;
            --g300:#6dcc9e; --g400:#2fb878; --g500:#1a9e60;
            --g600:#138049; --g700:#0e6338; --g800:#094a28;
            --t400:#16c2b0; --t500:#0fa898; --t600:#0b8e81;
            --a50:#fffbeb; --a100:#fef3c7; --a400:#f59e0b; --a600:#d97706;
            --r50:#fef2f2; --r100:#fee2e2; --r400:#f87171; --r600:#dc2626;
            --i50:#eef2ff; --i100:#e0e7ff; --i400:#818cf8; --i600:#4f46e5;
            --n0:#ffffff; --n50:#f7faf8; --n100:#eef3f0; --n200:#d8e5dd;
            --n300:#b3c9bc; --n400:#7d9e8a; --n500:#546b5d; --n600:#3a4d42;
            --n700:#263530; --n800:#161f1b;
            --fd:'Cormorant Garamond',Georgia,serif;
            --fb:'Outfit',system-ui,sans-serif;
            --r-sm:6px; --r-md:10px; --r-lg:16px; --r-xl:22px;
            --sh1:0 1px 3px rgba(0,0,0,.06),0 1px 8px rgba(0,0,0,.04);
            --sh2:0 4px 16px rgba(0,0,0,.09),0 1px 4px rgba(0,0,0,.05);
            --sh3:0 10px 32px rgba(0,0,0,.12);
        }

        body { font-family:var(--fb); background:#eef4f0; color:var(--n700); min-height:100vh; }

        /* ─── LAYOUT ─── */
        .layout { display:flex; min-height:100vh; }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width:230px; flex-shrink:0; background:var(--g800);
            display:flex; flex-direction:column;
            position:fixed; top:0; left:0; bottom:0; z-index:50; overflow-y:auto;
        }
        .sidebar-brand {
            padding:1.5rem 1.5rem 1.25rem;
            border-bottom:1px solid rgba(255,255,255,.08);
            display:flex; align-items:center; gap:10px;
        }
        .sb-emblem {
            width:36px; height:36px; border-radius:10px;
            background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
            display:flex; align-items:center; justify-content:center;
        }
        .sb-emblem i { color:var(--g300); font-size:15px; }
        .sb-name { font-family:var(--fd); font-size:16px; color:#fff; font-weight:600; line-height:1.1; }
        .sb-sub { font-size:9.5px; color:rgba(255,255,255,.4); margin-top:2px; letter-spacing:1px; text-transform:uppercase; }
        .sidebar-section-label {
            padding:.875rem 1.5rem .35rem;
            font-size:9.5px; font-weight:600; letter-spacing:1.8px;
            text-transform:uppercase; color:rgba(255,255,255,.3);
        }
        .sb-nav { padding:0 .75rem .75rem; }
        .sb-item {
            display:flex; align-items:center; gap:10px;
            padding:8px 12px; border-radius:var(--r-md);
            font-size:13px; color:rgba(255,255,255,.65);
            text-decoration:none; cursor:pointer;
            transition:all .15s; margin-bottom:2px;
        }
        .sb-item i { width:18px; text-align:center; font-size:13px; flex-shrink:0; }
        .sb-item:hover { color:#fff; background:rgba(255,255,255,.08); }
        .sb-item.active { color:#fff; background:rgba(47,184,120,.25); }
        .sb-item.active i { color:var(--g300); }
        .sb-footer { margin-top:auto; padding:1rem .75rem; border-top:1px solid rgba(255,255,255,.07); }
        .sb-logout {
            display:flex; align-items:center; gap:8px;
            padding:8px 12px; border-radius:var(--r-md);
            font-size:13px; color:rgba(255,100,100,.75);
            cursor:pointer; border:none; background:none;
            width:100%; font-family:var(--fb); transition:all .15s;
        }
        .sb-logout:hover { color:#ff8080; background:rgba(220,38,38,.12); }

        /* ─── MAIN ─── */
        .main { margin-left:230px; flex:1; display:flex; flex-direction:column; }
        .topbar {
            background:var(--n0); border-bottom:1px solid var(--n200);
            padding:.875rem 2rem;
            display:flex; align-items:center; justify-content:space-between;
            box-shadow:var(--sh1); position:sticky; top:0; z-index:40;
        }
        .topbar-title { font-family:var(--fd); font-size:18px; font-weight:600; color:var(--g700); }
        .topbar-meta { font-size:12px; color:var(--n400); margin-top:1px; }
        .admin-pill {
            display:flex; align-items:center; gap:7px;
            padding:7px 14px; border-radius:50px;
            background:var(--g50); border:1px solid var(--g200);
            font-size:12.5px; font-weight:500; color:var(--g700);
        }
        .admin-pill i { color:var(--g500); font-size:12px; }
        .content { padding:2rem; flex:1; }

        /* ─── ALERT ─── */
        .alert {
            padding:12px 16px; border-radius:var(--r-md);
            font-size:13px; font-weight:500; margin-bottom:1.25rem;
            display:flex; align-items:center; gap:10px;
        }
        .alert-success { background:var(--g50); color:var(--g700); border:1px solid var(--g200); }
        .alert-error { background:var(--r50); color:var(--r600); border:1px solid var(--r100); }

        /* ─── CARD ─── */
        .card {
            background:var(--n0); border-radius:var(--r-lg);
            border:1px solid var(--n200); overflow:hidden;
            box-shadow:var(--sh1); margin-bottom:1.5rem;
        }
        .card-head {
            padding:1rem 1.5rem; border-bottom:1px solid var(--n100);
            display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.5rem;
        }
        .card-title {
            font-family:var(--fd); font-size:16px; font-weight:600;
            color:var(--n700); display:flex; align-items:center; gap:9px;
        }
        .ct-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
        .ct-dot-green  { background:var(--g400); }
        .ct-dot-teal   { background:var(--t400); }
        .ct-dot-amber  { background:var(--a400); }
        .ct-dot-indigo { background:var(--i400); }
        .ct-dot-blue   { background:#60a5fa; }
        .ct-dot-red    { background:var(--r400); }

        /* ─── HERO ─── */
        .hero-banner {
            border-radius:var(--r-xl); padding:1.75rem 2rem;
            margin-bottom:2rem; overflow:hidden; position:relative;
            background:linear-gradient(125deg,var(--g700) 0%,var(--g500) 55%,var(--t500) 100%);
        }
        .hero-banner::before {
            content:''; position:absolute;
            width:360px; height:360px; border-radius:50%;
            background:rgba(255,255,255,.055); right:-80px; top:-140px; pointer-events:none;
        }
        .hero-banner::after {
            content:''; position:absolute;
            width:200px; height:200px; border-radius:50%;
            background:rgba(255,255,255,.04); right:140px; bottom:-90px; pointer-events:none;
        }
        .hero-inner { position:relative; z-index:1; display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .hero-eyebrow { font-size:10.5px; letter-spacing:2.5px; text-transform:uppercase; color:rgba(255,255,255,.6); margin-bottom:6px; font-weight:500; }
        .hero-heading { font-family:var(--fd); font-size:24px; font-weight:700; color:#fff; margin-bottom:4px; }
        .hero-sub { font-size:13px; color:rgba(255,255,255,.7); font-weight:300; }
        .hero-badge {
            padding:8px 18px; border-radius:50px;
            border:1px solid rgba(255,255,255,.25); background:rgba(255,255,255,.12);
            color:#fff; font-size:12.5px; font-weight:500;
            display:flex; align-items:center; gap:8px; white-space:nowrap; backdrop-filter:blur(8px);
        }

        /* ─── STATS ─── */
        .stats { display:grid; grid-template-columns:repeat(5,1fr); gap:1rem; margin-bottom:2rem; }
        .stat-card {
            background:var(--n0); border-radius:var(--r-lg);
            border:1px solid var(--n200); padding:1.25rem;
            position:relative; overflow:hidden;
            box-shadow:var(--sh1); transition:transform .2s,box-shadow .2s;
        }
        .stat-card:hover { transform:translateY(-2px); box-shadow:var(--sh2); }
        .stat-icon-wrap { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; margin-bottom:12px; }
        .si-green  { background:var(--g50);  color:var(--g600); }
        .si-teal   { background:#e0f7f5; color:var(--t600); }
        .si-amber  { background:var(--a50);  color:var(--a600); }
        .si-emerald{ background:#e8faf3; color:#059669; }
        .si-indigo { background:var(--i50);  color:var(--i600); }
        .stat-value { font-family:var(--fd); font-size:2rem; font-weight:700; line-height:1; }
        .sv-green  { color:var(--g600); } .sv-teal { color:var(--t600); }
        .sv-amber  { color:var(--a600); } .sv-emerald { color:#059669; }
        .sv-indigo { color:var(--i600); }
        .stat-label { font-size:11px; color:var(--n400); margin-top:5px; font-weight:500; line-height:1.35; }
        .stat-accent { position:absolute; bottom:0; left:0; right:0; height:3px; }
        .sa-green   { background:linear-gradient(90deg,var(--g400),var(--t400)); }
        .sa-teal    { background:linear-gradient(90deg,var(--t400),#38bdf8); }
        .sa-amber   { background:linear-gradient(90deg,var(--a400),#fb923c); }
        .sa-emerald { background:linear-gradient(90deg,#34d399,#059669); }
        .sa-indigo  { background:linear-gradient(90deg,var(--i400),#a78bfa); }

        /* ─── FORM ─── */
        .form-body { padding:1.5rem; }
        .form-row { display:grid; gap:1rem; margin-bottom:1rem; }
        .form-row-2 { grid-template-columns:1fr 1fr; }
        .form-row-3 { grid-template-columns:1fr 1fr 1fr; }
        .form-row-4 { grid-template-columns:1fr 1fr 1fr 1fr; }
        .form-full { grid-column:1/-1; }
        .form-group { display:flex; flex-direction:column; gap:5px; }
        .form-label { font-size:11.5px; font-weight:600; color:var(--n500); letter-spacing:.3px; text-transform:uppercase; }
        .form-input, .form-select, .form-textarea {
            width:100%; padding:9px 12px;
            border:1.5px solid var(--n200); border-radius:var(--r-sm);
            font-size:13.5px; font-family:var(--fb); color:var(--n700);
            background:var(--n50); transition:border-color .15s,box-shadow .15s;
            outline:none; line-height:1.5;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color:var(--g400); background:var(--n0);
            box-shadow:0 0 0 3px rgba(47,184,120,.13);
        }
        .form-textarea { resize:vertical; min-height:80px; }
        .form-hint { font-size:11px; color:var(--n400); }
        .form-footer {
            padding:1rem 1.5rem; border-top:1px solid var(--n100);
            background:var(--n50); display:flex; align-items:center; gap:.75rem;
        }

        /* ─── TABLE ─── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead tr { background:var(--n50); }
        th {
            padding:10px 16px; font-size:10px; font-weight:700;
            color:var(--n400); text-transform:uppercase; letter-spacing:1.2px;
            text-align:left; border-bottom:1.5px solid var(--n100); white-space:nowrap;
        }
        td { padding:12px 16px; font-size:13px; border-bottom:1px solid var(--n100); vertical-align:middle; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr { transition:background .1s; }
        tbody tr:hover { background:var(--g50); }
        .td-id { font-size:11px; color:var(--n300); font-family:'Courier New',monospace; }
        .td-name { font-weight:600; color:var(--n700); }
        .td-sub { font-size:11.5px; color:var(--n400); margin-top:2px; }

        /* ─── BADGES ─── */
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            padding:3px 10px; border-radius:50px;
            font-size:11.5px; font-weight:600; border:1px solid;
        }
        .b-green  { background:var(--g50);  color:var(--g700);  border-color:var(--g200); }
        .b-teal   { background:#e0f7f5; color:var(--t600); border-color:#b2e9e4; }
        .b-amber  { background:var(--a50);  color:var(--a600);  border-color:var(--a100); }
        .b-red    { background:var(--r50);  color:var(--r600);  border-color:var(--r100); }
        .b-indigo { background:var(--i50);  color:var(--i600);  border-color:var(--i100); }
        .b-slate  { background:var(--n100); color:var(--n500);  border-color:var(--n200); }

        /* ─── SLOT PROGRESS ─── */
        .slot-wrap { display:flex; align-items:center; gap:8px; min-width:110px; }
        .slot-track { flex:1; height:5px; border-radius:3px; background:var(--n200); overflow:hidden; }
        .slot-fill { height:100%; border-radius:3px; background:linear-gradient(90deg,var(--g400),var(--t400)); }
        .slot-fill.danger { background:linear-gradient(90deg,var(--r400),#fb923c); }
        .slot-text { font-size:11.5px; color:var(--n400); white-space:nowrap; min-width:20px; }

        /* Ticket code */
        .ticket-code {
            font-family:'Courier New',monospace; font-size:12px; font-weight:700;
            background:var(--i50); color:var(--i600);
            padding:3px 9px; border-radius:5px; border:1px solid var(--i100); letter-spacing:.5px;
        }

        /* ─── BUTTONS ─── */
        .btn {
            display:inline-flex; align-items:center; gap:6px;
            padding:7px 16px; border-radius:50px;
            font-size:12.5px; font-weight:500; cursor:pointer;
            border:1.5px solid; font-family:var(--fb);
            transition:all .15s; white-space:nowrap; text-decoration:none;
        }
        .btn:active { transform:scale(.97); }
        .btn i { font-size:11px; }
        .btn-primary { background:var(--g600); color:#fff; border-color:var(--g600); }
        .btn-primary:hover { background:var(--g700); border-color:var(--g700); }
        .btn-teal { background:var(--t600); color:#fff; border-color:var(--t600); }
        .btn-teal:hover { background:var(--t500); }
        .btn-ghost { background:var(--n0); color:var(--n600); border-color:var(--n200); }
        .btn-ghost:hover { background:var(--n50); border-color:var(--n300); }
        .btn-edit { background:var(--a50); color:var(--a600); border-color:var(--a100); }
        .btn-edit:hover { background:var(--a100); }
        .btn-danger { background:var(--r50); color:var(--r600); border-color:var(--r100); }
        .btn-danger:hover { background:var(--r100); }
        .btn-submit { padding:9px 22px; font-size:13.5px; font-weight:600; }
        .btn-row { display:flex; gap:6px; flex-wrap:wrap; }

        /* ─── DIVIDER ─── */
        .section-divider { display:flex; align-items:center; gap:12px; margin-bottom:1.25rem; }
        .section-divider span { font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--n400); white-space:nowrap; }
        .section-divider::before, .section-divider::after { content:''; flex:1; height:1px; background:var(--n200); }

        /* ─── MODAL ─── */
        .modal-overlay {
            position:fixed; inset:0; background:rgba(0,0,0,.45);
            z-index:100; display:flex; align-items:center; justify-content:center;
            opacity:0; pointer-events:none; transition:opacity .2s;
        }
        .modal-overlay.open { opacity:1; pointer-events:all; }
        .modal {
            background:var(--n0); border-radius:var(--r-xl);
            width:min(700px,95vw); max-height:90vh; overflow-y:auto;
            box-shadow:var(--sh3); transform:translateY(20px); transition:transform .25s;
        }
        .modal-overlay.open .modal { transform:translateY(0); }
        .modal-head {
            padding:1.25rem 1.5rem; border-bottom:1px solid var(--n100);
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; background:var(--n0); z-index:1;
        }
        .modal-title { font-family:var(--fd); font-size:17px; font-weight:600; color:var(--n700); }
        .modal-close {
            width:30px; height:30px; border-radius:50%;
            border:none; background:var(--n100); color:var(--n500);
            cursor:pointer; display:flex; align-items:center; justify-content:center;
            font-size:13px; transition:all .15s;
        }
        .modal-close:hover { background:var(--n200); }

        /* ─── RESPONSIVE ─── */
        @media(max-width:1024px) {
            .sidebar { display:none; }
            .main { margin-left:0; }
            .stats { grid-template-columns:repeat(3,1fr); }
            .form-row-4 { grid-template-columns:1fr 1fr; }
        }
        @media(max-width:700px) {
            .stats { grid-template-columns:1fr 1fr; }
            .form-row-2,.form-row-3 { grid-template-columns:1fr; }
            .hero-badge { display:none; }
            .content { padding:1.25rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="layout">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sb-emblem"><i class="fas fa-leaf"></i></div>
            <div>
                <div class="sb-name">Cheppy Farm</div>
                <div class="sb-sub">Admin Panel</div>
            </div>
        </div>

        <div class="sidebar-section-label">Menu</div>
        <nav class="sb-nav">
            <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.packages.index') }}" class="sb-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Paket Wisata
            </a>
            <a href="{{ route('admin.schedules.index') }}" class="sb-item {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="sb-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <i class="fas fa-bookmark"></i> Reservasi
            </a>
            <a href="{{ route('admin.payments.index') }}" class="sb-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> Pembayaran
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="sb-item {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                <i class="fas fa-ticket-alt"></i> Tiket
            </a>
        </nav>

        <div class="sidebar-section-label">Sistem</div>
        <nav class="sb-nav">
            <a href="#" class="sb-item">
                <i class="fas fa-users"></i> Pengguna
            </a>
            
        </nav>

        <div class="sb-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sb-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══ MAIN ═══ --}}
    <div class="main">
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('page-title', 'Admin Dashboard')</div>
                <div class="topbar-meta">Sistem Manajemen Reservasi - Cheppy Farm</div>
            </div>
            <div class="admin-pill">
                <i class="fas fa-shield-alt"></i>
                Administrator
            </div>
        </div>

        <div class="content">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>
    </div>

</div>

@stack('scripts')
</body>
</html>