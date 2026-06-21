<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Cheppy Farm</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --g50:#f0faf4;--g100:#d2f0e0;--g200:#a5e1c2;
            --g300:#6dcc9e;--g400:#2fb878;--g500:#1a9e60;
            --g600:#138049;--g700:#0e6338;--g800:#094a28;
            --t400:#16c2b0;--t500:#0fa898;--t600:#0b8e81;
            --a50:#fffbeb;--a100:#fef3c7;--a400:#f59e0b;--a600:#d97706;
            --r50:#fef2f2;--r100:#fee2e2;--r400:#f87171;--r600:#dc2626;
            --i50:#eef2ff;--i100:#e0e7ff;--i400:#818cf8;--i600:#4f46e5;
            --n0:#ffffff;--n50:#f7faf8;--n100:#eef3f0;--n200:#d8e5dd;
            --n300:#b3c9bc;--n400:#7d9e8a;--n500:#546b5d;
            --n600:#3a4d42;--n700:#263530;--n800:#161f1b;
            --fd:'Cormorant Garamond',Georgia,serif;
            --fb:'Outfit',system-ui,sans-serif;
            --r-sm:6px;--r-md:10px;--r-lg:16px;--r-xl:22px;
            --sh1:0 1px 3px rgba(0,0,0,.06),0 1px 8px rgba(0,0,0,.04);
            --sh2:0 4px 16px rgba(0,0,0,.09);
            --nav-h:64px;
        }

        body { font-family:var(--fb); background:#eef4f0; color:var(--n700); min-height:100vh; }

        /* ─── NAVBAR ─── */
        .navbar {
            position:sticky; top:0; z-index:100;
            height:var(--nav-h);
            background:var(--g800);
            display:flex; align-items:center;
            padding:0 2rem;
            box-shadow:0 2px 12px rgba(0,0,0,.18);
        }
        .nav-brand {
            display:flex; align-items:center; gap:10px; text-decoration:none;
            flex-shrink:0;
        }
        .nav-emblem {
            width:36px; height:36px; border-radius:10px;
            background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.15);
            display:flex; align-items:center; justify-content:center;
        }
        .nav-emblem i { color:var(--g300); font-size:15px; }
        .nav-brand-name { font-family:var(--fd); font-size:17px; color:#fff; font-weight:600; line-height:1.1; }
        .nav-brand-sub  { font-size:9px; color:rgba(255,255,255,.4); letter-spacing:1.5px; text-transform:uppercase; }

        .nav-links {
            display:flex; align-items:center; gap:2px;
            margin:0 2rem; flex:1;
        }
        .nav-link {
            display:flex; align-items:center; gap:7px;
            padding:7px 14px; border-radius:var(--r-md);
            font-size:13px; color:rgba(255,255,255,.65);
            text-decoration:none; transition:all .15s;
            white-space:nowrap; position:relative;
        }
        .nav-link i { font-size:12px; }
        .nav-link:hover { color:#fff; background:rgba(255,255,255,.09); }
        .nav-link.active { color:#fff; background:rgba(47,184,120,.22); }
        .nav-link.active i { color:var(--g300); }
        .nav-badge {
            position:absolute; top:4px; right:6px;
            width:8px; height:8px; border-radius:50%;
            background:var(--r600); border:1.5px solid var(--g800);
        }

        .nav-right { display:flex; align-items:center; gap:12px; margin-left:auto; }
        .nav-avatar-btn {
            display:flex; align-items:center; gap:9px;
            padding:6px 12px; border-radius:50px;
            background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.12);
            cursor:pointer; transition:all .15s; position:relative;
        }
        .nav-avatar-btn:hover { background:rgba(255,255,255,.14); }
        .nav-avatar {
            width:30px; height:30px; border-radius:50%;
            background:rgba(47,184,120,.3); border:1.5px solid rgba(47,184,120,.4);
            display:flex; align-items:center; justify-content:center;
            font-family:var(--fd); font-size:13px; font-weight:600; color:var(--g300);
            flex-shrink:0;
        }
        .nav-uname { font-size:13px; color:rgba(255,255,255,.85); font-weight:500; }
        .nav-urole { font-size:10px; color:rgba(255,255,255,.4); }
        .nav-chevron { color:rgba(255,255,255,.4); font-size:10px; transition:transform .2s; }

        /* Dropdown */
        .nav-dropdown {
            position:absolute; top:calc(100% + 8px); right:0;
            background:var(--n0); border:1px solid var(--n200);
            border-radius:var(--r-lg); box-shadow:var(--sh2);
            min-width:180px; padding:6px;
            opacity:0; visibility:hidden; transform:translateY(-6px);
            transition:all .18s; z-index:200;
        }
        .nav-avatar-btn:focus-within .nav-dropdown,
        .nav-avatar-btn.open .nav-dropdown {
            opacity:1; visibility:visible; transform:translateY(0);
        }
        .nav-avatar-btn.open .nav-chevron { transform:rotate(180deg); }
        .dd-item {
            display:flex; align-items:center; gap:9px;
            padding:8px 12px; border-radius:var(--r-sm);
            font-size:13px; color:var(--n600);
            text-decoration:none; cursor:pointer; transition:all .12s;
            border:none; background:none; width:100%; font-family:var(--fb);
        }
        .dd-item i { width:16px; text-align:center; font-size:12px; color:var(--n400); }
        .dd-item:hover { background:var(--g50); color:var(--g700); }
        .dd-item:hover i { color:var(--g500); }
        .dd-sep { height:1px; background:var(--n100); margin:4px 0; }
        .dd-item.danger { color:var(--r600); }
        .dd-item.danger i { color:var(--r400); }
        .dd-item.danger:hover { background:var(--r50); }

        /* Mobile hamburger */
        .nav-toggle { display:none; background:none; border:none; color:rgba(255,255,255,.7); font-size:18px; cursor:pointer; padding:4px 8px; }

        /* ─── PAGE TABS ─── */
        .page-tabs {
            background:var(--n0); border-bottom:1px solid var(--n200);
            padding:0 2rem;
            display:flex; align-items:center; gap:0;
            overflow-x:auto; box-shadow:var(--sh1);
        }
        .page-tab {
            display:flex; align-items:center; gap:7px;
            padding:14px 20px; font-size:13px; font-weight:500;
            color:var(--n400); border-bottom:2.5px solid transparent;
            cursor:pointer; white-space:nowrap; transition:all .15s;
            text-decoration:none; border:none; background:none; font-family:var(--fb);
        }
        .page-tab i { font-size:12px; }
        .page-tab:hover { color:var(--g600); }
        .page-tab.active { color:var(--g600); border-bottom-color:var(--g500); font-weight:600; }
        .tab-count {
            display:inline-flex; align-items:center; justify-content:center;
            min-width:18px; height:18px; padding:0 5px;
            border-radius:50px; background:var(--r100); color:var(--r600);
            font-size:10px; font-weight:700;
        }
        .tab-count.green { background:var(--g100); color:var(--g700); }

        /* ─── CONTENT ─── */
        .content { padding:2rem; max-width:1200px; margin:0 auto; }

        /* Tab panels */
        .tab-panel { display:none; }
        .tab-panel.active { display:block; }

        /* ─── HERO ─── */
        .hero-banner {
            border-radius:var(--r-xl); padding:1.75rem 2rem;
            margin-bottom:2rem; overflow:hidden; position:relative;
            background:linear-gradient(125deg,var(--g700) 0%,var(--g500) 55%,var(--t500) 100%);
        }
        .hero-banner::before {
            content:''; position:absolute;
            width:320px; height:320px; border-radius:50%;
            background:rgba(255,255,255,.055); right:-70px; top:-120px;
        }
        .hero-banner::after {
            content:''; position:absolute;
            width:180px; height:180px; border-radius:50%;
            background:rgba(255,255,255,.04); right:120px; bottom:-80px;
        }
        .hero-inner { position:relative; z-index:1; display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .hero-eyebrow { font-size:10.5px; letter-spacing:2.5px; text-transform:uppercase; color:rgba(255,255,255,.6); margin-bottom:6px; }
        .hero-heading { font-family:var(--fd); font-size:26px; font-weight:700; color:#fff; margin-bottom:4px; }
        .hero-sub { font-size:13px; color:rgba(255,255,255,.7); font-weight:300; }
        .hero-badge {
            padding:8px 18px; border-radius:50px;
            border:1px solid rgba(255,255,255,.25); background:rgba(255,255,255,.12);
            color:#fff; font-size:12.5px; font-weight:500;
            display:flex; align-items:center; gap:8px; white-space:nowrap;
        }

        /* ─── STATS ─── */
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:2rem; }
        .stat-card {
            background:var(--n0); border-radius:var(--r-lg);
            border:1px solid var(--n200); padding:1.25rem;
            position:relative; overflow:hidden;
            box-shadow:var(--sh1); transition:transform .2s,box-shadow .2s;
        }
        .stat-card:hover { transform:translateY(-2px); box-shadow:var(--sh2); }
        .stat-icon-wrap { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:17px; margin-bottom:14px; }
        .si-green  { background:var(--g50);  color:var(--g600); }
        .si-indigo { background:var(--i50);  color:var(--i600); }
        .si-red    { background:var(--r50);  color:var(--r600); }
        .stat-value { font-family:var(--fd); font-size:2.2rem; font-weight:700; line-height:1; }
        .sv-green  { color:var(--g600); } .sv-indigo { color:var(--i600); } .sv-red { color:var(--r600); }
        .stat-label { font-size:12px; color:var(--n400); margin-top:5px; font-weight:500; }
        .stat-accent { position:absolute; bottom:0; left:0; right:0; height:3px; }
        .sa-green  { background:linear-gradient(90deg,var(--g400),var(--t400)); }
        .sa-indigo { background:linear-gradient(90deg,var(--i400),#a78bfa); }
        .sa-red    { background:linear-gradient(90deg,var(--r400),#fb923c); }

        /* ─── CARD ─── */
        .card {
            background:var(--n0); border-radius:var(--r-lg);
            border:1px solid var(--n200); overflow:hidden;
            box-shadow:var(--sh1); margin-bottom:1.5rem;
        }
        .card-head {
            padding:1rem 1.5rem; border-bottom:1px solid var(--n100);
            display:flex; align-items:center; justify-content:space-between;
        }
        .card-title {
            font-family:var(--fd); font-size:16px; font-weight:600;
            color:var(--n700); display:flex; align-items:center; gap:9px;
        }
        .ct-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
        .ct-dot-green { background:var(--g400); }
        .ct-dot-teal  { background:var(--t400); }
        .ct-dot-indigo { background:var(--i400); }
        .ct-dot-amber  { background:var(--a400); }
        .ct-dot-red    { background:var(--r400); }

        .chip {
            display:inline-flex; align-items:center; gap:5px;
            padding:4px 12px; border-radius:50px;
            font-size:11.5px; font-weight:600; border:1px solid;
        }
        .chip-green { background:var(--g50); color:var(--g700); border-color:var(--g200); }
        .chip-teal  { background:#e0f7f5; color:var(--t600); border-color:#b2e9e4; }
        .chip-indigo{ background:var(--i50); color:var(--i600); border-color:var(--i100); }
        .chip-amber { background:var(--a50); color:var(--a600); border-color:var(--a100); }
        .chip-red   { background:var(--r50); color:var(--r600); border-color:var(--r100); }

        /* ─── TABLE ─── */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead tr { background:var(--n50); }
        th {
            padding:10px 16px; font-size:10px; font-weight:700;
            color:var(--n400); text-transform:uppercase; letter-spacing:1.2px;
            text-align:left; border-bottom:1.5px solid var(--n100); white-space:nowrap;
        }
        td { padding:13px 16px; font-size:13.5px; border-bottom:1px solid var(--n100); vertical-align:middle; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr:hover { background:var(--g50); }

        .pkg-name { font-weight:600; color:var(--n700); }
        .pkg-desc { font-size:12px; color:var(--n400); margin-top:2px; max-width:220px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .price-tag { font-weight:600; color:var(--g600); font-size:14px; }

        .duration-pill {
            display:inline-flex; align-items:center; gap:5px;
            padding:4px 11px; border-radius:50px;
            background:var(--a50); color:var(--a600);
            border:1px solid var(--a100); font-size:12px; font-weight:500;
        }

        .date-cell strong { display:block; font-weight:500; color:var(--n700); }
        .date-cell span { font-size:12px; color:var(--n400); }

        .slot-wrap { display:flex; align-items:center; gap:8px; min-width:110px; }
        .slot-track { flex:1; height:5px; border-radius:3px; background:var(--n200); overflow:hidden; }
        .slot-fill { height:100%; border-radius:3px; background:linear-gradient(90deg,var(--g400),var(--t400)); }
        .slot-fill.full { background:linear-gradient(90deg,var(--r400),#fb923c); }
        .slot-text { font-size:11.5px; color:var(--n400); white-space:nowrap; }
        .slot-text.full { color:var(--r600); font-weight:600; }

        /* Status badges */
        .status-pill {
            display:inline-flex; align-items:center; gap:5px;
            padding:3px 10px; border-radius:50px;
            font-size:11px; font-weight:600; border:1px solid;
        }
        .sp-pending  { background:var(--a50);  color:var(--a600); border-color:var(--a100); }
        .sp-confirmed{ background:var(--g50);  color:var(--g600); border-color:var(--g200); }
        .sp-cancelled{ background:var(--r50);  color:var(--r600); border-color:var(--r100); }
        .sp-paid     { background:var(--g50);  color:var(--g600); border-color:var(--g200); }
        .sp-unpaid   { background:var(--r50);  color:var(--r600); border-color:var(--r100); }
        .sp-refunded { background:var(--i50);  color:var(--i600); border-color:var(--i100); }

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
        .btn-outline { background:var(--g50); color:var(--g700); border-color:var(--g200); }
        .btn-outline:hover { background:var(--g100); border-color:var(--g300); }
        .btn-primary { background:var(--g600); color:#fff; border-color:var(--g600); }
        .btn-primary:hover { background:var(--g700); }
        .btn-danger  { background:var(--r50);  color:var(--r600); border-color:var(--r200,#fca5a5); }
        .btn-danger:hover  { background:var(--r100); }
        .btn-disabled { background:var(--n100); color:var(--n400); border-color:var(--n200); cursor:not-allowed; }

        /* ─── EMPTY STATE ─── */
        .empty-state { padding:3rem 2rem; text-align:center; }
        .empty-icon { font-size:2.5rem; color:var(--n300); margin-bottom:.875rem; }
        .empty-title { font-family:var(--fd); font-size:1.1rem; color:var(--n500); margin-bottom:.375rem; }
        .empty-sub { font-size:13px; color:var(--n400); }

        /* ─── MODAL ─── */
        .modal-overlay {
            position:fixed; inset:0; z-index:500;
            background:rgba(0,0,0,.45); backdrop-filter:blur(3px);
            display:flex; align-items:center; justify-content:center;
            padding:1rem;
            opacity:0; visibility:hidden; transition:all .2s;
        }
        .modal-overlay.open { opacity:1; visibility:visible; }
        .modal {
            background:var(--n0); border-radius:var(--r-xl);
            width:100%; max-width:520px;
            box-shadow:0 20px 60px rgba(0,0,0,.2);
            transform:translateY(16px); transition:transform .2s;
            overflow:hidden; max-height:90vh; display:flex; flex-direction:column;
        }
        .modal-overlay.open .modal { transform:translateY(0); }
        .modal-head {
            padding:1.25rem 1.5rem; border-bottom:1px solid var(--n100);
            display:flex; align-items:center; justify-content:space-between;
            background:linear-gradient(135deg,var(--g700),var(--g500));
            flex-shrink:0;
        }
        .modal-title { font-family:var(--fd); font-size:18px; font-weight:700; color:#fff; }
        .modal-subtitle { font-size:12px; color:rgba(255,255,255,.65); margin-top:2px; }
        .modal-close {
            width:32px; height:32px; border-radius:50%;
            background:rgba(255,255,255,.15); border:none; color:#fff;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; transition:background .15s; flex-shrink:0;
        }
        .modal-close:hover { background:rgba(255,255,255,.25); }
        .modal-body { padding:1.5rem; overflow-y:auto; flex:1; }
        .modal-foot {
            padding:1rem 1.5rem; border-top:1px solid var(--n100);
            display:flex; gap:10px; justify-content:flex-end;
            flex-shrink:0;
        }

        /* ─── FORM ─── */
        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; font-size:12px; font-weight:600; color:var(--n600); margin-bottom:6px; letter-spacing:.3px; }
        .form-label span { color:var(--r600); }
        .form-input, .form-select, .form-textarea {
            width:100%; padding:9px 13px; border-radius:var(--r-md);
            border:1.5px solid var(--n200); font-family:var(--fb);
            font-size:13.5px; color:var(--n700);
            background:var(--n0); transition:border-color .15s, box-shadow .15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline:none; border-color:var(--g400);
            box-shadow:0 0 0 3px rgba(47,184,120,.12);
        }
        .form-textarea { resize:vertical; min-height:80px; }
        .form-hint { font-size:11px; color:var(--n400); margin-top:4px; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }

        /* Info box */
        .info-box {
            padding:12px 16px; border-radius:var(--r-md);
            background:var(--g50); border:1px solid var(--g200);
            font-size:13px; color:var(--g700);
            display:flex; gap:10px; align-items:flex-start; margin-bottom:1.25rem;
        }
        .info-box i { color:var(--g500); margin-top:1px; flex-shrink:0; }
        .info-box.amber { background:var(--a50); border-color:var(--a100); color:var(--a600); }
        .info-box.amber i { color:var(--a400); }

        /* ─── TICKET CARD ─── */
        .ticket-card {
            border:1px solid var(--n200); border-radius:var(--r-lg);
            overflow:hidden; margin-bottom:1rem; box-shadow:var(--sh1);
        }
        .ticket-head {
            background:linear-gradient(135deg,var(--g700),var(--g500));
            padding:1rem 1.5rem; display:flex; align-items:center; justify-content:space-between;
        }
        .ticket-head-left h3 { font-family:var(--fd); font-size:16px; color:#fff; }
        .ticket-head-left p  { font-size:12px; color:rgba(255,255,255,.65); margin-top:2px; }
        .ticket-code {
            background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25);
            border-radius:var(--r-sm); padding:5px 12px;
            font-family:monospace; font-size:14px; color:#fff; letter-spacing:2px;
        }
        .ticket-body { padding:1.25rem 1.5rem; display:flex; gap:1.5rem; flex-wrap:wrap; }
        .ticket-detail { flex:1; min-width:140px; }
        .ticket-detail-label { font-size:10px; font-weight:700; color:var(--n400); text-transform:uppercase; letter-spacing:.8px; margin-bottom:3px; }
        .ticket-detail-val   { font-size:13.5px; font-weight:600; color:var(--n700); }
        .ticket-footer {
            padding:.875rem 1.5rem; background:var(--n50); border-top:1px dashed var(--n200);
            display:flex; align-items:center; justify-content:space-between;
        }
        .ticket-qr {
            width:56px; height:56px; border-radius:8px;
            background:var(--n200); display:flex; align-items:center; justify-content:center;
            color:var(--n400); font-size:22px;
        }

        /* ─── ALERTS ─── */
        .alert {
            padding:12px 16px; border-radius:var(--r-md); margin-bottom:1rem;
            font-size:13px; display:flex; gap:10px; align-items:center;
            border:1px solid;
        }
        .alert-success { background:var(--g50); color:var(--g700); border-color:var(--g200); }
        .alert-error   { background:var(--r50); color:var(--r600); border-color:var(--r100); }

        /* ─── MOBILE NAV ─── */
        .mobile-nav {
            display:none; position:fixed; bottom:0; left:0; right:0; z-index:100;
            background:var(--g800); border-top:1px solid rgba(255,255,255,.08);
            padding:.5rem 0 .75rem;
        }
        .mobile-nav-inner { display:flex; justify-content:space-around; }
        .mob-nav-btn {
            display:flex; flex-direction:column; align-items:center; gap:3px;
            color:rgba(255,255,255,.55); font-size:10px; cursor:pointer;
            background:none; border:none; font-family:var(--fb); padding:4px 12px;
            border-radius:var(--r-md); transition:all .15s;
        }
        .mob-nav-btn i { font-size:18px; }
        .mob-nav-btn.active { color:var(--g300); }
        .mob-nav-btn:hover  { color:#fff; }

        /* ─── RESPONSIVE ─── */
        @media (max-width:768px) {
            .nav-links { display:none; }
            .page-tabs { display:none; }
            .mobile-nav { display:block; }
            .content { padding:1rem; padding-bottom:6rem; }
            .stats { grid-template-columns:1fr 1fr; }
            .hero-badge { display:none; }
            .form-row { grid-template-columns:1fr; }
        }
        @media (max-width:480px) {
            .stats { grid-template-columns:1fr; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width:6px; height:6px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:var(--n300); border-radius:3px; }
    </style>
</head>
<body>

@include('user.partials.navbar')

<div class="content">
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@include('user.partials.mobile-nav')
@include('user.partials.modals')

<script>
    // ==================== TAB SWITCHING SYSTEM ====================
    let currentTab = 'dashboard';

    function switchTab(tab, triggerEl = null) {
        // Sembunyikan semua panel
        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.remove('active');
        });
        
        // Tampilkan panel yang dipilih
        const activePanel = document.getElementById('panel-' + tab);
        if (activePanel) {
            activePanel.classList.add('active');
            currentTab = tab;
        } else {
            console.error('Panel not found: panel-' + tab);
            return false;
        }

        // Update active class pada nav-link (desktop)
        document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
        // Update active class pada page-tab (jika ada)
        document.querySelectorAll('.page-tab').forEach(tabEl => tabEl.classList.remove('active'));
        // Update active class pada mobile nav
        document.querySelectorAll('.mob-nav-btn').forEach(btn => btn.classList.remove('active'));

        // Aktifkan elemen trigger jika diberikan
        if (triggerEl && triggerEl.classList) {
            triggerEl.classList.add('active');
        } else {
            // Cari elemen yang memiliki onclick dengan tab yang sama
            document.querySelectorAll(`[onclick*="switchTab('${tab}'"]`).forEach(el => {
                el.classList.add('active');
            });
        }

        // Simpan ke URL hash (opsional)
        if (tab !== 'dashboard') {
            location.hash = '#' + tab;
        } else {
            history.pushState(null, null, ' ');
        }
        
        return false;
    }

    // Inisialisasi tab dari hash URL saat load
    function initTabFromHash() {
        const hash = location.hash.replace('#', '');
        const validTabs = ['dashboard', 'paket', 'jadwal', 'reservasi', 'pembayaran', 'tiket', 'profil'];
        if (hash && validTabs.includes(hash)) {
            switchTab(hash);
        } else {
            switchTab('dashboard');
        }
    }

    // ==================== DROPDOWN ====================
    function toggleDropdown(el) {
        el.classList.toggle('open');
        if (event) event.stopPropagation();
    }
    function closeDropdown() {
        const avatarBtn = document.getElementById('avatarBtn');
        if (avatarBtn) avatarBtn.classList.remove('open');
    }
    document.addEventListener('click', closeDropdown);

    // ==================== BOOKING MODAL ====================
    let bmPrice = 0, bmMin = 1, bmMax = 20, bmSlots = 20;

    function openBookModal(schedId, pkgName, date, time, price, min, max, slots) {
        bmPrice = price;
        bmMin = min;
        bmMax = max;
        bmSlots = slots;
        document.getElementById('bm-schedule-id').value = schedId;
        document.getElementById('bm-pkg-name').textContent = pkgName;
        document.getElementById('bm-subtitle').textContent = date + ' · ' + time;
        document.getElementById('bm-detail').textContent = date + ' | ' + time;
        const inp = document.getElementById('bm-persons');
        inp.min = min;
        inp.max = Math.min(max, slots);
        inp.value = min;
        document.getElementById('bm-persons-hint').textContent = `Min: ${min} | Maks: ${max} | Slot tersedia: ${slots}`;
        calcTotal();
        document.getElementById('bookModal').classList.add('open');
    }

    function closeBookModal() {
        document.getElementById('bookModal').classList.remove('open');
    }

    function calcTotal() {
        const n = parseInt(document.getElementById('bm-persons').value) || 0;
        const total = n * bmPrice;
        document.getElementById('bm-total').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
    }

    // ==================== PAYMENT MODAL ====================
    function openPayModal(paymentId, amount, bookingCode) {
        document.getElementById('pm-id').value = paymentId;
        document.getElementById('pm-amount').innerText = 'Rp ' + amount.toLocaleString('id-ID');
        document.getElementById('pm-code').innerText = bookingCode;
        document.getElementById('pm-subtitle').innerText = 'Booking: ' + bookingCode;
        document.getElementById('payModal').classList.add('open');
    }

    function closePayModal() {
        document.getElementById('payModal').classList.remove('open');
    }

    // ==================== DETAIL PAKET ====================
window.showDetailPaket = function(btn) {
    var name = btn.getAttribute('data-name');
    var desc = btn.getAttribute('data-desc');
    var facilities = JSON.parse(btn.getAttribute('data-facilities') || '[]');
    var itinerary = JSON.parse(btn.getAttribute('data-itinerary') || '[]');
    var price = btn.getAttribute('data-price');
    var duration = btn.getAttribute('data-duration');
    var min = btn.getAttribute('data-min');
    var max = btn.getAttribute('data-max');
    var category = btn.getAttribute('data-category');
    var isActive = btn.getAttribute('data-active') === '1';
    var packageId = btn.getAttribute('data-id');

    document.getElementById('modalPaketTitle').innerHTML = name;
    document.getElementById('modalPaketBody').innerHTML = `
        <div style="margin-bottom:1rem"><strong>Deskripsi:</strong><br>${desc || '-'}</div>
        <div style="margin-bottom:1rem"><strong>Fasilitas:</strong><br>${facilities.length ? facilities.join(', ') : '-'}</div>
        <div style="margin-bottom:1rem"><strong>Itinerary:</strong><br>${itinerary.length ? itinerary.join(', ') : '-'}</div>
        <div style="margin-bottom:1rem"><strong>Harga:</strong> Rp ${price}<br>
        <strong>Durasi:</strong> ${duration} jam<br>
        <strong>Kapasitas:</strong> ${min} – ${max} orang<br>
        <strong>Kategori:</strong> ${category}<br>
        <strong>Status:</strong> ${isActive ? '<span style="color:#10b981;">Open</span>' : '<span style="color:#ef4444;">Tutup</span>'}</div>
    `;

    var footer = document.getElementById('modalPaketFooter');
    if (isActive) {
        footer.innerHTML = `
            <button type="button" class="btn btn-primary" onclick="pesanPaket(${packageId})">Pesan Sekarang (Lihat Jadwal)</button>
            <button type="button" class="btn btn-secondary" onclick="closeModalPaket()">Tutup</button>
        `;
    } else {
        footer.innerHTML = `<button type="button" class="btn btn-secondary" onclick="closeModalPaket()">Tutup</button>`;
    }

    // Gunakan class 'open' untuk menampilkan modal (sesuai CSS)
    document.getElementById('modalPaketDetail').classList.add('open');
};

window.pesanPaket = function(packageId) {
    closeModalPaket();
    if (typeof window.switchTab === 'function') {
        window.switchTab('jadwal');
    } else {
        window.location.href = window.location.pathname + '#jadwal';
        location.reload();
    }
};

window.closeModalPaket = function() {
    document.getElementById('modalPaketDetail').classList.remove('open');
};

    window.closeModalPaket = function() {
        var modal = document.getElementById('modalPaketDetail');
        modal.classList.remove('open');
    };

    window.pesanPaket = function(packageId) {
        closeModalPaket();
        if (typeof window.switchTab === 'function') {
            window.switchTab('jadwal');
            // Optional: nanti bisa filter jadwal berdasarkan packageId
        } else {
            window.location.href = window.location.pathname + '#jadwal';
            location.reload();
        }
    };

    window.closeModalPaket = function() {
        document.getElementById('modalPaketDetail').style.display = 'none';
    };

    // Tutup modal jika klik overlay
    document.addEventListener('click', function(e) {
        var modal = document.getElementById('modalPaketDetail');
        if (modal && e.target === modal) closeModalPaket();
    });

    // Jalankan inisialisasi setelah halaman siap
    document.addEventListener('DOMContentLoaded', initTabFromHash);
</script>

</body>
</html>