<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Riwayat Latihan — GYM IN</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        *, *::before, *::after {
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

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        a:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        /* PAGE */

        .history-page {
            min-height: 100vh;
            min-width: 0;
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
            margin: 38px 0 29px;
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
            line-height: 1.2;
            letter-spacing: -1.4px;
        }

        .page-header h1 span {
            color: var(--lime);
        }

        .subtitle {
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* OVERVIEW STATS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 35px;
        }

        .stat-card {
            min-width: 0;
            padding: 23px 24px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
        }

        .stat-card.featured {
            border-color: #48623d;
            background: linear-gradient(
                115deg,
                #283624,
                #1b1e23 90%
            );
        }

        .stat-label {
            color: #acb5bd;
            font-size: 11px;
            font-weight: 700;
        }

        .stat-value {
            margin: 13px 0 8px;
            color: #f4f5f5;
            font: 600 clamp(24px, 3vw, 34px)/1.2 'Space Grotesk', sans-serif;
            letter-spacing: -.8px;
            overflow-wrap: anywhere;
        }

        .featured .stat-value {
            color: var(--lime);
        }

        .stat-value.duration {
            font-size: clamp(20px, 2.35vw, 29px);
        }

        .stat-note {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        /* SECTION HEADING */

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin: 0 0 17px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -.5px;
        }

        .section-header p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .section-total {
            color: #bdc9b6;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* SESSION LIST */

        .history-list {
            display: grid;
            gap: 14px;
        }

        .history-card {
            min-width: 0;
            padding: 24px 26px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
            transition: border-color .18s;
        }

        .history-card:hover {
            border-color: #526549;
        }

        .history-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
        }

        .history-top-main {
            flex: 1;
            min-width: 0;
        }

        .history-date {
            margin-bottom: 8px;
            color: #b2d39a;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.6;
        }

        .history-name {
            margin: 0 0 8px;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -.5px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .history-description {
            color: var(--muted);
            font-size: 12px;
        }

        .session-status {
            flex-shrink: 0;
            padding: 7px 11px;
            border: 1px solid #46633b;
            border-radius: 8px;
            background: #293b25;
            color: #d0f6b9;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* METRICS */

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin: 23px 0;
            padding: 18px 0;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .metric {
            min-width: 0;
            padding: 0 19px;
        }

        .metric:first-child {
            padding-left: 0;
        }

        .metric:last-child {
            padding-right: 0;
        }

        .metric + .metric {
            border-left: 1px solid var(--line);
        }

        .metric-label {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .metric-value {
            color: var(--text);
            font: 600 clamp(16px, 2vw, 22px)/1.3 'Space Grotesk', sans-serif;
            letter-spacing: -.35px;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        /* SESSION PROGRESS */

        .progress-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 10px;
            color: #b7c1c5;
            font-size: 11px;
        }

        .progress-header strong {
            color: var(--lime);
            font-size: 12px;
        }

        .progress-track {
            width: 100%;
            height: 7px;
            overflow: hidden;
            border-radius: 999px;
            background: #373e42;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--lime);
        }

        /* CARD FOOTER */

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 17px;
            margin-top: 21px;
        }

        .footer-note {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.75;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            flex-shrink: 0;
            padding: 10px 16px;
            border: 0;
            border-radius: 9px;
            background: var(--lime);
            color: #12190e;
            font-size: 12px;
            font-weight: 800;
            text-align: center;
        }

        .detail-btn:hover {
            background: #d5ff94;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 62px 25px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
            text-align: center;
        }

        .empty-state h3 {
            margin: 0 0 10px;
            font-size: 21px;
            font-weight: 600;
        }

        .empty-state p {
            max-width: 440px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* PAGINATION */

        .pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 27px;
        }

        .pagination-info {
            color: var(--muted);
            font-size: 11px;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 37px;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid #3c434b;
            border-radius: 8px;
            background: #22262c;
            color: #dde4e3;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }

        .page-link:hover {
            border-color: #7b9b62;
        }

        .page-link.active {
            border-color: var(--lime);
            background: #304027;
            color: var(--lime);
        }

        .page-link.disabled {
            opacity: .38;
            cursor: default;
        }

        /* RESPONSIVE */

        @media(max-width:1050px) {
            .metric {
                padding: 0 12px;
            }

            .metric-value {
                font-size: 18px;
            }
        }

        @media(max-width:850px) {
            .history-page {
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

        @media(max-width:650px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0,1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 18px;
            }

            .stats-grid .stat-card:last-child {
                grid-column: 1 / -1;
            }

            .history-card {
                padding: 20px;
            }

            .metrics-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                row-gap: 17px;
            }

            .metric {
                padding: 0 13px;
            }

            .metric:nth-child(odd) {
                padding-left: 0;
                border-left: 0;
            }

            .metric:nth-child(even) {
                padding-right: 0;
                border-left: 1px solid var(--line);
            }

            .metric:nth-child(n+3) {
                padding-top: 16px;
                border-top: 1px solid var(--line);
            }

            .card-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }
        }

        @media(max-width:440px) {
            .history-page {
                padding: 17px 17px 115px;
            }

            .page-header h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .subtitle {
                font-size: 12px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 26px;
            }

            .stat-value.duration {
                font-size: 21px;
            }

            .stat-note {
                font-size: 10px;
            }

            .section-header h2 {
                font-size: 18px;
            }

            .history-top {
                flex-direction: column;
                gap: 12px;
            }

            .history-name {
                font-size: 20px;
            }

            .history-card {
                padding: 18px;
            }

            .session-status {
                align-self: flex-start;
            }

            .metric-value {
                font-size: 18px;
            }

            .detail-btn {
                width: 100%;
            }

            .pagination-wrapper {
                justify-content: center;
            }
        }

        @media(max-width:350px) {
            .history-page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .stat-card {
                padding: 13px;
            }

            .history-card {
                padding: 15px;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

<main class="history-page">
<div class="container">

    <!-- TOP BAR -->

    <div class="topbar">
        GYM IN / <strong>Riwayat Latihan</strong>
    </div>

    <!-- HEADER -->

    <header class="page-header">

        <div class="eyebrow">
            YOUR WORKOUT JOURNEY
        </div>

        <h1>
            Riwayat <span>Latihan.</span>
        </h1>

        <p class="subtitle">
            Lihat sesi yang telah kamu selesaikan,
            pantau durasi latihan, jumlah set,
            dan progres dari waktu ke waktu.
        </p>

    </header>

    <!-- OVERVIEW -->

    <section class="stats-grid" aria-label="Ringkasan latihan">

        <article class="stat-card featured">

            <div class="stat-label">
                Total Sesi Latihan
            </div>

            <div class="stat-value">
                {{ number_format($totalWorkouts, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Sesi yang sudah diselesaikan
            </div>

        </article>

        <article class="stat-card">

            <div class="stat-label">
                Total Set Selesai
            </div>

            <div class="stat-value">
                {{ number_format($totalCompletedSets, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Akumulasi set yang tercatat
            </div>

        </article>

        <article class="stat-card">

            <div class="stat-label">
                Total Durasi Workout
            </div>

            <div class="stat-value duration">

                @if($totalDurationMinutes >= 60)

                    {{ intdiv($totalDurationMinutes, 60) }}
                    jam
                    {{ $totalDurationMinutes % 60 }}
                    menit

                @else

                    {{ $totalDurationMinutes }} menit

                @endif

            </div>

            <div class="stat-note">
                Termasuk waktu istirahat
            </div>

        </article>

    </section>

    <!-- LIST HEADER -->

    <section aria-labelledby="history-list-title">

        <div class="section-header">

            <div>
                <h2 id="history-list-title">
                    Sesi yang Selesai
                </h2>

                <p>
                    Catatan latihan dari yang terbaru
                </p>
            </div>

            <span class="section-total">
                {{ number_format($totalWorkouts, 0, ',', '.') }}
                sesi
            </span>

        </div>

        <!-- SESSIONS -->

        <div class="history-list">

            @forelse($histories as $history)

                @php
                    $exerciseCount =
                        $history->exercises->count();

                    $allSets = $history->exercises
                        ->flatMap(
                            fn($exercise) => $exercise->sets
                        );

                    $totalSets = $allSets->count();

                    $completedSets = $allSets
                        ->where('is_completed', true)
                        ->count();

                    $progress = $totalSets > 0
                        ? round(
                            ($completedSets / $totalSets) * 100
                        )
                        : 0;

                    $seconds = (int) (
                        $history->duration_seconds ?? 0
                    );

                    $durationLabel = sprintf(
                        '%02d:%02d:%02d',
                        intdiv($seconds, 3600),
                        intdiv($seconds % 3600, 60),
                        $seconds % 60
                    );

                    $completedReps = (int) $allSets
                        ->where('is_completed', true)
                        ->sum('repetitions');

                    $completedAt = $history->ended_at
                        ? $history->ended_at
                            ->copy()
                            ->timezone('Asia/Jakarta')
                        : null;
                @endphp

                <article class="history-card">

                    <!-- SESSION HEADER -->

                    <div class="history-top">

                        <div class="history-top-main">

                            <div class="history-date">

                                {{ $completedAt
                                    ? $completedAt->translatedFormat(
                                        'l, d F Y • H:i'
                                    ) . ' WIB'
                                    : 'Tanggal selesai tidak tersedia' }}

                            </div>

                            <h3 class="history-name">
                                {{ $history->name }}
                            </h3>

                            <div class="history-description">

                                {{ $history->workout_location === 'gym'
                                    ? 'Gym'
                                    : 'Home Workout' }}

                                ·

                                {{ $exerciseCount }} Gerakan

                            </div>

                        </div>

                        <span class="session-status">
                            SELESAI
                        </span>

                    </div>

                    <!-- SESSION METRICS -->

                    <div class="metrics-grid">

                        <div class="metric">

                            <div class="metric-label">
                                Set Selesai
                            </div>

                            <div class="metric-value">
                                {{ $completedSets }}/{{ $totalSets }}
                            </div>

                        </div>

                        <div class="metric">

                            <div class="metric-label">
                                Total Repetisi
                            </div>

                            <div class="metric-value">
                                {{ number_format(
                                    $completedReps,
                                    0, ',', '.'
                                ) }}
                            </div>

                        </div>

                        <div class="metric">

                            <div class="metric-label">
                                Durasi Sesi
                            </div>

                            <div class="metric-value">
                                {{ $durationLabel }}
                            </div>

                        </div>

                        <div class="metric">

                            <div class="metric-label">
                                Progres
                            </div>

                            <div class="metric-value">
                                {{ $progress }}%
                            </div>

                        </div>

                    </div>

                    <!-- PROGRESS -->

                    <div class="progress-header">

                        <span>
                            Progres Penyelesaian Set
                        </span>

                        <strong>
                            {{ $progress }}%
                        </strong>

                    </div>

                    <div
                        class="progress-track"
                        role="progressbar"
                        aria-label="Progres sesi {{ $history->name }}"
                        aria-valuenow="{{ $progress }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >

                        <div
                            class="progress-fill"
                            style="width: {{ $progress }}%;"
                        ></div>

                    </div>

                    <!-- FOOTER -->

                    <div class="card-footer">

                        <p class="footer-note">

                            {{ $completedSets === $totalSets && $totalSets > 0
                                ? 'Seluruh set berhasil diselesaikan.'
                                : 'Sesi diakhiri dengan progres parsial.' }}

                        </p>

                        <a
                            class="detail-btn"
                            href="{{ route(
                                'workout.history.show',
                                $history->id
                            ) }}"
                        >
                            Lihat Detail
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <h3>
                        Belum Ada Riwayat Latihan
                    </h3>

                    <p>
                        Sesi yang sudah selesai akan
                        tersimpan di sini. Mulai latihan
                        melalui menu Jadwal Latihan untuk
                        melihat progres pertamamu.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->

        @if($histories->hasPages())

            <nav
                class="pagination-wrapper"
                aria-label="Navigasi halaman riwayat"
            >

                <span class="pagination-info">
                    Halaman {{ $histories->currentPage() }}
                    dari {{ $histories->lastPage() }}
                </span>

                <div class="pagination-controls">

                    @if($histories->onFirstPage())

                        <span class="page-link disabled">
                            Sebelumnya
                        </span>

                    @else

                        <a
                            class="page-link"
                            href="{{ $histories->previousPageUrl() }}"
                            rel="prev"
                        >
                            Sebelumnya
                        </a>

                    @endif

                    @foreach(
                        range(
                            max(1, $histories->currentPage() - 1),
                            min(
                                $histories->lastPage(),
                                $histories->currentPage() + 1
                            )
                        ) as $pageNumber
                    )

                        @if($pageNumber === $histories->currentPage())

                            <span
                                class="page-link active"
                                aria-current="page"
                            >
                                {{ $pageNumber }}
                            </span>

                        @else

                            <a
                                class="page-link"
                                href="{{ $histories->url($pageNumber) }}"
                                aria-label="Halaman {{ $pageNumber }}"
                            >
                                {{ $pageNumber }}
                            </a>

                        @endif

                    @endforeach

                    @if($histories->hasMorePages())

                        <a
                            class="page-link"
                            href="{{ $histories->nextPageUrl() }}"
                            rel="next"
                        >
                            Berikutnya
                        </a>

                    @else

                        <span class="page-link disabled">
                            Berikutnya
                        </span>

                    @endif

                </div>

            </nav>

        @endif

    </section>

</div>
</main>

</body>
</html>
