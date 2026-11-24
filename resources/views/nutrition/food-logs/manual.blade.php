<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Input Makanan Manual — GYM IN</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e23;
            --surface-dark: #15181d;
            --surface-soft: #22262b;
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
            font: 14px/1.6 'DM Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        p {
            margin-top: 0;
        }

        h1,
        h2,
        h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        /* PAGE */

        .page {
            min-height: 100vh;
            margin-left: 250px;
            padding: 32px clamp(24px, 4.2vw, 62px) 90px;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            min-width: 0;
            margin: 0 auto;
        }

        .topbar {
            padding-bottom: 23px;
            border-bottom: 1px solid var(--line);
            color: #87919b;
            font-size: 12px;
            font-weight: 600;
        }

        .topbar strong {
            color: #ebefed;
        }

        /* HEADER */

        .page-header {
            margin: 38px 0 28px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--lime);
        }

        .page-header h1 {
            margin: 12px 0 10px;
            font-size: clamp(30px, 3.5vw, 42px);
            font-weight: 600;
            letter-spacing: -1.4px;
            line-height: 1.2;
        }

        .page-header h1 span {
            color: var(--lime);
        }

        .subtitle {
            max-width: 680px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* NOTICE */

        .private-notice {
            margin-bottom: 20px;
            padding: 15px 18px;
            border: 1px solid #465a3d;
            border-radius: 11px;
            background: #222c21;
            color: #b9c9b1;
            font-size: 12px;
            line-height: 1.85;
        }

        .private-notice strong {
            color: #dcf3d0;
        }

        .error-box {
            margin-bottom: 20px;
            padding: 15px 18px;
            border: 1px solid #75414d;
            border-radius: 11px;
            background: #37242b;
            color: #ffd0d8;
            font-size: 12px;
            line-height: 1.8;
        }

        .error-box ul {
            padding-left: 18px;
            margin: 8px 0 0;
        }

        .error-box li + li {
            margin-top: 4px;
        }

        /* LAYOUT */

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(300px, 1fr);
            align-items: start;
            gap: 15px;
        }

        .form-column {
            display: grid;
            gap: 15px;
            min-width: 0;
        }

        .panel {
            min-width: 0;
            padding: 26px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }

        .panel-header {
            margin-bottom: 24px;
        }

        .panel-header h2 {
            margin: 0 0 7px;
            font-size: 19px;
            font-weight: 600;
            letter-spacing: -.4px;
        }

        .panel-header p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.75;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 15px;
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
            color: #d9dfe1;
            font-size: 11px;
            font-weight: 700;
        }

        .required {
            color: var(--lime);
        }

        .form-control {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 46px;
            padding: 11px 13px;
            border: 1px solid #424951;
            border-radius: 9px;
            background: var(--surface-dark);
            color: var(--text);
            font-size: 12px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            border-color: var(--lime);
            box-shadow: 0 0 0 2px rgba(184,255,59,.09);
        }

        .form-control::placeholder {
            color: #78838d;
        }

        select.form-control {
            cursor: pointer;
        }

        select option {
            background: var(--surface-dark);
            color: var(--text);
        }

        input[type="date"] {
            color-scheme: dark;
        }

        .helper {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        .field-error {
            margin: 7px 0 0;
            color: #ffadb8;
            font-size: 11px;
            line-height: 1.7;
        }

        .form-control.is-invalid {
            border-color: #ad626c;
        }

        .nutrition-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .nutrition-heading .panel-header {
            margin-bottom: 24px;
        }

        .unit-note {
            flex-shrink: 0;
            padding: 6px 10px;
            border: 1px solid #4a5c3d;
            border-radius: 7px;
            background: #283323;
            color: #c8e8b1;
            font-size: 10px;
            font-weight: 800;
        }

        /* ACTIONS */

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 21px;
            border-top: 1px solid var(--line);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 18px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--lime);
            color: #12190e;
        }

        .btn-primary:hover {
            background: #d5ff94;
        }

        .btn-secondary {
            border-color: #454d55;
            background: #292e35;
            color: #e6ece6;
        }

        .btn-secondary:hover {
            background: #363d46;
        }

        /* PREVIEW */

        .preview-panel {
            position: sticky;
            top: 22px;
        }

        .preview-food {
            padding: 16px 19px;
            margin-bottom: 17px;
            border: 1px solid #455c3e;
            border-radius: 11px;
            background: #222c21;
        }

        .preview-food-label {
            margin-bottom: 7px;
            color: #aabca1;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .preview-food-name {
            color: #eef5eb;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .preview-portion {
            margin-top: 6px;
            color: #a8b9a1;
            font-size: 11px;
        }

        /* CALORIES */

        .calorie-preview {
            padding: 22px 23px;
            margin-bottom: 17px;
            border: 1px solid #4c643e;
            border-radius: 12px;
            background: linear-gradient(
                110deg,
                #293824,
                #202a20 65%,
                #1d2420
            );
        }

        .calorie-label {
            color: #c1d7b5;
            font-size: 11px;
            font-weight: 700;
        }

        .calorie-value {
            margin: 11px 0 5px;
            color: var(--lime);
            font: 600 clamp(36px, 4vw, 46px)/1.15
                'Space Grotesk', sans-serif;
            letter-spacing: -1.5px;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .calorie-value small {
            color: #b5c5ab;
            font: 500 13px 'DM Sans', sans-serif;
            letter-spacing: 0;
        }

        .calorie-note {
            margin: 0;
            color: #a5b49d;
            font-size: 11px;
        }

        /* MACROS */

        .macro-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .macro-item {
            min-width: 0;
            padding: 20px;
            background: #1c2025;
        }

        .macro-item:nth-child(odd) {
            border-right: 1px solid var(--line);
        }

        .macro-item:nth-child(n+3) {
            border-top: 1px solid var(--line);
        }

        .macro-label {
            color: #a9b2bb;
            font-size: 11px;
            font-weight: 700;
        }

        .macro-value {
            margin-top: 10px;
            font: 600 27px/1.2
                'Space Grotesk', sans-serif;
            letter-spacing: -.7px;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .macro-value small {
            color: var(--muted);
            font: 500 12px 'DM Sans', sans-serif;
        }

        .preview-info {
            margin: 20px 0 0;
            padding-top: 17px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 11px;
            line-height: 1.85;
        }

        .preview-info strong {
            color: #dce6d7;
        }

        /* RESPONSIVE */

        @media(max-width: 1100px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .preview-panel {
                position: static;
            }

            .preview-panel .macro-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .preview-panel .macro-item:nth-child(n) {
                border-top: 0;
                border-right: 1px solid var(--line);
            }

            .preview-panel .macro-item:last-child {
                border-right: 0;
            }
        }

        @media(max-width: 850px) {
            .page {
                margin-left: 0;
                padding: 22px 24px 115px;
            }

            .topbar {
                display: none;
            }

            .page-header {
                margin: 18px 0 27px;
            }
        }

        @media(max-width: 650px) {
            .preview-panel .macro-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .preview-panel .macro-item:nth-child(n) {
                border-top: 0;
                border-right: 0;
            }

            .preview-panel .macro-item:nth-child(odd) {
                border-right: 1px solid var(--line);
            }

            .preview-panel .macro-item:nth-child(n+3) {
                border-top: 1px solid var(--line);
            }

            .panel {
                padding: 22px;
            }
        }

        @media(max-width: 480px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .nutrition-heading {
                flex-direction: column;
                gap: 0;
            }

            .unit-note {
                margin-bottom: 18px;
            }
        }

        @media(max-width: 440px) {
            .page {
                padding: 17px 17px 115px;
            }

            .page-header h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .subtitle {
                font-size: 12px;
            }

            .panel {
                padding: 19px;
            }

            .panel-header h2 {
                font-size: 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }

            .calorie-preview {
                padding: 20px;
            }

            .calorie-value {
                font-size: 40px;
            }

            .macro-item {
                padding: 17px;
            }

            .macro-value {
                font-size: 24px;
            }
        }

        @media(max-width: 350px) {
            .page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .panel {
                padding: 15px;
            }

            .macro-item {
                padding: 13px;
            }

            .macro-value {
                font-size: 21px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

<main class="page">
<div class="container">

    <!-- TOP BAR -->

    <div class="topbar">
        GYM IN / Nutrition / <strong>Input Manual</strong>
    </div>

    <!-- HEADER -->

    <header class="page-header">

        <div class="eyebrow">
            YOUR FOOD TRACKING
        </div>

        <h1>
            Input <span>Manual.</span>
        </h1>

        <p class="subtitle">
            Catat makanan yang belum tersedia di katalog.
            Masukkan nilai nutrisi per 100 gram, lalu lihat
            estimasi total sesuai porsi yang kamu konsumsi.
        </p>

    </header>

    <!-- PRIVACY INFO -->

    <div class="private-notice">

        <strong>Catatan makanan pribadi.</strong>
        Makanan yang kamu masukkan tersimpan pada
        riwayat akunmu dan tidak ditambahkan ke
        katalog makanan publik milik Admin.

    </div>

    <!-- VALIDATION ERRORS -->

    @if($errors->any())

        <div class="error-box" role="alert">

            <strong>
                Periksa kembali data yang dimasukkan:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <!-- ONE FORM FOR ALL INPUTS -->

    <form
        id="manualFoodForm"
        method="POST"
        action="{{ route('nutrition.food-logs.manual.store') }}"
    >
        @csrf

        <div class="layout">

            <!-- LEFT COLUMN -->

            <div class="form-column">

                <!-- FOOD INFORMATION -->

                <section class="panel">

                    <div class="panel-header">

                        <h2>
                            Informasi Makanan
                        </h2>

                        <p>
                            Masukkan detail makanan dan
                            waktu konsumsinya.
                        </p>

                    </div>

                    <div class="form-grid">

                        <!-- NAME -->

                        <div class="field full">

                            <label for="food_name">
                                Nama Makanan
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="food_name"
                                id="food_name"
                                class="form-control @error('food_name') is-invalid @enderror"
                                maxlength="255"
                                placeholder="Contoh: Nasi Goreng Buatan Rumah"
                                value="{{ old('food_name') }}"
                                required
                            >

                            <p class="helper">
                                Gunakan nama yang mudah dikenali
                                saat melihat riwayat konsumsi.
                            </p>

                            @error('food_name')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- GRAMS -->

                        <div class="field">

                            <label for="grams">
                                Berat Dikonsumsi (gram)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="grams"
                                id="grams"
                                class="form-control @error('grams') is-invalid @enderror"
                                min="0.01"
                                max="10000"
                                step="0.01"
                                value="{{ old('grams', 100) }}"
                                required
                            >

                            <p class="helper">
                                Berat porsi yang benar-benar dimakan.
                            </p>

                            @error('grams')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- MEAL TYPE -->

                        <div class="field">

                            <label for="meal_type">
                                Waktu Makan
                                <span class="required">*</span>
                            </label>

                            <select
                                name="meal_type"
                                id="meal_type"
                                class="form-control @error('meal_type') is-invalid @enderror"
                                required
                            >

                                <option
                                    value="breakfast"
                                    @selected(old('meal_type', 'lunch') === 'breakfast')
                                >
                                    Sarapan
                                </option>

                                <option
                                    value="lunch"
                                    @selected(old('meal_type', 'lunch') === 'lunch')
                                >
                                    Makan Siang
                                </option>

                                <option
                                    value="dinner"
                                    @selected(old('meal_type', 'lunch') === 'dinner')
                                >
                                    Makan Malam
                                </option>

                                <option
                                    value="snack"
                                    @selected(old('meal_type', 'lunch') === 'snack')
                                >
                                    Camilan
                                </option>

                            </select>

                            @error('meal_type')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- DATE -->

                        <div class="field full">

                            <label for="consumed_date">
                                Tanggal Konsumsi
                                <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                name="consumed_date"
                                id="consumed_date"
                                class="form-control @error('consumed_date') is-invalid @enderror"
                                value="{{ old('consumed_date', $date) }}"
                                max="{{ $date }}"
                                required
                            >

                            <p class="helper">
                                Tanggal konsumsi tidak boleh
                                melebihi hari ini.
                            </p>

                            @error('consumed_date')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </section>

                <!-- NUTRITION INPUT -->

                <section class="panel">

                    <div class="nutrition-heading">

                        <div class="panel-header">

                            <h2>
                                Informasi Nutrisi
                            </h2>

                            <p>
                                Isi nilai gizi untuk setiap
                                100 gram makanan, bukan
                                untuk total porsi.
                            </p>

                        </div>

                        <span class="unit-note">
                            PER 100 GRAM
                        </span>

                    </div>

                    <div class="form-grid">

                        <!-- CALORIES -->

                        <div class="field">

                            <label for="calories_per_100g">
                                Kalori (kkal)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="calories_per_100g"
                                id="calories_per_100g"
                                class="form-control nutrition-input @error('calories_per_100g') is-invalid @enderror"
                                min="0"
                                max="1000"
                                step="0.01"
                                value="{{ old('calories_per_100g', 0) }}"
                                required
                            >

                            @error('calories_per_100g')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- PROTEIN -->

                        <div class="field">

                            <label for="protein_per_100g">
                                Protein (gram)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="protein_per_100g"
                                id="protein_per_100g"
                                class="form-control nutrition-input @error('protein_per_100g') is-invalid @enderror"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('protein_per_100g', 0) }}"
                                required
                            >

                            @error('protein_per_100g')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- CARBS -->

                        <div class="field">

                            <label for="carbs_per_100g">
                                Karbohidrat (gram)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="carbs_per_100g"
                                id="carbs_per_100g"
                                class="form-control nutrition-input @error('carbs_per_100g') is-invalid @enderror"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('carbs_per_100g', 0) }}"
                                required
                            >

                            @error('carbs_per_100g')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- FAT -->

                        <div class="field">

                            <label for="fat_per_100g">
                                Lemak (gram)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="fat_per_100g"
                                id="fat_per_100g"
                                class="form-control nutrition-input @error('fat_per_100g') is-invalid @enderror"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('fat_per_100g', 0) }}"
                                required
                            >

                            @error('fat_per_100g')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- FIBER -->

                        <div class="field full">

                            <label for="fiber_per_100g">
                                Serat (gram)
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                name="fiber_per_100g"
                                id="fiber_per_100g"
                                class="form-control nutrition-input @error('fiber_per_100g') is-invalid @enderror"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('fiber_per_100g', 0) }}"
                                required
                            >

                            @error('fiber_per_100g')
                                <p class="field-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </section>

                <!-- FORM ACTIONS -->

                <div class="panel">

                    <div class="form-actions">

                        <a
                            href="{{ route('nutrition.index') }}"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Simpan Makanan Manual
                        </button>

                    </div>

                </div>

            </div>

            <!-- RIGHT COLUMN: LIVE PREVIEW -->

            <aside class="panel preview-panel">

                <div class="panel-header">

                    <h2>
                        Pratinjau Nutrisi
                    </h2>

                    <p>
                        Perkiraan nutrisi total yang
                        akan dicatat berdasarkan
                        porsi makananmu.
                    </p>

                </div>

                <!-- FOOD NAME -->

                <div class="preview-food">

                    <div class="preview-food-label">
                        MAKANAN DICATAT
                    </div>

                    <div
                        id="previewName"
                        class="preview-food-name"
                    >
                        Belum ada nama makanan
                    </div>

                    <div class="preview-portion">

                        Porsi:
                        <strong id="previewGrams">
                            100
                        </strong>
                        gram

                    </div>

                </div>

                <!-- CALORIES -->

                <div class="calorie-preview">

                    <div class="calorie-label">
                        Total Kalori
                    </div>

                    <div class="calorie-value">

                        <span id="previewCalories">
                            0
                        </span>

                        <small>kkal</small>

                    </div>

                    <p class="calorie-note">
                        Estimasi untuk porsi yang dimasukkan
                    </p>

                </div>

                <!-- MACRONUTRIENTS -->

                <div class="macro-grid">

                    <div class="macro-item">

                        <div class="macro-label">
                            Protein
                        </div>

                        <div class="macro-value">

                            <span id="previewProtein">
                                0
                            </span>

                            <small>g</small>

                        </div>

                    </div>

                    <div class="macro-item">

                        <div class="macro-label">
                            Karbohidrat
                        </div>

                        <div class="macro-value">

                            <span id="previewCarbs">
                                0
                            </span>

                            <small>g</small>

                        </div>

                    </div>

                    <div class="macro-item">

                        <div class="macro-label">
                            Lemak
                        </div>

                        <div class="macro-value">

                            <span id="previewFat">
                                0
                            </span>

                            <small>g</small>

                        </div>

                    </div>

                    <div class="macro-item">

                        <div class="macro-label">
                            Serat
                        </div>

                        <div class="macro-value">

                            <span id="previewFiber">
                                0
                            </span>

                            <small>g</small>

                        </div>

                    </div>

                </div>

                <p class="preview-info">

                    <strong>Catatan:</strong>
                    Nilai nutrisi dihitung berdasarkan
                    data per 100 gram yang kamu masukkan.
                    Gunakan sumber informasi gizi
                    yang dapat dipercaya.
                    Perhitungan merupakan estimasi
                    edukatif, bukan rekomendasi medis.

                </p>

            </aside>

        </div>

    </form>

</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const fields = {
        name: document.getElementById('food_name'),
        grams: document.getElementById('grams'),
        calories: document.getElementById('calories_per_100g'),
        protein: document.getElementById('protein_per_100g'),
        carbs: document.getElementById('carbs_per_100g'),
        fat: document.getElementById('fat_per_100g'),
        fiber: document.getElementById('fiber_per_100g')
    };

    const previews = {
        name: document.getElementById('previewName'),
        grams: document.getElementById('previewGrams'),
        calories: document.getElementById('previewCalories'),
        protein: document.getElementById('previewProtein'),
        carbs: document.getElementById('previewCarbs'),
        fat: document.getElementById('previewFat'),
        fiber: document.getElementById('previewFiber')
    };

    function numericValue(element) {

        if (!element) return 0;

        const value = Number.parseFloat(element.value);

        return Number.isFinite(value) && value >= 0
            ? value
            : 0;
    }

    function formatNumber(value, decimals = 2) {

        return value.toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: decimals
        });

    }

    function updatePreview() {

        const name = fields.name.value.trim();

        const grams = numericValue(fields.grams);

        const multiplier = grams / 100;

        previews.name.textContent = name !== ''
            ? name
            : 'Belum ada nama makanan';

        previews.grams.textContent =
            formatNumber(grams);

        previews.calories.textContent = formatNumber(
            numericValue(fields.calories) * multiplier
        );

        previews.protein.textContent = formatNumber(
            numericValue(fields.protein) * multiplier
        );

        previews.carbs.textContent = formatNumber(
            numericValue(fields.carbs) * multiplier
        );

        previews.fat.textContent = formatNumber(
            numericValue(fields.fat) * multiplier
        );

        previews.fiber.textContent = formatNumber(
            numericValue(fields.fiber) * multiplier
        );

    }

    Object.values(fields).forEach(function (field) {

        if (!field) return;

        field.addEventListener('input', updatePreview);
        field.addEventListener('change', updatePreview);

    });

    updatePreview();

});
</script>

</body>
</html>
