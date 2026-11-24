<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Katalog Gerakan — GYM IN</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e23;
            --surface-dark: #15181d;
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

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        summary:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        /* ==================================
           PAGE
        ================================== */

        .page {
            margin-left: 250px;
            min-height: 100vh;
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

        /* ==================================
           HEADER
        ================================== */

        .page-header {
            margin: 38px 0 30px;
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

        .page-header p {
            max-width: 620px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* ==================================
           FILTERS
        ================================== */

        .filter-card {
            padding: 23px 25px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }

        .filter-heading {
            margin: 0 0 18px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: -.3px;
        }

        .filters {
            display: grid;
            grid-template-columns:
                minmax(0, 1.6fr)
                minmax(0, 1fr)
                minmax(0, 1fr)
                auto;
            gap: 12px;
            align-items: end;
        }

        .filter-field {
            min-width: 0;
        }

        .filter-field label {
            display: block;
            margin-bottom: 8px;
            color: #b7c0c7;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-field input,
        .filter-field select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #3a4149;
            border-radius: 9px;
            background: #15181d;
            color: #e8ecee;
            font-size: 12px;
            outline: none;
            transition: border-color .2s;
        }

        .filter-field input::placeholder {
            color: #78828b;
        }

        .filter-field input:focus,
        .filter-field select:focus {
            border-color: var(--lime);
            outline: 1px solid var(--lime);
        }

        .filter-field select {
            cursor: pointer;
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 94px;
            height: 46px;
            padding: 0 19px;
            border: 0;
            border-radius: 9px;
            background: var(--lime);
            color: #12190e;
            font-size: 12px;
            font-weight: 800;
            transition: background .2s;
        }

        .filter-btn:hover {
            background: #d4ff96;
        }

        .filter-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 15px;
        }

        .filter-note {
            margin: 0;
            color: #87919a;
            font-size: 11px;
        }

        .reset-link {
            color: var(--lime);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .reset-link:hover {
            text-decoration: underline;
        }

        /* ==================================
           RESULT HEADER
        ================================== */

        .result-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 37px 0 17px;
        }

        .result-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -.5px;
        }

        .result-count {
            color: #a1abb3;
            font-size: 11px;
            font-weight: 600;
        }

        /* ==================================
           EXERCISE GRID
        ================================== */

        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            align-items: start;
        }

        .exercise-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
            transition:
                border-color .2s,
                transform .2s;
        }

        .exercise-card:hover {
            border-color: #526447;
            transform: translateY(-2px);
        }

        .image-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: #262c32;
            border-bottom: 1px solid var(--line);
        }

        .exercise-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s;
        }

        .exercise-card:hover .exercise-image {
            transform: scale(1.025);
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            padding: 20px;
            color: #939da6;
            background: #252a30;
            text-align: center;
            font-size: 12px;
        }

        .image-location {
            position: absolute;
            bottom: 12px;
            left: 12px;
            padding: 6px 10px;
            border: 1px solid #4a5157;
            border-radius: 7px;
            background: rgba(17, 19, 24, .85);
            color: #e5e9e5;
            font-size: 10px;
            font-weight: 700;
            backdrop-filter: blur(6px);
        }

        /* ==================================
           CARD CONTENT
        ================================== */

        .card-body {
            padding: 19px 19px 20px;
        }

        .muscle-label {
            display: block;
            margin-bottom: 9px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .card-title {
            margin: 0 0 10px;
            color: #f4f5f5;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -.45px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .description {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
            margin: 0 0 17px;
            color: #aab4bc;
            font-size: 12px;
            line-height: 1.75;
            overflow-wrap: anywhere;
        }

        .exercise-meta {
            display: grid;
            gap: 11px;
            padding: 15px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 15px;
            min-width: 0;
            font-size: 11px;
            line-height: 1.5;
        }

        .meta-label {
            color: #89949e;
            flex-shrink: 0;
        }

        .meta-value {
            color: #e4e8e8;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
            min-width: 0;
        }

        /* ==================================
           TUTORIAL
        ================================== */

        .instructions {
            margin-top: 15px;
            border: 1px solid #3b4937;
            border-radius: 9px;
            background: #242d22;
            overflow: hidden;
        }

        .instructions summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 12px 13px;
            color: #d5eec5;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            list-style: none;
        }

        .instructions summary::-webkit-details-marker {
            display: none;
        }

        .instructions summary::after {
            content: '+';
            color: var(--lime);
            font-size: 18px;
            font-weight: 500;
            line-height: 1;
        }

        .instructions[open] summary::after {
            content: '−';
        }

        .instructions-content {
            padding: 0 14px 16px;
            border-top: 1px solid #3b4937;
        }

        .instruction-heading {
            display: block;
            margin-top: 15px;
            color: #f0f3ed;
            font-size: 11px;
            font-weight: 800;
        }

        .instructions-text {
            margin: 8px 0 0;
            color: #b8c3b7;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .video-wrap {
            margin-top: 16px;
        }

        .video-wrap video {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 9;
            margin-top: 10px;
            border-radius: 9px;
            background: #000;
        }

        .no-video {
            margin-top: 9px;
            color: #98a49b;
            font-size: 11px;
            line-height: 1.7;
        }

        /* ==================================
           EMPTY STATE
        ================================== */

        .empty-state {
            padding: 60px 25px;
            border: 1px dashed #47505b;
            border-radius: 15px;
            background: var(--surface);
            text-align: center;
        }

        .empty-state h2 {
            margin-bottom: 10px;
            font-size: 22px;
        }

        .empty-state p {
            max-width: 400px;
            margin: 0 auto 17px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* ==================================
           PAGINATION
        ================================== */

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 28px;
        }

        .page-link {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 43px;
            padding: 10px 15px;
            border: 1px solid #3c434a;
            border-radius: 9px;
            background: #22262c;
            color: #e1e7e7;
            font-size: 12px;
            font-weight: 700;
            transition: border-color .2s;
        }

        .page-link:hover {
            border-color: var(--lime);
        }

        .page-link.disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .footnote {
            margin: 25px 0 0;
            color: #7b858e;
            font-size: 10px;
            line-height: 1.8;
        }

        /* ==================================
           RESPONSIVE
        ================================== */

        @media (max-width: 1200px) {
            .exercise-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-btn {
                width: 100%;
            }
        }

        @media (max-width: 850px) {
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

        @media (max-width: 620px) {
            .exercise-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .filter-card {
                padding: 19px;
            }

            .card-body {
                padding: 19px;
            }

            .image-wrap {
                aspect-ratio: 1 / 1;
            }
        }

        @media (max-width: 440px) {
            .page {
                padding: 17px 17px 115px;
            }

            .page-header h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .page-header p {
                font-size: 12px;
            }

            .result-header {
                align-items: flex-start;
                gap: 10px;
            }

            .result-header h2 {
                font-size: 18px;
            }

            .result-count {
                text-align: right;
                font-size: 10px;
            }

            .card-title {
                font-size: 19px;
            }

            .filter-bottom {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .pagination {
                gap: 9px;
            }

            .page-link {
                flex: 1;
                padding: 10px 8px;
                font-size: 11px;
            }
        }

        @media (max-width: 350px) {
            .page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .filter-card {
                padding: 15px;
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

<x-user-navigation />

<main class="page">
    <div class="container">

        <!-- TOP BAR -->

        <div class="topbar">
            GYM IN / <strong>Katalog Gerakan</strong>
        </div>

        <!-- PAGE HEADER -->

        <header class="page-header">

            <div class="eyebrow">
                EXERCISE LIBRARY
            </div>

            <h1>
                Katalog <span>Gerakan.</span>
            </h1>

            <p>
                Temukan latihan sesuai kebutuhanmu.
                Pelajari teknik, peralatan, dan video tutorial
                sebelum memulai workout.
            </p>

        </header>

        <!-- FILTER & SEARCH -->

        <section class="filter-card" aria-labelledby="filter-heading">

            <h2 class="filter-heading" id="filter-heading">
                Cari latihan
            </h2>

            <form
                method="GET"
                action="{{ route('exercises.index') }}"
                class="filters"
            >

                <div class="filter-field">

                    <label for="search">
                        Nama Gerakan
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        maxlength="100"
                        value="{{ $search }}"
                        placeholder="Contoh: Push Up"
                    >

                </div>

                <div class="filter-field">

                    <label for="muscle">
                        Kelompok Otot
                    </label>

                    <select id="muscle" name="muscle">

                        <option value="">
                            Semua Otot
                        </option>

                        @foreach($muscleOptions as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected($muscle === $value)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="filter-field">

                    <label for="location">
                        Lokasi Latihan
                    </label>

                    <select id="location" name="location">

                        <option value="">
                            Semua Lokasi
                        </option>

                        <option
                            value="gym"
                            @selected($location === 'gym')
                        >
                            Gym
                        </option>

                        <option
                            value="home"
                            @selected($location === 'home')
                        >
                            Home Workout
                        </option>

                    </select>

                </div>

                <button
                    type="submit"
                    class="filter-btn"
                >
                    Cari
                </button>

            </form>

            <div class="filter-bottom">

                <p class="filter-note">
                    Gunakan filter untuk menemukan
                    gerakan yang sesuai.
                </p>

                @if(
                    $search !== '' ||
                    $muscle !== '' ||
                    $location !== ''
                )

                    <a
                        class="reset-link"
                        href="{{ route('exercises.index') }}"
                    >
                        Reset semua filter
                    </a>

                @endif

            </div>

        </section>

        <!-- EXERCISE RESULTS -->

        <section aria-labelledby="results-heading">

            <div class="result-header">

                <h2 id="results-heading">
                    Daftar Gerakan
                </h2>

                <span class="result-count">
                    {{ $exercises->total() }}
                    gerakan ditemukan
                </span>

            </div>

            @if($exercises->count() > 0)

                <div class="exercise-grid">

                    @foreach($exercises as $exercise)

                        <article class="exercise-card">

                            <!-- IMAGE -->

                            <div class="image-wrap">

                                @if($exercise->image_path)

                                    <img
                                        class="exercise-image"
                                        src="{{ asset(
                                            'storage/' . $exercise->image_path
                                        ) }}"
                                        alt="Foto {{ $exercise->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="image-placeholder">
                                        Foto gerakan belum tersedia
                                    </div>

                                @endif

                                <span class="image-location">

                                    @if(
                                        $exercise->workout_location === 'gym'
                                    )

                                        Gym

                                    @elseif(
                                        $exercise->workout_location === 'home'
                                    )

                                        Home Workout

                                    @else

                                        Gym & Home

                                    @endif

                                </span>

                            </div>

                            <!-- CARD BODY -->

                            <div class="card-body">

                                <span class="muscle-label">
                                    {{ $muscleOptions[$exercise->muscle_group]
                                        ?? ucfirst($exercise->muscle_group) }}
                                </span>

                                <h3 class="card-title">
                                    {{ $exercise->name }}
                                </h3>

                                <p class="description">
                                    {{ $exercise->description
                                        ?: 'Pelajari teknik dasar gerakan ini melalui panduan yang tersedia.' }}
                                </p>

                                <!-- META -->

                                <div class="exercise-meta">

                                    <div class="meta-row">

                                        <span class="meta-label">
                                            Peralatan
                                        </span>

                                        <span class="meta-value">
                                            {{ $exercise->equipment
                                                ?: 'Tanpa alat' }}
                                        </span>

                                    </div>

                                    <div class="meta-row">

                                        <span class="meta-label">
                                            Waktu Istirahat
                                        </span>

                                        <span class="meta-value">
                                            {{ $exercise->rest_seconds }}
                                            detik
                                        </span>

                                    </div>

                                </div>

                                <!-- TUTORIAL & VIDEO -->

                                <details class="instructions">

                                    <summary>
                                        Lihat Panduan Gerakan
                                    </summary>

                                    <div class="instructions-content">

                                        <span class="instruction-heading">
                                            Cara Melakukan
                                        </span>

                                        <p class="instructions-text">
                                            {{ $exercise->instructions
                                                ?: 'Panduan gerakan belum tersedia.' }}
                                        </p>

                                        @if($exercise->video_path)

                                            <div class="video-wrap">

                                                <span class="instruction-heading">
                                                    Video Tutorial
                                                </span>

                                                <video
                                                    controls
                                                    preload="none"
                                                    playsinline
                                                >
                                                    <source
                                                        src="{{ asset(
                                                            'storage/' .
                                                            $exercise->video_path
                                                        ) }}"
                                                        type="video/mp4"
                                                    >

                                                    Browser tidak mendukung video.
                                                </video>

                                            </div>

                                        @else

                                            <p class="no-video">
                                                Video tutorial belum tersedia.
                                            </p>

                                        @endif

                                    </div>

                                </details>

                            </div>

                        </article>

                    @endforeach

                </div>

                <!-- PAGINATION -->

                @if($exercises->hasPages())

                    <nav
                        class="pagination"
                        aria-label="Halaman katalog"
                    >

                        @if($exercises->onFirstPage())

                            <span class="page-link disabled">
                                ← Sebelumnya
                            </span>

                        @else

                            <a
                                class="page-link"
                                href="{{ $exercises->previousPageUrl() }}"
                            >
                                ← Sebelumnya
                            </a>

                        @endif

                        @if($exercises->hasMorePages())

                            <a
                                class="page-link"
                                href="{{ $exercises->nextPageUrl() }}"
                            >
                                Berikutnya →
                            </a>

                        @else

                            <span class="page-link disabled">
                                Berikutnya →
                            </span>

                        @endif

                    </nav>

                @endif

            @else

                <!-- EMPTY STATE -->

                <div class="empty-state">

                    <h2>
                        Gerakan Tidak Ditemukan
                    </h2>

                    <p>
                        Belum ada gerakan yang cocok dengan
                        filter atau kata kunci pencarianmu.
                    </p>

                    <a
                        class="reset-link"
                        href="{{ route('exercises.index') }}"
                    >
                        Lihat semua gerakan
                    </a>

                </div>

            @endif

        </section>

        <p class="footnote">
            Informasi gerakan dan tutorial dikelola oleh
            Admin GYM IN. Pastikan selalu menggunakan
            teknik latihan yang sesuai kemampuanmu.
        </p>

    </div>
</main>

</body>
</html>
