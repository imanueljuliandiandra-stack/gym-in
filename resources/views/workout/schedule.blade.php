<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Jadwal Latihan — GYM IN</title>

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
            --surface-light: #22262b;
            --surface-dark: #15181c;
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
        input {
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
        summary:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        /* ================================
           PAGE LAYOUT
        ================================ */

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

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin: 37px 0 27px;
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
            margin: 12px 0 9px;
            font-size: clamp(30px, 3.5vw, 42px);
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -1.4px;
        }

        .page-header h1 span {
            color: var(--lime);
        }

        .page-header p {
            margin: 0;
            max-width: 630px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .date {
            padding-bottom: 5px;
            color: #929ba5;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ================================
           NOTIFICATIONS
        ================================ */

        .notice {
            margin: 17px 0;
            padding: 15px 18px;
            border: 1px solid var(--line);
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.8;
        }

        .notice.success {
            background: #203024;
            border-color: #49623c;
            color: #d7ffc3;
        }

        .notice.warning {
            background: #302b20;
            border-color: #665536;
            color: #e8d19c;
        }

        .notice.error {
            background: #352327;
            border-color: #70414b;
            color: #ffd0d5;
        }

        /* ================================
           ACTIVE PROGRAM — CLEAN
        ================================ */

        .program {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 23px 27px;
            background: linear-gradient(
                112deg,
                #232c22 0%,
                #1b1e23 72%
            );
            border: 1px solid #42513b;
            border-radius: 15px;
        }

        .program-main {
            min-width: 0;
            flex: 1;
        }

        .program-label {
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .program-name {
            margin: 8px 0 7px;
            font-size: 25px;
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .program-desc {
            max-width: 640px;
            margin: 0;
            color: #abb9ab;
            font-size: 12px;
            line-height: 1.7;
        }

        .program-side {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .program-info {
            text-align: right;
        }

        .program-info strong {
            display: block;
            color: #f0f3ed;
            font-size: 15px;
            font-weight: 700;
        }

        .program-info small {
            display: block;
            margin-top: 3px;
            color: #a9b4a8;
            font-size: 11px;
        }

        /* ================================
           SECTION HEADER
        ================================ */

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 34px 0 16px;
        }

        .section-head h2 {
            margin: 0;
            font-size: 19px;
            font-weight: 600;
            letter-spacing: -.4px;
        }

        .section-head p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .section-count {
            padding: 7px 11px;
            border: 1px solid #43543b;
            border-radius: 8px;
            background: #293523;
            color: #d0f5af;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ================================
           WEEKLY CALENDAR
        ================================ */

        .calendar-shell {
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }

        .calendar {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 9px;
        }

        .calendar-day {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            min-width: 0;
            min-height: 122px;
            padding: 13px 12px;
            border: 1px solid #383e46;
            border-radius: 11px;
            background: #22262b;
            color: #aab2bb;
            text-align: left;
            transition:
                background .18s,
                border-color .18s;
        }

        .calendar-day:hover {
            border-color: #6b8059;
        }

        .calendar-day.has-workout {
            background: #293427;
            border-color: #405738;
        }

        .calendar-day.selected {
            background: #35452b;
            border-color: var(--lime);
            box-shadow: inset 0 0 0 1px var(--lime);
        }

        .calendar-day.completed-day {
            background: #263c2b;
        }

        .calendar-name {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #aab4bc;
            font-size: 11px;
            font-weight: 800;
        }

        .calendar-day.selected .calendar-name {
            color: var(--lime);
        }

        .calendar-name::before {
            content: '';
            display: block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #5e6770;
        }

        .calendar-day.has-workout .calendar-name::before {
            background: var(--lime);
        }

        .calendar-session {
            display: block;
            color: #ebefe9;
            font: 600 13px/1.35 'Space Grotesk', sans-serif;
            overflow-wrap: anywhere;
        }

        .calendar-day.rest .calendar-session {
            color: #9ba5ae;
        }

        .calendar-status {
            display: block;
            min-height: 13px;
            color: #97a39b;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .03em;
        }

        .calendar-day.selected .calendar-status {
            color: var(--lime);
        }

        .calendar-day.completed-day .calendar-status {
            color: #b9f0a0;
        }

        .calendar-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }

        .calendar-footer p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .calendar-legend {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #a0aab3;
            font-size: 10px;
        }

        .legend-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #606971;
        }

        .legend-dot.workout {
            background: var(--lime);
        }

        .legend-dot.completed {
            background: #69a250;
        }

        /* ================================
           SESSION DETAIL
        ================================ */

        .detail-panel {
            margin-top: 22px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--surface);
            overflow: hidden;
        }

        .detail-panel[hidden] {
            display: none !important;
        }

        .detail-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding: 25px 27px;
            border-bottom: 1px solid var(--line);
        }

        .detail-day {
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .detail-title {
            margin: 8px 0;
            font-size: clamp(23px, 2.5vw, 29px);
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .detail-meta {
            color: var(--muted);
            font-size: 12px;
        }

        .status-tag {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border: 1px solid #475e3b;
            border-radius: 8px;
            background: #2b3926;
            color: #d4ffa8;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .detail-body {
            padding: 25px 27px 28px;
        }

        /* ================================
           SESSION ACTIONS
        ================================ */

        .session-action {
            margin-bottom: 26px;
        }

        .start-form {
            margin: 0 0 13px;
        }

        .start-btn,
        .continue-btn,
        .completed-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 47px;
            padding: 12px 18px;
            border: 0;
            border-radius: 9px;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
        }

        .start-btn,
        .continue-btn {
            background: var(--lime);
            color: #12190e;
        }

        .start-btn:hover,
        .continue-btn:hover {
            background: #d5ff94;
        }

        .completed-btn {
            border: 1px solid #507345;
            background: #2b4029;
            color: #d4ffbd;
            cursor: default;
        }

        .locked {
            padding: 16px;
            border: 1px solid #41474f;
            border-radius: 9px;
            background: #262b31;
            color: #bec6cd;
            font-size: 12px;
            line-height: 1.8;
            text-align: center;
        }

        .muted,
        .completed-info {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .completed-info a {
            color: var(--lime);
            font-weight: 700;
        }

        /* ================================
           EXERCISE CARDS
        ================================ */

        .exercise-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 28px 0 15px;
        }

        .exercise-head h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.35px;
        }

        .exercise-head span {
            color: var(--muted);
            font-size: 11px;
        }

        .exercise-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .exercise-item {
            min-width: 0;
            padding: 15px;
            border: 1px solid #363c43;
            border-radius: 12px;
            background: var(--surface-dark);
        }

        .exercise-top {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .exercise-photo {
            display: block;
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 9px;
            background: #303640;
        }

        .photo-placeholder {
            display: grid;
            place-items: center;
            color: var(--lime);
            font-size: 24px;
        }

        .exercise-info {
            flex: 1;
            min-width: 0;
        }

        .exercise-name {
            margin: 0 0 9px;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .exercise-meta {
            color: var(--lime);
            font-size: 11px;
            font-weight: 800;
        }

        .exercise-rest {
            margin-top: 6px;
            color: #a1aab3;
            font-size: 11px;
        }

        .tutorial {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #323941;
        }

        .tutorial summary {
            color: #cde6c0;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .tutorial-content {
            padding-top: 13px;
        }

        .tutorial-label {
            display: block;
            margin: 13px 0 5px;
            color: #f0f1ef;
            font-size: 12px;
            font-weight: 700;
        }

        .tutorial-content p {
            margin: 0;
            color: #b6bfc7;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .tutorial-video {
            display: block;
            width: 100%;
            max-width: 520px;
            margin-top: 11px;
            aspect-ratio: 16 / 9;
            border-radius: 9px;
            background: #000;
        }

        /* ================================
           REST DAY
        ================================ */

        .rest-panel {
            padding: 40px 22px;
            text-align: center;
        }

        .rest-icon {
            display: grid;
            place-items: center;
            width: 53px;
            height: 53px;
            margin: 0 auto 17px;
            border: 1px solid #425638;
            border-radius: 15px;
            background: #2a3525;
            color: var(--lime);
            font-size: 25px;
        }

        .rest-panel h3 {
            margin: 10px 0;
            font-size: 25px;
            font-weight: 600;
        }

        .rest-panel p {
            max-width: 500px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* ================================
           SCHEDULE SETTINGS
        ================================ */

        .settings {
            padding: 25px 27px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }

        .settings h3 {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 600;
        }

        .settings p {
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .day-options {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin: 21px 0;
        }

        .day-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #3d434b;
            border-radius: 9px;
            background: #15181c;
            color: #d3d8da;
            font-size: 12px;
            cursor: pointer;
        }

        .day-option:hover {
            border-color: #627a4c;
        }

        .day-option:has(input:checked) {
            border-color: #7ca65b;
            background: #293624;
            color: #e7f9df;
        }

        .day-option input {
            width: 17px;
            height: 17px;
            margin: 0;
            flex-shrink: 0;
            accent-color: var(--lime);
        }

        .save-btn {
            min-height: 45px;
            padding: 11px 20px;
            border: 0;
            border-radius: 9px;
            background: var(--lime);
            color: #12190e;
            font-size: 12px;
            font-weight: 800;
        }

        .save-btn:hover {
            background: #d5ff94;
        }

        .footnote {
            margin: 24px 0 0;
            color: #808b94;
            font-size: 10px;
            line-height: 1.8;
        }

        /* ================================
           RESPONSIVE
        ================================ */

        @media (max-width: 1150px) {
            .calendar {
                gap: 6px;
            }

            .calendar-day {
                padding: 12px 9px;
            }

            .calendar-session {
                font-size: 12px;
            }

            .exercise-list {
                grid-template-columns: 1fr;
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
                margin: 18px 0 26px;
            }
        }

        @media (max-width: 680px) {
            .program {
                align-items: flex-start;
                flex-direction: column;
                gap: 17px;
                padding: 21px;
            }

            .program-side {
                width: 100%;
                justify-content: flex-start;
            }

            .program-info {
                text-align: left;
            }

            .calendar-shell {
                padding: 14px;
            }

            .calendar {
                display: grid;
                grid-template-columns: none;
                grid-auto-flow: column;
                grid-auto-columns: 116px;
                gap: 8px;
                overflow-x: auto;
                scroll-snap-type: x proximity;
                overscroll-behavior-x: contain;
                scrollbar-width: thin;
                scrollbar-color: #62784d transparent;
                padding: 2px 2px 11px;
            }

            .calendar-day {
                min-height: 121px;
                padding: 12px 10px;
                scroll-snap-align: start;
            }

            .calendar-session {
                font-size: 13px;
            }

            .calendar-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .detail-header,
            .detail-body,
            .settings {
                padding: 21px;
            }

            .day-options {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .date {
                display: none;
            }

            .program-name {
                font-size: 23px;
            }

            .section-head {
                align-items: flex-start;
            }

            .section-head h2 {
                font-size: 18px;
            }

            .section-head p {
                font-size: 11px;
            }

            .section-count {
                font-size: 10px;
            }

            .detail-header {
                flex-direction: column;
                gap: 13px;
            }

            .detail-title {
                font-size: 27px;
            }

            .status-tag {
                align-self: flex-start;
            }

            .exercise-photo {
                width: 69px;
                height: 69px;
            }

            .exercise-top {
                gap: 11px;
            }

            .exercise-name {
                font-size: 14px;
            }

            .day-option {
                padding: 11px 10px;
            }

            .save-btn {
                width: 100%;
            }
        }

        @media (max-width: 350px) {
            .page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .section-count {
                padding: 6px 8px;
            }

            .day-options {
                gap: 7px;
            }

            .day-option {
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

<main class="page">
<div class="container">

    @php
        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $shortNames = [
            1 => 'Sen',
            2 => 'Sel',
            3 => 'Rab',
            4 => 'Kam',
            5 => 'Jum',
            6 => 'Sab',
            7 => 'Min',
        ];

        $workoutNames = [
            'full_body' => 'Full Body',
            'push' => 'Push',
            'pull' => 'Pull',
            'legs' => 'Legs',
            'upper' => 'Upper Body',
            'lower' => 'Lower Body',
        ];

        $todayWib = now('Asia/Jakarta');
        $today = $todayWib->dayOfWeekIso;

        $weekStart = $todayWib->copy()->startOfWeek();

        $programDays = $program
            ? $program->days
                ->sortBy('session_order')
                ->values()
            : collect();

        $selectedDays = old(
            'days',
            $schedules->pluck('day_of_week')->toArray()
        );
    @endphp

    <!-- TOP BAR -->

    <div class="topbar">
        GYM IN / <strong>Jadwal Latihan</strong>
    </div>

    <!-- PAGE HEADER -->

    <header class="page-header">

        <div>
            <div class="eyebrow">
                YOUR TRAINING ROUTINE
            </div>

            <h1>
                Jadwal <span>Latihan.</span>
            </h1>

            <p>
                Lihat jadwal mingguan, pilih sesi latihan,
                dan ikuti gerakan yang disiapkan untukmu.
            </p>
        </div>

        <time
            class="date"
            datetime="{{ $todayWib->toDateString() }}"
        >
            {{ $todayWib->translatedFormat('d F Y') }}
        </time>

    </header>

    <!-- NOTIFICATIONS -->

    @if(session('success'))
        <div class="notice success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- ACTIVE PROGRAM -->

    @if($program)

        <section class="program">

            <div class="program-main">

                <div class="program-label">
                    PROGRAM AKTIF
                </div>

                <h2 class="program-name">
                    {{ $program->name }}
                </h2>

                <p class="program-desc">
                    {{ $program->description
                        ?: 'Program latihan yang disusun oleh Admin GYM IN.' }}
                </p>

            </div>

            <div class="program-side">

                <div class="program-info">

                    <strong>
                        {{ $profile->workout_days_per_week }}
                        Hari / Minggu
                    </strong>

                    <small>
                        {{ $profile->workout_location === 'gym'
                            ? 'Gym Training'
                            : 'Home Workout' }}
                    </small>

                </div>

            </div>

        </section>

    @else

        <div class="notice warning">
            Belum ada program aktif untuk
            {{ $profile->workout_location === 'gym'
                ? 'Gym'
                : 'Home Workout' }}
            dengan frekuensi
            {{ $profile->workout_days_per_week }}
            hari per minggu.
        </div>

    @endif

    <!-- WEEKLY CALENDAR -->

    <section aria-labelledby="weekly-heading">

        <div class="section-head">

            <div>
                <h2 id="weekly-heading">
                    Kalender Mingguan
                </h2>

                <p>
                    Pilih hari untuk melihat detail latihan
                </p>
            </div>

            <span class="section-count">
                {{ $schedules->count() }} Hari Latihan
            </span>

        </div>

        <div class="calendar-shell">

            <div
                class="calendar"
                aria-label="Kalender latihan mingguan"
            >

                @foreach($dayNames as $dayNumber => $dayName)

                    @php
                        $scheduleIndex = $schedules->search(
                            fn($entry) =>
                                (int)$entry->day_of_week
                                === $dayNumber
                        );

                        $hasWorkout = $scheduleIndex !== false;

                        $programDay = $hasWorkout
                            ? $programDays->get($scheduleIndex)
                            : null;

                        $sessionName = $hasWorkout
                            ? ($programDay?->name
                                ?: ($workoutNames[
                                    $schedules[$scheduleIndex]->workout_type
                                ] ?? 'Latihan'))
                            : 'Rest Day';

                        $calendarDate = $weekStart
                            ->copy()
                            ->addDays($dayNumber - 1)
                            ->toDateString();

                        $finishedForDate = $completedSessionsByDay
                            ->get($calendarDate, collect());

                        $dayCompleted = $programDay
                            && $finishedForDate->contains(
                                fn($item) =>
                                    (int)$item->workout_program_day_id
                                    === (int)$programDay->id
                            );
                    @endphp

                    <button
                        type="button"
                        class="calendar-day
                            {{ $hasWorkout ? 'has-workout' : 'rest' }}
                            {{ $dayCompleted ? 'completed-day' : '' }}
                            {{ $dayNumber === $today ? 'selected' : '' }}"
                        data-day="{{ $dayNumber }}"
                        aria-pressed="{{ $dayNumber === $today ? 'true' : 'false' }}"
                        aria-controls="workout-detail-{{ $dayNumber }}"
                    >

                        <span class="calendar-name">
                            {{ $shortNames[$dayNumber] }}
                        </span>

                        <span class="calendar-session">
                            {{ $sessionName }}
                        </span>

                        <span class="calendar-status">

                            @if($dayCompleted)

                                ✓ SELESAI

                            @elseif($dayNumber === $today)

                                HARI INI

                            @elseif($hasWorkout)

                                LATIHAN

                            @else

                                ISTIRAHAT

                            @endif

                        </span>

                    </button>

                @endforeach

            </div>

            <div class="calendar-footer">

                <p>
                    Di HP, geser kalender untuk melihat hari lain.
                    Pilih hari untuk membuka rincian sesi.
                </p>

                <div class="calendar-legend">

                    <span class="legend-item">
                        <span class="legend-dot workout"></span>
                        Latihan
                    </span>

                    <span class="legend-item">
                        <span class="legend-dot completed"></span>
                        Selesai
                    </span>

                    <span class="legend-item">
                        <span class="legend-dot"></span>
                        Istirahat
                    </span>

                </div>

            </div>

        </div>

    </section>

    <!-- DAILY SESSION DETAILS -->

    @foreach($dayNames as $dayNumber => $dayName)

        @php
            $scheduleIndex = $schedules->search(
                fn($entry) =>
                    (int)$entry->day_of_week === $dayNumber
            );

            $schedule = $scheduleIndex !== false
                ? $schedules[$scheduleIndex]
                : null;

            $programDay = $schedule
                ? $programDays->get($scheduleIndex)
                : null;

            $sessionName = $schedule
                ? ($programDay?->name
                    ?: ($workoutNames[$schedule->workout_type]
                        ?? 'Latihan'))
                : 'Rest Day';

            $isToday = $dayNumber === $today;

            $calendarDate = $weekStart
                ->copy()
                ->addDays($dayNumber - 1)
                ->toDateString();

            $finishedForDate = $completedSessionsByDay
                ->get($calendarDate, collect());

            $finishedSession = $programDay
                ? $finishedForDate->first(
                    fn($item) =>
                        (int)$item->workout_program_day_id
                        === (int)$programDay->id
                )
                : null;

            $isCompletedToday =
                $isToday && $finishedSession !== null;

            $hasActiveSession = $activeSession !== null;
        @endphp

        <section
            class="detail-panel"
            id="workout-detail-{{ $dayNumber }}"
            data-detail-day="{{ $dayNumber }}"
            @if(!$isToday) hidden @endif
        >

            @if($schedule)

                <!-- SESSION HEADER -->

                <div class="detail-header">

                    <div>

                        <div class="detail-day">
                            {{ $dayName }} · WORKOUT SESSION
                        </div>

                        <h2 class="detail-title">
                            {{ $sessionName }}
                        </h2>

                        <div class="detail-meta">
                            {{ $schedule->workout_location === 'gym'
                                ? 'Gym'
                                : 'Home Workout' }}
                            ·
                            {{ $workoutNames[$schedule->workout_type]
                                ?? 'Latihan' }}
                        </div>

                    </div>

                    <span class="status-tag">

                        @if($finishedSession)
                            ✓ SELESAI
                        @elseif($isToday)
                            HARI INI
                        @else
                            PRATINJAU SESI
                        @endif

                    </span>

                </div>

                <!-- SESSION BODY -->

                <div class="detail-body">

                    @if(
                        $programDay &&
                        $programDay->exercises->isNotEmpty()
                    )

                        <!-- START / CONTINUE / FINISHED -->

                        <div class="session-action">

                            @if($isToday)

                                @if($isCompletedToday)

                                    <div class="start-form">

                                        <button
                                            type="button"
                                            class="completed-btn"
                                            disabled
                                            aria-disabled="true"
                                        >
                                            ✓ Latihan Hari Ini Selesai
                                        </button>

                                    </div>

                                    <p class="completed-info">
                                        Sesi sudah diselesaikan dan
                                        tidak dapat dimulai ulang
                                        pada hari yang sama.

                                        @if($finishedSession->ended_at)
                                            Selesai pukul
                                            {{ $finishedSession->ended_at
                                                ->copy()
                                                ->timezone('Asia/Jakarta')
                                                ->format('H:i') }}
                                            WIB.
                                        @endif
                                    </p>

                                    <p class="completed-info">

                                        <a href="{{ route(
                                            'workout.sessions.show',
                                            $finishedSession->id
                                        ) }}">
                                            Lihat hasil latihan ↗
                                        </a>

                                    </p>

                                @elseif($hasActiveSession)

                                    <div class="start-form">

                                        <a
                                            href="{{ route(
                                                'workout.sessions.show',
                                                $activeSession->id
                                            ) }}"
                                            class="continue-btn"
                                        >
                                            Lanjutkan Latihan
                                        </a>

                                    </div>

                                    <p class="muted">
                                        Kamu masih memiliki sesi
                                        yang belum diakhiri.
                                        Selesaikan sesi tersebut sebelum
                                        memulai latihan baru.
                                    </p>

                                @else

                                    <form
                                        class="start-form"
                                        method="POST"
                                        action="{{ route(
                                            'workout.sessions.store'
                                        ) }}"
                                        onsubmit="return confirm('Mulai sesi latihan hari ini?')"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="program_day_id"
                                            value="{{ $programDay->id }}"
                                        >

                                        <button
                                            type="submit"
                                            class="start-btn"
                                        >
                                            Mulai Latihan
                                        </button>

                                    </form>

                                @endif

                            @else

                                <div class="locked">

                                    @if($finishedSession)

                                        Latihan pada hari
                                        {{ $dayName }} sudah selesai.

                                    @else

                                        Sesi ini hanya bisa dimulai
                                        pada hari {{ $dayName }}.

                                    @endif

                                </div>

                                @if($finishedSession)

                                    <p class="completed-info">

                                        <a href="{{ route(
                                            'workout.sessions.show',
                                            $finishedSession->id
                                        ) }}">
                                            Lihat hasil latihan ↗
                                        </a>

                                    </p>

                                @endif

                            @endif

                        </div>

                        <!-- EXERCISE LIST -->

                        <div class="exercise-head">

                            <h3>Daftar Gerakan</h3>

                            <span>
                                {{ $programDay->exercises->count() }}
                                gerakan
                            </span>

                        </div>

                        <div class="exercise-list">

                            @foreach($programDay->exercises as $item)

                                @php
                                    $exercise = $item->exercise;
                                @endphp

                                @if($exercise)

                                    <article class="exercise-item">

                                        <div class="exercise-top">

                                            @if($exercise->image_path)

                                                <img
                                                    class="exercise-photo"
                                                    src="{{ asset(
                                                        'storage/' .
                                                        $exercise->image_path
                                                    ) }}"
                                                    alt="Foto {{ $exercise->name }}"
                                                    loading="lazy"
                                                >

                                            @else

                                                <div
                                                    class="exercise-photo photo-placeholder"
                                                    aria-label="Foto gerakan belum tersedia"
                                                >
                                                    —
                                                </div>

                                            @endif

                                            <div class="exercise-info">

                                                <h3 class="exercise-name">
                                                    {{ $exercise->name }}
                                                </h3>

                                                <div class="exercise-meta">
                                                    {{ $item->sets }} Set
                                                    ×
                                                    {{ $item->repetitions }} Reps
                                                </div>

                                                <div class="exercise-rest">
                                                    Istirahat:
                                                    {{ $item->rest_seconds }}
                                                    detik
                                                </div>

                                            </div>

                                        </div>

                                        <!-- TUTORIAL -->

                                        <details class="tutorial">

                                            <summary>
                                                Lihat Tutorial Gerakan
                                            </summary>

                                            <div class="tutorial-content">

                                                @if($exercise->description)

                                                    <span class="tutorial-label">
                                                        Deskripsi
                                                    </span>

                                                    <p>{{ $exercise->description }}</p>

                                                @endif

                                                @if($exercise->instructions)

                                                    <span class="tutorial-label">
                                                        Cara Melakukan
                                                    </span>

                                                    <p>{{ $exercise->instructions }}</p>

                                                @endif

                                                @if($exercise->equipment)

                                                    <span class="tutorial-label">
                                                        Peralatan
                                                    </span>

                                                    <p>{{ $exercise->equipment }}</p>

                                                @endif

                                                @if($exercise->video_path)

                                                    <span class="tutorial-label">
                                                        Video Tutorial
                                                    </span>

                                                    <video
                                                        class="tutorial-video"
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

                                                @endif

                                                @if(
                                                    !$exercise->description &&
                                                    !$exercise->instructions &&
                                                    !$exercise->equipment &&
                                                    !$exercise->video_path
                                                )

                                                    <p>
                                                        Tutorial belum tersedia.
                                                    </p>

                                                @endif

                                            </div>

                                        </details>

                                    </article>

                                @else

                                    <div class="notice warning">
                                        Ada gerakan yang tidak tersedia.
                                    </div>

                                @endif

                            @endforeach

                        </div>

                    @else

                        <div class="notice warning">
                            Belum ada gerakan dari program aktif
                            untuk sesi ini.
                        </div>

                    @endif

                </div>

            @else

                <!-- REST DAY -->

                <div class="rest-panel">

                    <div class="rest-icon" aria-hidden="true">
                        —
                    </div>

                    <div class="detail-day">
                        {{ $dayName }}
                    </div>

                    <h3>Recovery Day.</h3>

                    <p>
                        Tidak ada jadwal latihan pada hari ini.
                        Gunakan waktu untuk pemulihan
                        sebelum sesi latihan berikutnya.
                    </p>

                </div>

            @endif

        </section>

    @endforeach

    <!-- SCHEDULE SETTINGS -->

    <section aria-labelledby="settings-heading">

        <div class="section-head">

            <div>

                <h2 id="settings-heading">
                    Pengaturan Jadwal
                </h2>

                <p>
                    Tentukan hari latihan sesuai rutinitasmu
                </p>

            </div>

        </div>

        <div class="settings">

            <h3>Atur Hari Latihan</h3>

            <p>
                Pilih tepat
                {{ $profile->workout_days_per_week }}
                hari dalam seminggu.
                Urutan sesi mengikuti hari yang dipilih,
                dari Senin sampai Minggu.
            </p>

            <form
                method="POST"
                action="{{ route('workout.schedule.update') }}"
            >
                @csrf
                @method('PUT')

                <div class="day-options">

                    @foreach($dayNames as $dayNumber => $dayName)

                        <label class="day-option">

                            <input
                                type="checkbox"
                                name="days[]"
                                value="{{ $dayNumber }}"
                                @checked(in_array(
                                    $dayNumber,
                                    $selectedDays
                                ))
                            >

                            <span>
                                {{ $dayName }}
                            </span>

                        </label>

                    @endforeach

                </div>

                <button
                    type="submit"
                    class="save-btn"
                >
                    Simpan Jadwal Latihan
                </button>

            </form>

        </div>

    </section>

    <p class="footnote">
        Jadwal, status sesi, dan daftar gerakan
        menggunakan data dari akun GYM IN.
        Aturan memulai dan menyelesaikan latihan
        tetap mengikuti sistem yang sudah berjalan.
    </p>

</div>
</main>

<!-- CALENDAR INTERACTION -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll(
        '.calendar-day'
    );

    const panels = document.querySelectorAll(
        '[data-detail-day]'
    );

    buttons.forEach(function (button) {

        button.addEventListener('click', function () {

            const chosenDay = button.dataset.day;

            buttons.forEach(function (item) {

                const isSelected =
                    item.dataset.day === chosenDay;

                item.classList.toggle(
                    'selected',
                    isSelected
                );

                item.setAttribute(
                    'aria-pressed',
                    isSelected ? 'true' : 'false'
                );

            });

            panels.forEach(function (panel) {

                const isSelected =
                    panel.dataset.detailDay === chosenDay;

                panel.hidden = !isSelected;

                if (!isSelected) {
                    panel.querySelectorAll('video')
                        .forEach(function (video) {
                            video.pause();
                        });
                }

            });

        });

    });

});
</script>

</body>
</html>
