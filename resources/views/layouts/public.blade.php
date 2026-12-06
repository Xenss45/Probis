<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8fc">
    <title>@yield('title', 'SIM Leads PMB') · Universitas XY</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #17243b;
            --muted: #64748b;
            --line: #e2e8f0;
            --blue: #315ce8;
            --blue-dark: #2449c5;
            --pale: #f6f8fc;
            --green: #14805e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-width: 320px;
            background: var(--pale);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        button, input, select { font: inherit; }
        .site-shell { min-height: 100vh; display: flex; flex-direction: column; }
        .topbar {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .brand { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            border-radius: 13px; color: #fff; background: var(--blue);
            font-size: 14px; font-weight: 800; letter-spacing: -.06em;
            box-shadow: 0 7px 16px #315ce833;
        }
        .brand-name { display: block; font-size: 14px; font-weight: 760; letter-spacing: -.025em; }
        .brand-school { display: block; color: var(--muted); font-size: 12px; }
        .prototype-dot { width: 7px; height: 7px; border-radius: 50%; background: #e8a43a; }
        .admin-link { color: var(--blue); font-size: 12px; font-weight: 700; text-decoration: none; }
        .admin-link:hover { text-decoration: underline; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .main { width: min(1120px, calc(100% - 48px)); margin: 0 auto; flex: 1; }
        .prototype-banner {
            display: flex; align-items: center; gap: 10px;
            margin: 12px 0 30px; padding: 11px 15px;
            border: 1px solid #f1dfb8; border-radius: 11px;
            background: #fffaf0; color: #805d20; font-size: 13px;
        }
        .banner-icon { flex: 0 0 auto; width: 18px; height: 18px; }
        .hero-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(400px, .92fr); gap: 72px; align-items: center; padding: 12px 0 72px; }
        .intro { padding: 8px 0 22px; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--blue); font-size: 12px; font-weight: 750;
            letter-spacing: .11em; text-transform: uppercase;
        }
        .eyebrow-line { width: 22px; height: 2px; border-radius: 2px; background: var(--blue); }
        h1 { max-width: 530px; margin: 18px 0 16px; font-size: clamp(36px, 5vw, 55px); line-height: 1.08; letter-spacing: -.055em; }
        .headline-accent { color: var(--blue); }
        .intro-copy { max-width: 460px; margin: 0; color: var(--muted); font-size: 16px; line-height: 1.8; }
        .benefit-list { display: grid; gap: 17px; margin: 34px 0 0; padding: 0; list-style: none; }
        .benefit { display: flex; align-items: flex-start; gap: 12px; color: #3e4d64; font-size: 14px; }
        .benefit-icon { flex: 0 0 auto; width: 22px; height: 22px; display: grid; place-items: center; border-radius: 50%; background: #e8efff; color: var(--blue); }
        .benefit-icon svg { width: 12px; height: 12px; }
        .form-card, .thanks-card { border: 1px solid #e8edf5; border-radius: 20px; background: #fff; box-shadow: 0 20px 55px #253c6410; }
        .form-card { padding: 30px; }
        .form-heading { margin: 0; font-size: 21px; font-weight: 740; letter-spacing: -.035em; }
        .form-subtitle { margin: 5px 0 23px; color: var(--muted); font-size: 13px; }
        .field { margin-top: 16px; }
        .field:first-of-type { margin-top: 0; }
        .field-label { display: flex; align-items: center; gap: 4px; margin-bottom: 7px; color: #34435a; font-size: 13px; font-weight: 650; }
        .required { color: #d34b50; }
        .control {
            display: block; width: 100%; min-height: 46px; padding: 11px 13px;
            border: 1px solid #dce3ed; border-radius: 9px; outline: none;
            background: #fff; color: var(--ink); font-size: 14px;
            transition: border-color .15s, box-shadow .15s;
        }
        .control::placeholder { color: #9aa6b8; }
        .control:focus { border-color: var(--blue); box-shadow: 0 0 0 3px #315ce81c; }
        .control[aria-invalid="true"] { border-color: #c74750; }
        select.control { cursor: pointer; }
        .field-hint { margin: 5px 0 0; color: #7b8799; font-size: 11px; }
        .field-error { margin: 5px 0 0; color: #b4232c; font-size: 12px; }
        .error-summary { margin: 0 0 18px; padding: 12px 14px; border: 1px solid #f0c4c6; border-radius: 9px; background: #fff6f6; color: #922b32; font-size: 13px; }
        .submit-button {
            width: 100%; min-height: 48px; display: inline-flex; justify-content: center; align-items: center; gap: 9px;
            margin-top: 22px; border: 0; border-radius: 9px;
            background: var(--blue); color: #fff; font-weight: 700;
            cursor: pointer; transition: background .15s, transform .15s;
        }
        .submit-button:hover { background: var(--blue-dark); }
        .submit-button:active { transform: translateY(1px); }
        .submit-button:focus-visible { outline: 3px solid #315ce855; outline-offset: 3px; }
        .submit-button svg { width: 17px; height: 17px; }
        .form-note { display: flex; align-items: flex-start; gap: 8px; margin: 15px 0 0; color: #788598; font-size: 11px; line-height: 1.55; }
        .form-note svg { flex: 0 0 auto; width: 14px; height: 14px; margin-top: 1px; }
        .footer {
            width: min(1120px, calc(100% - 48px)); margin: 0 auto;
            padding: 19px 0 24px; border-top: 1px solid #e6ebf2;
            display: flex; justify-content: space-between; gap: 16px;
            color: #8691a2; font-size: 11px;
        }
        .thanks-wrap { max-width: 570px; margin: 56px auto 80px; }
        .thanks-card { padding: 42px; text-align: center; }
        .thanks-icon { width: 58px; height: 58px; display: grid; place-items: center; margin: 0 auto 20px; border-radius: 18px; background: #e7f6f0; color: var(--green); }
        .thanks-icon svg { width: 27px; height: 27px; }
        .thanks-card h1 { margin: 0 auto 12px; font-size: 34px; }
        .thanks-card p { margin: 0 auto; max-width: 430px; color: var(--muted); }
        .thanks-status { margin-top: 22px !important; padding: 13px 15px; border-radius: 10px; background: #f3f6fb; font-size: 13px; }
        .back-link { display: inline-flex; margin-top: 25px; color: var(--blue); font-size: 13px; font-weight: 700; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .landing-hero {
            position: relative; display: grid; grid-template-columns: 1.08fr .92fr; align-items: center;
            gap: 48px; min-height: 390px; overflow: hidden; padding: 48px 54px;
            border: 1px solid #e2e9f5; border-radius: 24px;
            background: linear-gradient(115deg, #edf3ff 0%, #f8faff 48%, #fff 100%);
        }
        .landing-hero::before {
            position: absolute; top: -160px; right: 20%; width: 340px; height: 340px;
            border: 1px solid #dfe8ff; border-radius: 50%; content: "";
        }
        .landing-copy, .promo-visual { position: relative; z-index: 1; }
        .landing-hero h1 { max-width: 550px; margin: 18px 0 16px; font-size: clamp(38px, 5vw, 56px); }
        .landing-copy p { max-width: 480px; margin: 0; color: var(--muted); font-size: 16px; line-height: 1.8; }
        .landing-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 15px; margin-top: 27px; }
        .landing-button {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 48px; padding: 0 19px; border-radius: 9px;
            background: var(--blue); color: #fff; font-size: 14px; font-weight: 700;
            text-decoration: none; transition: background .15s, transform .15s;
        }
        .landing-button:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .landing-button:focus-visible { outline: 3px solid #315ce855; outline-offset: 3px; }
        .landing-button svg { width: 17px; height: 17px; }
        .landing-text-link { color: #52627b; font-size: 13px; font-weight: 650; text-decoration: none; }
        .landing-text-link:hover { color: var(--blue); }
        .promo-visual {
            min-height: 270px; display: flex; flex-direction: column; justify-content: space-between;
            overflow: hidden; padding: 27px; border-radius: 20px;
            background: linear-gradient(145deg, #1d3470, #315ce8 72%, #5f7df1);
            box-shadow: 0 22px 50px #2848a333; color: #fff;
        }
        .promo-visual::before, .promo-visual::after {
            position: absolute; right: -52px; bottom: -96px; width: 240px; height: 240px;
            border: 1px solid #ffffff2e; border-radius: 50%; content: "";
        }
        .promo-visual::after { right: -10px; bottom: -138px; width: 250px; height: 250px; }
        .promo-label {
            display: inline-flex; align-self: flex-start; align-items: center; gap: 8px;
            padding: 7px 10px; border: 1px solid #ffffff3d; border-radius: 999px;
            background: #ffffff12; color: #e8edff; font-size: 11px; font-weight: 650;
        }
        .promo-symbol { display: grid; width: 43px; height: 43px; place-items: center; border-radius: 14px; background: #ffffff1c; font-weight: 800; }
        .promo-visual h2 { position: relative; margin: 24px 0 4px; font-size: 30px; line-height: 1.12; letter-spacing: -.04em; }
        .promo-visual p { position: relative; max-width: 280px; margin: 0; color: #e3eaff; font-size: 13px; }
        .promo-bottom { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 26px; }
        .promo-bottom span { color: #e3eaff; font-size: 11px; }
        .promo-arrow { display: grid; width: 34px; height: 34px; place-items: center; border: 1px solid #ffffff55; border-radius: 50%; font-size: 17px; }
        .landing-section { padding: 55px 0 8px; }
        .landing-section-heading { max-width: 620px; margin-bottom: 22px; }
        .landing-section-heading h2 { margin: 10px 0 7px; font-size: 27px; letter-spacing: -.04em; }
        .landing-section-heading p { margin: 0; color: var(--muted); font-size: 14px; }
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .info-card { padding: 21px; border: 1px solid #e5eaf2; border-radius: 15px; background: #fff; }
        .info-icon { display: grid; width: 37px; height: 37px; place-items: center; border-radius: 11px; background: #edf2ff; color: var(--blue); }
        .info-icon svg { width: 19px; height: 19px; }
        .info-card h3 { margin: 15px 0 6px; font-size: 15px; letter-spacing: -.02em; }
        .info-card p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .steps-panel { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 22px; border: 1px solid #e5eaf2; border-radius: 16px; background: #fff; }
        .step-item { display: flex; align-items: flex-start; gap: 12px; }
        .step-number { flex: 0 0 auto; display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; background: #edf2ff; color: var(--blue); font-size: 12px; font-weight: 800; }
        .step-item h3 { margin: 1px 0 4px; font-size: 13px; }
        .step-item p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .landing-cta {
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
            margin: 40px 0 58px; padding: 26px 30px; border-radius: 17px;
            background: #eaf0ff;
        }
        .landing-cta h2 { margin: 0 0 5px; font-size: 19px; letter-spacing: -.03em; }
        .landing-cta p { margin: 0; color: #586986; font-size: 13px; }
        .landing-cta .landing-button { flex: 0 0 auto; }
        @media (max-width: 820px) {
            .hero-grid { grid-template-columns: 1fr; gap: 28px; padding: 0 0 45px; }
            .intro { padding: 8px 0 0; }
            h1 { max-width: 600px; font-size: clamp(36px, 8vw, 48px); }
            .intro-copy { max-width: 620px; }
            .benefit-list { grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 24px; }
            .benefit { font-size: 12px; }
            .landing-hero { grid-template-columns: 1fr 320px; gap: 24px; padding: 34px; }
            .promo-visual { min-height: 250px; padding: 22px; }
        }
        @media (max-width: 560px) {
            .topbar, .main, .footer { width: min(100% - 32px, 460px); }
            .topbar { min-height: 72px; }
            .brand-mark { width: 38px; height: 38px; }
            .brand-name { font-size: 13px; }
            .brand-school { font-size: 11px; }
            .prototype-banner { margin: 8px 0 22px; font-size: 12px; }
            .hero-grid { gap: 23px; padding-bottom: 35px; }
            h1 { margin-top: 14px; font-size: 38px; }
            .intro-copy { font-size: 14px; }
            .benefit-list { grid-template-columns: 1fr; gap: 10px; margin-top: 20px; }
            .benefit { font-size: 13px; }
            .form-card { padding: 22px 18px; border-radius: 15px; }
            .form-heading { font-size: 19px; }
            .footer { flex-direction: column; gap: 3px; padding: 16px 0 20px; }
            .thanks-wrap { margin-top: 26px; }
            .thanks-card { padding: 30px 21px; }
            .thanks-card h1 { font-size: 29px; }
            .landing-hero { grid-template-columns: 1fr; gap: 27px; padding: 27px 21px; border-radius: 17px; }
            .landing-hero h1 { font-size: 38px; }
            .landing-copy p { font-size: 14px; }
            .promo-visual { min-height: 225px; }
            .landing-section { padding-top: 40px; }
            .landing-section-heading h2 { font-size: 23px; }
            .info-grid, .steps-panel { grid-template-columns: 1fr; }
            .info-grid { gap: 10px; }
            .info-card { padding: 17px; }
            .info-card h3 { margin-top: 11px; }
            .steps-panel { gap: 16px; padding: 18px; }
            .landing-cta { align-items: flex-start; flex-direction: column; margin: 28px 0 38px; padding: 21px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        <header class="topbar">
            <a class="brand" href="{{ route('home') }}" aria-label="SIM Leads PMB Universitas XY">
                <span class="brand-mark" aria-hidden="true">XY</span>
                <span>
                    <span class="brand-name">SIM Leads PMB</span>
                    <span class="brand-school">Universitas XY</span>
                </span>
            </a>
            <div class="topbar-actions">
                <a class="admin-link" href="{{ route('login') }}">Masuk staf</a>
            </div>
        </header>

        <main class="main">
            <div class="prototype-banner" role="note">
                <svg class="banner-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Prototipe dengan data contoh · Bukan sistem resmi Universitas XY
            </div>

            @yield('content')
        </main>

        <footer class="footer">
            <span>© {{ date('Y') }} SIM Leads PMB · Universitas XY</span>
            <span>Program Studi Teknik Informatika</span>
        </footer>
    </div>
</body>
</html>
