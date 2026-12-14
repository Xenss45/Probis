<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8fc">
    <title>@yield('title', 'SIM Leads PMB') · Universitas XY</title>
    @include('partials.theme-script')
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
            width: min(1480px, calc(100% - 64px));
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
            border: 1px solid #ffffff80; border-radius: 14px; color: #fff;
            background: linear-gradient(145deg, #4a70f3, #2449c5);
            font-size: 14px; font-weight: 800; letter-spacing: -.06em;
            box-shadow: 0 8px 18px #315ce83d;
        }
        .brand-name { display: block; font-size: 14px; font-weight: 760; letter-spacing: -.025em; }
        .brand-school { display: block; color: var(--muted); font-size: 12px; }
        .admin-link {
            display: inline-flex; min-height: 40px; align-items: center; padding: 0 15px;
            border: 1px solid #dfe6f2; border-radius: 10px; background: #fff;
            color: var(--blue); font-size: 13px; font-weight: 700; text-decoration: none;
            transition: border-color .15s, background .15s;
        }
        .admin-link:hover { border-color: #b8c8f6; background: #f7f9ff; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .theme-toggle {
            width: 40px; height: 40px; display: inline-grid; flex: 0 0 auto; place-items: center;
            border: 1px solid #dfe6f2; border-radius: 11px; background: #fff; color: #536480;
            cursor: pointer; transition: border-color .15s, background .15s, color .15s;
        }
        .theme-toggle:hover { border-color: #b8c8f6; background: #f7f9ff; color: var(--blue); }
        .theme-toggle svg { width: 19px; height: 19px; }
        [data-theme="dark"] [data-theme-icon="dark"], [data-theme="light"] [data-theme-icon="light"] { display: none; }
        .theme-toggle:focus-visible { outline: 3px solid #315ce855; outline-offset: 3px; }
        .main { width: min(1480px, calc(100% - 64px)); margin: 0 auto; flex: 1; }
        .hero-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(400px, .92fr); gap: 72px; align-items: center; padding: 12px 0 72px; }
        .intro {
            position: relative; isolation: isolate; overflow: hidden;
            padding: 42px; border: 1px solid #e1e9fa; border-radius: 22px;
            background: linear-gradient(145deg, #edf3ff 0%, #f8faff 65%, #fff 100%);
            box-shadow: 0 16px 38px #253c640a;
        }
        .intro::after {
            position: absolute; z-index: -1; top: -34px; right: -24px; width: 150px; height: 150px;
            border: 1px solid #dce6ff; border-radius: 36px; content: ""; transform: rotate(28deg);
        }
        .intro > * { position: relative; z-index: 1; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--blue); font-size: 12px; font-weight: 750;
            letter-spacing: .11em; text-transform: uppercase;
        }
        .eyebrow-line { width: 22px; height: 2px; border-radius: 2px; background: var(--blue); }
        h1 { max-width: 530px; margin: 18px 0 16px; font-size: clamp(36px, 5vw, 55px); line-height: 1.08; letter-spacing: -.055em; }
        .headline-accent { color: var(--blue); }
        .intro-copy { max-width: 460px; margin: 0; color: var(--muted); font-size: 16px; line-height: 1.8; }
        .benefit-list { display: grid; gap: 10px; margin: 28px 0 0; padding: 0; list-style: none; }
        .benefit { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border: 1px solid #e2e9f5; border-radius: 11px; background: #ffffffc9; color: #3e4d64; font-size: 14px; }
        .benefit-icon { flex: 0 0 auto; width: 22px; height: 22px; display: grid; place-items: center; border-radius: 50%; background: #e8efff; color: var(--blue); }
        .benefit-icon svg { width: 12px; height: 12px; }
        .form-card, .thanks-card { border: 1px solid #e8edf5; border-radius: 20px; background: #fff; box-shadow: 0 20px 55px #253c6410; }
        .form-card { position: relative; overflow: hidden; padding: 34px; }
        .form-card::before { position: absolute; inset: 0 0 auto; height: 4px; background: linear-gradient(90deg, var(--blue), #71a6ff); content: ""; }
        .form-kicker { display: inline-flex; margin-bottom: 12px; color: #64779d; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; font-weight: 750; letter-spacing: .1em; }
        .form-heading { margin: 0; font-size: 25px; font-weight: 760; letter-spacing: -.035em; }
        .form-subtitle { margin: 5px 0 24px; color: var(--muted); font-size: 15px; }
        .field { margin-top: 18px; }
        .field:first-of-type { margin-top: 0; }
        .field-label { display: flex; align-items: center; gap: 4px; margin-bottom: 7px; color: #34435a; font-size: 14px; font-weight: 680; }
        .required { color: #d34b50; }
        .control {
            display: block; width: 100%; min-height: 50px; padding: 12px 14px;
            border: 1px solid #dce3ed; border-radius: 9px; outline: none;
            background: #fff; color: var(--ink); font-size: 15px;
            transition: border-color .15s, box-shadow .15s;
        }
        .control::placeholder { color: #9aa6b8; }
        .control:focus { border-color: var(--blue); box-shadow: 0 0 0 3px #315ce81c; }
        .control[aria-invalid="true"] { border-color: #c74750; }
        select.control { cursor: pointer; }
        .field-hint { margin: 5px 0 0; color: #7b8799; font-size: 12px; }
        .field-error { margin: 5px 0 0; color: #b4232c; font-size: 13px; }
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
        .form-note { display: flex; align-items: flex-start; gap: 8px; margin: 15px 0 0; color: #788598; font-size: 12px; line-height: 1.55; }
        .form-note svg { flex: 0 0 auto; width: 14px; height: 14px; margin-top: 1px; }
        .footer {
            width: min(1480px, calc(100% - 64px)); margin: 0 auto;
            padding: 19px 0 24px; border-top: 1px solid #e6ebf2;
            display: flex; justify-content: space-between; gap: 16px;
            color: #8691a2; font-size: 11px;
        }
        .thanks-wrap { max-width: 570px; margin: 56px auto 80px; }
        .thanks-card { position: relative; overflow: hidden; padding: 48px; text-align: center; }
        .thanks-card::before { position: absolute; inset: 0 0 auto; height: 4px; background: linear-gradient(90deg, var(--green), #74d6b3); content: ""; }
        .thanks-icon { width: 64px; height: 64px; display: grid; place-items: center; margin: 0 auto 22px; border: 1px solid #d1efe4; border-radius: 20px; background: #e7f6f0; color: var(--green); box-shadow: 0 8px 20px #14805e14; }
        .thanks-icon svg { width: 27px; height: 27px; }
        .thanks-card h1 { margin: 0 auto 12px; font-size: 34px; }
        .thanks-card p { margin: 0 auto; max-width: 430px; color: var(--muted); }
        .thanks-status { margin-top: 22px !important; padding: 14px 16px; border: 1px solid #e2e9f5; border-radius: 11px; background: #f6f8fc; font-size: 14px; }
        .back-link { display: inline-flex; margin-top: 25px; color: var(--blue); font-size: 13px; font-weight: 700; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .success-dialog {
            width: min(500px, calc(100% - 32px)); max-width: none; max-height: calc(100% - 32px);
            margin: auto; padding: 0; overflow: auto; border: 1px solid #dce5f4;
            border-radius: 20px; background: #fff; color: var(--ink);
            box-shadow: 0 24px 70px #101c3866;
        }
        .success-dialog::backdrop { background: #101a30a8; backdrop-filter: blur(7px); }
        .success-dialog[open] { animation: success-pop .2s ease-out both; }
        .success-dialog-shell { position: relative; overflow: hidden; padding: 32px 34px; }
        .success-dialog-shell::before {
            position: absolute; inset: 0 0 auto; height: 5px;
            background: linear-gradient(90deg, #315ce8, #59bfa5); content: "";
        }
        .success-dialog-top { display: flex; align-items: flex-start; justify-content: space-between; }
        .success-icon {
            width: 52px; height: 52px; display: grid; place-items: center;
            border: 1px solid #d0eee4; border-radius: 50%;
            background: #effaf6; color: #14805e;
        }
        .success-icon svg { width: 25px; height: 25px; }
        .success-close {
            width: 38px; height: 38px; display: grid; place-items: center;
            border: 1px solid #e2e8f0; border-radius: 11px; background: #fff;
            color: #607087; font-size: 24px; line-height: 1; cursor: pointer;
        }
        .success-close:hover { border-color: #c9d5e8; background: #f7f9fc; color: var(--ink); }
        .success-title { margin: 22px 0 0; font-size: 28px; line-height: 1.25; letter-spacing: -.04em; }
        .success-description { margin: 10px 0 0; color: #5b6b83; font-size: 16px; line-height: 1.7; }
        .success-actions { display: flex; justify-content: flex-end; margin-top: 25px; }
        .success-done {
            min-height: 44px; padding: 0 21px; border: 0; border-radius: 10px;
            background: var(--blue); color: #fff; font-weight: 700; cursor: pointer;
            box-shadow: 0 7px 16px #315ce82e; transition: background .15s, transform .15s;
        }
        .success-done:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .success-done:focus-visible, .success-close:focus-visible { outline: 3px solid #315ce855; outline-offset: 3px; }
        @keyframes success-pop { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        :root[data-theme="dark"] {
            color-scheme: dark;
            --ink: #e7edf7; --muted: #a7b4c8; --line: #2b394f;
            --blue: #8ca6ff; --blue-dark: #728ef1; --pale: #0b1220; --green: #57c7a6;
        }
        :root[data-theme="dark"] body { background: var(--pale); color: var(--ink); }
        :root[data-theme="dark"] .brand-school,
        :root[data-theme="dark"] .intro-copy,
        :root[data-theme="dark"] .form-subtitle,
        :root[data-theme="dark"] .landing-copy p,
        :root[data-theme="dark"] .landing-section-heading p,
        :root[data-theme="dark"] .field-card p,
        :root[data-theme="dark"] .step-item p { color: var(--muted); }
        :root[data-theme="dark"] .admin-link,
        :root[data-theme="dark"] .theme-toggle,
        :root[data-theme="dark"] .form-card,
        :root[data-theme="dark"] .thanks-card,
        :root[data-theme="dark"] .success-dialog,
        :root[data-theme="dark"] .control {
            border-color: #2b394f; background: #131f31; color: var(--ink);
        }
        :root[data-theme="dark"] .admin-link:hover,
        :root[data-theme="dark"] .theme-toggle:hover,
        :root[data-theme="dark"] .success-close:hover { border-color: #465a7b; background: #1b2a40; }
        :root[data-theme="dark"] .intro,
        :root[data-theme="dark"] .landing-hero {
            border-color: #263650; background: linear-gradient(145deg, #14223a, #101a2b 68%, #111c2c);
        }
        :root[data-theme="dark"] .intro::after,
        :root[data-theme="dark"] .landing-hero::before { border-color: #263b60; }
        :root[data-theme="dark"] .benefit,
        :root[data-theme="dark"] .field-card,
        :root[data-theme="dark"] .step-item,
        :root[data-theme="dark"] .faq-item {
            border-color: #293951; background: linear-gradient(145deg, #152238 55%, #111b2c);
            color: #d6dfec;
        }
        :root[data-theme="dark"] .benefit-icon,
        :root[data-theme="dark"] .step-number {
            border-color: #304568; background: #202f4a; color: #a8bbff;
        }
        :root[data-theme="dark"] .step-item::after { color: #1c2a40; }
        :root[data-theme="dark"] .step-kicker,
        :root[data-theme="dark"] .form-kicker { color: #9eafd0; }
        :root[data-theme="dark"] .field-icon { border-color: #304568; background: #202f4a; color: #a8bbff; }
        :root[data-theme="dark"] .field-note { color: #9aa9be; }
        :root[data-theme="dark"] .field-label { color: #d5deeb; }
        :root[data-theme="dark"] .control::placeholder { color: #8291a8; }
        :root[data-theme="dark"] .field-hint,
        :root[data-theme="dark"] .form-note,
        :root[data-theme="dark"] .footer { color: #9aa9be; }
        :root[data-theme="dark"] .footer { border-color: #26354a; }
        :root[data-theme="dark"] .field-error { color: #ff9da4; }
        :root[data-theme="dark"] .error-summary { border-color: #633d48; background: #301f2a; color: #ffc0c3; }
        :root[data-theme="dark"] .landing-text-link { color: #bdc9dc; }
        :root[data-theme="dark"] .landing-cta { background: #182844; }
        :root[data-theme="dark"] .landing-cta p { color: #b0bfd5; }
        :root[data-theme="dark"] .success-close { border-color: #34445c; background: #19263a; color: #b5c2d5; }
        :root[data-theme="dark"] .success-icon { border-color: #285447; background: #18372f; color: #74ddbb; }
        :root[data-theme="dark"] .success-description { color: #b3bfd1; }
        .landing-hero {
            position: relative; display: grid; grid-template-columns: 1.08fr .92fr; align-items: center;
            gap: 64px; min-height: 470px; overflow: hidden; padding: 58px 68px;
            border: 1px solid #e2e9f5; border-radius: 24px;
            background: linear-gradient(115deg, #edf3ff 0%, #f8faff 48%, #fff 100%);
        }
        .landing-hero::before {
            position: absolute; top: -160px; right: 20%; width: 340px; height: 340px;
            border: 1px solid #dfe8ff; border-radius: 50%; content: "";
        }
        .landing-copy, .promo-visual { position: relative; z-index: 1; }
        .landing-hero h1 { max-width: 650px; margin: 20px 0 18px; font-size: clamp(48px, 4.7vw, 68px); }
        .landing-copy p { max-width: 600px; margin: 0; color: var(--muted); font-size: 18px; line-height: 1.75; }
        .landing-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; margin-top: 30px; }
        .landing-button {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 54px; padding: 0 23px; border-radius: 10px;
            background: var(--blue); color: #fff; font-size: 16px; font-weight: 700;
            text-decoration: none; transition: background .15s, transform .15s;
        }
        .landing-button:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .landing-button:focus-visible { outline: 3px solid #315ce855; outline-offset: 3px; }
        .landing-button svg { width: 17px; height: 17px; }
        .landing-text-link { color: #52627b; font-size: 15px; font-weight: 650; text-decoration: none; }
        .landing-text-link:hover { color: var(--blue); }
        .promo-visual {
            min-height: 410px; display: flex; flex-direction: column; justify-content: space-between; gap: 13px;
            overflow: hidden; padding: 34px; border-radius: 22px;
            background: linear-gradient(145deg, #1d3470, #315ce8 72%, #5f7df1);
            box-shadow: 0 22px 50px #2848a333; color: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .promo-visual:hover { transform: translateY(-3px); box-shadow: 0 28px 56px #2848a344; }
        .promo-visual::before, .promo-visual::after {
            position: absolute; right: -52px; bottom: -96px; width: 240px; height: 240px;
            border: 1px solid #ffffff2e; border-radius: 50%; content: "";
        }
        .promo-visual::after { right: -10px; bottom: -138px; width: 250px; height: 250px; }
        .promo-topline { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .promo-label {
            display: inline-flex; align-self: flex-start; align-items: center; gap: 8px;
            padding: 8px 12px; border: 1px solid #ffffff3d; border-radius: 999px;
            background: #ffffff12; color: #e8edff; font-size: 13px; font-weight: 650;
        }
        .tech-illustration { position: relative; z-index: 1; flex: 0 0 174px; overflow: hidden; }
        .tech-illustration::before {
            position: absolute; inset: 5px 0; background-image: radial-gradient(#ffffff44 1px, transparent 1px);
            background-size: 12px 12px; content: ""; opacity: .42;
            mask-image: radial-gradient(ellipse at center, #000 10%, transparent 76%);
        }
        .tech-circuit { position: absolute; inset: 0; }
        .circuit-ring { position: absolute; top: 50%; left: 50%; display: block; aspect-ratio: 1; border: 1px solid #ffffff4a; border-radius: 50%; transform: translate(-50%, -50%); }
        .circuit-ring-outer { width: 148px; }
        .circuit-ring-inner { width: 108px; border-color: #ffffff72; }
        .circuit-link { position: absolute; z-index: 1; display: block; background: #ffffff9c; }
        .circuit-link-left, .circuit-link-right { top: 50%; width: 16px; height: 1px; }
        .circuit-link-left { left: calc(50% - 86px); }
        .circuit-link-right { right: calc(50% - 86px); }
        .circuit-link-top, .circuit-link-bottom { left: 50%; width: 1px; height: 16px; }
        .circuit-link-top { top: calc(50% - 86px); }
        .circuit-link-bottom { bottom: calc(50% - 86px); }
        .circuit-node { position: absolute; z-index: 2; width: 10px; height: 10px; border: 2px solid #d5e0ff; border-radius: 50%; background: #5385f4; box-shadow: 0 0 0 5px #ffffff18; }
        .circuit-node-one { top: calc(50% - 5px); left: calc(50% - 86px); }
        .circuit-node-two { top: calc(50% - 86px); left: calc(50% - 5px); background: #69d6c1; }
        .circuit-node-three { top: calc(50% - 5px); right: calc(50% - 86px); background: #f2c877; }
        .circuit-node-four { bottom: calc(50% - 86px); left: calc(50% - 5px); background: #69d6c1; }
        .circuit-core { position: absolute; top: 50%; left: 50%; z-index: 3; width: 82px; height: 82px; display: grid; place-items: center; border: 1px solid #ffffff9c; border-radius: 24px; background: linear-gradient(145deg, #6e91ff, #315ce8); color: #fff; box-shadow: 0 9px 22px #12295a70; transform: translate(-50%, -50%); }
        .circuit-core svg { width: 50px; height: 50px; }
        .promo-copy { position: relative; z-index: 1; }
        .promo-caption { color: #c7d5ff; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 11px; font-weight: 700; letter-spacing: .1em; }
        .promo-visual h2 { margin: 5px 0 7px; font-size: clamp(29px, 3vw, 36px); line-height: 1.1; letter-spacing: -.04em; }
        .promo-visual p { max-width: 360px; margin: 0; color: #e3eaff; font-size: 15px; line-height: 1.6; }
        .landing-section { padding: 42px 0 8px; }
        .landing-section-heading { max-width: 800px; margin-bottom: 20px; }
        .landing-section-heading h2 { margin: 10px 0 7px; font-size: 32px; letter-spacing: -.04em; }
        .landing-section-heading p { margin: 0; color: var(--muted); font-size: 17px; }
        .field-section { padding: 48px 0 20px; }
        .field-section .landing-section-heading { max-width: 760px; margin-bottom: 24px; }
        .field-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .field-card {
            min-height: 220px; padding: 25px; border: 1px solid #e2e8f4; border-radius: 17px;
            background: linear-gradient(145deg, #fff 55%, #f6f8ff);
            box-shadow: 0 8px 22px #1c31500a;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .field-card:hover { transform: translateY(-3px); border-color: #c8d5fb; box-shadow: 0 15px 30px #1c315014; }
        .field-icon {
            width: 48px; height: 48px; display: grid; place-items: center;
            border: 1px solid #dbe5ff; border-radius: 14px; background: #edf2ff; color: var(--blue);
        }
        .field-icon svg { width: 25px; height: 25px; }
        .field-card h3 { margin: 20px 0 7px; font-size: 19px; letter-spacing: -.025em; }
        .field-card p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.65; }
        .field-note { margin: 14px 0 0; color: #7b8799; font-size: 13px; }
        .step-kicker {
            color: #64779d; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 12px; font-weight: 700; letter-spacing: .08em;
        }
        .steps-panel { display: grid; grid-template-columns: repeat(3, 1fr); align-items: stretch; gap: 20px; }
        .step-item {
            position: relative; display: flex; min-height: 205px; flex-direction: column; gap: 22px;
            overflow: hidden; padding: 24px; border: 1px solid #e2e8f4; border-radius: 17px;
            background: linear-gradient(145deg, #fff 55%, #f6f8ff);
            box-shadow: 0 8px 22px #1c31500a;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .step-item:hover { transform: translateY(-3px); border-color: #c8d5fb; box-shadow: 0 15px 30px #1c315014; }
        .step-item::before { position: absolute; inset: 0 0 auto; height: 3px; background: linear-gradient(90deg, #6e8df2, #c0d0ff); content: ""; }
        .step-item::after {
            position: absolute; right: 18px; bottom: 1px; color: #f0f3fb;
            content: "</>"; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 58px; font-weight: 800; letter-spacing: -.12em; line-height: 1;
            pointer-events: none;
        }
        .step-top { position: relative; z-index: 1; display: flex; align-items: center; gap: 12px; }
        .step-number { display: grid; width: 42px; height: 42px; place-items: center; border: 1px solid #dbe5ff; border-radius: 13px; background: #edf2ff; color: var(--blue); font-size: 15px; font-weight: 800; }
        .step-item h3 { position: relative; z-index: 1; margin: 0 0 7px; font-size: 19px; letter-spacing: -.025em; }
        .step-item p { position: relative; z-index: 1; max-width: 390px; margin: 0; color: var(--muted); font-size: 16px; line-height: 1.65; }
        .faq-section { padding: 38px 0 0; }
        .faq-section .landing-section-heading { margin-bottom: 18px; }
        .faq-list { display: grid; gap: 12px; }
        .faq-item {
            overflow: hidden; border: 1px solid #e2e8f4; border-radius: 14px;
            background: #fff; box-shadow: 0 6px 18px #1c315008;
        }
        .faq-item summary {
            display: flex; align-items: center; justify-content: space-between; gap: 18px;
            padding: 19px 22px; color: var(--ink); font-size: 16px; font-weight: 700;
            cursor: pointer; list-style: none;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after { color: var(--blue); content: "+"; font-size: 23px; font-weight: 500; line-height: 1; }
        .faq-item[open] summary::after { content: "−"; }
        .faq-item summary:focus-visible { outline: 3px solid #315ce855; outline-offset: -3px; }
        .faq-answer { padding: 0 22px 19px; color: var(--muted); }
        .faq-answer p { max-width: 980px; margin: 0; font-size: 15px; line-height: 1.7; }
        .landing-cta {
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
            margin: 34px 0 48px; padding: 28px 32px; border-radius: 17px;
            background: #eaf0ff;
        }
        .landing-cta h2 { margin: 0 0 5px; font-size: 22px; letter-spacing: -.03em; }
        .landing-cta p { margin: 0; color: #586986; font-size: 16px; }
        .landing-cta .landing-button { flex: 0 0 auto; }
        @media (max-width: 1050px) {
            .landing-hero { grid-template-columns: 1fr; gap: 30px; min-height: 0; padding: 42px; }
            .promo-visual { min-height: 410px; }
        }
        @media (max-width: 820px) {
            .hero-grid { grid-template-columns: 1fr; gap: 28px; padding: 0 0 45px; }
            .intro { padding: 34px; }
            h1 { max-width: 600px; font-size: clamp(36px, 8vw, 48px); }
            .intro-copy { max-width: 620px; }
            .benefit-list { grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 24px; }
            .benefit { font-size: 12px; }
            .landing-hero { gap: 26px; padding: 34px; }
            .landing-hero h1 { font-size: clamp(42px, 7vw, 58px); }
            .promo-visual { min-height: 400px; padding: 27px; }
        }
        @media (max-width: 560px) {
            .topbar, .main, .footer { width: calc(100% - 32px); }
            .topbar { min-height: 72px; }
            .brand-mark { width: 38px; height: 38px; }
            .brand-name { font-size: 13px; }
            .brand-school { font-size: 11px; }
            .hero-grid { gap: 23px; padding-bottom: 35px; }
            h1 { margin-top: 14px; font-size: 38px; }
            .intro { padding: 27px 21px; border-radius: 17px; }
            .intro-copy { font-size: 14px; }
            .benefit-list { grid-template-columns: 1fr; gap: 10px; margin-top: 20px; }
            .benefit { font-size: 13px; }
            .form-card { padding: 25px 19px; border-radius: 15px; }
            .form-heading { font-size: 21px; }
            .footer { flex-direction: column; gap: 3px; padding: 16px 0 20px; }
            .thanks-wrap { margin-top: 26px; }
            .thanks-card { padding: 30px 21px; }
            .thanks-card h1 { font-size: 29px; }
            .success-dialog-shell { padding: 26px 22px; }
            .success-title { font-size: 24px; }
            .success-description { font-size: 15px; }
            .success-actions { margin-top: 21px; }
            .success-done { min-width: 105px; }
            .landing-hero { grid-template-columns: 1fr; gap: 24px; padding: 27px 21px; border-radius: 17px; }
            .landing-hero h1 { font-size: 38px; }
            .landing-copy p { font-size: 14px; }
            .promo-visual { min-height: 390px; padding: 23px 20px; }
            .landing-section { padding-top: 34px; }
            .field-section { padding: 36px 0 10px; }
            .landing-section-heading h2 { font-size: 26px; }
            .field-cards { grid-template-columns: 1fr; gap: 12px; }
            .field-card { min-height: 0; padding: 20px; }
            .field-card h3 { margin-top: 14px; }
            .steps-panel { grid-template-columns: 1fr; gap: 12px; padding: 0; }
            .step-item { min-height: 170px; gap: 15px; padding: 19px; }
            .faq-section { padding-top: 30px; }
            .faq-item summary { padding: 17px 18px; font-size: 15px; }
            .faq-answer { padding: 0 18px 17px; }
            .faq-answer p { font-size: 14px; }
            .landing-cta { align-items: flex-start; flex-direction: column; margin: 28px 0 38px; padding: 21px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
            .success-dialog[open] { animation: none; }
            .promo-visual:hover, .field-card:hover, .step-item:hover { transform: none; }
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
                <x-theme-toggle />
                <a class="admin-link" href="{{ route('login') }}">Masuk staf</a>
            </div>
        </header>

        <main class="main">
            @yield('content')
        </main>

        <footer class="footer">
            <span>© {{ date('Y') }} SIM Leads PMB · Universitas XY</span>
            <span>Penerimaan Mahasiswa Baru · Program Studi Teknik Informatika</span>
        </footer>
    </div>
</body>
</html>
