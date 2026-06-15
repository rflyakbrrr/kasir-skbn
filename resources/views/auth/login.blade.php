<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kasir Sate Kambing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f0700;
            background-image:
                radial-gradient(ellipse at 15% 50%, rgba(180,83,9,0.25) 0%, transparent 55%),
                radial-gradient(ellipse at 85% 20%, rgba(217,119,6,0.15) 0%, transparent 50%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 1.5rem;
            overflow: hidden;
        }

        /* ═══════════════════════════════════════
           PAGE LOADER OVERLAY
        ═══════════════════════════════════════ */
        .page-loader {
            position: fixed; inset: 0; z-index: 9999;
            background: #0f0700;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 2rem;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .page-loader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }

        /* Floating particles */
        .particles { position: fixed; inset: 0; pointer-events: none; z-index: 9998; }
        .particle {
            position: absolute;
            border-radius: 50%;
            opacity: 0;
            animation: floatUp var(--dur, 4s) ease-in-out var(--delay, 0s) infinite;
        }
        @keyframes floatUp {
            0%   { transform: translateY(110vh) scale(0) rotate(0deg);   opacity: 0; }
            10%  { opacity: 0.8; }
            90%  { opacity: 0.3; }
            100% { transform: translateY(-10vh) scale(1.6) rotate(360deg); opacity: 0; }
        }

        /* Arc progress ring */
        .arc-wrap { position: relative; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; }
        .arc-svg { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); }
        .arc-bg  { fill: none; stroke: rgba(255,255,255,0.06); stroke-width: 3; }
        .arc-fg  {
            fill: none; stroke: url(#arcGrad); stroke-width: 3;
            stroke-linecap: round;
            stroke-dasharray: 251;
            stroke-dashoffset: 251;
            animation: arcFill 3s ease-in-out forwards;
        }
        @keyframes arcFill { 0% { stroke-dashoffset: 251; } 100% { stroke-dashoffset: 0; } }

        /* Dual rotating rings */
        .ring {
            position: absolute; inset: 0; border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: #d97706; border-right-color: #f59e0b;
            animation: ringRotate 1.1s linear infinite;
        }
        .ring2 {
            position: absolute; inset: 7px; border-radius: 50%;
            border: 1.5px solid transparent;
            border-bottom-color: #b45309; border-left-color: #78350f;
            animation: ringRotate 1.7s linear infinite reverse;
        }
        @keyframes ringRotate { to { transform: rotate(360deg); } }

        /* Sate icon */
        .sate-loader-icon { position: relative; z-index: 2; animation: satePulse 1.8s ease-in-out infinite; }
        @keyframes satePulse {
            0%, 100% { transform: scale(1);    filter: drop-shadow(0 0 6px rgba(217,119,6,0.4)); }
            50%      { transform: scale(1.12); filter: drop-shadow(0 0 18px rgba(245,158,11,0.8)); }
        }

        .loader-brand {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.25rem; font-weight: 700;
            color: #fef3c7; letter-spacing: 0.06em; text-align: center;
            animation: brandFade 1.8s ease-in-out infinite;
        }
        @keyframes brandFade { 0%, 100% { opacity: 1; } 50% { opacity: 0.55; } }

        .loader-sub {
            font-size: 0.64rem; color: #d97706;
            text-transform: uppercase; letter-spacing: 0.25em; text-align: center;
            margin-top: -1.25rem;
        }

        /* Cycling text */
        .text-swap { position: relative; height: 20px; min-width: 200px; display: flex; align-items: center; justify-content: center; }
        .text-swap span {
            position: absolute; font-size: 0.78rem; color: #9ca3af;
            letter-spacing: 0.04em; white-space: nowrap;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .text-swap span.out { opacity: 0; transform: translateY(-8px); }
        .text-swap span.in  { opacity: 1; transform: translateY(0); }

        /* Step dots */
        .loader-dots { display: flex; gap: 10px; align-items: center; }
        .loader-dots span {
            width: 8px; height: 8px; border-radius: 50%;
            animation: dotBounce 1.4s ease-in-out infinite;
        }
        .loader-dots span:nth-child(1) { background: #d97706; animation-delay: 0s; }
        .loader-dots span:nth-child(2) { background: #b45309; animation-delay: 0.18s; }
        .loader-dots span:nth-child(3) { background: #92400e; animation-delay: 0.36s; }
        .loader-dots span:nth-child(4) { background: #78350f; animation-delay: 0.54s; }
        @keyframes dotBounce {
            0%, 80%, 100% { transform: scale(0.55); opacity: 0.3; }
            40%           { transform: scale(1.4);  opacity: 1; }
        }

        /* ═══════════════════════════════════════
           LOGIN CARD
        ═══════════════════════════════════════ */
        .login-wrapper {
            display: flex; width: 100%; max-width: 860px; min-height: 520px;
            border-radius: 1.25rem; overflow: hidden;
            box-shadow: 0 32px 64px rgba(0,0,0,0.55), 0 0 0 1px rgba(255,255,255,0.06);
            opacity: 0; transform: translateY(28px);
            transition: opacity 0.55s ease, transform 0.55s ease;
            position: relative;
        }
        .login-wrapper.revealed { opacity: 1; transform: translateY(0); }

        /* ── Panel Kiri ── */
        .panel-left {
            flex: 0 0 42%; background: #1c0f03;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 2.75rem 2rem; position: relative; overflow: hidden;
        }
        .panel-left::before {
            content: ''; position: absolute; inset: 0;
            background:
                radial-gradient(ellipse at 30% 25%, rgba(217,119,6,0.18) 0%, transparent 60%),
                radial-gradient(ellipse at 70% 75%, rgba(180,83,9,0.20) 0%, transparent 55%);
        }
        .emblem {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; align-items: center; gap: 1.25rem;
        }
        .sate-svg { width: 120px; height: 120px; }
        .brand-name {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 1.4rem; font-weight: 700;
            color: #fef3c7; letter-spacing: 0.02em; text-align: center; line-height: 1.3;
        }
        .brand-ornament { display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem; }
        .brand-ornament-line { width: 28px; height: 1px; background: #92400e; }
        .brand-ornament-dot  { width: 5px; height: 5px; border-radius: 50%; background: #d97706; }
        .brand-sub {
            margin-top: 0.35rem; font-size: 0.68rem; color: #d97706;
            text-transform: uppercase; letter-spacing: 0.2em; text-align: center;
        }
        .stats-row { position: relative; z-index: 1; display: flex; gap: 0.85rem; margin-top: 2.25rem; }
        .stat-chip {
            text-align: center;
            background: rgba(255,255,255,0.045);
            border: 1px solid rgba(217,119,6,0.2); border-radius: 10px;
            padding: 0.55rem 0.85rem;
        }
        .stat-chip .num { font-size: 1rem; font-weight: 700; color: #f59e0b; font-family: Georgia, serif; line-height: 1; }
        .stat-chip .lbl { font-size: 0.62rem; color: #92400e; letter-spacing: 0.08em; margin-top: 3px; }

        /* ── Panel Kanan ── */
        .panel-right {
            flex: 1; background: #ffffff;
            display: flex; flex-direction: column; justify-content: center;
            padding: 2.75rem 2.5rem; position: relative;
        }

        /* Progress bar (top) */
        .progress-bar-wrap {
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px; overflow: hidden; border-radius: 1.25rem 0 0 0;
        }
        .progress-bar {
            height: 100%; width: 0;
            background: linear-gradient(90deg, #d97706, #f59e0b, #fbbf24, #d97706);
            background-size: 300% 100%;
            animation: shimmer 1.5s linear infinite, progressGrow 2.8s ease-out 3.2s forwards;
        }
        @keyframes shimmer    { 0% { background-position: 200% center; } 100% { background-position: -200% center; } }
        @keyframes progressGrow { 0% { width: 0; } 55% { width: 75%; } 100% { width: 100%; } }

        .form-header { margin-bottom: 1.75rem; }
        .form-title  { font-size: 1.3rem; font-weight: 700; color: #1c0f03; margin-bottom: 0.3rem; }
        .form-hint   { font-size: 0.8rem; color: #6b7280; }

        /* Error box */
        .error-box {
            display: flex; align-items: flex-start; gap: 0.5rem;
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 0.625rem; padding: 0.7rem 1rem;
            margin-bottom: 1.25rem; color: #dc2626; font-size: 0.82rem;
        }
        .error-box svg { flex-shrink: 0; margin-top: 1px; }

        /* Fields */
        .field { margin-bottom: 1.1rem; }
        .field label {
            display: block; font-size: 0.72rem; font-weight: 600;
            color: #78350f; margin-bottom: 0.4rem;
            text-transform: uppercase; letter-spacing: 0.06em;
        }
        .field-wrap { position: relative; }
        .field-icon {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%); color: #9ca3af;
            pointer-events: none; display: flex; align-items: center;
        }
        .field-wrap input {
            width: 100%; padding: 0.68rem 0.875rem 0.68rem 2.4rem;
            border: 1.5px solid #e5e7eb; border-radius: 0.625rem;
            font-size: 0.9rem; color: #111827; background: #fafafa;
            outline: none; transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
        }
        .field-wrap input::placeholder { color: #d1d5db; }
        .field-wrap input:focus {
            border-color: #d97706;
            box-shadow: 0 0 0 3px rgba(217,119,6,0.12);
            background: #ffffff;
        }
        .eye-toggle {
            position: absolute; right: 11px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #9ca3af; padding: 2px; line-height: 0;
            display: flex; align-items: center;
        }
        .eye-toggle:hover { color: #6b7280; }

        .options-row {
            display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 1.4rem;
        }
        .remember { display: flex; align-items: center; gap: 0.45rem; font-size: 0.8rem; color: #6b7280; cursor: pointer; }
        .remember input[type="checkbox"] { accent-color: #d97706; width: 14px; height: 14px; cursor: pointer; }
        .forgot { font-size: 0.8rem; color: #b45309; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }

        /* ── Submit Button ── */
        .btn-login {
            width: 100%; padding: 0.75rem 1rem;
            background: #b45309; color: #fff;
            border: none; border-radius: 0.625rem;
            font-size: 0.92rem; font-weight: 700; cursor: pointer;
            letter-spacing: 0.03em;
            display: flex; align-items: center; justify-content: center; gap: 0.45rem;
            position: relative; overflow: hidden;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
        }
        .btn-login:hover:not(.loading) {
            background: #92400e;
            box-shadow: 0 6px 20px rgba(180,83,9,0.35);
        }
        .btn-login:active:not(.loading) { transform: scale(0.985); }

        /* Button states */
        .btn-login .btn-default { display: flex; align-items: center; gap: 0.45rem; }
        .btn-login .btn-loading-state { display: none; align-items: center; gap: 0.65rem; }
        .btn-login.loading .btn-default      { display: none; }
        .btn-login.loading .btn-loading-state { display: flex; }
        .btn-login.loading { background: #92400e !important; cursor: not-allowed; pointer-events: none; }

        /* Spinner ring */
        .spinner-ring {
            width: 18px; height: 18px; flex-shrink: 0;
            border: 2.5px solid rgba(255,255,255,0.3);
            border-top-color: #ffffff; border-right-color: rgba(255,255,255,0.7);
            border-radius: 50%;
            animation: spin 0.65s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Ripple */
        .ripple {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,0.22);
            transform: scale(0);
            animation: rippleOut 0.65s ease-out forwards;
            pointer-events: none;
        }
        @keyframes rippleOut { to { transform: scale(5); opacity: 0; } }

        /* ── Full-screen submit overlay ── */
        .submit-overlay {
            position: fixed; inset: 0; z-index: 8888;
            background: rgba(15, 7, 0, 0.0);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 1.5rem;
            pointer-events: none; opacity: 0;
            transition: opacity 0.35s ease, background 0.35s ease;
        }
        .submit-overlay.show {
            pointer-events: all; opacity: 1;
            background: rgba(15, 7, 0, 0.82);
        }

        /* Fire burst ring */
        .burst-ring {
            position: relative; width: 110px; height: 110px;
            display: flex; align-items: center; justify-content: center;
        }
        .burst-ring::before, .burst-ring::after {
            content: ''; position: absolute; inset: 0;
            border-radius: 50%; border: 2px solid transparent;
        }
        .burst-ring::before {
            border-color: #d97706;
            animation: burstRing 1.2s ease-out infinite;
        }
        .burst-ring::after {
            border-color: #f59e0b;
            animation: burstRing 1.2s ease-out 0.4s infinite;
        }
        @keyframes burstRing {
            0%   { transform: scale(0.6); opacity: 1; border-width: 3px; }
            100% { transform: scale(1.8); opacity: 0; border-width: 0.5px; }
        }

        .submit-sate { animation: submitPulse 0.9s ease-in-out infinite; }
        @keyframes submitPulse {
            0%, 100% { transform: scale(1)    rotate(-8deg); filter: drop-shadow(0 0 8px rgba(217,119,6,0.5)); }
            50%      { transform: scale(1.15) rotate(-8deg); filter: drop-shadow(0 0 22px rgba(245,158,11,0.9)); }
        }

        .submit-label {
            font-family: Georgia, serif; font-size: 1.05rem; font-weight: 700;
            color: #fef3c7; letter-spacing: 0.08em; text-align: center;
        }
        .submit-sublabel { font-size: 0.72rem; color: #d97706; letter-spacing: 0.15em; margin-top: -1rem; }

        /* Cascading dots */
        .submit-dots { display: flex; gap: 8px; }
        .submit-dots span {
            width: 9px; height: 9px; border-radius: 50%;
            background: #d97706;
            animation: submitDot 1s ease-in-out infinite;
        }
        .submit-dots span:nth-child(2) { animation-delay: 0.18s; background: #b45309; }
        .submit-dots span:nth-child(3) { animation-delay: 0.36s; background: #92400e; }
        @keyframes submitDot {
            0%, 80%, 100% { transform: translateY(0);     opacity: 0.3; }
            40%            { transform: translateY(-11px);  opacity: 1; }
        }

        .footer-note { margin-top: 1.75rem; font-size: 0.7rem; color: #d1d5db; text-align: center; }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .login-wrapper { flex-direction: column; max-width: 420px; }
            .panel-left { flex: none; padding: 1.75rem 2rem; flex-direction: row; gap: 1rem; justify-content: flex-start; }
            .sate-svg { width: 64px; height: 64px; }
            .stats-row { display: none; }
            .brand-name { font-size: 1.1rem; }
            .emblem { flex-direction: row; gap: 1rem; }
            .panel-right { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════════
     FLOATING PARTICLES
═══════════════════════════════════════ --}}
<div class="particles" id="particles"></div>

{{-- ═══════════════════════════════════════
     PAGE LOADER
═══════════════════════════════════════ --}}
<div class="page-loader" id="pageLoader">

    <div style="position:relative;width:100px;height:100px;display:flex;align-items:center;justify-content:center;">
        <svg style="position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg)" viewBox="0 0 100 100">
            <defs>
                <linearGradient id="arcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%"   stop-color="#d97706"/>
                    <stop offset="100%" stop-color="#f59e0b"/>
                </linearGradient>
            </defs>
            <circle class="arc-bg" cx="50" cy="50" r="40"/>
            <circle class="arc-fg" cx="50" cy="50" r="40"/>
        </svg>
        <div class="ring"></div>
        <div class="ring2"></div>
        <svg class="sate-loader-icon" width="54" height="54" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sg_l" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#d97706"/><stop offset="100%" stop-color="#78350f"/>
                </linearGradient>
                <linearGradient id="ma_l" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#7c2d12"/><stop offset="100%" stop-color="#b45309"/>
                </linearGradient>
            </defs>
            <g transform="rotate(-8 60 60)">
                <rect x="57" y="18" width="7" height="78" rx="3.5" fill="url(#sg_l)"/>
                <rect x="45" y="26" width="30" height="17" rx="8.5" fill="url(#ma_l)"/>
                <rect x="47" y="29" width="11" height="5"  rx="2.5" fill="#c2410c" opacity=".55"/>
                <rect x="45" y="48" width="30" height="16" rx="8"   fill="#9a3412"/>
                <rect x="45" y="68" width="30" height="17" rx="8.5" fill="url(#ma_l)"/>
            </g>
            <circle cx="45" cy="20" r="5"   fill="#f59e0b" opacity=".95"/>
            <circle cx="51" cy="13" r="3.5" fill="#fbbf24" opacity=".7"/>
            <circle cx="57" cy="8"  r="2.5" fill="#fcd34d" opacity=".5"/>
        </svg>
    </div>

    <div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem;">
        <div class="loader-brand">Warung Sate Kambing</div>
        <div class="loader-sub">Sistem Kasir Digital</div>
    </div>

    <div class="text-swap" id="textSwap">
        <span class="in"  id="txt1">Memuat sistem kasir…</span>
        <span class="out" id="txt2">Siap melayani pelanggan!</span>
    </div>

    <div class="loader-dots">
        <span></span><span></span><span></span><span></span>
    </div>
</div>

{{-- ═══════════════════════════════════════
     SUBMIT OVERLAY (muncul saat klik Masuk)
═══════════════════════════════════════ --}}
<div class="submit-overlay" id="submitOverlay">
    <div class="burst-ring">
        <svg class="submit-sate" width="70" height="70" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sg_s" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#d97706"/><stop offset="100%" stop-color="#78350f"/>
                </linearGradient>
                <linearGradient id="ma_s" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#7c2d12"/><stop offset="100%" stop-color="#b45309"/>
                </linearGradient>
            </defs>
            <g transform="rotate(-8 60 60)">
                <rect x="57" y="18" width="7" height="78" rx="3.5" fill="url(#sg_s)"/>
                <rect x="45" y="26" width="30" height="17" rx="8.5" fill="url(#ma_s)"/>
                <rect x="47" y="29" width="11" height="5"  rx="2.5" fill="#c2410c" opacity=".55"/>
                <rect x="45" y="48" width="30" height="16" rx="8"   fill="#9a3412"/>
                <rect x="47" y="51" width="9"  height="5"  rx="2.5" fill="#7c2d12" opacity=".65"/>
                <rect x="45" y="68" width="30" height="17" rx="8.5" fill="url(#ma_s)"/>
                <rect x="48" y="71" width="10" height="5"  rx="2.5" fill="#c2410c" opacity=".5"/>
            </g>
            <circle cx="45" cy="20" r="5"   fill="#f59e0b" opacity=".95"/>
            <circle cx="51" cy="13" r="3.5" fill="#fbbf24" opacity=".7"/>
            <circle cx="57" cy="8"  r="2.5" fill="#fcd34d" opacity=".5"/>
            <circle cx="39" cy="26" r="2"   fill="#f97316" opacity=".8"/>
        </svg>
    </div>
    <div class="submit-label">Memverifikasi Akun</div>
    <div class="submit-sublabel">Mohon tunggu sebentar…</div>
    <div class="submit-dots"><span></span><span></span><span></span></div>
</div>

{{-- ═══════════════════════════════════════
     LOGIN CARD
═══════════════════════════════════════ --}}
<div class="login-wrapper" id="loginWrapper">

    {{-- Panel Kiri --}}
    <div class="panel-left">
        <div class="emblem">
            <svg class="sate-svg" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="stickGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#d97706"/>
                        <stop offset="100%" stop-color="#78350f"/>
                    </linearGradient>
                    <linearGradient id="meatA" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#7c2d12"/>
                        <stop offset="100%" stop-color="#b45309"/>
                    </linearGradient>
                </defs>
                <ellipse cx="60" cy="110" rx="26" ry="4" fill="rgba(0,0,0,0.25)"/>
                <g transform="rotate(-8 60 60)">
                    <rect x="57" y="18" width="7" height="78" rx="3.5" fill="url(#stickGrad)"/>
                    <rect x="45" y="26" width="30" height="17" rx="8.5" fill="url(#meatA)"/>
                    <rect x="47" y="29" width="11" height="5" rx="2.5" fill="#c2410c" opacity="0.55"/>
                    <rect x="45" y="48" width="30" height="16" rx="8" fill="#9a3412"/>
                    <rect x="47" y="51" width="9" height="5" rx="2.5" fill="#7c2d12" opacity="0.65"/>
                    <rect x="45" y="68" width="30" height="17" rx="8.5" fill="url(#meatA)"/>
                    <rect x="48" y="71" width="10" height="5" rx="2.5" fill="#c2410c" opacity="0.5"/>
                </g>
                <circle cx="45" cy="20" r="5" fill="#f59e0b" opacity="0.95"/>
                <circle cx="51" cy="13" r="3.5" fill="#fbbf24" opacity="0.7"/>
                <circle cx="57" cy="8"  r="2.5" fill="#fcd34d" opacity="0.5"/>
                <circle cx="39" cy="26" r="2"   fill="#f97316" opacity="0.8"/>
                <path d="M 43 22 Q 39 15 42 9 Q 45 3 41 -1"  stroke="#f97316" stroke-width="1.5" fill="none" opacity="0.55" stroke-linecap="round"/>
                <path d="M 49 17 Q 45 11 48 6 Q 51 1 47 -3" stroke="#fbbf24" stroke-width="1"   fill="none" opacity="0.38" stroke-linecap="round"/>
            </svg>

            <div>
                <div class="brand-name">Warung Sate<br>Kambing</div>
                <div class="brand-ornament">
                    <div class="brand-ornament-line"></div>
                    <div class="brand-ornament-dot"></div>
                    <div class="brand-ornament-line"></div>
                </div>
                <div class="brand-sub">Sistem Kasir Digital</div>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-chip">
                <div class="num">250+</div>
                <div class="lbl">Porsi/hari</div>
            </div>
            <div class="stat-chip">
                <div class="num">4.9★</div>
                <div class="lbl">Rating tamu</div>
            </div>
            <div class="stat-chip">
                <div class="num">1999</div>
                <div class="lbl">Berdiri sejak</div>
            </div>
        </div>
    </div>

    {{-- Panel Kanan --}}
    <div class="panel-right">

        {{-- Progress bar --}}
        <div class="progress-bar-wrap">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="form-header">
            <div class="form-title">Masuk ke akun Anda</div>
            <div class="form-hint">Gunakan kredensial yang diberikan oleh admin.</div>
        </div>

        @if($errors->any())
        <div class="error-box">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <div class="field-wrap">
                    <span class="field-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </span>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@sate.com"
                        required autofocus autocomplete="email">
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="field-wrap">
                    <span class="field-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password"
                        placeholder="••••••••"
                        required autocomplete="current-password">
                    <button type="button" class="eye-toggle" id="eyeToggle" aria-label="Tampilkan password">
                        <svg id="eyeShow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyeHide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="options-row">
                <label class="remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if(Route::has('password.request'))
                <a class="forgot" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login" id="btnLogin">
                <span class="btn-default">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Masuk
                </span>
                <span class="btn-loading-state">
                    <span class="spinner-ring"></span>
                    Memverifikasi…
                </span>
            </button>
        </form>

        <div class="footer-note">© {{ date('Y') }} Warung Sate Kambing · All rights reserved</div>
    </div>

</div>

<script>
(function () {
    /* ── Floating Particles ── */
    const pc = document.getElementById('particles');
    const colors = ['#d97706','#f59e0b','#b45309','#fbbf24','#92400e','#f97316'];
    for (let i = 0; i < 22; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = 2 + Math.random() * 4;
        p.style.cssText = [
            'left:'  + Math.random() * 100 + '%',
            '--dur:' + (3.5 + Math.random() * 5) + 's',
            '--delay:' + (Math.random() * 5) + 's',
            'width:' + size + 'px',
            'height:' + size + 'px',
            'background:' + colors[Math.floor(Math.random() * colors.length)]
        ].join(';');
        pc.appendChild(p);
    }

    /* ── Page Loader ── */
    const loader  = document.getElementById('pageLoader');
    const wrapper = document.getElementById('loginWrapper');
    const txt1    = document.getElementById('txt1');
    const txt2    = document.getElementById('txt2');

    // Cycle text at ~1.6s
    setTimeout(function () {
        txt1.classList.replace('in', 'out');
        txt2.classList.replace('out', 'in');
    }, 1600);

    // Hide loader & reveal card
    window.addEventListener('load', function () {
        setTimeout(function () {
            loader.classList.add('hidden');
            wrapper.classList.add('revealed');
        }, 2900);
    });

    /* ── Eye Toggle ── */
    document.getElementById('eyeToggle').addEventListener('click', function () {
        const p = document.getElementById('password');
        const v = p.type === 'text';
        p.type = v ? 'password' : 'text';
        document.getElementById('eyeShow').style.display = v ? '' : 'none';
        document.getElementById('eyeHide').style.display = v ? 'none' : '';
    });

    /* ── Form Submit: ripple + button state + full overlay ── */
    const form    = document.getElementById('loginForm');
    const btn     = document.getElementById('btnLogin');
    const overlay = document.getElementById('submitOverlay');

    btn.addEventListener('click', function (e) {
        // Ripple effect
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        const rect = btn.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        ripple.style.cssText = [
            'width:' + size + 'px',
            'height:' + size + 'px',
            'left:' + (e.clientX - rect.left - size / 2) + 'px',
            'top:' + (e.clientY - rect.top - size / 2) + 'px'
        ].join(';');
        btn.appendChild(ripple);
        ripple.addEventListener('animationend', function () { ripple.remove(); });
    });

    form.addEventListener('submit', function () {
        // Button loading state
        btn.classList.add('loading');
        // Show full overlay after short delay
        setTimeout(function () {
            overlay.classList.add('show');
        }, 180);
    });

})();
</script>

</body>
</html>