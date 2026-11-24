<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#111318">
<title>Nutrition — GYM IN</title>
<link rel="icon" href="{{ asset('images/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#111318;
    --surface:#1b1e23;
    --surface2:#22262b;
    --line:#30353e;
    --text:#f4f5f5;
    --muted:#959da7;
    --lime:#b8ff3b;
}
*,*::before,*::after {box-sizing:border-box}
html {-webkit-text-size-adjust:100%}
body {
    margin:0;
    min-width:320px;
    min-height:100vh;
    background:var(--bg);
    color:var(--text);
    font:14px/1.6 'DM Sans',sans-serif;
}
a {color:inherit;text-decoration:none}
button,input {font:inherit}
button {cursor:pointer}
h1,h2,h3,p {margin-top:0}
h1,h2,h3 {font-family:'Space Grotesk',sans-serif}
a:focus-visible,button:focus-visible,input:focus-visible {
    outline:2px solid var(--lime);
    outline-offset:3px;
}

/* LAYOUT */

.page {
    margin-left:250px;
    min-height:100vh;
    padding:32px clamp(24px,4.2vw,62px) 90px;
}
.container {
    width:100%;
    max-width:1180px;
    min-width:0;
    margin:auto;
}
.topbar {
    padding-bottom:23px;
    border-bottom:1px solid var(--line);
    color:#87919b;
    font-size:12px;
    font-weight:600;
}
.topbar strong {color:#ebefed}
.page-header {margin:38px 0 28px}
.eyebrow {
    display:flex;
    align-items:center;
    gap:9px;
    color:var(--lime);
    font-size:10px;
    font-weight:800;
    letter-spacing:.16em;
    text-transform:uppercase;
}
.eyebrow::before {
    content:'';
    width:6px;
    height:6px;
    flex-shrink:0;
    border-radius:50%;
    background:var(--lime);
}
.page-header h1 {
    margin:12px 0 10px;
    font-size:clamp(30px,3.5vw,42px);
    font-weight:600;
    letter-spacing:-1.4px;
    line-height:1.2;
}
.page-header h1 span {color:var(--lime)}
.subtitle {
    max-width:620px;
    margin:0;
    color:var(--muted);
    font-size:13px;
    line-height:1.8;
}
.btn {
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    min-height:44px;
    padding:11px 17px;
    border:1px solid transparent;
    border-radius:9px;
    font-size:12px;
    font-weight:800;
    text-align:center;
    transition:background .2s,border-color .2s;
}
.btn-primary {
    background:var(--lime);
    color:#12190e;
}
.btn-primary:hover {background:#d5ff94}
.btn-outline {
    color:#cdd8c4;
    border-color:#46583b;
    background:#222b21;
}
.btn-outline:hover {background:#303d29}
.notice {
    margin:0 0 19px;
    padding:14px 18px;
    border:1px solid #48623e;
    border-radius:11px;
    background:#223024;
    color:#d6f7c7;
    font-size:12px;
    line-height:1.8;
}

/* DATE SELECTOR */

.date-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:22px;
    padding:21px 24px;
    margin-bottom:18px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--surface);
}
.date-card h2 {
    margin:0 0 5px;
    font-size:17px;
    font-weight:600;
}
.date-card p {
    margin:0;
    color:var(--muted);
    font-size:12px;
}
.date-card p strong {
    color:var(--text);
    font-weight:700;
}
.date-form {
    display:flex;
    align-items:flex-end;
    flex-wrap:wrap;
    gap:9px;
}
.date-field label {
    display:block;
    margin-bottom:7px;
    color:#aab3bc;
    font-size:11px;
    font-weight:700;
}
.date-field input {
    display:block;
    width:180px;
    min-width:0;
    height:44px;
    padding:0 12px;
    border:1px solid #434a54;
    border-radius:9px;
    background:#15181c;
    color:var(--text);
    color-scheme:dark;
    font-size:12px;
}

/* CALORIE SUMMARY */

.calorie-card {
    padding:29px 31px;
    border:1px solid #46593a;
    border-radius:16px;
    background:linear-gradient(
        112deg,#263222 0%,#1b2420 46%,#1b1e23 100%
    );
}
.calorie-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:20px;
}
.calorie-label {
    color:var(--lime);
    font-size:10px;
    font-weight:800;
    letter-spacing:.13em;
    text-transform:uppercase;
}
.calorie-date {
    color:#aab9a3;
    font-size:12px;
    margin:8px 0 0;
}
.goal-label {
    padding:7px 11px;
    border:1px solid #597448;
    border-radius:8px;
    background:#2c3a27;
    color:#d5fdbd;
    font-size:10px;
    font-weight:800;
    white-space:nowrap;
}
.calorie-number {
    margin:23px 0 8px;
    color:var(--text);
    font:600 clamp(39px,5vw,57px)/1.15 'Space Grotesk',sans-serif;
    letter-spacing:-2px;
    overflow-wrap:anywhere;
}
.calorie-number small {
    color:#b4c5ae;
    font:500 15px 'DM Sans',sans-serif;
    letter-spacing:0;
}
.calorie-description {
    max-width:680px;
    margin:0 0 26px;
    color:#b2c0ac;
    font-size:12px;
    line-height:1.8;
}
.progress-top {
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-bottom:10px;
    color:#d1ddd0;
    font-size:12px;
    font-weight:700;
}
.progress-top strong {color:var(--lime)}
.progress-track,.macro-track {
    overflow:hidden;
    border-radius:999px;
    background:#3b4438;
}
.progress-track {height:8px}
.progress-fill,.macro-fill {
    height:100%;
    border-radius:999px;
    background:var(--lime);
}
.calorie-stats {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    margin-top:26px;
    padding-top:23px;
    border-top:1px solid #43523d;
}
.calorie-stat {min-width:0;padding:0 20px}
.calorie-stat:first-child {padding-left:0}
.calorie-stat:last-child {padding-right:0}
.calorie-stat+.calorie-stat {
    border-left:1px solid #43523d;
}
.stat-label {
    color:#a4b4a1;
    font-size:11px;
}
.stat-value {
    margin-top:7px;
    font:600 clamp(21px,2.5vw,30px)/1.25 'Space Grotesk',sans-serif;
    letter-spacing:-.7px;
    overflow-wrap:anywhere;
}
.stat-value small {
    color:#a7b7a3;
    font:500 11px 'DM Sans',sans-serif;
}

/* SECTION HEADINGS */

.section-head {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:16px;
    margin:36px 0 16px;
}
.section-head h2 {
    margin:0;
    font-size:20px;
    font-weight:600;
    letter-spacing:-.5px;
}
.section-head p {
    margin:6px 0 0;
    color:var(--muted);
    font-size:12px;
    line-height:1.7;
}

/* MACRONUTRIENTS */

.macro-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}
.macro-card {
    min-width:0;
    padding:23px 24px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--surface);
}
.macro-title {
    margin:0;
    font-size:16px;
    font-weight:600;
}
.macro-value {
    margin:16px 0 5px;
    font:600 32px/1.2 'Space Grotesk',sans-serif;
    letter-spacing:-1px;
    overflow-wrap:anywhere;
}
.macro-value small {
    color:var(--muted);
    font:500 12px 'DM Sans',sans-serif;
    letter-spacing:0;
}
.macro-description {
    min-height:38px;
    margin:0;
    color:#9ea8b1;
    font-size:11px;
    line-height:1.75;
}
.macro-track {
    height:7px;
    margin:19px 0 11px;
    background:#383f42;
}
.macro-bottom {
    display:flex;
    flex-wrap:wrap;
    justify-content:space-between;
    gap:8px;
    color:#98a3ab;
    font-size:11px;
}
.macro-bottom strong {
    color:#d0e5c1;
    font-weight:700;
}

/* PROFILE & ENERGY */

.info-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}
.info-card {
    min-width:0;
    padding:24px 25px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--surface);
}
.info-card h3 {
    margin:0 0 16px;
    font-size:17px;
    font-weight:600;
}
.info-row {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    padding:12px 0;
    border-bottom:1px solid var(--line);
    font-size:12px;
    line-height:1.6;
}
.info-row:last-child {border-bottom:0}
.info-row span {color:var(--muted)}
.info-row strong {
    min-width:0;
    color:#e8ece8;
    text-align:right;
    font-weight:700;
    overflow-wrap:anywhere;
}

/* FOOD HISTORY */

.history-card {
    padding:25px 27px;
    border:1px solid var(--line);
    border-radius:15px;
    background:var(--surface);
}
.history-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:19px;
    margin-bottom:20px;
}
.history-header h3 {
    margin:0 0 5px;
    font-size:19px;
    font-weight:600;
}
.history-header p {
    margin:0;
    color:var(--muted);
    font-size:12px;
}
.food-header-actions {
    display:flex;
    flex-wrap:wrap;
    gap:9px;
}
.meal-block {margin-top:25px}
.meal-heading {
    padding-bottom:11px;
    border-bottom:1px solid var(--line);
    color:#d5ebc8;
    font-size:14px;
    font-weight:800;
}
.food-item {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:20px;
    padding:19px 0;
    border-bottom:1px solid var(--line);
}
.food-item:last-child {border-bottom:0}
.food-details {
    flex:1;
    min-width:0;
}
.food-name {
    margin:0 0 5px;
    font-size:15px;
    font-weight:700;
    overflow-wrap:anywhere;
}
.food-amount {
    color:var(--muted);
    font-size:12px;
}
.food-macros {
    display:flex;
    flex-wrap:wrap;
    gap:5px 13px;
    margin-top:11px;
    color:#a4aeb7;
    font-size:11px;
}
.food-actions {
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    gap:9px;
    flex-shrink:0;
}
.food-calories {
    color:#e9f8dd;
    font:600 18px 'Space Grotesk',sans-serif;
    white-space:nowrap;
}
.food-actions-row {
    display:flex;
    align-items:center;
    gap:7px;
}
.food-actions form {margin:0}
.repeat-btn,.delete-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:34px;
    padding:7px 11px;
    border-radius:8px;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}
.repeat-btn {
    border:1px solid #4e643e;
    background:#293724;
    color:#d2f8b4;
}
.repeat-btn:hover {background:#34492d}
.delete-btn {
    border:1px solid #66414a;
    background:#3b252c;
    color:#ffb5bd;
}
.delete-btn:hover {background:#503039}

/* EMPTY STATE — NO DUPLICATE BUTTONS */

.empty-state {
    padding:52px 16px 57px;
    text-align:center;
}
.empty-state h3 {
    margin:0 0 9px;
    font-size:20px;
}
.empty-state p {
    max-width:470px;
    margin:0 auto;
    color:var(--muted);
    font-size:12px;
    line-height:1.8;
}
.disclaimer {
    margin-top:23px;
    padding:16px 18px;
    border:1px solid #3c4438;
    border-radius:11px;
    background:#20251f;
    color:#abb6a5;
    font-size:11px;
    line-height:1.85;
}
.disclaimer strong {color:#dbe6d1}

/* RESPONSIVE */

@media(max-width:1100px) {
    .page {
        padding-left:25px;
        padding-right:25px;
    }
    .date-card {
        align-items:flex-start;
        flex-direction:column;
    }
}
@media(max-width:850px) {
    .page {
        margin-left:0;
        padding:22px 24px 115px;
    }
    .topbar {display:none}
    .page-header {margin:18px 0 27px}
}
@media(max-width:680px) {
    .calorie-card {padding:24px 22px}
    .info-grid {grid-template-columns:1fr}
    .history-header {
        align-items:flex-start;
        flex-direction:column;
    }
}
@media(max-width:520px) {
    .macro-grid {grid-template-columns:1fr}

    .date-form {width:100%}
    .date-field,.date-field input {width:100%}
    .date-form .btn {flex:1}

    .calorie-stats {
        grid-template-columns:1fr;
        gap:14px;
    }
    .calorie-stat,
    .calorie-stat:first-child,
    .calorie-stat:last-child {padding:0}
    .calorie-stat+.calorie-stat {
        border-left:0;
        border-top:1px solid #43523d;
        padding-top:14px;
    }
    .food-item {
        flex-direction:column;
        gap:13px;
    }
    .food-actions {
        width:100%;
        flex-direction:row;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
    }
}
@media(max-width:440px) {
    .page {padding:17px 17px 115px}
    .page-header h1 {
        font-size:31px;
        letter-spacing:-1px;
    }
    .subtitle {font-size:12px}
    .date-card,.history-card {padding:19px}
    .calorie-card {padding:23px 20px}
    .calorie-number {
        font-size:42px;
        letter-spacing:-1.5px;
    }
    .goal-label {
        padding:6px 9px;
        font-size:9px;
    }
    .section-head h2 {font-size:18px}
    .macro-card,.info-card {padding:20px}
    .macro-value {font-size:30px}
    .food-header-actions {
        flex-direction:column;
        width:100%;
    }
    .food-header-actions .btn {width:100%}
    .food-actions-row {
        width:100%;
        justify-content:space-between;
    }
}
@media(max-width:350px) {
    .page {padding-left:12px;padding-right:12px}
    .date-card,.history-card {padding:16px}
    .calorie-card {padding:19px 16px}
    .calorie-number {font-size:36px}
    .calorie-header {gap:9px}
    .food-actions-row {gap:5px}
    .repeat-btn,.delete-btn {font-size:10px}
}
@media(prefers-reduced-motion:reduce) {
    *,*::before,*::after {
        transition:none!important;
        animation:none!important;
    }
}
</style>
</head>

<body>

<x-user-navigation />

<main class="page">
<div class="container">

@php
    $goalNames = [
        'bulking' => 'BULKING',
        'cutting' => 'CUTTING',
        'maintenance' => 'MAINTENANCE',
    ];

    $goalDescriptions = [
        'bulking' => 'Surplus kalori untuk mendukung kenaikan berat badan secara bertahap.',
        'cutting' => 'Defisit kalori untuk mendukung penurunan berat badan secara bertahap.',
        'maintenance' => 'Target kalori untuk mempertahankan berat badan.',
    ];

    $macroCards = [
        [
            'name' => 'Protein',
            'key' => 'protein_g',
            'description' => 'Mendukung pemulihan dan pembentukan otot.',
        ],
        [
            'name' => 'Karbohidrat',
            'key' => 'carbs_g',
            'description' => 'Sumber energi untuk aktivitas dan latihan.',
        ],
        [
            'name' => 'Lemak',
            'key' => 'fat_g',
            'description' => 'Mendukung fungsi normal tubuh.',
        ],
        [
            'name' => 'Serat',
            'key' => 'fiber_g',
            'description' => 'Mendukung kesehatan pencernaan.',
        ],
    ];

    $mealGroups = [
        'breakfast' => 'Sarapan',
        'lunch' => 'Makan Siang',
        'dinner' => 'Makan Malam',
        'snack' => 'Camilan',
    ];

    $activityNames = [
        'sedentary' => 'Sangat Ringan',
        'light' => 'Ringan',
        'moderate' => 'Sedang',
        'high' => 'Tinggi',
    ];

    $genderNames = [
        'male' => 'Pria',
        'female' => 'Wanita',
        'pria' => 'Pria',
        'wanita' => 'Wanita',
        'laki-laki' => 'Pria',
        'perempuan' => 'Wanita',
    ];

    $goal = $nutrition['goal'];
    $isToday = $selectedDate === $today->toDateString();

    $calorieTarget = max(1, (float) $nutrition['calories']);

    $calorieProgress = min(
        100,
        ((float) $consumed['calories'] / $calorieTarget) * 100
    );
@endphp

<!-- TOP BAR -->

<div class="topbar">
    GYM IN / <strong>Nutrition</strong>
</div>

<!-- PAGE HEADER — NO PROFILE BUTTON -->

<header class="page-header">
    <div class="eyebrow">
        YOUR NUTRITION PLAN
    </div>

    <h1>
        Daily <span>Nutrition.</span>
    </h1>

    <p class="subtitle">
        Pantau kebutuhan nutrisi dan asupan makanan
        berdasarkan profil fitness serta tujuan latihanmu.
    </p>
</header>

<!-- NOTIFICATION -->

@if(session('success'))
    <div class="notice" role="status">
        {{ session('success') }}
    </div>
@endif

<!-- DATE SELECTOR -->

<section class="date-card" aria-label="Tanggal konsumsi">

    <div>
        <h2>Riwayat Nutrisi</h2>

        <p>
            Menampilkan:
            <strong>{{ $selectedDateFormatted }}</strong>
        </p>
    </div>

    <form
        method="GET"
        action="{{ route('nutrition.index') }}"
        class="date-form"
    >

        <div class="date-field">
            <label for="date">Pilih tanggal</label>

            <input
                type="date"
                id="date"
                name="date"
                value="{{ $selectedDate }}"
                max="{{ $today->toDateString() }}"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Tampilkan
        </button>

        @unless($isToday)
            <a
                href="{{ route('nutrition.index') }}"
                class="btn btn-outline"
            >
                Hari Ini
            </a>
        @endunless

    </form>
</section>

<!-- CALORIES -->

<section class="calorie-card" aria-labelledby="calorie-heading">

    <div class="calorie-header">
        <div>
            <div class="calorie-label" id="calorie-heading">
                TARGET KALORI HARIAN
            </div>

            <p class="calorie-date">
                {{ $selectedDateFormatted }}
            </p>
        </div>

        <span class="goal-label">
            {{ $goalNames[$goal] ?? strtoupper($goal) }}
        </span>
    </div>

    <div class="calorie-number">
        {{ number_format($nutrition['calories'], 0, ',', '.') }}
        <small>kkal / hari</small>
    </div>

    <p class="calorie-description">
        {{ $goalDescriptions[$goal]
            ?? 'Target disesuaikan dengan profil fitness.' }}
    </p>

    <div class="progress-top">
        <span>Kalori tercatat</span>

        <strong>
            {{ number_format($calorieProgress, 0) }}%
        </strong>
    </div>

    <div
        class="progress-track"
        role="progressbar"
        aria-label="Progres kalori"
        aria-valuenow="{{ round($calorieProgress) }}"
        aria-valuemin="0"
        aria-valuemax="100"
    >
        <div
            class="progress-fill"
            style="width: {{ $calorieProgress }}%;"
        ></div>
    </div>

    <div class="calorie-stats">

        <div class="calorie-stat">
            <div class="stat-label">Target</div>

            <div class="stat-value">
                {{ number_format($nutrition['calories'], 0, ',', '.') }}
                <small>kkal</small>
            </div>
        </div>

        <div class="calorie-stat">
            <div class="stat-label">Dikonsumsi</div>

            <div class="stat-value">
                {{ number_format($consumed['calories'], 0, ',', '.') }}
                <small>kkal</small>
            </div>
        </div>

        <div class="calorie-stat">
            <div class="stat-label">Sisa target</div>

            <div class="stat-value">
                {{ number_format($remaining['calories'], 0, ',', '.') }}
                <small>kkal</small>
            </div>
        </div>

    </div>
</section>

<!-- MACRONUTRIENTS -->

<section aria-labelledby="macro-heading">

    <div class="section-head">
        <div>
            <h2 id="macro-heading">
                Target Nutrisi
            </h2>

            <p>
                Perbandingan kebutuhan dan makanan
                yang sudah kamu catat.
            </p>
        </div>
    </div>

    <div class="macro-grid">

        @foreach($macroCards as $macro)

            @php
                $key = $macro['key'];
                $target = (float) $nutrition[$key];
                $amount = (float) $consumed[$key];
                $left = (float) $remaining[$key];

                $progress = $target > 0
                    ? min(100, ($amount / $target) * 100)
                    : 0;
            @endphp

            <article class="macro-card">

                <h3 class="macro-title">
                    {{ $macro['name'] }}
                </h3>

                <div class="macro-value">
                    {{ number_format($amount, 0, ',', '.') }}

                    <small>
                        / {{ number_format($target, 0, ',', '.') }} g
                    </small>
                </div>

                <p class="macro-description">
                    {{ $macro['description'] }}
                </p>

                <div
                    class="macro-track"
                    role="progressbar"
                    aria-label="Progres {{ $macro['name'] }}"
                    aria-valuenow="{{ round($progress) }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="macro-fill"
                        style="width: {{ $progress }}%;"
                    ></div>
                </div>

                <div class="macro-bottom">
                    <strong>
                        {{ number_format($progress, 0) }}% tercatat
                    </strong>

                    <span>
                        Sisa {{ number_format($left, 0, ',', '.') }} g
                    </span>
                </div>

            </article>

        @endforeach

    </div>
</section>

<!-- PROFILE / ESTIMATES -->

<section aria-labelledby="profile-heading">

    <div class="section-head">
        <div>
            <h2 id="profile-heading">
                Dasar Perhitungan
            </h2>

            <p>
                Estimasi nutrisi menggunakan
                profil fitness terbarumu.
            </p>
        </div>
    </div>

    <div class="info-grid">

        <article class="info-card">

            <h3>Informasi Profil</h3>

            <div class="info-row">
                <span>Usia</span>
                <strong>{{ $profile->age }} tahun</strong>
            </div>

            <div class="info-row">
                <span>Jenis Kelamin</span>
                <strong>
                    {{ $genderNames[
                        strtolower((string) $profile->gender)
                    ] ?? $profile->gender }}
                </strong>
            </div>

            <div class="info-row">
                <span>Tinggi Badan</span>
                <strong>{{ $profile->height_cm }} cm</strong>
            </div>

            <div class="info-row">
                <span>Berat Badan</span>
                <strong>{{ $profile->weight_kg }} kg</strong>
            </div>

            <div class="info-row">
                <span>Aktivitas</span>
                <strong>
                    {{ $activityNames[
                        $profile->activity_level
                    ] ?? $profile->activity_level }}
                </strong>
            </div>

        </article>

        <article class="info-card">

            <h3>Estimasi Energi</h3>

            <div class="info-row">
                <span>BMR</span>
                <strong>
                    {{ number_format($nutrition['bmr'], 0, ',', '.') }}
                    kkal
                </strong>
            </div>

            <div class="info-row">
                <span>TDEE</span>
                <strong>
                    {{ number_format($nutrition['tdee'], 0, ',', '.') }}
                    kkal
                </strong>
            </div>

            <div class="info-row">
                <span>Faktor Aktivitas</span>
                <strong>
                    {{ number_format(
                        $nutrition['activity_factor'],
                        3, ',', '.'
                    ) }}
                </strong>
            </div>

            <div class="info-row">
                <span>Tujuan Fitness</span>
                <strong>
                    {{ $goalNames[$goal] ?? strtoupper($goal) }}
                </strong>
            </div>

            <div class="info-row">
                <span>Target Kalori</span>
                <strong style="color:var(--lime)">
                    {{ number_format(
                        $nutrition['calories'],
                        0, ',', '.'
                    ) }}
                    kkal
                </strong>
            </div>

        </article>

    </div>
</section>

<!-- FOOD TRACKING -->

<section aria-labelledby="food-heading">

    <div class="section-head">
        <div>
            <h2 id="food-heading">
                Riwayat Konsumsi
            </h2>

            <p>
                Makanan yang dicatat pada
                {{ $selectedDateFormatted }}.
            </p>
        </div>
    </div>

    <div class="history-card">

        <div class="history-header">
            <div>
                <h3>Food Tracking</h3>

                <p>
                    {{ $foodLogs->count() }}
                    catatan makanan
                </p>
            </div>

            <!-- ONLY ONE PAIR OF ACTION BUTTONS -->

            <div class="food-header-actions">

                <a
                    class="btn btn-outline"
                    href="{{ route(
                        'nutrition.food-logs.manual.create'
                    ) }}"
                >
                    Input Manual
                </a>

                <a
                    class="btn btn-primary"
                    href="{{ route(
                        'nutrition.food-logs.create'
                    ) }}"
                >
                    Catat Makanan
                </a>

            </div>
        </div>

        @foreach($mealGroups as $mealKey => $mealName)

            @php
                $mealLogs = $foodLogs->where(
                    'meal_type',
                    $mealKey
                );
            @endphp

            @if($mealLogs->isNotEmpty())

                <div class="meal-block">

                    <div class="meal-heading">
                        {{ $mealName }}
                    </div>

                    @foreach($mealLogs as $log)

                        <article class="food-item">

                            <div class="food-details">

                                <h3 class="food-name">
                                    {{ $log->food_name }}
                                </h3>

                                <div class="food-amount">
                                    {{ number_format(
                                        $log->grams,
                                        0, ',', '.'
                                    ) }}
                                    gram
                                </div>

                                <div class="food-macros">

                                    <span>
                                        Protein
                                        {{ number_format(
                                            $log->protein_g,
                                            1, ',', '.'
                                        ) }} g
                                    </span>

                                    <span>
                                        Karbo
                                        {{ number_format(
                                            $log->carbs_g,
                                            1, ',', '.'
                                        ) }} g
                                    </span>

                                    <span>
                                        Lemak
                                        {{ number_format(
                                            $log->fat_g,
                                            1, ',', '.'
                                        ) }} g
                                    </span>

                                    <span>
                                        Serat
                                        {{ number_format(
                                            $log->fiber_g,
                                            1, ',', '.'
                                        ) }} g
                                    </span>

                                </div>
                            </div>

                            <div class="food-actions">

                                <strong class="food-calories">
                                    {{ number_format(
                                        $log->calories,
                                        0, ',', '.'
                                    ) }}
                                    kkal
                                </strong>

                                <div class="food-actions-row">

                                    <a
                                        href="{{ route(
                                            'nutrition.food-logs.from-history.create',
                                            $log
                                        ) }}"
                                        class="repeat-btn"
                                    >
                                        Tambah Lagi
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'nutrition.food-logs.destroy',
                                            $log
                                        ) }}"
                                        onsubmit="return confirm('Hapus catatan makanan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="delete-btn"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        @endforeach

        <!-- EMPTY STATE WITHOUT DUPLICATE ACTIONS -->

        @if($foodLogs->isEmpty())

            <div class="empty-state">

                <h3>Belum Ada Catatan Makanan</h3>

                <p>
                    Belum ada makanan yang dicatat pada
                    {{ $selectedDateFormatted }}.
                    Gunakan tombol di atas untuk mulai
                    mencatat makananmu, atau pilih tanggal lain.
                </p>

            </div>

        @endif

    </div>
</section>

<!-- DISCLAIMER -->

<div class="disclaimer">
    <strong>Catatan:</strong>
    BMR, TDEE, dan target nutrisi merupakan estimasi edukatif,
    bukan rekomendasi medis individual.
    Data konsumsi hanya mencakup makanan yang dicatat.
    Target untuk tanggal sebelumnya masih dihitung berdasarkan
    profil fitness terbaru, bukan profil historis
    pada tanggal tersebut.
</div>

</div>
</main>

</body>
</html>
