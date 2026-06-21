<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Cheppy Farm') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green-50: #f0faf5; --green-100: #d4f1e3; --green-200: #a8e3c8;
            --green-400: #22c27a; --green-500: #16a85f; --green-600: #0f7a45; --green-800: #074d2b;
            --teal-400: #17b5a0; --teal-500: #0f9e8c; --teal-600: #0d8575;
            --slate-50: #f8fafc; --slate-100: #f1f5f9; --slate-200: #e2e8f0;
            --slate-300: #cbd5e1; --slate-400: #94a3b8; --slate-500: #64748b;
            --slate-600: #475569; --slate-700: #334155; --slate-800: #1e293b;
            --red-50: #fef2f2; --red-400: #f87171; --red-600: #dc2626;
            --font-display: 'Playfair Display', Georgia, serif;
            --font-body: 'DM Sans', system-ui, sans-serif;
            --radius: 16px; --radius-sm: 8px; --radius-pill: 50px;
        }

        body {
            font-family: var(--font-body);
            min-height: 100vh;
            background: #f0f7f3;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Organic background blobs */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 700px 500px at 0% 0%, rgba(34,194,122,.13) 0%, transparent 70%),
                radial-gradient(ellipse 500px 600px at 100% 100%, rgba(23,181,160,.10) 0%, transparent 70%),
                radial-gradient(ellipse 400px 300px at 60% 20%, rgba(15,122,69,.06) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Decorative leaf pattern top-right */
        body::after {
            content: '';
            position: fixed;
            top: -60px; right: -60px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(34,194,122,.12), rgba(23,181,160,.08));
            pointer-events: none; z-index: 0;
        }

        .auth-wrapper {
            position: relative; z-index: 1;
            width: 100%; max-width: 440px;
            animation: fadeUp .4s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Brand header */
        .brand {
            display: flex; flex-direction: column; align-items: center;
            margin-bottom: 1.75rem; text-align: center;
        }
        .brand-mark {
            width: 56px; height: 56px; border-radius: 18px;
            background: linear-gradient(135deg, var(--green-400), var(--teal-500));
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(34,194,122,.3);
        }
        .brand-mark i { color: #fff; font-size: 24px; }
        .brand-name {
            font-family: var(--font-display); font-size: 22px;
            color: var(--green-600); font-weight: 700; line-height: 1;
        }
        .brand-tagline { font-size: 12px; color: var(--slate-400); margin-top: 3px; letter-spacing: .3px; }

        /* Card */
        .auth-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(34,194,122,.15);
            border-radius: var(--radius);
            padding: 2rem 2rem 1.75rem;
            box-shadow: 0 4px 6px rgba(0,0,0,.04), 0 20px 40px rgba(15,122,69,.08);
        }

        .auth-title {
            font-family: var(--font-display); font-size: 20px; font-weight: 700;
            color: var(--slate-800); margin-bottom: 4px;
        }
        .auth-subtitle { font-size: 13px; color: var(--slate-400); margin-bottom: 1.5rem; }

        /* Form elements */
        .form-group { margin-bottom: 1rem; }
        .form-label {
            display: block; font-size: 12.5px; font-weight: 600;
            color: var(--slate-600); margin-bottom: 5px;
        }
        .form-input {
            width: 100%; padding: 10px 13px;
            border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm);
            font-size: 14px; font-family: var(--font-body); color: var(--slate-800);
            background: var(--slate-50);
            transition: border-color .15s, box-shadow .15s, background .15s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--green-400); background: #fff;
            box-shadow: 0 0 0 3px rgba(34,194,122,.12);
        }
        .form-input::placeholder { color: var(--slate-300); }

        .form-error { font-size: 12px; color: var(--red-600); margin-top: 4px; }

        /* Checkbox */
        .checkbox-wrap { display: flex; align-items: center; gap: 8px; }
        .checkbox-wrap input[type="checkbox"] {
            width: 16px; height: 16px; border-radius: 4px;
            border: 1.5px solid var(--slate-300); cursor: pointer;
            accent-color: var(--green-500);
        }
        .checkbox-label { font-size: 13px; color: var(--slate-500); }

        /* Buttons */
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            padding: 10px 24px; border-radius: var(--radius-pill);
            background: linear-gradient(135deg, var(--green-500), var(--teal-500));
            color: #fff; font-size: 14px; font-weight: 600;
            border: none; cursor: pointer; font-family: var(--font-body);
            box-shadow: 0 4px 14px rgba(34,194,122,.35);
            transition: opacity .15s, transform .1s, box-shadow .15s;
        }
        .btn-primary:hover { opacity: .92; box-shadow: 0 6px 18px rgba(34,194,122,.4); }
        .btn-primary:active { transform: scale(.97); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 8px 16px; border-radius: var(--radius-pill);
            background: transparent; color: var(--slate-500); font-size: 13px;
            border: 1px solid var(--slate-200); cursor: pointer; font-family: var(--font-body);
            transition: background .15s, color .15s;
        }
        .btn-ghost:hover { background: var(--slate-50); color: var(--slate-700); }

        .link {
            font-size: 13px; color: var(--green-600); text-decoration: none; font-weight: 500;
            transition: color .15s;
        }
        .link:hover { color: var(--green-800); text-decoration: underline; }
        .link-muted {
            font-size: 13px; color: var(--slate-400); text-decoration: none;
            transition: color .15s;
        }
        .link-muted:hover { color: var(--slate-600); text-decoration: underline; }

        /* Action row */
        .form-action {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: 1.5rem; gap: 1rem; flex-wrap: wrap;
        }
        .form-action-end { justify-content: flex-end; }

        /* Info box */
        .info-box {
            background: var(--green-50); border: 1px solid var(--green-100);
            border-radius: var(--radius-sm); padding: 12px 14px;
            font-size: 13px; color: var(--slate-600); line-height: 1.55;
            margin-bottom: 1.25rem;
        }
        .success-box {
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: var(--radius-sm); padding: 12px 14px;
            font-size: 13px; color: #166534; line-height: 1.55;
            margin-bottom: 1rem;
        }

        /* Divider */
        .divider { height: 1px; background: var(--slate-100); margin: 1.25rem 0; }

        /* Session status */
        .session-status {
            background: #f0fdf4; border: 1px solid #86efac;
            border-radius: var(--radius-sm); padding: 10px 13px;
            font-size: 13px; font-weight: 500; color: #166534;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 480px) {
            .auth-card { padding: 1.5rem 1.25rem; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="brand">
            <div class="brand-mark">
                <i class="fas fa-leaf"></i>
            </div>
            <div class="brand-name">Cheppy Farm</div>
            <div class="brand-tagline">Edu Wisata Baduy Luar</div>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
</body>
</html>