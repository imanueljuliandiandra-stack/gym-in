<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#111318">
    <meta name="description" content="Buat akun GYM IN dan mulai perjalanan fitness dengan program latihan, nutrisi, serta pencatatan progres.">

    <title>Join GYM IN — Create Account</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-2: #242830;
            --border: #30343d;
            --text: #f5f7f8;
            --muted: #9ba3af;
            --green: #b8ff3b;
            --green-light: #d0ff82;
            --red: #ff8585;
            --yellow: #ffc66d;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            min-height: 100svh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

        ::selection {
            background: var(--green);
            color: var(--bg);
        }

        /* ====================================
           MAIN SPLIT LAYOUT
        ==================================== */

        .auth-layout {
            display: grid;
            grid-template-columns:
                minmax(0, 1.06fr)
                minmax(0, .94fr);
            align-items: start;
            min-height: 100vh;
            min-height: 100svh;
        }

        /* ====================================
           LEFT VISUAL PANEL
        ==================================== */

        .visual-panel {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            min-width: 0;
            height: 100vh;
            height: 100svh;
            padding: 35px clamp(30px, 4vw, 66px);
            overflow: hidden;
            isolation: isolate;
            background: #171a20;
        }

        .visual-image {
            position: absolute;
            inset: 0;
            z-index: -3;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: saturate(.7) contrast(1.15);
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(
                    180deg,
                    rgba(17,19,24,.78) 0%,
                    rgba(17,19,24,.4) 30%,
                    rgba(17,19,24,.58) 65%,
                    rgba(17,19,24,.96) 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(17,19,24,.48),
                    rgba(17,19,24,.06)
                );
        }

        .visual-glow {
            position: absolute;
            z-index: -1;
            right: -260px;
            bottom: -350px;
            width: 740px;
            height: 740px;
            border-radius: 50%;
            background: radial-gradient(
                circle,
                rgba(184,255,59,.17),
                transparent 67%
            );
            pointer-events: none;
        }

        .visual-grain {
            position: absolute;
            inset: 0;
            z-index: -1;
            opacity: .12;
            pointer-events: none;
            background-image:
                radial-gradient(#fff .5px, transparent .5px);
            background-size: 7px 7px;
            mask-image: linear-gradient(
                180deg,
                transparent,
                black
            );
        }

        /* ====================================
           BRAND & LOGO
        ==================================== */

        .brand {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 12px;
            width: fit-content;
            flex-shrink: 0;
        }

        .brand-logo {
            display: block;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            object-fit: contain;
            transition:
                transform .35s ease,
                filter .35s ease;
        }

        .brand:hover .brand-logo {
            transform: rotate(-7deg) scale(1.09);
            filter: drop-shadow(
                0 0 13px rgba(184,255,59,.24)
            );
        }

        .brand-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -1.5px;
            white-space: nowrap;
        }

        .brand-name span {
            color: var(--green);
        }

        /* ====================================
           LEFT MOTIVATIONAL CONTENT
        ==================================== */

        .visual-content {
            width: 100%;
            max-width: 680px;
            margin-top: clamp(40px, 7vh, 70px);
            padding: 0 0 24px;
        }

        .visual-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .visual-eyebrow::before {
            content: '';
            width: 28px;
            height: 2px;
            flex-shrink: 0;
            background: var(--green);
        }

        .visual-content h1 {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(40px, 4.4vw, 70px);
            font-weight: 700;
            line-height: 1.03;
            letter-spacing: -3px;
            text-transform: uppercase;
        }

        .visual-content h1 span {
            color: var(--green);
        }

        .visual-description {
            max-width: 470px;
            margin: 24px 0 0;
            color: #c5cbd2;
            font-size: 14px;
            line-height: 1.85;
        }

        /* ====================================
           VISUAL FOOTER
        ==================================== */

        .visual-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: auto;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.17);
            color: #aeb5c0;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .65px;
        }

        .visual-footer strong {
            color: var(--green);
            font-weight: 700;
        }

        /* ====================================
           RIGHT FORM PANEL
        ==================================== */

        .form-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            min-height: 100vh;
            min-height: 100svh;
            padding: 60px clamp(28px, 4.4vw, 76px);
            overflow: hidden;
            background:
                radial-gradient(
                    ellipse at 95% 2%,
                    rgba(184,255,59,.065),
                    transparent 45%
                ),
                #111318;
        }

        .form-panel::before {
            content: '';
            position: absolute;
            top: -180px;
            right: -210px;
            width: 440px;
            height: 440px;
            border: 1px solid rgba(184,255,59,.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .form-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            margin: auto;
        }

        .mobile-brand {
            display: none;
        }

        /* ====================================
           BACK TO HOME
        ==================================== */

        .back-home {
            display: flex;
            align-items: center;
            gap: 10px;
            width: fit-content;
            margin-bottom: 41px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            transition:
                color .2s ease,
                transform .2s ease;
        }

        .back-home:hover {
            color: var(--green);
            transform: translateX(-3px);
        }

        .back-arrow {
            font-size: 19px;
            line-height: 1;
        }

        /* ====================================
           FORM HEADING
        ==================================== */

        .form-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            width: fit-content;
            margin-bottom: 15px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 16px rgba(184,255,59,.5);
        }

        .form-title {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(36px, 3.1vw, 49px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -2px;
        }

        .form-title span {
            color: var(--green);
        }

        .form-description {
            max-width: 390px;
            margin: 15px 0 30px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* ====================================
           ALERTS & VALIDATION ERRORS
        ==================================== */

        .alert {
            margin-bottom: 24px;
            padding: 15px 17px;
            border: 1px solid;
            border-radius: 13px;
            font-size: 12px;
            line-height: 1.75;
        }

        .alert-error {
            border-color: rgba(255,133,133,.3);
            background: rgba(255,133,133,.08);
            color: #ffb6b6;
        }

        .alert-success {
            border-color: rgba(184,255,59,.28);
            background: rgba(184,255,59,.08);
            color: #daf7b6;
        }

        .alert ul {
            margin: 8px 0 0;
            padding-left: 19px;
        }

        /* ====================================
           FORM FIELDS
        ==================================== */

        .form-field {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #e5e9ee;
            font-size: 12px;
            font-weight: 700;
        }

        .required {
            color: var(--green);
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            display: block;
            width: 100%;
            min-width: 0;
            height: 53px;
            padding: 14px 16px;
            border: 1px solid #414751;
            border-radius: 12px;
            outline: none;
            background: #1b1e24;
            color: var(--text);
            font-size: 13px;
            transition:
                background .25s ease,
                border-color .25s ease,
                box-shadow .25s ease;
        }

        .form-input::placeholder {
            color: #747d88;
        }

        .form-input:hover {
            border-color: #65706d;
        }

        .form-input:focus {
            border-color: var(--green);
            background: #20242a;
            box-shadow: 0 0 0 4px rgba(184,255,59,.08);
        }

        .form-input.is-invalid {
            border-color: #d96d75;
        }

        .password-input {
            padding-right: 85px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 11px;
            transform: translateY(-50%);
            min-height: 36px;
            padding: 7px 11px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #b4bdc6;
            font-size: 11px;
            font-weight: 800;
            transition: color .2s, background .2s;
        }

        .password-toggle:hover {
            background: #30343d;
            color: var(--green);
        }

        .field-error {
            margin: 8px 0 0;
            color: #ff9fa7;
            font-size: 11px;
            line-height: 1.7;
        }

        /* ====================================
           PASSWORD STRENGTH
        ==================================== */

        .password-hint {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            transition: color .2s ease;
        }

        .password-hint.valid {
            color: var(--green);
        }

        .password-hint.invalid {
            color: var(--red);
        }

        .password-strength {
            display: flex;
            gap: 6px;
            margin-top: 12px;
        }

        .strength-bar {
            flex: 1;
            height: 5px;
            border-radius: 99px;
            background: #30343d;
            transition:
                background .3s ease,
                box-shadow .3s ease;
        }

        .password-strength[data-level="1"]
        .strength-bar:first-child {
            background: var(--red);
        }

        .password-strength[data-level="2"]
        .strength-bar:nth-child(-n+2) {
            background: var(--yellow);
        }

        .password-strength[data-level="3"]
        .strength-bar {
            background: var(--green);
        }

        /* ====================================
           SUBMIT BUTTON
        ==================================== */

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-height: 55px;
            margin-top: 30px;
            padding: 16px 20px;
            border: 1px solid var(--green);
            border-radius: 12px;
            background: var(--green);
            color: #111318;
            font-size: 13px;
            font-weight: 800;
            transition:
                background .25s,
                transform .25s,
                box-shadow .25s;
        }

        .submit-button:hover:not(:disabled) {
            transform: translateY(-3px);
            background: var(--green-light);
            box-shadow: 0 10px 35px rgba(184,255,59,.18);
        }

        .submit-button:active:not(:disabled) {
            transform: translateY(-1px);
        }

        .submit-button:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
        }

        .button-arrow {
            font-size: 17px;
            transition: transform .25s ease;
        }

        .submit-button:hover .button-arrow {
            transform: translate(3px, -3px);
        }

        /* ====================================
           LOGIN PROMPT
        ==================================== */

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 31px 0;
            color: #737d89;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .login-prompt {
            padding: 21px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: rgba(27,30,36,.9);
            text-align: center;
            transition:
                border-color .25s,
                transform .25s;
        }

        .login-prompt:hover {
            border-color: rgba(184,255,59,.3);
            transform: translateY(-2px);
        }

        .login-prompt p {
            margin: 0 0 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .login-prompt a {
            color: var(--green);
            font-size: 13px;
            font-weight: 800;
        }

        .login-prompt a:hover {
            color: var(--green-light);
            text-decoration: underline;
        }

        .form-bottom {
            margin: 38px 0 0;
            color: #78818c;
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        /* ====================================
           PAGE ENTRANCE ANIMATIONS
        ==================================== */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translate3d(0, 42px, 0);
                filter: blur(5px);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
                filter: blur(0);
            }
        }

        @keyframes slideRight {
            from {
                opacity: 0;
                transform: translate3d(-45px, 0, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes photoReveal {
            from {
                opacity: .45;
                transform: scale(1.09);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes glowPulse {
            0%, 100% {
                opacity: .65;
            }

            50% {
                opacity: 1;
            }
        }

        @media (prefers-reduced-motion: no-preference) {
            .visual-image {
                animation: photoReveal 1.6s ease-out both;
            }

            .visual-panel > .brand {
                animation: slideRight .75s .08s both;
            }

            .visual-eyebrow {
                animation: fadeUp .75s .2s both;
            }

            .visual-content h1 {
                animation: fadeUp .9s .3s both;
            }

            .visual-description {
                animation: fadeUp .85s .48s both;
            }

            .visual-footer {
                animation: fadeUp .8s .65s both;
            }

            .visual-glow {
                animation: glowPulse 5s ease-in-out infinite;
            }

            .back-home {
                animation: fadeUp .65s .12s both;
            }

            .form-eyebrow {
                animation: fadeUp .65s .2s both;
            }

            .form-title {
                animation: fadeUp .75s .29s both;
            }

            .form-description {
                animation: fadeUp .75s .37s both;
            }

            #registerForm {
                animation: fadeUp .85s .48s both;
            }

            .auth-divider,
            .login-prompt,
            .form-bottom {
                animation: fadeUp .8s .63s both;
            }
        }

        /* ====================================
           RESPONSIVE — LAPTOP
        ==================================== */

        @media (max-width: 1150px) {
            .visual-panel {
                padding-inline: 34px;
            }

            .visual-content h1 {
                font-size: clamp(39px, 4.6vw, 55px);
            }

            .form-panel {
                padding-inline: 37px;
            }
        }

        /* ====================================
           RESPONSIVE — SHORT DESKTOP
        ==================================== */

        @media (min-width: 851px) and (max-height: 760px) {
            .visual-panel {
                padding-top: 22px;
                padding-bottom: 20px;
            }

            .visual-content {
                margin-top: 28px;
                padding-bottom: 12px;
            }

            .visual-eyebrow {
                margin-bottom: 15px;
            }

            .visual-content h1 {
                font-size: clamp(35px, 4vw, 55px);
                line-height: 1;
            }

            .visual-description {
                margin-top: 15px;
                font-size: 12px;
                line-height: 1.65;
            }

            .visual-footer {
                padding-top: 13px;
            }

            .brand-logo {
                width: 56px;
                height: 56px;
            }
        }

        /* ====================================
           RESPONSIVE — TABLET & MOBILE
        ==================================== */

        @media (max-width: 850px) {
            .auth-layout {
                grid-template-columns: 1fr;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                min-height: 100vh;
                min-height: 100svh;
                padding: 35px 24px 55px;
            }

            .form-container {
                max-width: 460px;
            }

            .mobile-brand {
                display: inline-flex;
                margin-bottom: 40px;
            }

            .back-home {
                margin-bottom: 34px;
            }

            .form-title {
                font-size: 40px;
            }
        }

        @media (max-width: 480px) {
            .form-panel {
                align-items: flex-start;
                padding: 27px 20px 48px;
            }

            .brand-logo {
                width: 54px;
                height: 54px;
            }

            .brand-name {
                font-size: 25px;
            }

            .mobile-brand {
                margin-bottom: 32px;
            }

            .back-home {
                margin-bottom: 35px;
            }

            .form-title {
                font-size: 37px;
            }

            .form-description {
                margin-bottom: 28px;
            }

            .login-prompt {
                padding: 18px;
            }
        }

        /* ====================================
           ACCESSIBILITY
        ==================================== */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="auth-layout">

    <!-- ====================================
         LEFT: FITNESS VISUAL
    ==================================== -->

    <aside class="visual-panel" aria-label="GYM IN Fitness">

        <img
            class="visual-image"
            src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1300&q=85"
            alt="Seseorang sedang berlatih di gym"
            fetchpriority="high"
        >

        <div class="visual-overlay"></div>
        <div class="visual-glow"></div>
        <div class="visual-grain"></div>

        <!-- LOGO RESMI -->

        <a
            href="{{ route('home') }}"
            class="brand"
            aria-label="Kembali ke Beranda GYM IN"
        >
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo GYM IN"
                class="brand-logo"
                width="64"
                height="64"
            >

            <span class="brand-name">
                GYM <span>IN.</span>
            </span>
        </a>

        <!-- MOTIVATIONAL HEADLINE -->

        <div class="visual-content">

            <div class="visual-eyebrow">
                THE FIRST STEP STARTS HERE
            </div>

            <h1>
                EVERY GREAT<br>
                JOURNEY<br>
                <span>STARTS WITH</span><br>
                ONE STEP.
            </h1>

            <p class="visual-description">
                Nggak perlu menunggu jadi hebat untuk memulai.
                Bangun kebiasaan, pelajari latihan,
                dan jadilah lebih kuat setiap harinya
                bersama GYM IN.
            </p>

        </div>

        <!-- VISUAL FOOTER -->

        <div class="visual-footer">
            <span>
                © {{ date('Y') }} GYM IN.
            </span>

            <strong>
                BUILD YOUR STRENGTH. START YOUR JOURNEY.
            </strong>
        </div>

    </aside>

    <!-- ====================================
         RIGHT: REGISTRATION FORM
    ==================================== -->

    <main class="form-panel">

        <div class="form-container">

            <!-- MOBILE BRAND -->

            <a
                href="{{ route('home') }}"
                class="brand mobile-brand"
                aria-label="GYM IN Beranda"
            >
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo GYM IN"
                    class="brand-logo"
                    width="64"
                    height="64"
                >

                <span class="brand-name">
                    GYM <span>IN.</span>
                </span>
            </a>

            <!-- BACK HOME -->

            <a
                href="{{ route('home') }}"
                class="back-home"
            >
                <span class="back-arrow" aria-hidden="true">←</span>
                Kembali ke Beranda
            </a>

            <!-- FORM HEADING -->

            <div class="form-eyebrow">
                <span class="eyebrow-dot"></span>
                START YOUR JOURNEY
            </div>

            <h2 class="form-title">
                Join <span>GYM IN.</span>
            </h2>

            <p class="form-description">
                Setiap perubahan dimulai dari langkah pertama.
                Buat akunmu dan mulai perjalanan fitness
                yang lebih terarah.
            </p>

            <!-- SUCCESS NOTIFICATION -->

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Periksa kembali data pendaftaran:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- REGISTER FORM -->

            <form
                action="{{ route('register') }}"
                method="POST"
                id="registerForm"
            >
                @csrf

                <!-- FULL NAME -->

                <div class="form-field">

                    <label for="name" class="form-label">
                        Nama Lengkap <span class="required">*</span>
                    </label>

                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            maxlength="255"
                            required
                            autofocus
                            @error('name')
                                aria-invalid="true"
                                aria-describedby="nameError"
                            @enderror
                        >
                    </div>

                    @error('name')
                        <p class="field-error" id="nameError">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- EMAIL -->

                <div class="form-field">

                    <label for="email" class="form-label">
                        Alamat Email <span class="required">*</span>
                    </label>

                    <div class="input-wrapper">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            autocomplete="email"
                            inputmode="email"
                            maxlength="255"
                            required
                            @error('email')
                                aria-invalid="true"
                                aria-describedby="emailError"
                            @enderror
                        >
                    </div>

                    @error('email')
                        <p class="field-error" id="emailError">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- PASSWORD -->

                <div class="form-field">

                    <label for="password" class="form-label">
                        Password <span class="required">*</span>
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input password-input @error('password') is-invalid @enderror"
                            placeholder="Buat password akun"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            aria-describedby="passwordHint"
                            @error('password')
                                aria-invalid="true"
                            @enderror
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password"
                            aria-controls="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            Show
                        </button>

                    </div>

                    <!-- PASSWORD STRENGTH -->

                    <div
                        class="password-strength"
                        id="passwordStrength"
                        data-level="0"
                        aria-hidden="true"
                    >
                        <span class="strength-bar"></span>
                        <span class="strength-bar"></span>
                        <span class="strength-bar"></span>
                    </div>

                    <p
                        class="password-hint"
                        id="passwordHint"
                        aria-live="polite"
                    >
                        Gunakan minimal 8 karakter.
                    </p>

                    @error('password')
                        <p class="field-error">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- PASSWORD CONFIRMATION -->

                <div class="form-field">

                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password <span class="required">*</span>
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-input password-input"
                            placeholder="Ulangi password yang dibuat"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            aria-describedby="confirmHint"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password_confirmation"
                            aria-controls="password_confirmation"
                            aria-label="Tampilkan konfirmasi password"
                            aria-pressed="false"
                        >
                            Show
                        </button>

                    </div>

                    <p
                        class="password-hint"
                        id="confirmHint"
                        aria-live="polite"
                    >
                        Pastikan password sama dengan yang di atas.
                    </p>

                </div>

                <!-- REGISTER BUTTON -->

                <button
                    type="submit"
                    class="submit-button"
                    id="submitButton"
                >
                    <span id="submitText">
                        Buat Akun GYM IN
                    </span>

                    <span class="button-arrow" aria-hidden="true">
                        ↗
                    </span>
                </button>

            </form>

            <!-- LOGIN DIVIDER -->

            <div class="auth-divider">
                ALREADY A MEMBER?
            </div>

            <!-- LOGIN PROMPT -->

            <div class="login-prompt">
                <p>
                    Sudah punya akun GYM IN?
                </p>

                <a href="{{ route('login') }}">
                    Login Sekarang →
                </a>
            </div>

            <!-- COPYRIGHT -->

            <p class="form-bottom">
                © {{ date('Y') }} GYM IN.
                Build Your Strength. Start Your Journey.
            </p>

        </div>

    </main>

</div>

<!-- ====================================
     JAVASCRIPT
==================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ===================================
        // SHOW / HIDE PASSWORD
        // ===================================

        document
            .querySelectorAll('[data-toggle-password]')
            .forEach(function (toggle) {

                toggle.addEventListener('click', function () {

                    const inputId =
                        toggle.getAttribute('data-toggle-password');

                    const input =
                        document.getElementById(inputId);

                    if (!input) return;

                    const isHidden = input.type === 'password';

                    input.type = isHidden ? 'text' : 'password';

                    toggle.textContent = isHidden
                        ? 'Hide'
                        : 'Show';

                    toggle.setAttribute(
                        'aria-label',
                        isHidden
                            ? 'Sembunyikan password'
                            : 'Tampilkan password'
                    );

                    toggle.setAttribute(
                        'aria-pressed',
                        String(isHidden)
                    );

                });

            });

        // ===================================
        // PASSWORD ELEMENTS
        // ===================================

        const passwordInput =
            document.getElementById('password');

        const confirmationInput =
            document.getElementById('password_confirmation');

        const passwordHint =
            document.getElementById('passwordHint');

        const confirmHint =
            document.getElementById('confirmHint');

        const passwordStrength =
            document.getElementById('passwordStrength');

        // ===================================
        // PASSWORD STRENGTH
        // ===================================

        function updatePasswordStatus() {

            const value = passwordInput.value;
            const length = value.length;

            let level = 0;

            if (length > 0 && length < 8) {
                level = 1;
            } else if (length >= 8) {
                level = 2;

                const hasLetter = /[a-zA-Z]/.test(value);
                const hasNumber = /[0-9]/.test(value);
                const hasSymbol = /[^a-zA-Z0-9]/.test(value);

                if (
                    length >= 12 &&
                    hasLetter &&
                    hasNumber &&
                    hasSymbol
                ) {
                    level = 3;
                }
            }

            passwordStrength.dataset.level = String(level);

            passwordHint.classList.remove(
                'valid',
                'invalid'
            );

            if (length === 0) {

                passwordHint.textContent =
                    'Gunakan minimal 8 karakter.';

            } else if (length < 8) {

                passwordHint.textContent =
                    `Masih kurang ${8 - length} karakter.`;

                passwordHint.classList.add('invalid');

            } else if (level === 3) {

                passwordHint.textContent =
                    'Password memenuhi rekomendasi kombinasi karakter.';

                passwordHint.classList.add('valid');

            } else {

                passwordHint.textContent =
                    'Panjang password sudah memenuhi minimum.';

                passwordHint.classList.add('valid');
            }

            updateConfirmationStatus();
        }

        // ===================================
        // PASSWORD CONFIRMATION
        // ===================================

        function updateConfirmationStatus() {

            const password = passwordInput.value;
            const confirmation = confirmationInput.value;

            confirmHint.classList.remove(
                'valid',
                'invalid'
            );

            confirmationInput.setCustomValidity('');

            if (!confirmation) {

                confirmHint.textContent =
                    'Pastikan password sama dengan yang di atas.';

                return;
            }

            if (confirmation !== password) {

                confirmHint.textContent =
                    'Konfirmasi password belum cocok.';

                confirmHint.classList.add('invalid');

                confirmationInput.setCustomValidity(
                    'Konfirmasi password harus sama.'
                );

            } else {

                confirmHint.textContent =
                    'Password sudah cocok.';

                confirmHint.classList.add('valid');
            }
        }

        passwordInput.addEventListener(
            'input',
            updatePasswordStatus
        );

        confirmationInput.addEventListener(
            'input',
            updateConfirmationStatus
        );

        // ===================================
        // REGISTER SUBMISSION
        // ===================================

        const registerForm =
            document.getElementById('registerForm');

        const submitButton =
            document.getElementById('submitButton');

        const submitText =
            document.getElementById('submitText');

        let isSubmitting = false;

        registerForm.addEventListener('submit', function (event) {

            updatePasswordStatus();

            if (!registerForm.checkValidity()) {
                event.preventDefault();
                registerForm.reportValidity();
                return;
            }

            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            isSubmitting = true;
            submitButton.disabled = true;
            submitText.textContent = 'Membuat Akun...';
        });

        // RESTORE BUTTON AFTER BROWSER BACK

        window.addEventListener('pageshow', function () {

            isSubmitting = false;
            submitButton.disabled = false;
            submitText.textContent = 'Buat Akun GYM IN';

        });

        // INITIAL PASSWORD STATUS

        updatePasswordStatus();

    });
</script>

</body>
</html>
