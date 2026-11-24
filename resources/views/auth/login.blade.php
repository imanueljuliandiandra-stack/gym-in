<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#111318">
    <meta name="description" content="Login ke GYM IN dan lanjutkan perjalanan fitness, latihan, nutrisi, serta perkembanganmu.">

    <title>Welcome Back — GYM IN</title>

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
            --danger: #ff8585;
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
            filter: saturate(.65) contrast(1.15);
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(
                    180deg,
                    rgba(17,19,24,.64) 0%,
                    rgba(17,19,24,.14) 26%,
                    rgba(17,19,24,.54) 55%,
                    rgba(17,19,24,.98) 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(17,19,24,.5),
                    rgba(17,19,24,.08)
                );
        }

        .visual-glow {
            position: absolute;
            z-index: -1;
            width: 730px;
            height: 730px;
            left: -280px;
            bottom: -410px;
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
            opacity: .13;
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
           BRAND AND LOGO
        ==================================== */

        .brand {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 12px;
            width: fit-content;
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
           VISUAL CONTENT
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
            margin-bottom: 26px;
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
            max-width: 465px;
            margin: 25px 0 0;
            color: #c5cbd2;
            font-size: 14px;
            line-height: 1.95;
        }

        .visual-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: auto;
            padding-top: 24px;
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
            align-items: flex-start;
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
            margin: 0 auto;
        }

        .mobile-brand {
            display: none;
        }

        /* ====================================
           BACK TO LANDING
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
           FORM HEADER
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
            font-size: clamp(37px, 3.1vw, 50px);
            font-weight: 700;
            line-height: 1.13;
            letter-spacing: -2px;
        }

        .form-title span {
            color: var(--green);
        }

        .form-description {
            max-width: 385px;
            margin: 15px 0 30px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* ====================================
           NOTIFICATIONS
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
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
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
            height: 54px;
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
                box-shadow .25s ease,
                transform .25s ease;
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
            box-shadow:
                0 0 0 4px rgba(184,255,59,.08);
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
            transition:
                color .2s,
                background .2s;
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
           SUBMIT BUTTON
        ==================================== */

        .submit-button {
            position: relative;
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
            overflow: hidden;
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
            box-shadow:
                0 10px 35px rgba(184,255,59,.18);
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
            transition: transform .25s;
        }

        .submit-button:hover .button-arrow {
            transform: translate(3px,-3px);
        }

        /* ====================================
           REGISTER SECTION
        ==================================== */

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 32px 0;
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

        .register-prompt {
            padding: 21px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: rgba(27,30,36,.9);
            text-align: center;
            transition:
                border-color .25s,
                transform .25s;
        }

        .register-prompt:hover {
            border-color: rgba(184,255,59,.3);
            transform: translateY(-2px);
        }

        .register-prompt p {
            margin: 0 0 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .register-prompt a {
            color: var(--green);
            font-size: 13px;
            font-weight: 800;
        }

        .register-prompt a:hover {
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
           ENTRANCE ANIMATIONS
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

            #loginForm {
                animation: fadeUp .85s .48s both;
            }

            .auth-divider,
            .register-prompt,
            .form-bottom {
                animation: fadeUp .8s .63s both;
            }
        }

        /* ====================================
           RESPONSIVE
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

        /* Jarak headline tetap rapi di layar laptop pendek */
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

        @media (max-width: 850px) {
            .auth-layout {
                grid-template-columns: 1fr;
            }

            .visual-panel {
                display: none;
            }

            /* Samakan posisi vertikal Login dan Register di HP. */
            .form-panel {
                align-items: flex-start;
                min-height: 100vh;
                min-height: 100svh;
                padding: 35px 24px 55px;
            }

            /* margin: auto sebelumnya membuat Login lebih turun
               karena form-nya lebih pendek daripada Register. */
            .form-container {
                max-width: 460px;
                margin: 0 auto;
            }

            .mobile-brand {
                display: inline-flex;
                margin-bottom: 40px;
                animation: fadeUp .75s both;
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

            .register-prompt {
                padding: 18px;
            }
        }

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
            src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1300&q=85"
            alt="Interior gym dengan perlengkapan latihan"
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

        <!-- HEADLINE MOTIVASI -->

        <div class="visual-content">

            <div class="visual-eyebrow">
                YOUR JOURNEY CONTINUES
            </div>

            <h1>
                WELCOME<br>
                <span>BACK.</span><br>
                STAY<br>
                STRONG.
            </h1>

            <p class="visual-description">
                Setiap latihan adalah langkah maju.
                Lanjutkan perjalananmu, tingkatkan kemampuan,
                dan bangun versi diri yang lebih kuat bersama GYM IN.
            </p>

        </div>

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
         RIGHT: LOGIN FORM
    ==================================== -->

    <main class="form-panel">

        <div class="form-container">

            <!-- LOGO MOBILE -->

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

            <!-- BACK BUTTON -->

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
                WELCOME TO GYM IN
            </div>

            <h2 class="form-title">
                Welcome <span>Back.</span>
            </h2>

            <p class="form-description">
                Senang melihatmu kembali!
                Masuk ke akunmu dan lanjutkan perjalanan
                fitness bersama GYM IN.
            </p>

            <!-- SUCCESS NOTIFICATIONS -->

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <!-- VALIDATION ERROR -->

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Login gagal. Periksa kembali data berikut:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- LOGIN FORM -->

            <form
                action="{{ route('login') }}"
                method="POST"
                id="loginForm"
            >
                @csrf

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
                            placeholder="Masukkan alamat email"
                            autocomplete="username"
                            inputmode="email"
                            maxlength="255"
                            required
                            autofocus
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
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            @error('password')
                                aria-invalid="true"
                                aria-describedby="passwordError"
                            @enderror
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-controls="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            Show
                        </button>

                    </div>

                    @error('password')
                        <p class="field-error" id="passwordError">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="submit-button"
                    id="submitButton"
                >
                    <span id="submitText">
                        Masuk ke GYM IN
                    </span>

                    <span class="button-arrow" aria-hidden="true">
                        ↗
                    </span>
                </button>

            </form>

            <!-- REGISTER DIVIDER -->

            <div class="auth-divider">
                NEW TO GYM IN?
            </div>

            <!-- REGISTER LINK -->

            <div class="register-prompt">
                <p>
                    Belum punya akun GYM IN?
                </p>

                <a href="{{ route('register') }}">
                    Buat Akun Sekarang →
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

        // SHOW / HIDE PASSWORD

        const passwordInput =
            document.getElementById('password');

        const passwordToggle =
            document.getElementById('passwordToggle');

        if (passwordInput && passwordToggle) {

            passwordToggle.addEventListener('click', function () {

                const isHidden =
                    passwordInput.type === 'password';

                passwordInput.type =
                    isHidden ? 'text' : 'password';

                passwordToggle.textContent =
                    isHidden ? 'Hide' : 'Show';

                passwordToggle.setAttribute(
                    'aria-label',
                    isHidden
                        ? 'Sembunyikan password'
                        : 'Tampilkan password'
                );

                passwordToggle.setAttribute(
                    'aria-pressed',
                    String(isHidden)
                );

            });

        }

        // PREVENT DOUBLE SUBMIT

        const loginForm =
            document.getElementById('loginForm');

        const submitButton =
            document.getElementById('submitButton');

        const submitText =
            document.getElementById('submitText');

        let isSubmitting = false;

        if (loginForm && submitButton && submitText) {

            loginForm.addEventListener('submit', function (event) {

                if (!loginForm.checkValidity()) {
                    return;
                }

                if (isSubmitting) {
                    event.preventDefault();
                    return;
                }

                isSubmitting = true;

                submitButton.disabled = true;
                submitText.textContent = 'Memproses Login...';

            });

            // Restore button when returning from browser history

            window.addEventListener('pageshow', function () {
                isSubmitting = false;
                submitButton.disabled = false;
                submitText.textContent = 'Masuk ke GYM IN';
            });

        }

    });
</script>

</body>
</html>
