<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#111318">

<title>Weight Tracking — GYM IN</title>

<link rel="icon" href="{{ asset('images/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#111318;
    --surface:#1b1e23;
    --surface-dark:#15181d;
    --line:#30353e;
    --text:#f4f5f5;
    --muted:#959da7;
    --lime:#b8ff3b;
}

*,*::before,*::after {
    box-sizing:border-box;
}

html {
    -webkit-text-size-adjust:100%;
}

body {
    margin:0;
    min-width:320px;
    min-height:100vh;
    background:var(--bg);
    color:var(--text);
    font:14px/1.6 'DM Sans',sans-serif;
}

h1,h2,h3,p {
    margin-top:0;
}

h1,h2,h3 {
    font-family:'Space Grotesk',sans-serif;
}

a {
    color:inherit;
    text-decoration:none;
}

button,input,textarea {
    font:inherit;
}

button {
    cursor:pointer;
}

a:focus-visible,
button:focus-visible,
input:focus-visible,
textarea:focus-visible {
    outline:2px solid var(--lime);
    outline-offset:3px;
}

/* PAGE */

.page {
    min-height:100vh;
    margin-left:250px;
    padding:32px clamp(24px,4.2vw,62px) 90px;
}

.container {
    max-width:1180px;
    min-width:0;
    margin:0 auto;
}

.topbar {
    padding-bottom:23px;
    border-bottom:1px solid var(--line);
    color:#87919b;
    font-size:12px;
    font-weight:600;
}

.topbar strong {
    color:#ebefed;
}

/* HEADER */

.page-header {
    margin:38px 0 28px;
}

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
    border-radius:50%;
    background:var(--lime);
}

.page-header h1 {
    margin:12px 0 10px;
    font-size:clamp(30px,3.5vw,42px);
    font-weight:600;
    line-height:1.2;
    letter-spacing:-1.4px;
}

.page-header h1 span {
    color:var(--lime);
}

.subtitle {
    max-width:650px;
    margin:0;
    color:var(--muted);
    font-size:13px;
    line-height:1.8;
}

/* BUTTONS */

.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:45px;
    padding:11px 18px;
    border:1px solid transparent;
    border-radius:9px;
    font-size:12px;
    font-weight:800;
    text-align:center;
}

.btn-primary {
    background:var(--lime);
    color:#11180e;
}

.btn-primary:hover {
    background:#d5ff94;
}

.btn-secondary {
    color:#d8edcb;
    border-color:#4b603e;
    background:#283323;
}

.btn-secondary:hover {
    background:#33432b;
}

/* NOTIFICATIONS */

.notice {
    margin:0 0 18px;
    padding:15px 18px;
    border:1px solid #49623e;
    border-radius:11px;
    background:#223024;
    color:#d7f9c7;
    font-size:12px;
    line-height:1.8;
}

.error-box {
    margin:0 0 18px;
    padding:15px 18px;
    border:1px solid #70414b;
    border-radius:11px;
    background:#352327;
    color:#ffd0d6;
    font-size:12px;
    line-height:1.8;
}

.error-box ul {
    padding-left:19px;
    margin:8px 0 0;
}

/* WEIGH-IN REMINDER */

.reminder {
    padding:19px 22px;
    margin-bottom:22px;
    border:1px solid #4b603e;
    border-radius:12px;
    background:#242e22;
}

.reminder h2 {
    margin:0 0 5px;
    color:#d8f9bf;
    font-size:15px;
    font-weight:600;
}

.reminder p {
    margin:0;
    color:#b1c1a8;
    font-size:12px;
    line-height:1.8;
}

/* STATS */

.stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
    margin-bottom:21px;
}

.stat-card {
    min-width:0;
    padding:21px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--surface);
}

.stat-card.featured {
    border-color:#4b623e;
    background:linear-gradient(
        125deg,#283724,#1b1e23
    );
}

.stat-label {
    color:#aab3bb;
    font-size:11px;
    font-weight:700;
}

.stat-value {
    margin:12px 0 7px;
    font:600 clamp(23px,2.7vw,31px)/1.2 'Space Grotesk',sans-serif;
    letter-spacing:-.8px;
    overflow-wrap:anywhere;
}

.featured .stat-value {
    color:var(--lime);
}

.stat-value small {
    color:#a8b2bc;
    font:500 12px 'DM Sans',sans-serif;
    letter-spacing:0;
}

.stat-note {
    color:var(--muted);
    font-size:11px;
    line-height:1.7;
}

/* TARGET */

.target-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:25px;
    padding:24px 27px;
    margin-bottom:24px;
    border:1px solid #43553b;
    border-radius:15px;
    background:linear-gradient(
        115deg,#232d22,#1b1e23 78%
    );
}

.target-main {
    flex:1;
    min-width:0;
}

.target-label {
    color:var(--lime);
    font-size:10px;
    font-weight:800;
    letter-spacing:.13em;
}

.target-card h2 {
    margin:8px 0;
    font-size:21px;
    font-weight:600;
    letter-spacing:-.5px;
}

.target-card p {
    margin:6px 0 0;
    color:#aebbae;
    font-size:12px;
    line-height:1.8;
}

.target-card p strong {
    color:#eff5eb;
}

.target-side {
    flex-shrink:0;
    text-align:right;
}

.target-number {
    color:var(--lime);
    font:600 clamp(27px,3.2vw,38px)/1.15 'Space Grotesk',sans-serif;
    letter-spacing:-1px;
}

.target-number small {
    color:#b8c8ae;
    font:500 12px 'DM Sans',sans-serif;
}

.target-side-label {
    margin-top:6px;
    color:#aebbae;
    font-size:11px;
}

/* CHART + FORM — MATCHED HEIGHT */

.content-grid {
    display:grid;
    grid-template-columns:minmax(0,1.35fr) minmax(320px,1fr);
    gap:15px;
    margin-bottom:24px;

    /* Kunci agar kedua kartu sama tinggi */
    align-items:stretch;
}

.card {
    display:flex;
    flex-direction:column;
    min-width:0;
    height:100%;
    padding:25px;
    border:1px solid var(--line);
    border-radius:15px;
    background:var(--surface);
}

.card h2 {
    margin:0 0 7px;
    font-size:19px;
    font-weight:600;
    letter-spacing:-.4px;
}

.card-description {
    margin:0 0 20px;
    color:var(--muted);
    font-size:12px;
    line-height:1.75;
}

/* CHART — BIGGER AND CENTERED */

.chart-area {
    display:flex;
    flex:1;
    min-height:300px;
    align-items:center;
    justify-content:center;
    min-width:0;
}

.chart-wrap {
    width:100%;
    min-width:0;
    margin:0;
}

.chart-wrap svg {
    display:block;
    width:100%;
    height:auto;
    max-height:340px;
    overflow:visible;
}

.chart-caption {
    margin:10px 0 0;
    color:var(--muted);
    font-size:11px;
    line-height:1.8;
}

.chart-empty {
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    width:100%;
    min-height:250px;
    padding:22px;
    border:1px dashed #48505b;
    border-radius:12px;
    background:#171a1f;
    text-align:center;
}

.chart-empty strong {
    font-size:15px;
}

.chart-empty p {
    max-width:360px;
    margin:9px auto 0;
    color:var(--muted);
    font-size:12px;
    line-height:1.8;
}

/* FORM */

.form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}

.field {
    min-width:0;
}

.field.full {
    grid-column:1/-1;
}

.field label {
    display:block;
    margin-bottom:8px;
    color:#d9dfe1;
    font-size:11px;
    font-weight:700;
}

.field label span {
    color:var(--lime);
}

.control {
    display:block;
    width:100%;
    min-width:0;
    min-height:45px;
    padding:11px 12px;
    border:1px solid #424951;
    border-radius:9px;
    background:var(--surface-dark);
    color:#f3f5f4;
    font-size:12px;
    outline:none;
}

.control:focus {
    border-color:var(--lime);
    box-shadow:0 0 0 2px rgba(184,255,59,.09);
}

input[type="date"] {
    color-scheme:dark;
}

textarea.control {
    min-height:93px;
    resize:vertical;
    line-height:1.7;
}

.control::placeholder {
    color:#747f88;
}

.helper {
    margin:8px 0 0;
    color:var(--muted);
    font-size:11px;
    line-height:1.75;
}

.form-note {
    margin:17px 0 19px;
    padding:12px 14px;
    border:1px solid var(--line);
    border-radius:9px;
    background:#22262b;
    color:#aab3bc;
    font-size:11px;
    line-height:1.8;
}

/* HISTORY */

.history-card {
    padding:24px 26px;
    border:1px solid var(--line);
    border-radius:15px;
    background:var(--surface);
}

.history-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    margin-bottom:18px;
}

.history-header h2 {
    margin:0 0 5px;
    font-size:19px;
    font-weight:600;
    letter-spacing:-.4px;
}

.history-header p {
    margin:0;
    color:var(--muted);
    font-size:11px;
}

.history-table-wrap {
    width:100%;
    overflow-x:auto;
}

.history-table {
    width:100%;
    border-collapse:collapse;
    text-align:left;
}

.history-table th {
    padding:13px 12px;
    border-bottom:1px solid var(--line);
    color:#929da6;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}

.history-table td {
    padding:16px 12px;
    border-bottom:1px solid var(--line);
    font-size:12px;
    vertical-align:middle;
}

.history-table tr:last-child td {
    border-bottom:0;
}

.history-table strong {
    color:var(--lime);
    font-weight:700;
    white-space:nowrap;
}

.notes-cell {
    max-width:360px;
    color:#aab3bb;
    line-height:1.7;
    overflow-wrap:anywhere;
}

.delete-btn {
    min-height:34px;
    padding:7px 12px;
    border:1px solid #67414a;
    border-radius:8px;
    background:#3b252c;
    color:#ffbac2;
    font-size:11px;
    font-weight:700;
}

.delete-btn:hover {
    background:#513039;
}

.empty {
    padding:43px 18px;
    text-align:center;
}

.empty h3 {
    margin:0 0 9px;
    font-size:18px;
}

.empty p {
    margin:0;
    color:var(--muted);
    font-size:12px;
    line-height:1.8;
}

/* DISCLAIMER */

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

.disclaimer strong {
    color:#dce7d2;
}

/* RESPONSIVE */

@media(max-width:1200px) {
    .content-grid {
        grid-template-columns:1fr;
    }

    .card {
        height:auto;
    }

    .chart-area {
        min-height:260px;
    }

    .chart-wrap {
        max-width:760px;
        margin:0 auto;
    }
}

@media(max-width:1050px) {
    .stats {
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:850px) {
    .page {
        margin-left:0;
        padding:22px 24px 115px;
    }

    .topbar {
        display:none;
    }

    .page-header {
        margin:18px 0 27px;
    }
}

@media(max-width:600px) {
    .target-card {
        align-items:flex-start;
        flex-direction:column;
        gap:19px;
    }

    .target-side {
        text-align:left;
    }

    .content-grid {
        gap:14px;
    }

    .card {
        padding:21px;
    }

    .chart-area {
        min-height:220px;
    }

    .history-card {
        padding:20px;
    }

    .history-table {
        min-width:560px;
    }
}

@media(max-width:440px) {
    .page {
        padding:17px 17px 115px;
    }

    .page-header h1 {
        font-size:31px;
        letter-spacing:-1px;
    }

    .subtitle {
        font-size:12px;
    }

    .stats {
        gap:10px;
    }

    .stat-card {
        padding:16px;
    }

    .stat-value {
        font-size:25px;
    }

    .stat-note {
        font-size:10px;
    }

    .target-card {
        padding:21px;
    }

    .target-card h2 {
        font-size:19px;
    }

    .section-head h2 {
        font-size:18px;
    }

    .card {
        padding:19px;
    }

    .form-grid {
        grid-template-columns:1fr;
    }

    .field.full {
        grid-column:auto;
    }

    .form-submit .btn {
        width:100%;
    }

    .history-card {
        padding:18px;
    }
}

@media(max-width:350px) {
    .page {
        padding-left:12px;
        padding-right:12px;
    }

    .stat-card {
        padding:13px;
    }

    .stat-value {
        font-size:22px;
    }

    .card,.history-card {
        padding:15px;
    }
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
    $goalLabels = [
        'bulking' => 'Bulking',
        'cutting' => 'Cutting',
        'maintenance' => 'Maintenance',
    ];

    $goalLabel = $goalLabels[$profile->goal] ?? 'Fitness';

    $latestRecordLabel = $latestLog
        ? $latestLog->recorded_date->format('d/m/Y')
        : 'Belum ada penimbangan';

    $changeLabel = $weightChange === null
        ? 'Belum ada pembanding'
        : (
            $weightChange > 0
                ? 'Naik ' .
                    number_format($weightChange, 2, ',', '.') .
                    ' kg'
                : (
                    $weightChange < 0
                        ? 'Turun ' .
                            number_format(abs($weightChange), 2, ',', '.') .
                            ' kg'
                        : 'Tidak berubah'
                )
        );
@endphp

<!-- TOP BAR -->

<div class="topbar">
    GYM IN / <strong>Weight Tracking</strong>
</div>

<!-- HEADER -->

<header class="page-header">

    <div class="eyebrow">
        YOUR BODY PROGRESS
    </div>

    <h1>
        Weight <span>Tracking.</span>
    </h1>

    <p class="subtitle">
        Pantau perkembangan berat badanmu,
        lihat grafik perubahan, dan catat hasil
        penimbangan untuk mencapai target fitness.
    </p>

</header>

<!-- NOTIFICATIONS -->

@if(session('success'))
    <div class="notice" role="status">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="error-box" role="alert">

        <strong>
            Periksa kembali data penimbangan:
        </strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

<!-- WEIGH-IN REMINDER -->

@if($needsWeighIn)

    <section class="reminder">

        <h2>Waktunya Mencatat Berat Badan</h2>

        <p>
            @if($latestLog)

                Sudah {{ $daysSinceLastWeighIn }}
                hari sejak penimbangan terakhir.
                Catat berat badan terbaru untuk
                memantau perkembanganmu.

            @else

                Kamu belum memiliki riwayat penimbangan.
                Mulai catat berat badan pertamamu untuk
                melihat perubahan dari waktu ke waktu.

            @endif
        </p>

    </section>

@endif

<!-- WEIGHT SUMMARY -->

<section class="stats" aria-label="Ringkasan berat badan">

    <article class="stat-card featured">

        <div class="stat-label">
            Berat Badan Terkini
        </div>

        <div class="stat-value">
            {{ number_format($latestWeight, 2, ',', '.') }}
            <small>kg</small>
        </div>

        <div class="stat-note">
            {{ $latestLog
                ? 'Ditimbang ' . $latestRecordLabel
                : 'Berdasarkan profil fitness' }}
        </div>

    </article>

    <article class="stat-card">

        <div class="stat-label">
            Berat Awal
        </div>

        <div class="stat-value">
            {{ number_format($startingWeight, 2, ',', '.') }}
            <small>kg</small>
        </div>

        <div class="stat-note">
            {{ $weightLogs->isNotEmpty()
                ? 'Penimbangan pertama'
                : 'Berdasarkan profil fitness' }}
        </div>

    </article>

    <article class="stat-card">

        <div class="stat-label">
            Perubahan Terakhir
        </div>

        <div class="stat-value">

            @if($weightChange !== null)

                {{ $weightChange > 0 ? '+' : '' }}{{ number_format($weightChange, 2, ',', '.') }}
                <small>kg</small>

            @else
                —
            @endif

        </div>

        <div class="stat-note">
            {{ $changeLabel }}
        </div>

    </article>

    <article class="stat-card">

        <div class="stat-label">
            Total Penimbangan
        </div>

        <div class="stat-value">
            {{ $weightLogs->count() }}
            <small>catatan</small>
        </div>

        <div class="stat-note">
            Riwayat tersimpan
        </div>

    </article>

</section>

<!-- WEIGHT TARGET -->

<section class="target-card">

    <div class="target-main">

        <div class="target-label">
            TARGET FITNESS
        </div>

        <h2>Perjalanan Menuju Target</h2>

        <p>
            Tujuan fitness:
            <strong>{{ $goalLabel }}</strong>
        </p>

        @if($targetWeight !== null)

            @if(abs($distanceToTarget) < 0.01)

                <p>
                    Berat badan tercatat sudah
                    sesuai dengan target.
                </p>

            @elseif($distanceToTarget > 0)

                <p>
                    Selisih menuju target:
                    <strong>
                        {{ number_format($distanceToTarget, 2, ',', '.') }}
                        kg
                    </strong>
                    di atas berat terkini.
                </p>

            @else

                <p>
                    Berat terkini berada
                    <strong>
                        {{ number_format(abs($distanceToTarget), 2, ',', '.') }}
                        kg
                    </strong>
                    di atas target.
                </p>

            @endif

        @else

            <p>
                Kamu belum menentukan target berat badan.
                Target bisa ditambahkan melalui Profil Fitness.
            </p>

            <p>
                <a
                    href="{{ route('profile.edit') }}"
                    class="btn btn-secondary"
                >
                    Atur Target Berat
                </a>
            </p>

        @endif

    </div>

    @if($targetWeight !== null)

        <div class="target-side">

            <div class="target-number">
                {{ number_format($targetWeight, 2, ',', '.') }}
                <small>kg</small>
            </div>

            <div class="target-side-label">
                Target Berat Badan
            </div>

        </div>

    @endif

</section>

<!-- CHART AND FORM -->

<section class="content-grid">

    <!-- WEIGHT CHART -->

    <article class="card chart-card">

        <h2>Grafik Perkembangan Berat</h2>

        <p class="card-description">
            Perubahan berat badan berdasarkan
            penimbangan yang sudah kamu catat.
        </p>

        <div class="chart-area">

            @if($weightLogs->isNotEmpty())

                <div class="chart-wrap">

                    <svg
                        id="weightChart"
                        viewBox="0 0 680 310"
                        role="img"
                        aria-label="Grafik perkembangan berat badan"
                    ></svg>

                </div>

            @else

                <div class="chart-empty">

                    <strong>
                        Belum Ada Data Grafik
                    </strong>

                    <p>
                        Catat berat badan pertamamu
                        untuk mulai melihat
                        perkembangannya di sini.
                    </p>

                </div>

            @endif

        </div>

        @if($weightLogs->isNotEmpty())

            <p class="chart-caption">
                Grafik menampilkan urutan penimbangan.
                Berat di antara tanggal penimbangan
                tidak diestimasi.

                @if($weightLogs->count() === 1)
                    Tambahkan penimbangan lain
                    untuk melihat garis perkembangan.
                @endif
            </p>

        @endif

    </article>

    <!-- ADD WEIGHT FORM -->

    <article class="card form-card">

        <h2>Catat Berat Badan</h2>

        <p class="card-description">
            Simpan hasil penimbangan terbaru
            atau perbarui catatan pada tanggal tertentu.
        </p>

        <form
            action="{{ route('weight-tracking.store') }}"
            method="POST"
        >
            @csrf

            <div class="form-grid">

                <div class="field">

                    <label for="weight_kg">
                        Berat Badan (kg)
                        <span>*</span>
                    </label>

                    <input
                        type="number"
                        name="weight_kg"
                        id="weight_kg"
                        class="control"
                        min="20"
                        max="500"
                        step="0.01"
                        value="{{ old('weight_kg', $latestWeight) }}"
                        required
                    >

                </div>

                <div class="field">

                    <label for="recorded_date">
                        Tanggal Timbang
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="recorded_date"
                        id="recorded_date"
                        class="control"
                        value="{{ old(
                            'recorded_date',
                            $today->toDateString()
                        ) }}"
                        max="{{ $today->toDateString() }}"
                        required
                    >

                </div>

                <div class="field full">

                    <label for="notes">
                        Catatan (Opsional)
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="control"
                        maxlength="1000"
                        placeholder="Contoh: Ditimbang pagi hari sebelum sarapan."
                    >{{ old('notes') }}</textarea>

                    <p class="helper">
                        Maksimal 1.000 karakter.
                    </p>

                </div>

            </div>

            <p class="form-note">
                Menyimpan data pada tanggal yang
                sudah tercatat akan memperbarui
                hasil penimbangan pada tanggal tersebut.
            </p>

            <div class="form-submit">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Berat Badan
                </button>

            </div>

        </form>

    </article>

</section>

<!-- WEIGH-IN HISTORY -->

<section class="history-card">

    <header class="history-header">

        <div>
            <h2>Riwayat Penimbangan</h2>

            <p>
                {{ $weightLogs->count() }}
                catatan tersimpan
            </p>
        </div>

    </header>

    @if($weightLogs->isNotEmpty())

        <div class="history-table-wrap">

            <table class="history-table">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Berat Badan</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($weightLogs as $log)

                        <tr>

                            <td>
                                {{ $log->recorded_date->format('d/m/Y') }}
                            </td>

                            <td>
                                <strong>
                                    {{ number_format(
                                        $log->weight_kg,
                                        2, ',', '.'
                                    ) }}
                                    kg
                                </strong>
                            </td>

                            <td class="notes-cell">
                                {{ $log->notes ?: '—' }}
                            </td>

                            <td>

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'weight-tracking.destroy',
                                        $log
                                    ) }}"
                                    onsubmit="return confirm('Hapus catatan penimbangan ini?')"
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

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty">

            <h3>
                Belum Ada Riwayat Penimbangan
            </h3>

            <p>
                Gunakan form Catat Berat Badan
                di atas untuk menyimpan
                penimbangan pertamamu.
            </p>

        </div>

    @endif

</section>

<!-- DISCLAIMER -->

<div class="disclaimer">

    <strong>Catatan:</strong>
    Perubahan berat badan harian dapat dipengaruhi
    makanan, cairan, dan waktu penimbangan.
    Untuk perbandingan lebih konsisten,
    lakukan penimbangan pada waktu dan kondisi
    yang relatif sama.

    Informasi halaman ini digunakan untuk
    pemantauan fitness pribadi,
    bukan diagnosis medis.

</div>

</div>
</main>

<!-- CHART SCRIPT -->

@if($weightLogs->isNotEmpty())

<script>
document.addEventListener('DOMContentLoaded', function () {

    const data = {{ \Illuminate\Support\Js::from($chartData) }};

    const svg = document.getElementById('weightChart');

    if (!svg || !Array.isArray(data) || data.length === 0) {
        return;
    }

    const NS = 'http://www.w3.org/2000/svg';

    const W = 680;
    const H = 310;

    // Padding grafik diperbesar agar label terbaca
    const left = 68;
    const right = 28;
    const top = 28;
    const bottom = 54;

    const plotW = W - left - right;
    const plotH = H - top - bottom;

    const weights = data.map(item => Number(item.weight));

    const minWeight = Math.min(...weights);
    const maxWeight = Math.max(...weights);

    const padding = Math.max(
        1,
        (maxWeight - minWeight) * 0.18
    );

    const minY = minWeight - padding;
    const maxY = maxWeight + padding;

    function make(tag, attrs = {}, content = null) {

        const element = document.createElementNS(NS, tag);

        Object.entries(attrs).forEach(([key, value]) => {
            element.setAttribute(key, String(value));
        });

        if (content !== null) {
            element.textContent = String(content);
        }

        svg.appendChild(element);

        return element;
    }

    function xPos(index) {

        if (data.length === 1) {
            return left + plotW / 2;
        }

        return left + (index / (data.length - 1)) * plotW;
    }

    function yPos(weight) {
        return top + ((maxY - weight) / (maxY - minY)) * plotH;
    }

    function formatWeight(value) {
        return value.toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    // GRID DAN LABEL BERAT

    for (let i = 0; i <= 4; i++) {

        const y = top + (i / 4) * plotH;
        const label = maxY - (i / 4) * (maxY - minY);

        make('line', {
            x1: left,
            y1: y,
            x2: W - right,
            y2: y,
            stroke: '#3b444d',
            'stroke-width': 1,
            'stroke-dasharray': '4 6'
        });

        make('text', {
            x: left - 14,
            y: y + 5,
            fill: '#a9b4bd',
            'font-size': 13,
            'font-family': 'DM Sans, sans-serif',
            'text-anchor': 'end'
        }, formatWeight(label));

    }

    // LINE CHART

    if (data.length > 1) {

        const points = data
            .map((item, index) => {
                return `${xPos(index)},${yPos(Number(item.weight))}`;
            })
            .join(' ');

        make('polyline', {
            points,
            fill: 'none',
            stroke: '#b8ff3b',
            'stroke-width': 3.5,
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round'
        });

    }

    // DATA POINTS

    data.forEach((item, index) => {

        const x = xPos(index);
        const y = yPos(Number(item.weight));

        const circle = make('circle', {
            cx: x,
            cy: y,
            r: 5.5,
            fill: '#b8ff3b',
            stroke: '#1b1e23',
            'stroke-width': 2.5
        });

        const title = document.createElementNS(NS, 'title');

        title.textContent =
            `${item.label}: ${formatWeight(Number(item.weight))} kg`;

        circle.appendChild(title);

    });

    // DATE LABELS

    const labelStep = Math.max(
        1,
        Math.ceil(data.length / 6)
    );

    data.forEach((item, index) => {

        if (
            index % labelStep !== 0 &&
            index !== data.length - 1
        ) {
            return;
        }

        make('text', {
            x: xPos(index),
            y: H - 18,
            fill: '#a9b4bd',
            'font-size': 12,
            'font-family': 'DM Sans, sans-serif',
            'text-anchor': 'middle'
        }, item.label);

    });

});
</script>

@endif

</body>
</html>
