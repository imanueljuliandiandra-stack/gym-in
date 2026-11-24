<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Setup Profil | GYM IN</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e23;
            --surface2: #22262b;
            --line: #30353e;
            --text: #f4f5f5;
            --muted: #959da7;
            --lime: #b8ff3b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        a:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        h1,
        h2,
        h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        /*
        |--------------------------------------------------------------------------
        | HALAMAN
        |--------------------------------------------------------------------------
        */

        .setup-page {
            width: 100%;
            max-width: 940px;
            margin: 0 auto;
            padding: 32px 24px 70px;
        }

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        .setup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 27px;
            border-bottom: 1px solid var(--line);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .brand-name {
            font: 700 24px 'Space Grotesk', sans-serif;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: var(--lime);
        }

        .header-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #a9b1ba;
            font-size: 11px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: var(--lime);
            border-radius: 50%;
        }

        /*
        |--------------------------------------------------------------------------
        | INTRO
        |--------------------------------------------------------------------------
        */

        .intro {
            margin: 45px 0 31px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 13px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--lime);
        }

        .intro h1 {
            margin: 0 0 12px;
            font-size: clamp(32px, 5vw, 44px);
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -1.6px;
        }

        .intro h1 span {
            color: var(--lime);
        }

        .intro p {
            max-width: 620px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /*
        |--------------------------------------------------------------------------
        | PROGRESS
        |--------------------------------------------------------------------------
        */

        .progress-container {
            padding: 22px 25px;
            margin-bottom: 19px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .progress-label {
            color: #d7ded5;
            font-size: 12px;
            font-weight: 700;
        }

        .progress-percent {
            color: var(--lime);
            font-size: 12px;
            font-weight: 800;
        }

        .progress-track {
            width: 100%;
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: #343b36;
        }

        .progress-fill {
            width: 33.333%;
            height: 100%;
            border-radius: inherit;
            background: var(--lime);
            transition: width .25s ease;
        }

        .step-indicators {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 19px;
        }

        .step-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: #7f8892;
        }

        .step-number {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border: 1px solid #40474f;
            border-radius: 8px;
            background: #252a2f;
            color: #a0a8b0;
            font: 700 11px 'Space Grotesk', sans-serif;
        }

        .step-indicator.active {
            color: #f0f5ef;
        }

        .step-indicator.active .step-number {
            background: #2d3f23;
            border-color: #6b9440;
            color: var(--lime);
        }

        .step-indicator.completed .step-number {
            background: var(--lime);
            border-color: var(--lime);
            color: #111318;
        }

        .step-name {
            min-width: 0;
            font-size: 11px;
            font-weight: 700;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM CARD
        |--------------------------------------------------------------------------
        */

        .form-card {
            padding: 33px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
        }

        .form-step[hidden] {
            display: none;
        }

        .step-kicker {
            margin-bottom: 9px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .step-title {
            margin: 0 0 9px;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -.8px;
        }

        .step-description {
            max-width: 590px;
            margin: 0 0 29px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.85;
        }

        /*
        |--------------------------------------------------------------------------
        | INPUT FORM
        |--------------------------------------------------------------------------
        */

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 21px 17px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #e0e5e1;
            font-size: 12px;
            font-weight: 700;
        }

        .required {
            color: var(--lime);
        }

        .control {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #434b54;
            border-radius: 9px;
            background: #15181d;
            color: #f4f5f5;
            font-size: 13px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .control:focus {
            border-color: var(--lime);
            box-shadow: 0 0 0 2px rgba(184, 255, 59, .10);
        }

        .control::placeholder {
            color: #727d87;
        }

        .control.is-invalid {
            border-color: #e18b96;
        }

        select.control {
            cursor: pointer;
        }

        .field-hint {
            margin: 8px 0 0;
            color: #939da6;
            font-size: 11px;
            line-height: 1.75;
        }

        /*
        |--------------------------------------------------------------------------
        | CHOICE CARDS
        |--------------------------------------------------------------------------
        */

        .choice-label {
            display: block;
            margin-bottom: 12px;
            color: #e0e5e1;
            font-size: 12px;
            font-weight: 700;
        }

        .choice-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .choice-grid.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .choice-card {
            position: relative;
            display: block;
            min-width: 0;
            cursor: pointer;
        }

        .choice-card input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .choice-content {
            display: flex;
            flex-direction: column;
            min-height: 112px;
            height: 100%;
            padding: 17px;
            border: 1px solid #404850;
            border-radius: 11px;
            background: #171b20;
            transition: border-color .15s, background .15s;
        }

        .choice-card:hover .choice-content {
            border-color: #718c58;
        }

        .choice-card input:checked + .choice-content {
            border-color: var(--lime);
            background: #263322;
        }

        .choice-card input:focus-visible + .choice-content {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        .choice-title {
            display: block;
            margin-bottom: 7px;
            color: #eef2ed;
            font-size: 13px;
            font-weight: 800;
        }

        .choice-card input:checked + .choice-content .choice-title {
            color: var(--lime);
        }

        .choice-description {
            display: block;
            color: #9da8b0;
            font-size: 11px;
            line-height: 1.7;
        }

        .choice-card input:checked + .choice-content .choice-description {
            color: #c0d1b8;
        }

        /*
        |--------------------------------------------------------------------------
        | SEPARATOR / INFO
        |--------------------------------------------------------------------------
        */

        .section-separator {
            height: 1px;
            margin: 27px 0;
            background: var(--line);
        }

        .info-note {
            margin-top: 23px;
            padding: 15px 18px;
            border: 1px solid #41563a;
            border-radius: 10px;
            background: #222c21;
            color: #bbcbb4;
            font-size: 11px;
            line-height: 1.85;
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTONS
        |--------------------------------------------------------------------------
        */

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 31px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
        }

        .action-left {
            color: var(--muted);
            font-size: 11px;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 45px;
            padding: 11px 20px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--lime);
            color: #12190e;
        }

        .btn-primary:hover:not(:disabled) {
            background: #d5ff94;
        }

        .btn-secondary {
            border-color: #49515a;
            background: #292f36;
            color: #e4e9e5;
        }

        .btn-secondary:hover {
            background: #353c44;
        }

        .btn[hidden] {
            display: none;
        }

        /*
        |--------------------------------------------------------------------------
        | ERROR
        |--------------------------------------------------------------------------
        */

        .error-box {
            margin-bottom: 19px;
            padding: 15px 18px;
            border: 1px solid #75414d;
            border-radius: 10px;
            background: #37242b;
            color: #ffd0d8;
            font-size: 12px;
            line-height: 1.8;
        }

        .error-box ul {
            margin: 7px 0 0;
            padding-left: 18px;
        }

        .client-error {
            margin-top: 8px;
            color: #ffb2bd;
            font-size: 11px;
        }

        .client-error[hidden] {
            display: none;
        }

        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer {
            margin-top: 26px;
            color: #77828b;
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 680px) {
            .setup-page {
                padding: 22px 17px 45px;
            }

            .intro {
                margin: 33px 0 26px;
            }

            .form-card {
                padding: 25px;
            }

            .progress-container {
                padding: 19px;
            }

            .step-name {
                font-size: 10px;
            }

            .choice-grid {
                grid-template-columns: 1fr;
            }

            .choice-grid.two {
                grid-template-columns: 1fr;
            }

            .choice-content {
                min-height: 0;
                padding: 14px 16px;
            }
        }

        @media (max-width: 520px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 21px;
            }

            .step-title {
                font-size: 23px;
            }

            .header-status {
                font-size: 10px;
            }

            .step-indicator {
                gap: 6px;
            }

            .step-number {
                width: 25px;
                height: 25px;
            }

            .step-name {
                font-size: 9px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .action-left {
                text-align: center;
            }

            .action-buttons {
                width: 100%;
            }

            .action-buttons .btn {
                flex: 1;
            }
        }

        @media (max-width: 360px) {
            .setup-page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .brand-name {
                font-size: 21px;
            }

            .brand-logo {
                width: 38px;
                height: 38px;
            }

            .progress-container,
            .form-card {
                padding: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>

<body>

<main class="setup-page">

    <!-- HEADER -->

    <header class="setup-header">

        <div class="brand">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo GYM IN"
                class="brand-logo"
            >

            <span class="brand-name">
                GYM <span>IN.</span>
            </span>

        </div>

        <div class="header-status">
            <span class="status-dot"></span>
            SETUP PROFILE
        </div>

    </header>

    <!-- INTRODUCTION -->

    <section class="intro">

        <div class="eyebrow">
            YOUR FITNESS JOURNEY STARTS HERE
        </div>

        <h1>
            Kenalan Dulu, <span>Yuk!</span>
        </h1>

        <p>
            Sebelum mulai latihan, bantu kami mengenal
            kondisi tubuh dan tujuan fitness kamu.

            Data ini akan digunakan untuk menyesuaikan
            program latihan dan estimasi kebutuhan nutrisi.
        </p>

    </section>

    <!-- VALIDATION ERRORS -->

    @if($errors->any())

        <div class="error-box" role="alert">

            <strong>
                Ada data yang perlu diperiksa:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <!-- PROGRESS INDICATOR -->

    <section
        class="progress-container"
        aria-label="Progres pengisian profil"
    >

        <div class="progress-top">

            <span
                class="progress-label"
                id="progressLabel"
            >
                Langkah 1 dari 3
            </span>

            <span
                class="progress-percent"
                id="progressPercent"
            >
                33%
            </span>

        </div>

        <div
            class="progress-track"
            role="progressbar"
            id="progressTrack"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="33"
            aria-label="Progres onboarding"
        >
            <div
                class="progress-fill"
                id="progressFill"
            ></div>
        </div>

        <div class="step-indicators">

            <div class="step-indicator active" data-indicator="1">
                <span class="step-number">01</span>
                <span class="step-name">Data Tubuh</span>
            </div>

            <div class="step-indicator" data-indicator="2">
                <span class="step-number">02</span>
                <span class="step-name">Tujuan Fitness</span>
            </div>

            <div class="step-indicator" data-indicator="3">
                <span class="step-number">03</span>
                <span class="step-name">Latihan</span>
            </div>

        </div>

    </section>

    <!-- ONBOARDING FORM -->

    <form
        id="onboardingForm"
        method="POST"
        action="{{ route('onboarding.store') }}"
    >
        @csrf

        <section class="form-card">

            <!-- ==========================================
                 STEP 1 — DATA TUBUH
            =========================================== -->

            <div
                class="form-step"
                data-step="1"
            >

                <div class="step-kicker">
                    01 / PERSONAL INFORMATION
                </div>

                <h2 class="step-title">
                    Data Tubuh
                </h2>

                <p class="step-description">
                    Isi informasi dasar tubuhmu.
                    Data ini membantu sistem memperkirakan
                    kebutuhan energi dan menyesuaikan
                    program fitness.
                </p>

                <div class="grid">

                    <!-- USIA -->

                    <div class="field">

                        <label for="age">
                            Usia (tahun)
                            <span class="required">*</span>
                        </label>

                        <input
                            id="age"
                            name="age"
                            type="number"
                            class="control"
                            min="13"
                            max="100"
                            step="1"
                            value="{{ old('age') }}"
                            placeholder="Contoh: 19"
                            required
                        >

                    </div>

                    <!-- GENDER -->

                    <div class="field">

                        <label for="gender">
                            Jenis Kelamin
                            <span class="required">*</span>
                        </label>

                        <select
                            id="gender"
                            name="gender"
                            class="control"
                            required
                        >

                            <option value="">
                                Pilih jenis kelamin
                            </option>

                            <option
                                value="male"
                                @selected(old('gender') === 'male')
                            >
                                Pria
                            </option>

                            <option
                                value="female"
                                @selected(old('gender') === 'female')
                            >
                                Wanita
                            </option>

                        </select>

                    </div>

                    <!-- HEIGHT -->

                    <div class="field">

                        <label for="height_cm">
                            Tinggi Badan (cm)
                            <span class="required">*</span>
                        </label>

                        <input
                            id="height_cm"
                            name="height_cm"
                            type="number"
                            class="control"
                            min="100"
                            max="250"
                            step="0.1"
                            value="{{ old('height_cm') }}"
                            placeholder="Contoh: 175"
                            required
                        >

                    </div>

                    <!-- WEIGHT -->

                    <div class="field">

                        <label for="weight_kg">
                            Berat Badan (kg)
                            <span class="required">*</span>
                        </label>

                        <input
                            id="weight_kg"
                            name="weight_kg"
                            type="number"
                            class="control"
                            min="20"
                            max="400"
                            step="0.1"
                            value="{{ old('weight_kg') }}"
                            placeholder="Contoh: 68"
                            required
                        >

                    </div>

                </div>

                <div class="info-note">
                    Berat badan ini akan menjadi data awal
                    di Weight Tracking. Nantinya kamu bisa
                    memperbarui berat badan secara berkala
                    melalui Dashboard GYM IN.
                </div>

            </div>

            <!-- ==========================================
                 STEP 2 — TUJUAN FITNESS
            =========================================== -->

            <div
                class="form-step"
                data-step="2"
                hidden
            >

                <div class="step-kicker">
                    02 / YOUR FITNESS GOAL
                </div>

                <h2 class="step-title">
                    Apa Tujuanmu?
                </h2>

                <p class="step-description">
                    Setiap orang punya tujuan berbeda.
                    Pilih tujuan fitness yang paling sesuai
                    dengan kondisi dan kebutuhanmu.
                </p>

                <!-- FITNESS GOAL -->

                <div class="field">

                    <div
                        class="choice-label"
                        id="goalLabel"
                    >
                        Tujuan Utama
                        <span class="required">*</span>
                    </div>

                    <div class="choice-grid" role="group" aria-labelledby="goalLabel">

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="goal"
                                value="bulking"
                                @checked(old('goal') === 'bulking')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    Bulking
                                </span>

                                <span class="choice-description">
                                    Meningkatkan berat badan
                                    dengan surplus kalori.
                                </span>

                            </span>

                        </label>

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="goal"
                                value="cutting"
                                @checked(old('goal') === 'cutting')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    Cutting
                                </span>

                                <span class="choice-description">
                                    Mengurangi berat badan
                                    dengan defisit kalori.
                                </span>

                            </span>

                        </label>

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="goal"
                                value="maintenance"
                                @checked(old('goal') === 'maintenance')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    Maintenance
                                </span>

                                <span class="choice-description">
                                    Mempertahankan
                                    berat badan saat ini.
                                </span>

                            </span>

                        </label>

                    </div>

                </div>

                <div class="section-separator"></div>

                <!-- ACTIVITY LEVEL -->

                <div class="field">

                    <label for="activity_level">
                        Aktivitas Harian
                        <span class="required">*</span>
                    </label>

                    <select
                        id="activity_level"
                        name="activity_level"
                        class="control"
                        required
                    >

                        <option value="">
                            Pilih tingkat aktivitas
                        </option>

                        <option
                            value="sedentary"
                            @selected(old('activity_level') === 'sedentary')
                        >
                            Minim aktivitas — banyak duduk
                        </option>

                        <option
                            value="light"
                            @selected(old('activity_level') === 'light')
                        >
                            Ringan — sesekali bergerak atau berolahraga
                        </option>

                        <option
                            value="moderate"
                            @selected(old('activity_level') === 'moderate')
                        >
                            Sedang — cukup aktif sehari-hari
                        </option>

                        <option
                            value="high"
                            @selected(old('activity_level') === 'high')
                        >
                            Tinggi — aktivitas fisik intensif
                        </option>

                    </select>

                    <p class="field-hint">
                        Pilih berdasarkan aktivitas keseharianmu,
                        karena tingkat aktivitas memengaruhi
                        estimasi kebutuhan kalori.
                    </p>

                </div>

                <div class="section-separator"></div>

                <!-- TARGET WEIGHT -->

                <div class="field">

                    <label for="target_weight_kg">
                        Target Berat Badan (kg)
                    </label>

                    <input
                        id="target_weight_kg"
                        name="target_weight_kg"
                        type="number"
                        class="control"
                        min="20"
                        max="400"
                        step="0.1"
                        value="{{ old('target_weight_kg') }}"
                        placeholder="Opsional"
                    >

                    <p class="field-hint">
                        Belum punya target berat?
                        Boleh dikosongkan dan diatur
                        nanti melalui Profil Pengguna.
                    </p>

                </div>

                <div class="info-note">
                    Target kalori, protein, karbohidrat,
                    lemak, dan serat dihitung otomatis
                    berdasarkan profilmu. Angka yang
                    ditampilkan merupakan estimasi edukatif.
                </div>

            </div>

            <!-- ==========================================
                 STEP 3 — PREFERENSI LATIHAN
            =========================================== -->

            <div
                class="form-step"
                data-step="3"
                hidden
            >

                <div class="step-kicker">
                    03 / WORKOUT PREFERENCES
                </div>

                <h2 class="step-title">
                    Atur Latihanmu
                </h2>

                <p class="step-description">
                    Pilih tempat dan frekuensi latihan
                    yang cocok dengan rutinitasmu.
                    GYM IN akan menggunakan pilihan ini
                    untuk menentukan program awal.
                </p>

                <!-- WORKOUT LOCATION -->

                <div class="field">

                    <div
                        class="choice-label"
                        id="locationLabel"
                    >
                        Tempat Latihan
                        <span class="required">*</span>
                    </div>

                    <div class="choice-grid two" role="group" aria-labelledby="locationLabel">

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="workout_location"
                                value="gym"
                                @checked(old('workout_location') === 'gym')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    Gym
                                </span>

                                <span class="choice-description">
                                    Berlatih dengan peralatan
                                    yang tersedia di tempat gym.
                                </span>

                            </span>

                        </label>

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="workout_location"
                                value="home"
                                @checked(old('workout_location') === 'home')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    Home Workout
                                </span>

                                <span class="choice-description">
                                    Berlatih di rumah menggunakan
                                    gerakan yang sesuai.
                                </span>

                            </span>

                        </label>

                    </div>

                </div>

                <div class="section-separator"></div>

                <!-- WORKOUT FREQUENCY -->

                <div class="field">

                    <div
                        class="choice-label"
                        id="frequencyLabel"
                    >
                        Frekuensi Latihan per Minggu
                        <span class="required">*</span>
                    </div>

                    <div class="choice-grid" role="group" aria-labelledby="frequencyLabel">

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="workout_days_per_week"
                                value="3"
                                @checked(old('workout_days_per_week') == '3')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    3 Hari
                                </span>

                                <span class="choice-description">
                                    Full Body.
                                    Tiga sesi latihan dalam seminggu.
                                </span>

                            </span>

                        </label>

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="workout_days_per_week"
                                value="5"
                                @checked(old('workout_days_per_week') == '5')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    5 Hari
                                </span>

                                <span class="choice-description">
                                    Push, Pull, Legs,
                                    Upper, dan Lower.
                                </span>

                            </span>

                        </label>

                        <label class="choice-card">

                            <input
                                type="radio"
                                name="workout_days_per_week"
                                value="6"
                                @checked(old('workout_days_per_week') == '6')
                                required
                            >

                            <span class="choice-content">

                                <span class="choice-title">
                                    6 Hari
                                </span>

                                <span class="choice-description">
                                    Push, Pull, Legs
                                    yang diulang dua kali.
                                </span>

                            </span>

                        </label>

                    </div>

                </div>

                <div class="info-note">
                    Kamu dapat mengubah tempat dan
                    frekuensi latihan nanti melalui
                    Profil Pengguna.

                    Jadwal mingguan dapat disesuaikan
                    melalui menu Jadwal Latihan.
                </div>

            </div>

            <!-- ==========================================
                 VALIDATION MESSAGE
            =========================================== -->

            <p
                class="client-error"
                id="clientError"
                role="alert"
                hidden
            ></p>

            <!-- ==========================================
                 NAVIGATION BUTTONS
            =========================================== -->

            <div class="form-actions">

                <div class="action-left" id="stepCaption">
                    Langkah 1 dari 3
                </div>

                <div class="action-buttons">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        id="prevButton"
                        hidden
                    >
                        Kembali
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="nextButton"
                    >
                        Lanjut
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="submitButton"
                        hidden
                    >
                        Mulai Perjalanan
                    </button>

                </div>

            </div>

        </section>

    </form>

    <!-- FOOTER -->

    <footer class="footer">
        GYM IN — Build Your Strength. Start Your Journey.
    </footer>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('onboardingForm');

    const steps = Array.from(
        document.querySelectorAll('.form-step')
    );

    const indicators = Array.from(
        document.querySelectorAll('.step-indicator')
    );

    const progressLabel = document.getElementById('progressLabel');
    const progressPercent = document.getElementById('progressPercent');
    const progressFill = document.getElementById('progressFill');
    const progressTrack = document.getElementById('progressTrack');

    const stepCaption = document.getElementById('stepCaption');
    const clientError = document.getElementById('clientError');

    const prevButton = document.getElementById('prevButton');
    const nextButton = document.getElementById('nextButton');
    const submitButton = document.getElementById('submitButton');

    let currentStep = 1;
    let submitting = false;

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN STEP
    |--------------------------------------------------------------------------
    */

    function showStep(stepNumber) {

        currentStep = Math.max(
            1,
            Math.min(steps.length, stepNumber)
        );

        steps.forEach(function (step, index) {
            step.hidden = index + 1 !== currentStep;
        });

        indicators.forEach(function (indicator, index) {

            const number = index + 1;

            indicator.classList.toggle(
                'active',
                number === currentStep
            );

            indicator.classList.toggle(
                'completed',
                number < currentStep
            );

        });

        const percent = Math.round(
            (currentStep / steps.length) * 100
        );

        progressLabel.textContent =
            'Langkah ' + currentStep + ' dari ' + steps.length;

        progressPercent.textContent = percent + '%';

        progressFill.style.width = percent + '%';

        progressTrack.setAttribute(
            'aria-valuenow',
            String(percent)
        );

        stepCaption.textContent =
            'Langkah ' + currentStep + ' dari ' + steps.length;

        prevButton.hidden = currentStep === 1;
        nextButton.hidden = currentStep === steps.length;
        submitButton.hidden = currentStep !== steps.length;

        clientError.hidden = true;
        clientError.textContent = '';

        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI PER STEP
    |--------------------------------------------------------------------------
    */

    function validateStep(stepNumber) {

        const step = steps[stepNumber - 1];

        const inputs = Array.from(
            step.querySelectorAll('input, select')
        );

        inputs.forEach(function (input) {
            input.classList.remove('is-invalid');
        });

        for (const input of inputs) {

            if (!input.checkValidity()) {

                input.classList.add('is-invalid');

                clientError.textContent =
                    'Lengkapi data yang wajib diisi sebelum melanjutkan.';

                clientError.hidden = false;

                input.reportValidity();

                return false;
            }
        }

        clientError.hidden = true;
        clientError.textContent = '';

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | TOMBOL LANJUT
    |--------------------------------------------------------------------------
    */

    nextButton.addEventListener('click', function () {

        if (!validateStep(currentStep)) {
            return;
        }

        if (currentStep < steps.length) {
            showStep(currentStep + 1);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | TOMBOL KEMBALI
    |--------------------------------------------------------------------------
    */

    prevButton.addEventListener('click', function () {

        if (currentStep > 1) {
            showStep(currentStep - 1);
        }
    });

    /*
    |--------------------------------------------------------------------------
    | VALIDASI SEBELUM SUBMIT
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function (event) {

        if (submitting) {
            event.preventDefault();
            return;
        }

        for (let i = 1; i <= steps.length; i++) {

            if (!validateStep(i)) {

                event.preventDefault();

                showStep(i);

                validateStep(i);

                return;
            }
        }

        submitting = true;
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan Profil...';
    });

    /*
    |--------------------------------------------------------------------------
    | HILANGKAN ERROR SAAT INPUT DIPERBAIKI
    |--------------------------------------------------------------------------
    */

    form.addEventListener('input', function (event) {

        const input = event.target;

        if (
            input instanceof HTMLInputElement ||
            input instanceof HTMLSelectElement
        ) {
            input.classList.remove('is-invalid');
            clientError.hidden = true;
        }
    });

    /*
    |--------------------------------------------------------------------------
    | BUKA STEP YANG MENGANDUNG ERROR LARAVEL
    |--------------------------------------------------------------------------
    */

    const serverErrors = @json($errors->keys());

    const fieldSteps = {
        age: 1,
        gender: 1,
        height_cm: 1,
        weight_kg: 1,

        goal: 2,
        activity_level: 2,
        target_weight_kg: 2,

        workout_location: 3,
        workout_days_per_week: 3
    };

    let initialStep = 1;

    for (const field of serverErrors) {
        if (fieldSteps[field]) {
            initialStep = fieldSteps[field];
            break;
        }
    }

    showStep(initialStep);

});
</script>

</body>
</html>
