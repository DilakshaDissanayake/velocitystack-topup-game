<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? (($siteSettings['site_name'] ?? 'TopUp') . ' - Game Top-Up Platform') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --navy-950: #03101f;
            --navy-900: #06182e;
            --navy-850: #08213f;
            --navy-800: #0b2c54;
            --sky-500: #38bdf8;
            --sky-400: #5ee7ff;
            --blue-500: #2563eb;
            --blue-400: #3b82f6;
            --mint: #4ade80;
            --amber: #fbbf24;
            --rose: #fb7185;
            --text: #f8fbff;
            --muted: #a8b8cf;
            --soft: #dcecff;
            --ink: #05111f;
            --line: rgba(174, 211, 255, .16);
            --line-strong: rgba(125, 211, 252, .34);
            --panel: rgba(7, 28, 54, .78);
            --panel-solid: #09213d;
            --shadow: 0 28px 70px rgba(0, 11, 27, .45);
            --radius: 8px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                linear-gradient(90deg, rgba(125, 211, 252, .07) 1px, transparent 1px),
                linear-gradient(180deg, rgba(125, 211, 252, .055) 1px, transparent 1px),
                linear-gradient(180deg, #041326 0%, #08213f 42%, #03101f 100%);
            background-size: 44px 44px, 44px 44px, auto;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(115deg, rgba(56, 189, 248, .18), transparent 26%),
                linear-gradient(245deg, rgba(37, 99, 235, .14), transparent 32%),
                linear-gradient(180deg, transparent 0%, rgba(3, 16, 31, .64) 80%);
            z-index: -1;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        button, input, select { font: inherit; }
        .container { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }

        .nav {
            position: sticky;
            top: 0;
            z-index: 40;
            border-bottom: 1px solid var(--line);
            background: rgba(3, 16, 31, .82);
            backdrop-filter: blur(22px);
        }
        .nav-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: max-content;
            font-weight: 900;
            letter-spacing: 0;
        }
        .brand-mark {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--sky-400), var(--blue-500));
            color: white;
            font-family: "Space Grotesk", sans-serif;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .32), 0 16px 34px rgba(56, 189, 248, .24);
        }
        .brand-text { display: grid; gap: 1px; }
        .brand-text small {
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .12em;
        }
        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .035);
        }
        .nav-links a {
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            padding: 0 12px;
            border-radius: var(--radius);
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
            transition: color .2s ease, background .2s ease, transform .2s ease;
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text);
            background: rgba(56, 189, 248, .14);
            transform: translateY(-1px);
        }
        .actions { display: flex; align-items: center; gap: 10px; }

        .btn,
        .pill {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 16px;
            border-radius: var(--radius);
            border: 1px solid var(--line-strong);
            font-weight: 900;
            letter-spacing: 0;
            cursor: pointer;
            transition: transform .2s ease, border-color .2s ease, background .2s ease, box-shadow .2s ease;
        }
        .btn {
            background: linear-gradient(135deg, var(--sky-400), var(--blue-500));
            color: white;
            box-shadow: 0 18px 40px rgba(37, 99, 235, .3);
        }
        .btn:hover,
        .pill:hover { transform: translateY(-2px); }
        .btn.secondary {
            background: rgba(255, 255, 255, .06);
            color: var(--text);
            box-shadow: none;
        }
        .btn.ghost {
            background: transparent;
            color: var(--soft);
            box-shadow: none;
        }
        .pill {
            background: rgba(255, 255, 255, .055);
            color: var(--soft);
            cursor: default;
        }

        .section { padding: 82px 0; }
        .hero {
            min-height: calc(100vh - 76px);
            display: grid;
            align-items: center;
            padding: 44px 0 54px;
        }
        .hero-grid,
        .feature-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(360px, .86fr);
            gap: 28px;
            align-items: center;
        }
        .hero-copy { max-width: 680px; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 34px;
            padding: 0 11px;
            border: 1px solid rgba(94, 231, 255, .32);
            border-radius: var(--radius);
            background: rgba(56, 189, 248, .12);
            color: #bff5ff;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .12em;
        }
        .eyebrow::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--mint);
            box-shadow: 0 0 18px var(--mint);
        }
        h1, h2, h3, p { margin-top: 0; }
        h1, h2, h3 {
            font-family: "Space Grotesk", Inter, system-ui, sans-serif;
            letter-spacing: 0;
        }
        h1 {
            margin: 18px 0;
            font-size: clamp(44px, 7vw, 88px);
            line-height: .94;
        }
        h2 {
            margin: 12px 0 14px;
            font-size: clamp(30px, 4vw, 52px);
            line-height: 1.03;
        }
        h3 { margin-bottom: 8px; font-size: 22px; line-height: 1.16; }
        p { color: var(--muted); line-height: 1.72; }
        .lead { max-width: 700px; color: var(--soft); font-size: 18px; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }

        .hero-visual,
        .surface,
        .card,
        .product,
        .form-panel,
        .table-panel {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: linear-gradient(180deg, rgba(15, 45, 82, .86), rgba(6, 24, 46, .86));
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
        }
        .hero-visual {
            position: relative;
            min-height: 536px;
            overflow: hidden;
            border-color: var(--line-strong);
        }
        .hero-visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: .76;
            transform: scale(1.02);
        }
        .hero-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(3, 16, 31, .12), rgba(3, 16, 31, .88)),
                linear-gradient(90deg, rgba(37, 99, 235, .42), transparent 52%);
        }
        .live-panel {
            position: absolute;
            left: 20px;
            right: 20px;
            bottom: 20px;
            z-index: 2;
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid var(--line-strong);
            border-radius: var(--radius);
            background: rgba(3, 16, 31, .78);
            backdrop-filter: blur(18px);
        }
        .live-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .055);
        }
        .live-row strong { font-size: 15px; }
        .live-row span { color: var(--muted); font-size: 13px; }
        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: var(--mint);
            box-shadow: 0 0 20px var(--mint);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 34px;
        }
        .stat {
            position: relative;
            overflow: hidden;
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .055);
        }
        .stat::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 3px;
            background: var(--sky-400);
        }
        .stat strong { display: block; font-size: 28px; }
        .stat span { color: var(--muted); font-size: 14px; font-weight: 700; }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }
        .card {
            position: relative;
            overflow: hidden;
            transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease;
        }
        .card:hover {
            transform: translateY(-7px);
            border-color: var(--sky-400);
            box-shadow: 0 26px 60px rgba(0, 11, 27, .5);
        }
        .card-image {
            position: relative;
            height: 190px;
            overflow: hidden;
        }
        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }
        .card:hover .card-image img { transform: scale(1.06); }
        .card-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 30%, rgba(3, 16, 31, .8));
        }
        .card-body { padding: 18px; }
        .meta { color: var(--muted); font-size: 14px; font-weight: 700; }
        .price-tag,
        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 32px;
            padding: 0 10px;
            border-radius: var(--radius);
            border: 1px solid rgba(94, 231, 255, .26);
            background: rgba(56, 189, 248, .12);
            color: #dff8ff;
            font-weight: 900;
            font-size: 13px;
        }
        .price-tag {
            border-color: rgba(251, 191, 36, .38);
            background: rgba(251, 191, 36, .12);
            color: #ffe6a3;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .product {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 20px;
            border-color: var(--line-strong);
            transition: transform .2s ease, border-color .2s ease;
        }
        .product::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: linear-gradient(180deg, var(--sky-400), var(--blue-500));
        }
        .product:hover { transform: translateY(-4px); border-color: var(--sky-400); }
        .product h3 { margin-bottom: 5px; }

        .form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 390px;
            gap: 22px;
            align-items: start;
        }
        .form-panel,
        .table-panel { padding: 22px; }
        .field { margin-bottom: 17px; }
        label {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 8px;
            color: var(--soft);
            font-weight: 900;
            font-size: 14px;
        }
        .help { color: var(--muted); font-size: 13px; line-height: 1.5; }
        input,
        select {
            width: 100%;
            min-height: 52px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .08);
            color: var(--text);
            padding: 0 14px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        input::placeholder { color: rgba(220, 236, 255, .48); }
        input:focus,
        select:focus {
            border-color: var(--sky-400);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, .14);
            background: rgba(255, 255, 255, .1);
        }
        select option { color: #0f172a; }
        .field.is-invalid input,
        .field.is-invalid select {
            border-color: var(--rose);
            box-shadow: 0 0 0 4px rgba(251, 113, 133, .14);
        }
        .field.is-valid input,
        .field.is-valid select { border-color: rgba(74, 222, 128, .72); }
        .field-error {
            display: none;
            margin: 8px 0 0;
            color: #fecdd3;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.45;
        }
        .field.is-invalid .field-error,
        .field-error.has-error { display: block; }

        .payment-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .payment-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .payment-option span {
            min-height: 78px;
            display: grid;
            align-content: center;
            gap: 4px;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .06);
            color: var(--soft);
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }
        .payment-option strong { font-size: 14px; }
        .payment-option small { color: var(--muted); font-size: 12px; font-weight: 700; }
        .payment-option input:checked + span {
            border-color: var(--sky-400);
            background: rgba(56, 189, 248, .16);
            transform: translateY(-2px);
        }

        .notice,
        .alert {
            border: 1px solid rgba(94, 231, 255, .28);
            border-left: 4px solid var(--sky-400);
            border-radius: var(--radius);
            padding: 14px 16px;
            background: rgba(56, 189, 248, .1);
            color: #e8f8ff;
            line-height: 1.65;
        }
        .alert.success {
            border-color: rgba(74, 222, 128, .34);
            border-left-color: var(--mint);
            background: rgba(74, 222, 128, .1);
        }
        .summary-list {
            display: grid;
            gap: 10px;
            margin: 16px 0;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
            color: var(--muted);
        }
        .summary-item strong { color: var(--text); text-align: right; }
        .step-list p {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 12px 0;
            margin: 0;
            border-bottom: 1px solid var(--line);
        }
        .step-list p::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: var(--sky-400);
            box-shadow: 0 0 16px rgba(56, 189, 248, .8);
            flex: 0 0 auto;
        }
        .step-list .step-item.done::before { background: var(--mint); box-shadow: 0 0 16px rgba(74, 222, 128, .8); }
        .step-list .step-item.active { color: var(--text); font-weight: 800; }
        .step-list .step-item.active::before { background: var(--amber); box-shadow: 0 0 16px rgba(251, 191, 36, .8); }

        .flow-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 22px;
        }
        .flow-step {
            display: grid;
            gap: 8px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, .04);
            color: var(--muted);
        }
        .flow-step span {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: rgba(255, 255, 255, .08);
            font-weight: 900;
            font-size: 13px;
        }
        .flow-step strong { font-size: 14px; }
        .flow-step.active {
            border-color: var(--line-strong);
            background: rgba(56, 189, 248, .12);
            color: var(--text);
        }
        .flow-step.active span {
            background: linear-gradient(135deg, var(--sky-400), var(--blue-500));
            color: white;
        }
        .flow-step.done {
            border-color: rgba(74, 222, 128, .34);
            background: rgba(74, 222, 128, .08);
        }
        .flow-step.done span { background: var(--mint); color: var(--ink); }

        .verify-board {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
            gap: 18px;
        }
        .verify-panel,
        .package-panel {
            min-height: 100%;
        }
        .package-panel.is-locked {
            opacity: .62;
            pointer-events: none;
            filter: saturate(.7);
        }
        .verify-badge strong { display: block; margin-bottom: 6px; }
        .verify-badge p { margin: 0; color: var(--soft); }
        .is-hidden { display: none !important; }
        .btn-muted {
            background: rgba(255, 255, 255, .08);
            color: var(--muted);
            box-shadow: none;
        }
        .btn-wide { width: 100%; }
        .checkout-steps { margin-bottom: 22px; }
        .loader {
            width: 42px;
            height: 42px;
            margin: 0 auto;
            border-radius: 999px;
            border: 3px solid rgba(255, 255, 255, .12);
            border-top-color: var(--sky-400);
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .table-scroll {
            overflow-x: auto;
            border-radius: var(--radius);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 560px;
        }
        th,
        td {
            padding: 16px 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
        }
        th {
            color: var(--muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        tr:last-child th,
        tr:last-child td { border-bottom: 0; }

        .footer {
            border-top: 1px solid var(--line);
            padding: 30px 0;
            color: var(--muted);
            background: rgba(3, 16, 31, .38);
        }
        .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }
        .footer-links { display: flex; gap: 14px; font-weight: 800; }
        .wa {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 35;
            min-width: 118px;
            min-height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--mint), #16a34a);
            color: var(--ink);
            font-weight: 900;
            box-shadow: 0 18px 42px rgba(22, 163, 74, .3);
        }

        [data-animate] {
            opacity: 0;
            transform: translateY(18px);
            animation: fade-up .72s ease forwards;
            animation-delay: var(--delay, 0s);
        }
        @keyframes fade-up {
            to { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
        @media (max-width: 980px) {
            .nav-inner { flex-wrap: wrap; padding: 12px 0; }
            .nav-links {
                order: 3;
                width: 100%;
                justify-content: flex-start;
                overflow-x: auto;
            }
            .hero-grid,
            .feature-grid,
            .form-grid,
            .verify-board { grid-template-columns: 1fr; }
            .hero { min-height: auto; }
            .hero-visual { min-height: 390px; }
            .grid,
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 660px) {
            .container { width: min(100% - 22px, 1180px); }
            .section { padding: 52px 0; }
            .hero { padding: 34px 0 42px; }
            .actions .pill { display: none; }
            .actions .btn { min-height: 40px; padding: 0 12px; font-size: 13px; }
            .grid,
            .stats,
            .product-list,
            .payment-options { grid-template-columns: 1fr; }
            .section-head { align-items: flex-start; flex-direction: column; }
            .hero-visual { min-height: 330px; }
            .live-panel { left: 12px; right: 12px; bottom: 12px; padding: 12px; }
            .product { flex-direction: column; align-items: stretch; }
            .product .btn { width: 100%; }
            .footer-inner { flex-direction: column; align-items: flex-start; }
            .wa { min-width: 92px; min-height: 48px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="container nav-inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">GT</span>
                <span class="brand-text">
                    <span>{{ $siteSettings['site_name'] ?? 'TopUp' }}</span>
                    <small>Instant game credit</small>
                </span>
            </a>
            <div class="nav-links" aria-label="Primary navigation">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('leaderboard') ? 'active' : '' }}" href="{{ route('leaderboard') }}">Leaderboard</a>
                <a class="{{ request()->routeIs('wallet') ? 'active' : '' }}" href="{{ route('wallet') }}">Wallet</a>
                <a class="{{ request()->routeIs('faq') ? 'active' : '' }}" href="{{ route('faq') }}">FAQ</a>
                <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="actions">
                <span class="pill">LKR ready</span>
                <a class="btn" href="{{ route('wallet') }}">Top up wallet</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <a class="wa" href="https://wa.me/{{ $siteSettings['whatsapp_number'] ?? '' }}" aria-label="WhatsApp support">Support</a>

    <footer class="footer">
        <div class="container footer-inner">
            <div>{{ $siteSettings['site_name'] ?? 'TopUp' }} - {{ $siteSettings['site_tagline'] ?? '' }}</div>
            <div class="footer-links">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('faq') }}">FAQ</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-validate-form]').forEach((form) => {
                const fields = form.querySelectorAll('input, select');

                const messageFor = (field) => {
                    if (field.validity.valueMissing) {
                        return field.dataset.requiredMessage || 'This field is required.';
                    }
                    if (field.validity.tooShort) {
                        return `Use at least ${field.minLength} characters.`;
                    }
                    if (field.validity.tooLong) {
                        return `Use ${field.maxLength} characters or fewer.`;
                    }
                    if (field.validity.patternMismatch) {
                        return field.dataset.patternMessage || 'Please check this value.';
                    }
                    return '';
                };

                const validateField = (field) => {
                    const holder = field.closest('.field');
                    if (!holder) return true;

                    const error = holder.querySelector('[data-field-error]');
                    const message = messageFor(field);
                    holder.classList.toggle('is-invalid', Boolean(message));
                    holder.classList.toggle('is-valid', !message && Boolean(field.value));

                    if (error) {
                        error.textContent = message;
                    }

                    return !message;
                };

                fields.forEach((field) => {
                    field.addEventListener('input', () => validateField(field));
                    field.addEventListener('blur', () => validateField(field));
                });

                form.addEventListener('submit', (event) => {
                    const invalidField = Array.from(fields).find((field) => !validateField(field));

                    if (invalidField) {
                        event.preventDefault();
                        invalidField.focus();
                    }
                });
            });
        });
    </script>
</body>
</html>
