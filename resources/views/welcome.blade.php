<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Cheppy Farm') }} – Edu Wisata Baduy Luar</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --g50:  #f0faf4; --g100: #d2f0e0; --g200: #a5e1c2;
            --g300: #6dcc9e; --g400: #2fb878; --g500: #1a9e60;
            --g600: #138049; --g700: #0e6338; --g800: #094a28;
            --t400: #16c2b0; --t500: #0fa898;
            --a400: #f59e0b; --a600: #d97706;
            --n0:   #ffffff;
            --n50:  #f7faf8; --n100: #eef3f0; --n200: #d8e5dd;
            --n300: #b3c9bc; --n400: #7d9e8a; --n500: #546b5d;
            --n600: #3a4d42; --n700: #263530; --n800: #161f1b;
            --bg:        #0d1f16;
            --bg-2:      #0a1a12;
            --surface:   rgba(255,255,255,.03);
            --surface-2: rgba(255,255,255,.055);
            --border:    rgba(47,184,120,.14);
            --border-2:  rgba(47,184,120,.28);
            --gold:      #2fb878;
            --gold-2:    #6dcc9e;
            --gold-3:    #a5e1c2;
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body:    'Outfit', system-ui, sans-serif;
            --r-sm:  8px;
            --r-md:  14px;
            --r-lg:  20px;
            --r-xl:  28px;
            --r-pill: 999px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: #d2f0e0;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 0%, rgba(47,184,120,.1) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 100%, rgba(22,194,176,.07) 0%, transparent 60%);
            pointer-events: none;
        }

        .page { position: relative; z-index: 1; }

        /* ───────────────────── NAV ───────────────────── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 200;
            padding: 0 3rem;
            height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(13,31,22,0.88);
            backdrop-filter: blur(20px) saturate(150%);
            border-bottom: 1px solid var(--border);
        }

        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-emblem {
            width: 38px; height: 38px;
            border: 1.5px solid var(--g400);
            border-radius: var(--r-md);
            display: flex; align-items: center; justify-content: center;
            background: rgba(47,184,120,.1);
        }
        .nav-emblem i { color: var(--g300); font-size: 15px; }
        .nav-wordmark { line-height: 1; }
        .nav-name {
            font-family: var(--font-display); font-size: 18px; font-weight: 600;
            color: #d2f0e0; letter-spacing: .5px; display: block;
        }
        .nav-sub { font-size: 9.5px; color: var(--g400); letter-spacing: 2.5px; text-transform: uppercase; margin-top: 1px; }

        .nav-links { display: flex; align-items: center; gap: .5rem; }
        .nav-link {
            padding: 7px 18px; border-radius: var(--r-pill);
            font-size: 13px; font-weight: 400;
            text-decoration: none; font-family: var(--font-body); letter-spacing: .3px;
            transition: all .2s; color: rgba(210,240,224,.6);
        }
        .nav-link:hover { color: #d2f0e0; background: rgba(47,184,120,.08); }
        .nav-link-cta {
            border: 1px solid rgba(47,184,120,.4);
            color: var(--g300);
            background: rgba(47,184,120,.08);
        }
        .nav-link-cta:hover { background: rgba(47,184,120,.18); color: var(--g200); border-color: var(--g400); }

        /* ───────────────────── HERO ───────────────────── */
        .hero {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative; overflow: hidden;
        }

        .hero-left {
            display: flex; flex-direction: column; justify-content: center;
            padding: 10rem 4rem 6rem 5rem;
            position: relative; z-index: 2;
        }

        .hero-right { position: relative; overflow: hidden; }

        .hero-mosaic {
            position: absolute; inset: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr 1fr;
            gap: 4px; padding: 4px;
        }
        .mosaic-cell { overflow: hidden; border-radius: var(--r-md); position: relative; }
        .mosaic-cell-large { grid-row: span 2; }

        .photo-label {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 10px 14px;
            background: linear-gradient(0deg, rgba(13,31,22,.85) 0%, transparent 100%);
            font-size: 11px; color: rgba(210,240,224,.65); letter-spacing: 1px;
            text-transform: uppercase; font-weight: 500;
            border-radius: 0 0 var(--r-md) var(--r-md);
        }

        .hero-overlay-bar {
            position: absolute; left: 0; top: 0; bottom: 0; width: 80px; z-index: 3;
            background: linear-gradient(90deg, var(--bg) 0%, transparent 100%);
        }

        .hero-kicker {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 1.75rem;
        }
        .kicker-line { width: 32px; height: 1.5px; background: var(--g400); border-radius: 2px; }
        .kicker-text {
            font-size: 11px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--g400); font-weight: 500;
        }

        .hero-headline {
            font-family: var(--font-display);
            font-size: clamp(3.4rem, 5.5vw, 5.2rem);
            font-weight: 600; line-height: 1.04;
            color: #e8f7ef; margin-bottom: 1.75rem;
        }
        .hero-headline em { font-style: italic; color: var(--g300); }
        .hero-headline .break-word {
            display: block; font-weight: 400;
            font-size: clamp(2.8rem, 4.5vw, 4.2rem);
        }

        .hero-desc {
            font-size: 15px; color: rgba(210,240,224,.55); line-height: 1.75;
            max-width: 400px; margin-bottom: 2.5rem; font-weight: 300;
        }

        .hero-actions { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 13px 32px; background: var(--g500);
            color: #fff; font-size: 13px; font-weight: 600;
            text-decoration: none; font-family: var(--font-body);
            letter-spacing: .5px; text-transform: uppercase;
            transition: all .25s; border: none; cursor: pointer;
            border-radius: var(--r-pill);
        }
        .btn-primary:hover { background: var(--g400); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(47,184,120,.3); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 28px; border: 1.5px solid rgba(47,184,120,.3);
            color: rgba(210,240,224,.7); font-size: 13px; font-weight: 400;
            text-decoration: none; font-family: var(--font-body); letter-spacing: .3px;
            transition: all .2s; border-radius: var(--r-pill);
        }
        .btn-outline:hover { border-color: var(--g400); color: #d2f0e0; background: rgba(47,184,120,.07); }

        .hero-badges {
            display: flex; align-items: center; gap: 2rem;
            margin-top: 3.5rem; padding-top: 2rem;
            border-top: 1px solid rgba(47,184,120,.1);
        }
        .badge-num {
            font-family: var(--font-display); font-size: 2rem; font-weight: 600;
            color: #e8f7ef; line-height: 1;
        }
        .badge-num sup { font-size: 1rem; color: var(--g400); }
        .badge-label { font-size: 11.5px; color: rgba(210,240,224,.4); margin-top: 3px; font-weight: 300; }
        .badge-sep { width: 1px; height: 32px; background: rgba(47,184,120,.15); }

        /* ───────────────────── WISATA SECTION ───────────────────── */
        .wisata-section {
            padding: 8rem 5rem;
            max-width: 1400px; margin: 0 auto;
        }

        .section-kicker {
            display: flex; align-items: center; gap: 10px;
            font-size: 11px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--g400); font-weight: 500; margin-bottom: 1rem;
        }
        .section-kicker::before { content: ''; width: 28px; height: 1.5px; background: var(--g400); border-radius: 2px; }
        .section-heading {
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 600; color: #e8f7ef; line-height: 1.12;
        }
        .section-heading em { font-style: italic; color: var(--g300); }
        .section-header { margin-bottom: 4rem; }

        .wisata-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .wisata-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: all .3s; position: relative; cursor: pointer;
        }
        .wisata-card:hover { border-color: var(--border-2); transform: translateY(-5px); box-shadow: 0 16px 40px rgba(0,0,0,.35), 0 0 0 1px rgba(47,184,120,.12); }
        .wisata-card:hover .wisata-img-inner { transform: scale(1.04); }

        .wisata-img { height: 220px; overflow: hidden; position: relative; }
        .wisata-img-inner { width: 100%; height: 100%; transition: transform .5s ease; }

        .wi-1 { background: linear-gradient(160deg, #0e3d20 0%, #061a0e 50%, #0d2d18 100%); }
        .wi-2 { background: linear-gradient(160deg, #1a3020 0%, #0d2018 60%, #061410 100%); }
        .wi-3 { background: linear-gradient(160deg, #06282a 0%, #041e20 50%, #0e3d25 100%); }
        .wi-4 { background: linear-gradient(160deg, #112a12 0%, #0a1e0c 50%, #1e4020 100%); }
        .wi-5 { background: linear-gradient(160deg, #2a1a10 0%, #1a1008 50%, #301e0e 100%); }
        .wi-6 { background: linear-gradient(160deg, #061a28 0%, #041220 50%, #062818 100%); }

        .wisata-tag {
            position: absolute; top: 14px; left: 14px;
            padding: 4px 14px; font-size: 10.5px; font-weight: 600;
            letter-spacing: 1px; text-transform: uppercase;
            background: rgba(13,31,22,.8); color: var(--g300);
            backdrop-filter: blur(8px);
            border-radius: var(--r-pill);
            border: 1px solid rgba(47,184,120,.25);
        }

        .wisata-body { padding: 1.5rem 1.5rem 1.75rem; }
        .wisata-category {
            font-size: 10.5px; color: var(--g400); letter-spacing: 2px;
            text-transform: uppercase; font-weight: 500; margin-bottom: .5rem;
        }
        .wisata-name {
            font-family: var(--font-display); font-size: 1.35rem; font-weight: 600;
            color: #e8f7ef; margin-bottom: .625rem; line-height: 1.2;
        }
        .wisata-desc {
            font-size: 13.5px; color: rgba(210,240,224,.5); line-height: 1.65;
            margin-bottom: 1.25rem; font-weight: 300;
        }
        .wisata-meta {
            display: flex; align-items: center; justify-content: space-between;
            padding-top: 1rem; border-top: 1px solid rgba(47,184,120,.1);
        }
        .wisata-duration {
            display: flex; align-items: center; gap: 6px;
            font-size: 12.5px; color: rgba(210,240,224,.4);
        }
        .wisata-duration i { color: var(--g400); font-size: 12px; }
        .wisata-price {
            font-family: var(--font-display); font-size: 1.1rem; font-weight: 600;
            color: var(--g300);
        }

        /* ───────────────────── EXPERIENCE ───────────────────── */
        .experience-section {
            padding: 8rem 5rem;
            background: rgba(47,184,120,.04);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .experience-inner { max-width: 1300px; margin: 0 auto; }

        .exp-layout {
            display: grid; grid-template-columns: 1fr 1.2fr;
            gap: 6rem; align-items: start;
        }
        .exp-left { position: sticky; top: 100px; }
        .exp-quote {
            font-family: var(--font-display); font-size: 1.6rem; font-weight: 400;
            font-style: italic; color: rgba(210,240,224,.8); line-height: 1.5;
            margin: 2rem 0; padding-left: 1.5rem;
            border-left: 2px solid var(--g500);
            border-radius: 0 0 0 4px;
        }
        .exp-info-cards { display: flex; flex-direction: column; gap: .75rem; margin-top: 2.5rem; }
        .exp-info-card {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 18px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-md);
            transition: border-color .2s;
        }
        .exp-info-card:hover { border-color: var(--border-2); }
        .exp-info-icon {
            width: 38px; height: 38px; flex-shrink: 0;
            border: 1px solid rgba(47,184,120,.25);
            border-radius: var(--r-sm);
            display: flex; align-items: center; justify-content: center;
            background: rgba(47,184,120,.08);
        }
        .exp-info-icon i { color: var(--g400); font-size: 15px; }
        .exp-info-text strong { display: block; font-size: 13px; font-weight: 500; color: #e8f7ef; }
        .exp-info-text span { font-size: 12px; color: rgba(210,240,224,.4); }

        .timeline { position: relative; padding-left: 2.5rem; }
        .timeline::before {
            content: '';
            position: absolute; left: 10px; top: 8px; bottom: 8px;
            width: 1.5px; background: linear-gradient(180deg, var(--g500) 0%, rgba(47,184,120,.1) 100%);
            border-radius: 2px;
        }
        .tl-item { position: relative; margin-bottom: 2.5rem; }
        .tl-item:last-child { margin-bottom: 0; }
        .tl-dot {
            position: absolute; left: -2.5rem; top: 6px;
            width: 20px; height: 20px; border-radius: 50%;
            border: 1.5px solid var(--g500);
            background: var(--bg);
            display: flex; align-items: center; justify-content: center;
        }
        .tl-dot i { color: var(--g400); font-size: 8px; }
        .tl-time { font-size: 10.5px; color: var(--g400); letter-spacing: 2px; text-transform: uppercase; font-weight: 500; margin-bottom: .375rem; }
        .tl-title { font-family: var(--font-display); font-size: 1.2rem; font-weight: 600; color: #e8f7ef; margin-bottom: .375rem; }
        .tl-desc { font-size: 13.5px; color: rgba(210,240,224,.5); line-height: 1.6; font-weight: 300; }

        /* ───────────────────── PACKAGES ───────────────────── */
        .packages-section {
            padding: 8rem 5rem;
            max-width: 1400px; margin: 0 auto;
        }

        .pkg-grid-new {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem; margin-top: 3.5rem;
        }

        .pkg-card-new {
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 2.5rem 2rem;
            position: relative; overflow: hidden;
            transition: all .3s;
            background: var(--surface);
        }
        .pkg-card-new:hover { border-color: var(--border-2); transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.3), 0 0 0 1px rgba(47,184,120,.1); }
        .pkg-card-new.featured-pkg {
            background: rgba(47,184,120,.07);
            border-color: rgba(47,184,120,.35);
        }

        .pkg-tier {
            font-size: 10.5px; letter-spacing: 3px; text-transform: uppercase;
            color: var(--g400); font-weight: 600; margin-bottom: 1rem;
        }
        .pkg-name-new {
            font-family: var(--font-display); font-size: 1.65rem; font-weight: 600;
            color: #e8f7ef; margin-bottom: .5rem; line-height: 1.1;
        }
        .pkg-tagline {
            font-size: 13px; color: rgba(210,240,224,.45); margin-bottom: 2rem;
            font-weight: 300; line-height: 1.6;
        }

        .pkg-price-new {
            display: flex; align-items: baseline; gap: 6px;
            margin-bottom: 1.75rem; padding-bottom: 1.75rem;
            border-bottom: 1px solid rgba(47,184,120,.1);
        }
        .pkg-amount { font-family: var(--font-display); font-size: 2.2rem; font-weight: 600; color: var(--g300); }
        .pkg-per { font-size: 13px; color: rgba(210,240,224,.35); }

        .pkg-list { list-style: none; margin-bottom: 2rem; }
        .pkg-list li {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 13.5px; color: rgba(210,240,224,.6);
            padding: 7px 0; border-bottom: 1px solid rgba(47,184,120,.05);
            font-weight: 300;
        }
        .pkg-list li:last-child { border-bottom: none; }
        .pkg-list li i { color: var(--g400); font-size: 11px; margin-top: 3px; flex-shrink: 0; }

        .btn-pkg-new {
            display: block; text-align: center;
            padding: 12px 24px; font-size: 12.5px; font-weight: 600;
            text-decoration: none; font-family: var(--font-body);
            letter-spacing: 1px; text-transform: uppercase;
            transition: all .2s; border-radius: var(--r-pill);
        }
        .btn-pkg-green { background: var(--g500); color: #fff; }
        .btn-pkg-green:hover { background: var(--g400); box-shadow: 0 8px 24px rgba(47,184,120,.3); }
        .btn-pkg-border { border: 1.5px solid rgba(47,184,120,.35); color: var(--g300); }
        .btn-pkg-border:hover { background: rgba(47,184,120,.1); border-color: var(--g400); }

        /* ───────────────────── TESTIMONIALS ───────────────────── */
        .testimonials-section {
            padding: 8rem 5rem;
            background: rgba(47,184,120,.03);
            border-top: 1px solid var(--border);
        }
        .testimonials-inner { max-width: 1300px; margin: 0 auto; }

        .testi-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem; margin-top: 3.5rem;
        }

        .testi-card {
            padding: 2rem;
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            background: var(--surface);
            transition: all .25s;
        }
        .testi-card:hover { border-color: var(--border-2); transform: translateY(-2px); }

        .testi-stars { color: var(--g400); font-size: 12px; letter-spacing: 2px; margin-bottom: 1rem; }
        .testi-quote {
            font-family: var(--font-display); font-size: 1.1rem; font-weight: 400;
            font-style: italic; color: #e8f7ef; line-height: 1.65;
            margin-bottom: 1.5rem;
        }
        .testi-author { display: flex; align-items: center; gap: 10px; }
        .testi-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            border: 1.5px solid rgba(47,184,120,.35);
            background: rgba(47,184,120,.1);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--font-display); font-size: 14px; font-weight: 600;
            color: var(--g300);
        }
        .testi-name { font-size: 13px; font-weight: 500; color: #e8f7ef; }
        .testi-role { font-size: 11.5px; color: rgba(210,240,224,.4); margin-top: 1px; }

        /* ───────────────────── CTA ───────────────────── */
        .cta-section {
            padding: 0 5rem 8rem;
            max-width: 1400px; margin: 0 auto;
        }
        .cta-inner {
            position: relative; overflow: hidden;
            padding: 5rem 5rem;
            background: rgba(47,184,120,.07);
            border: 1px solid rgba(47,184,120,.25);
            border-radius: var(--r-xl);
            text-align: center;
        }
        .cta-inner::before {
            content: ''; position: absolute;
            top: -100px; right: -100px;
            width: 360px; height: 360px; border-radius: 50%;
            background: radial-gradient(circle, rgba(47,184,120,.1) 0%, transparent 70%);
            pointer-events: none;
        }
        .cta-inner::after {
            content: ''; position: absolute;
            bottom: -80px; left: -80px;
            width: 280px; height: 280px; border-radius: 50%;
            background: radial-gradient(circle, rgba(22,194,176,.07) 0%, transparent 70%);
            pointer-events: none;
        }
        .cta-ornament {
            font-family: var(--font-display); font-size: 4rem; font-weight: 400;
            font-style: italic; color: rgba(47,184,120,.15);
            line-height: 1; margin-bottom: 1rem; display: block;
        }
        .cta-heading {
            font-family: var(--font-display); font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 600; color: #e8f7ef; margin-bottom: 1rem; line-height: 1.2;
        }
        .cta-sub {
            font-size: 15px; color: rgba(210,240,224,.5); margin-bottom: 2.5rem;
            font-weight: 300; max-width: 420px; margin-left: auto; margin-right: auto; line-height: 1.7;
        }
        .cta-buttons { display: flex; align-items: center; justify-content: center; gap: 1rem; flex-wrap: wrap; }

        /* ───────────────────── FOOTER ───────────────────── */
        footer {
            border-top: 1px solid var(--border);
            padding: 2.5rem 5rem;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
        }
        .footer-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .footer-emblem {
            width: 28px; height: 28px;
            border: 1px solid rgba(47,184,120,.3); border-radius: var(--r-sm);
            display: flex; align-items: center; justify-content: center;
            background: rgba(47,184,120,.08);
        }
        .footer-emblem i { color: var(--g400); font-size: 11px; }
        .footer-name { font-family: var(--font-display); font-size: 15px; color: rgba(210,240,224,.5); }
        .footer-links { display: flex; gap: 1.75rem; }
        .footer-links a {
            font-size: 12.5px; color: rgba(210,240,224,.3);
            text-decoration: none; transition: color .15s; letter-spacing: .3px;
        }
        .footer-links a:hover { color: var(--g400); }
        .footer-copy { font-size: 12px; color: rgba(210,240,224,.2); }

        /* ───────────────────── ANIMATIONS ───────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hero-kicker   { animation: fadeUp .7s .0s  both; }
        .hero-headline { animation: fadeUp .7s .12s both; }
        .hero-desc     { animation: fadeUp .7s .22s both; }
        .hero-actions  { animation: fadeUp .7s .32s both; }
        .hero-badges   { animation: fadeUp .7s .42s both; }

        /* ───────────────────── RESPONSIVE ───────────────────── */
        @media (max-width: 1024px) {
            .hero { grid-template-columns: 1fr; min-height: auto; }
            .hero-right { height: 50vw; min-height: 320px; }
            .hero-overlay-bar { display: none; }
            .hero-left { padding: 8rem 2rem 4rem; text-align: center; align-items: center; }
            .hero-desc { text-align: center; }
            .exp-layout { grid-template-columns: 1fr; gap: 3rem; }
            .exp-left { position: static; }
            .wisata-grid, .pkg-grid-new, .testi-grid { grid-template-columns: 1fr; }
            nav, .wisata-section, .packages-section, .testimonials-section,
            .experience-section, .cta-section, footer {
                padding-left: 1.5rem; padding-right: 1.5rem;
            }
        }
        @media (max-width: 768px) {
            .hero-left { padding-top: 7rem; }
            .hero-right { height: 70vw; }
            .hero-badges { gap: 1.25rem; }
            .badge-sep { display: none; }
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ─── NAV ─── --}}
    <nav>
        <a href="/" class="nav-brand">
            <div class="nav-emblem"><i class="fas fa-leaf"></i></div>
            <div class="nav-wordmark">
                <span class="nav-name">Cheppy Farm</span>
                <span class="nav-sub">Edu Wisata</span>
            </div>
        </a>

        @if (Route::has('login'))
        <div class="nav-links">
            @auth
                <a href="{{ url('/dashboard') }}" class="nav-link">
                    <i class="fas fa-th-large" style="font-size:11px;margin-right:5px"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="nav-link nav-link-cta">
                        Daftar Sekarang
                    </a>
                @endif
            @endauth
        </div>
        @endif
    </nav>

    {{-- ─── HERO ─── --}}
    <section class="hero">
        <div class="hero-left">
            <div class="hero-kicker">
                <div class="kicker-line"></div>
                <span class="kicker-text">Wisata Edukasi Budaya &amp; Alam</span>
            </div>

            <h1 class="hero-headline">
                Jelajahi<br>
                <em>Keajaiban</em>
                <span class="break-word">Baduy Luar</span>
            </h1>

            <p class="hero-desc">
                Pengalaman wisata edukasi autentik di Cheppy Farm — kenali budaya Baduy, sentuh alam asli Banten, dan bawa pulang kenangan yang tak terlupakan.
            </p>

            <div class="hero-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        <i class="fas fa-th-large"></i> Ke Dashboard
                    </a>
                @else
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-compass"></i> Mulai Petualangan
                    </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-outline">
                        Masuk ke Akun <i class="fas fa-arrow-right" style="font-size:11px"></i>
                    </a>
                @endauth
            </div>

            <div class="hero-badges">
                <div>
                    <div class="badge-num">500<sup>+</sup></div>
                    <div class="badge-label">Pengunjung / Tahun</div>
                </div>
                <div class="badge-sep"></div>
                <div>
                    <div class="badge-num">3</div>
                    <div class="badge-label">Paket Wisata</div>
                </div>
                <div class="badge-sep"></div>
                <div>
                    <div class="badge-num">4.9<sup style="font-size:.9rem;color:var(--g400)">★</sup></div>
                    <div class="badge-label">Rating Tamu</div>
                </div>
                <div class="badge-sep"></div>
                <div>
                    <div class="badge-num">100<sup>%</sup></div>
                    <div class="badge-label">Autentik</div>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <div class="hero-mosaic">
                <div class="mosaic-cell mosaic-cell-large">
                    <div class="wisata-img-inner wi-1" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 300 400" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="0,280 80,140 160,280" fill="rgba(47,184,120,.25)"/>
                            <polygon points="80,280 180,100 300,280" fill="rgba(47,184,120,.35)"/>
                            <rect x="120" y="235" width="60" height="45" fill="rgba(14,99,56,.6)"/>
                            <polygon points="105,235 150,195 195,235" fill="rgba(9,74,40,.65)"/>
                            <rect x="40" y="250" width="8" height="30" fill="rgba(58,40,28,.5)"/>
                            <polygon points="44,210 28,256 60,256" fill="rgba(26,158,96,.5)"/>
                            <ellipse cx="150" cy="320" rx="130" ry="14" fill="rgba(22,194,176,.18)"/>
                        </svg>
                        <div class="photo-label">Kampung Baduy</div>
                    </div>
                </div>

                <div class="mosaic-cell">
                    <div class="wisata-img-inner wi-2" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="30" y="40" width="140" height="120" rx="2" fill="rgba(14,99,56,.35)"/>
                            <line x1="30" y1="60" x2="170" y2="60" stroke="rgba(47,184,120,.5)" stroke-width="4"/>
                            <line x1="30" y1="80" x2="170" y2="80" stroke="rgba(22,194,176,.4)" stroke-width="4"/>
                            <line x1="30" y1="100" x2="170" y2="100" stroke="rgba(47,184,120,.5)" stroke-width="4"/>
                            <line x1="30" y1="120" x2="170" y2="120" stroke="rgba(22,194,176,.4)" stroke-width="4"/>
                            <line x1="30" y1="140" x2="170" y2="140" stroke="rgba(47,184,120,.5)" stroke-width="4"/>
                            <line x1="60" y1="40" x2="60" y2="160" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                            <line x1="100" y1="40" x2="100" y2="160" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                            <line x1="140" y1="40" x2="140" y2="160" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                        </svg>
                        <div class="photo-label">Tenun Baduy</div>
                    </div>
                </div>

                <div class="mosaic-cell">
                    <div class="wisata-img-inner wi-3" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="100" width="200" height="100" fill="rgba(4,30,32,.7)"/>
                            <ellipse cx="100" cy="100" rx="200" ry="28" fill="rgba(22,194,176,.2)"/>
                            <rect x="20" y="20" width="6" height="100" fill="rgba(47,184,120,.45)"/>
                            <rect x="170" y="30" width="6" height="90" fill="rgba(47,184,120,.45)"/>
                            <ellipse cx="23" cy="55" rx="18" ry="8" fill="rgba(26,158,96,.4)"/>
                            <ellipse cx="173" cy="70" rx="18" ry="8" fill="rgba(26,158,96,.4)"/>
                            <ellipse cx="60" cy="112" rx="12" ry="5" fill="rgba(9,74,40,.55)"/>
                            <ellipse cx="130" cy="108" rx="9" ry="4" fill="rgba(9,74,40,.55)"/>
                        </svg>
                        <div class="photo-label">Sungai Ciujung</div>
                    </div>
                </div>

                <div class="mosaic-cell">
                    <div class="wisata-img-inner wi-5" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 200 200" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="20" y="80" width="50" height="80" fill="rgba(14,99,56,.45)"/>
                            <polygon points="10,80 45,50 80,80" fill="rgba(9,74,40,.5)"/>
                            <rect x="90" y="90" width="45" height="70" fill="rgba(14,99,56,.4)"/>
                            <polygon points="82,90 112,65 142,90" fill="rgba(9,74,40,.45)"/>
                            <rect x="150" y="95" width="40" height="65" fill="rgba(14,99,56,.35)"/>
                            <polygon points="143,95 170,72 197,95" fill="rgba(9,74,40,.4)"/>
                            <circle cx="45" cy="180" r="6" fill="rgba(47,184,120,.45)"/>
                            <circle cx="100" cy="175" r="6" fill="rgba(47,184,120,.35)"/>
                            <circle cx="155" cy="178" r="6" fill="rgba(47,184,120,.4)"/>
                        </svg>
                        <div class="photo-label">Pasar Tradisional</div>
                    </div>
                </div>
            </div>

            <div class="hero-overlay-bar"></div>
        </div>
    </section>

    {{-- ─── WISATA SECTION ─── --}}
    <section class="wisata-section" id="wisata">
        <div class="section-header">
            <div class="section-kicker">Destinasi Wisata</div>
            <h2 class="section-heading">Pengalaman yang<br><em>tak terlupakan</em></h2>
        </div>

        <div class="wisata-grid">
            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-1" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="0,160 100,60 200,160" fill="rgba(47,184,120,.3)"/>
                            <polygon points="100,160 220,40 340,160" fill="rgba(47,184,120,.4)"/>
                            <rect x="160" y="125" width="80" height="60" fill="rgba(14,99,56,.6)"/>
                            <polygon points="145,125 200,90 255,125" fill="rgba(9,74,40,.65)"/>
                            <rect x="185" y="140" width="20" height="30" fill="rgba(13,31,22,.5)"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Unggulan</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Budaya &amp; Tradisi</div>
                    <div class="wisata-name">Tur Kampung Baduy</div>
                    <div class="wisata-desc">Masuki kehidupan autentik masyarakat Baduy Luar — rumah adat, ritual harian, dan kearifan lokal yang terjaga.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 3 – 5 Jam</div>
                        <div class="wisata-price">Rp 150.000</div>
                    </div>
                </div>
            </div>

            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-2" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="60" y="30" width="280" height="160" rx="3" fill="rgba(14,99,56,.3)"/>
                            <line x1="60" y1="60" x2="340" y2="60" stroke="rgba(47,184,120,.5)" stroke-width="5"/>
                            <line x1="60" y1="90" x2="340" y2="90" stroke="rgba(22,194,176,.4)" stroke-width="5"/>
                            <line x1="60" y1="120" x2="340" y2="120" stroke="rgba(47,184,120,.5)" stroke-width="5"/>
                            <line x1="60" y1="150" x2="340" y2="150" stroke="rgba(22,194,176,.4)" stroke-width="5"/>
                            <line x1="60" y1="180" x2="340" y2="180" stroke="rgba(47,184,120,.5)" stroke-width="5"/>
                            <line x1="120" y1="30" x2="120" y2="190" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                            <line x1="200" y1="30" x2="200" y2="190" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                            <line x1="280" y1="30" x2="280" y2="190" stroke="rgba(210,240,224,.12)" stroke-width="3"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Edukasi</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Kerajinan Tangan</div>
                    <div class="wisata-name">Workshop Tenun Baduy</div>
                    <div class="wisata-desc">Pelajari teknik tenun tradisional langsung dari pengrajin Baduy — pulang dengan kain buatan tangan Anda sendiri.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 4 Jam</div>
                        <div class="wisata-price">Rp 200.000</div>
                    </div>
                </div>
            </div>

            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-3" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="110" width="400" height="120" fill="rgba(4,30,32,.65)"/>
                            <ellipse cx="200" cy="115" rx="400" ry="28" fill="rgba(22,194,176,.25)"/>
                            <rect x="30" y="10" width="8" height="130" fill="rgba(47,184,120,.45)"/>
                            <rect x="60" y="20" width="7" height="120" fill="rgba(47,184,120,.4)"/>
                            <rect x="90" y="5" width="8" height="135" fill="rgba(47,184,120,.45)"/>
                            <rect x="310" y="15" width="8" height="125" fill="rgba(47,184,120,.4)"/>
                            <rect x="340" y="8" width="7" height="130" fill="rgba(47,184,120,.45)"/>
                            <ellipse cx="34" cy="50" rx="25" ry="10" fill="rgba(26,158,96,.4)"/>
                            <ellipse cx="314" cy="55" rx="24" ry="10" fill="rgba(26,158,96,.4)"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Alam</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Alam &amp; Petualangan</div>
                    <div class="wisata-name">Trekking Hutan Bambu</div>
                    <div class="wisata-desc">Jelajahi hutan bambu yang rindang, dengarkan suara alam, dan rasakan kesegaran udara pegunungan Banten.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 2 – 3 Jam</div>
                        <div class="wisata-price">Rp 100.000</div>
                    </div>
                </div>
            </div>

            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-4" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="100" width="400" height="120" fill="rgba(17,42,18,.65)"/>
                            <rect x="0" y="130" width="400" height="14" rx="2" fill="rgba(47,184,120,.2)"/>
                            <rect x="20" y="147" width="360" height="14" rx="2" fill="rgba(47,184,120,.25)"/>
                            <rect x="40" y="164" width="320" height="14" rx="2" fill="rgba(47,184,120,.3)"/>
                            <rect x="60" y="181" width="280" height="14" rx="2" fill="rgba(47,184,120,.35)"/>
                            <circle cx="200" cy="50" r="40" fill="rgba(47,184,120,.1)"/>
                            <circle cx="200" cy="50" r="22" fill="rgba(47,184,120,.18)"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Agro</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Agro Wisata</div>
                    <div class="wisata-name">Bertani Padi Tradisional</div>
                    <div class="wisata-desc">Rasakan pengalaman bercocok tanam padi menggunakan cara tradisional Baduy yang telah diwariskan turun-temurun.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 3 Jam</div>
                        <div class="wisata-price">Rp 125.000</div>
                    </div>
                </div>
            </div>

            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-5" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="200" cy="160" rx="80" ry="38" fill="rgba(14,99,56,.4)"/>
                            <rect x="170" y="130" width="60" height="50" rx="5" fill="rgba(9,74,40,.55)"/>
                            <ellipse cx="200" cy="178" rx="25" ry="8" fill="rgba(26,158,96,.35)"/>
                            <polygon points="190,155 200,125 210,155" fill="rgba(47,184,120,.4)"/>
                            <polygon points="195,155 200,135 205,155" fill="rgba(109,204,158,.3)"/>
                            <circle cx="120" cy="150" r="15" fill="rgba(47,184,120,.3)"/>
                            <circle cx="280" cy="155" r="12" fill="rgba(26,158,96,.3)"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Kuliner</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Kuliner Tradisional</div>
                    <div class="wisata-name">Memasak Masakan Baduy</div>
                    <div class="wisata-desc">Ikut memasak hidangan khas Baduy dengan bahan-bahan alami dari ladang sendiri — cita rasa yang sesungguhnya.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 2 Jam</div>
                        <div class="wisata-price">Rp 175.000</div>
                    </div>
                </div>
            </div>

            <div class="wisata-card">
                <div class="wisata-img">
                    <div class="wisata-img-inner wi-6" style="height:100%; position:relative;">
                        <svg width="100%" height="100%" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="0" width="400" height="220" fill="rgba(6,24,30,.4)"/>
                            <circle cx="50" cy="30" r="1.5" fill="rgba(210,240,224,.7)"/>
                            <circle cx="120" cy="15" r="2" fill="rgba(210,240,224,.8)"/>
                            <circle cx="200" cy="25" r="1.5" fill="rgba(210,240,224,.6)"/>
                            <circle cx="280" cy="10" r="2" fill="rgba(210,240,224,.75)"/>
                            <circle cx="350" cy="35" r="1.5" fill="rgba(210,240,224,.7)"/>
                            <circle cx="80" cy="60" r="1" fill="rgba(210,240,224,.5)"/>
                            <circle cx="170" cy="50" r="1.5" fill="rgba(210,240,224,.6)"/>
                            <circle cx="320" cy="55" r="1" fill="rgba(210,240,224,.55)"/>
                            <circle cx="320" cy="45" r="22" fill="rgba(47,184,120,.15)"/>
                            <circle cx="330" cy="38" r="16" fill="rgba(4,30,32,.7)"/>
                            <polygon points="0,160 100,80 200,140 300,70 400,120 400,220 0,220" fill="rgba(9,31,18,.85)"/>
                        </svg>
                    </div>
                    <div class="wisata-tag">Eksklusif</div>
                </div>
                <div class="wisata-body">
                    <div class="wisata-category">Pengalaman Spesial</div>
                    <div class="wisata-name">Menginap di Baduy</div>
                    <div class="wisata-desc">Bermalam di rumah panggung Baduy, dengarkan cerita leluhur di bawah bintang, dan bangun bersama kabut pagi.</div>
                    <div class="wisata-meta">
                        <div class="wisata-duration"><i class="fas fa-clock"></i> 1 Malam</div>
                        <div class="wisata-price">Rp 350.000</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── EXPERIENCE / TIMELINE ─── --}}
    <section class="experience-section">
        <div class="experience-inner">
            <div class="exp-layout">
                <div class="exp-left">
                    <div class="section-kicker">Perjalanan Anda</div>
                    <h2 class="section-heading" style="font-size:clamp(1.8rem,3.5vw,2.6rem)">
                        Bagaimana<br><em>perjalanan ini</em><br>berlangsung
                    </h2>
                    <blockquote class="exp-quote">
                        "Baduy bukan sekadar destinasi — ia adalah ruang hening untuk pulang ke diri sendiri."
                    </blockquote>

                    <div class="exp-info-cards">
                        <div class="exp-info-card">
                            <div class="exp-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="exp-info-text">
                                <strong>Lokasi</strong>
                                <span>Kanekes, Lebak, Banten</span>
                            </div>
                        </div>
                        <div class="exp-info-card">
                            <div class="exp-info-icon"><i class="fas fa-bus"></i></div>
                            <div class="exp-info-text">
                                <strong>Dari Bandung</strong>
                                <span>±4 jam perjalanan darat</span>
                            </div>
                        </div>
                        <div class="exp-info-card">
                            <div class="exp-info-icon"><i class="fas fa-users"></i></div>
                            <div class="exp-info-text">
                                <strong>Ukuran Grup</strong>
                                <span>Individu hingga 80 orang</span>
                            </div>
                        </div>
                        <div class="exp-info-card">
                            <div class="exp-info-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="exp-info-text">
                                <strong>Buka</strong>
                                <span>Setiap hari, mulai pukul 07.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="section-kicker" style="margin-bottom:2rem">Jadwal Harian</div>
                    <div class="timeline">
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">07.00 – 08.00</div>
                            <div class="tl-title">Sambutan &amp; Orientasi</div>
                            <div class="tl-desc">Tiba di Cheppy Farm, briefing singkat tentang adat-istiadat Baduy yang harus dihormati, dan pembagian guide lokal.</div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">08.00 – 10.00</div>
                            <div class="tl-title">Jelajah Kampung Adat</div>
                            <div class="tl-desc">Tur berjalan kaki menelusuri kampung Baduy — menyapa warga, melihat proses kehidupan sehari-hari yang alami.</div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">10.00 – 12.00</div>
                            <div class="tl-title">Workshop &amp; Aktivitas Edukasi</div>
                            <div class="tl-desc">Sesi interaktif: tenun, bertani, atau memasak — sesuai paket yang dipilih. Dipandu pengrajin dan petani lokal.</div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">12.00 – 13.00</div>
                            <div class="tl-title">Makan Siang Tradisional</div>
                            <div class="tl-desc">Santap bersama dengan hidangan khas Baduy — nasi liwet dengan lauk hasil ladang sendiri dalam suasana rumah panggung.</div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">13.00 – 15.00</div>
                            <div class="tl-title">Trekking Alam &amp; Sungai</div>
                            <div class="tl-desc">Jalan menuju hutan bambu atau tepi Sungai Ciujung — momen refleksi di tengah alam yang masih sangat bersih.</div>
                        </div>
                        <div class="tl-item">
                            <div class="tl-dot"><i class="fas fa-circle" style="font-size:6px"></i></div>
                            <div class="tl-time">15.00 – 16.00</div>
                            <div class="tl-title">Perpisahan &amp; Sertifikat</div>
                            <div class="tl-desc">Sesi foto, pembagian sertifikat partisipasi, dan souvenir khas Baduy. Kenangan yang Anda bawa untuk seumur hidup.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── PACKAGES ─── --}}
    <section class="packages-section">
        <div class="section-kicker">Pilihan Paket</div>
        <h2 class="section-heading" style="margin-bottom:0">
            Temukan paket yang<br><em>tepat untuk Anda</em>
        </h2>

        <div class="pkg-grid-new">
            <div class="pkg-card-new">
                <div class="pkg-tier">Paket Reguler</div>
                <div class="pkg-name-new">Baduy Dasar</div>
                <div class="pkg-tagline">Kunjungan standar mengenal kehidupan dan budaya Baduy Luar bersama guide lokal.</div>
                <div class="pkg-price-new">
                    <span class="pkg-amount">Rp 150.000</span>
                    <span class="pkg-per">/ orang · 3 jam</span>
                </div>
                <ul class="pkg-list">
                    <li><i class="fas fa-check"></i> Tur kampung Baduy</li>
                    <li><i class="fas fa-check"></i> Guide lokal berpengalaman</li>
                    <li><i class="fas fa-check"></i> Tiket digital resmi</li>
                    <li><i class="fas fa-check"></i> Air mineral</li>
                </ul>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-pkg-new btn-pkg-border">Pesan Sekarang</a>
                @endif
            </div>

            <div class="pkg-card-new featured-pkg">
                <div class="pkg-tier">⭑ Paling Favorit</div>
                <div class="pkg-name-new">Baduy Edukasi</div>
                <div class="pkg-tagline">Workshop tenun, cocok untuk pelajar, mahasiswa, guru, dan rombongan keluarga.</div>
                <div class="pkg-price-new">
                    <span class="pkg-amount">Rp 250.000</span>
                    <span class="pkg-per">/ orang · 5 jam</span>
                </div>
                <ul class="pkg-list">
                    <li><i class="fas fa-check"></i> Tur + Workshop Tenun</li>
                    <li><i class="fas fa-check"></i> Sertifikat keikutsertaan</li>
                    <li><i class="fas fa-check"></i> Snack &amp; minuman</li>
                    <li><i class="fas fa-check"></i> Dokumentasi foto profesional</li>
                    <li><i class="fas fa-check"></i> Akses area khusus</li>
                </ul>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-pkg-new btn-pkg-green">Pesan Sekarang</a>
                @endif
            </div>

            <div class="pkg-card-new">
                <div class="pkg-tier">Full Experience</div>
                <div class="pkg-name-new">Baduy Premium</div>
                <div class="pkg-tagline">Full day experience dengan makan siang tradisional dan souvenir eksklusif pilihan.</div>
                <div class="pkg-price-new">
                    <span class="pkg-amount">Rp 450.000</span>
                    <span class="pkg-per">/ orang · 8 jam</span>
                </div>
                <ul class="pkg-list">
                    <li><i class="fas fa-check"></i> Full day tur &amp; semua workshop</li>
                    <li><i class="fas fa-check"></i> Makan siang tradisional</li>
                    <li><i class="fas fa-check"></i> Souvenir eksklusif kain Baduy</li>
                    <li><i class="fas fa-check"></i> Sertifikat &amp; foto album digital</li>
                    <li><i class="fas fa-check"></i> Asuransi perjalanan</li>
                </ul>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-pkg-new btn-pkg-border">Pesan Sekarang</a>
                @endif
            </div>
        </div>
    </section>

    {{-- ─── TESTIMONIALS ─── --}}
    <section class="testimonials-section">
        <div class="testimonials-inner">
            <div class="section-kicker">Kata Mereka</div>
            <h2 class="section-heading">Pengunjung yang<br><em>pernah merasakan</em></h2>

            <div class="testi-grid">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-quote">"Pengalaman yang benar-benar membuka mata. Kami sekeluarga pulang dengan cerita dan kenangan yang tidak akan terlupakan."</div>
                    <div class="testi-author">
                        <div class="testi-avatar">RH</div>
                        <div>
                            <div class="testi-name">Rizky Handono</div>
                            <div class="testi-role">Keluarga, Bandung</div>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-quote">"Kami membawa 60 murid ke sini untuk field trip. Cheppy Farm sangat profesional dan program edukasinya sangat terstruktur."</div>
                    <div class="testi-author">
                        <div class="testi-avatar">SP</div>
                        <div>
                            <div class="testi-name">Sari Pratiwi</div>
                            <div class="testi-role">Guru SD, Jakarta</div>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-quote">"Workshop tenunnya luar biasa. Saya tidak menyangka bisa belajar menenun dalam satu sesi — dan hasilnya saya pajang di rumah!"</div>
                    <div class="testi-author">
                        <div class="testi-avatar">DN</div>
                        <div>
                            <div class="testi-name">Diana Nugraha</div>
                            <div class="testi-role">Mahasiswi, Bogor</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── CTA ─── --}}
    <div class="cta-section">
        <div class="cta-inner">
            <span class="cta-ornament">✦</span>
            <h2 class="cta-heading">Siap memulai perjalanan<br>budaya Baduy Anda?</h2>
            <p class="cta-sub">Daftar sekarang, pilih jadwal, dan kami siapkan pengalaman terbaik untuk Anda dan rombongan.</p>
            <div class="cta-buttons">
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-primary">
                    <i class="fas fa-user-plus"></i> Buat Akun Gratis
                </a>
                @endif
                <a href="{{ route('login') }}" class="btn-outline">
                    Sudah Punya Akun?
                </a>
            </div>
        </div>
    </div>

    {{-- ─── FOOTER ─── --}}
    <footer>
        <a href="/" class="footer-brand">
            <div class="footer-emblem"><i class="fas fa-leaf"></i></div>
            <span class="footer-name">Cheppy Farm &nbsp;·&nbsp; Edu Wisata Baduy Luar</span>
        </a>
        <div class="footer-links">
            <a href="#">Tentang Kami</a>
            <a href="#">Kontak</a>
            <a href="{{ route('login') }}">Masuk</a>
        </div>
        <div class="footer-copy">© {{ date('Y') }} Cheppy Farm. All rights reserved.</div>
    </footer>

</div>
</body>
</html>