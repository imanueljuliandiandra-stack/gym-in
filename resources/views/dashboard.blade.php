
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111318">

    <title>Dashboard — GYM IN</title>

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/logo.png') }}"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e23;
            --surface-dark: #15181d;
            --line: #30353e;
            --text: #f4f5f5;
            --muted: #959da7;
            --lime: #b8ff3b;
            --lime-soft: #d3ffa0;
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
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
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
        button:focus-visible {
            outline: 2px solid var(--lime);
            outline-offset: 3px;
        }

        /*
        |--------------------------------------------------------------------------
        | LAYOUT UTAMA
        |--------------------------------------------------------------------------
        */

        .dashboard-page {
            margin-left: 250px;
            min-height: 100vh;
            padding: 32px clamp(24px, 4.2vw, 62px) 90px;
        }

        .dashboard-container {
            width: 100%;
            max-width: 1180px;
            min-width: 0;
            margin: 0 auto;
        }

        /*
        |--------------------------------------------------------------------------
        | TOP BAR
        |--------------------------------------------------------------------------
        */

        .dashboard-topbar {
            padding-bottom: 23px;
            border-bottom: 1px solid var(--line);
            color: #87919b;
            font-size: 12px;
            font-weight: 600;
        }

        .dashboard-topbar strong {
            color: #ebefed;
            font-weight: 700;
        }

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        .dashboard-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin: 38px 0 30px;
        }

        .dashboard-header-content {
            min-width: 0;
        }

        .dashboard-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .dashboard-eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--lime);
        }

        .dashboard-header h1 {
            margin: 12px 0 10px;
            font-size: clamp(30px, 3.5vw, 42px);
            font-weight: 600;
            letter-spacing: -1.4px;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .dashboard-header h1 span {
            color: var(--lime);
        }

        .dashboard-header p {
            max-width: 620px;
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .dashboard-date {
            flex-shrink: 0;
            padding-bottom: 5px;
            color: #87919b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        /*
        |--------------------------------------------------------------------------
        | TODAY'S FOCUS & YOUR WEEK
        | DESAIN ORIGINAL DIPERTAHANKAN
        |--------------------------------------------------------------------------
        */

        .focus-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.5fr)
                minmax(0, 1fr);
            gap: 16px;
            align-items: stretch;
        }

        /*
        |--------------------------------------------------------------------------
        | TODAY'S FOCUS - ORIGINAL
        |--------------------------------------------------------------------------
        */

        .training {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-width: 0;
            min-height: 294px;
            padding: 30px 32px;
            border: 1px solid #43543a;
            border-radius: 17px;
            background: linear-gradient(
                117deg,
                #252e21 0%,
                #1b231e 45%,
                #1a1e22 100%
            );
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .training::before {
            content: '';
            position: absolute;
            z-index: -1;
            right: -58px;
            top: -106px;
            width: 340px;
            height: 340px;
            border: 1px solid #b8ff3b21;
            border-radius: 50%;
            box-shadow:
                0 0 0 43px #b8ff3b05,
                0 0 0 93px #b8ff3b03;
            pointer-events: none;
        }

        .train-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--lime);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .train-label::before {
            content: '';
            width: 21px;
            height: 2px;
            flex-shrink: 0;
            background: var(--lime);
        }

        .training h2 {
            max-width: 470px;
            margin: 22px 0 11px;
            font-size: clamp(27px, 3vw, 39px);
            font-weight: 600;
            letter-spacing: -1.3px;
            line-height: 1.14;
            overflow-wrap: anywhere;
        }

        .training p {
            max-width: 445px;
            margin: 0;
            color: #b4c1b1;
            font-size: 12px;
            line-height: 1.8;
        }

        .train-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 28px;
        }

        .context {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #a3ae9f;
            font-size: 11px;
            line-height: 1.6;
        }

        .context::before {
            content: '';
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #8d9b82;
        }

        .cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 17px;
            min-height: 44px;
            padding: 11px 18px;
            border-radius: 9px;
            background: var(--lime);
            color: #10180c;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition:
                transform .2s,
                background .2s;
        }

        .cta:hover {
            transform: translateY(-2px);
            background: #d4ff96;
        }

        /*
        |--------------------------------------------------------------------------
        | YOUR WEEK - ORIGINAL
        |--------------------------------------------------------------------------
        */

        .schedule {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 25px;
            border: 1px solid var(--line);
            border-radius: 17px;
            background: var(--surface);
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.35px;
        }

        .text-link {
            color: #bcc7c1;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .text-link:hover {
            color: var(--lime);
        }

        .plan-count {
            margin: 21px 0 4px;
            font: 600 30px/1.1 'Space Grotesk', sans-serif;
            letter-spacing: -1px;
        }

        .plan-count span {
            margin-left: 5px;
            color: var(--muted);
            font: 500 12px 'DM Sans', sans-serif;
            letter-spacing: 0;
        }

        .plan-helper {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 11px;
        }

        .week {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
            margin-top: auto;
            padding-top: 8px;
        }

        .week-day {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 11px 1px 13px;
            border: 1px solid transparent;
            border-radius: 9px;
        }

        .week-day.current {
            border-color: #4f653d;
            background: #2a3327;
        }

        .week-name {
            color: #89939d;
            font-size: 10px;
            font-weight: 700;
        }

        .week-day.current .week-name {
            color: #dcefd0;
        }

        .week-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #444c52;
        }

        .week-dot.planned {
            background: var(--lime);
        }

        .week-day.current .week-dot:not(.planned) {
            background: #a3ad9d;
        }

        .week-note {
            margin: 9px 0 0;
            padding-top: 13px;
            border-top: 1px solid var(--line);
            color: #929ba5;
            font-size: 11px;
            line-height: 1.6;
        }

        /*
        |--------------------------------------------------------------------------
        | SECTION HEADER
        |--------------------------------------------------------------------------
        */

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 37px 0 17px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -.5px;
        }

        .section-header p {
            margin: 0;
            color: #a1abb3;
            font-size: 11px;
            font-weight: 600;
        }

        /*
        |--------------------------------------------------------------------------
        | FITNESS SUMMARY
        |--------------------------------------------------------------------------
        */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .summary-card {
            min-width: 0;
            padding: 23px 25px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
        }

        .summary-label {
            display: block;
            margin-bottom: 15px;
            color: #aeb8c0;
            font-size: 11px;
            font-weight: 700;
        }

        .summary-value {
            color: var(--text);
            font: 600 clamp(25px, 2.7vw, 33px)/1.2
                'Space Grotesk', sans-serif;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .summary-value small {
            color: var(--muted);
            font: 500 12px 'DM Sans', sans-serif;
        }

        .summary-description {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /*
        |--------------------------------------------------------------------------
        | PROGRESS AND NUTRITION
        |--------------------------------------------------------------------------
        */

        .insights-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .insight-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            min-height: 190px;
            padding: 24px 25px;
            border: 1px solid var(--line);
            border-radius: 15px;
            background: var(--surface);
            transition:
                border-color .2s,
                transform .2s;
        }

        .insight-card:hover {
            border-color: #526447;
            transform: translateY(-2px);
        }

        .insight-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .insight-header h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.3px;
        }

        .insight-link {
            color: var(--lime);
            font-size: 11px;
            font-weight: 700;
        }

        .insight-value {
            margin: 21px 0 9px;
            font: 600 29px/1.2 'Space Grotesk', sans-serif;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
        }

        .insight-value small {
            color: var(--muted);
            font: 500 12px 'DM Sans', sans-serif;
        }

        .insight-description {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.75;
        }

        /*
        |--------------------------------------------------------------------------
        | WEIGHT REMINDER
        |--------------------------------------------------------------------------
        */

        .weight-reminder {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 17px;
            padding: 17px 20px;
            border: 1px solid #524a34;
            border-radius: 12px;
            background: #242219;
        }

        .reminder-content {
            min-width: 0;
        }

        .reminder-content strong {
            display: block;
            margin-bottom: 4px;
            color: #f1e5b6;
            font-size: 12px;
        }

        .reminder-content p {
            margin: 0;
            color: #c0b9a5;
            font-size: 11px;
            line-height: 1.7;
        }

        .weight-reminder a {
            color: var(--lime);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .weight-reminder a:hover {
            text-decoration: underline;
        }

        /*
        |--------------------------------------------------------------------------
        | FOOTNOTE
        |--------------------------------------------------------------------------
        */

        .footnote {
            max-width: 770px;
            margin: 28px 0 0;
            color: #7b858e;
            font-size: 10px;
            line-height: 1.8;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 1100px) {
            .focus-grid {
                grid-template-columns:
                    minmax(0, 1.15fr)
                    minmax(0, 1fr);
            }

            .training {
                padding: 27px;
            }

            .schedule {
                padding: 22px;
            }

            .summary-card {
                padding: 21px;
            }
        }

        @media (max-width: 850px) {
            .dashboard-page {
                margin-left: 0;
                padding: 22px 24px 115px;
            }

            .dashboard-topbar {
                display: none;
            }

            .dashboard-header {
                margin: 18px 0 27px;
            }
        }

        @media (max-width: 680px) {
            .dashboard-header {
                align-items: flex-start;
            }

            .dashboard-date {
                display: none;
            }

            .focus-grid {
                grid-template-columns: 1fr;
            }

            .training {
                min-height: 270px;
            }

            .schedule {
                min-height: 220px;
            }

            .summary-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .summary-card:last-child {
                grid-column: 1 / -1;
            }

            .insights-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .insight-card {
                min-height: 175px;
            }
        }

        @media (max-width: 440px) {
            .dashboard-page {
                padding: 17px 17px 115px;
            }

            .dashboard-header h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .dashboard-header p {
                font-size: 12px;
            }

            .training {
                min-height: 0;
                padding: 24px 21px;
            }

            .training h2 {
                margin: 20px 0 11px;
                font-size: 29px;
            }

            .train-bottom {
                align-items: stretch;
                flex-direction: column;
                gap: 16px;
                margin-top: 23px;
            }

            .cta {
                width: 100%;
            }

            .schedule {
                min-height: 210px;
                padding: 22px 19px;
            }

            .week {
                gap: 3px;
            }

            .week-day {
                gap: 11px;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
                margin-top: 31px;
            }

            .section-header h2 {
                font-size: 18px;
            }

            .summary-grid {
                gap: 10px;
            }

            .summary-card {
                padding: 18px 15px;
            }

            .summary-value {
                font-size: 25px;
            }

            .summary-label,
            .summary-description {
                font-size: 10px;
            }

            .insight-card {
                padding: 21px;
            }
        }

        @media (max-width: 350px) {
            .dashboard-page {
                padding-left: 12px;
                padding-right: 12px;
            }

            .dashboard-header h1 {
                font-size: 28px;
            }

            .training {
                padding: 21px 17px;
            }

            .schedule {
                padding: 19px 15px;
            }

            .week-name {
                font-size: 9px;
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

    <!-- NAVIGASI USER -->

    <x-user-navigation />

    <main class="dashboard-page">
        <div class="dashboard-container">

            <!-- TOP BAR -->

            <div class="dashboard-topbar">
                GYM IN / <strong>Dashboard</strong>
            </div>

            <!-- HEADER -->

            <header class="dashboard-header">

                <div class="dashboard-header-content">

                    <div class="dashboard-eyebrow">
                        YOUR PERSONAL SPACE
                    </div>

                    <h1>
                        Let's get <span>stronger,</span>
                        {{ $user->name }}.
                    </h1>

                    <p>
                        Fokus pada langkah hari ini.
                        Progres akan mengikuti.
                    </p>

                </div>

                <time
                    class="dashboard-date"
                    datetime="{{ now()->toDateString() }}"
                >
                    {{ now()->translatedFormat('d F Y') }}
                </time>

            </header>

            <!-- TODAY'S FOCUS & YOUR WEEK -->

            <div class="focus-grid">

                <!-- TODAY'S FOCUS - ORIGINAL -->

                <section
                    class="training"
                    aria-labelledby="today-heading"
                >

                    <div>

                        <div class="train-label">
                            {{ $dayNames[$todayNumber] ?? 'Hari ini' }}
                            · Today's focus
                        </div>

                        <h2 id="today-heading">

                            @if ($schedules->isEmpty())

                                Belum ada jadwal

                            @elseif ($todaySchedule)

                                {{ $workoutNames[$todaySchedule->workout_type] ?? 'Workout' }}

                            @else

                                Recovery Day.

                            @endif

                        </h2>

                        <p>

                            @if ($schedules->isEmpty())

                                Mulai perjalananmu dengan
                                mengatur jadwal latihan pertama.

                            @elseif ($todaySchedule)

                                Latihan
                                {{ $todaySchedule->workout_location === 'gym' ? 'di gym' : 'di rumah' }}.
                                Lihat rincian sesi yang sudah
                                disiapkan untukmu.

                            @else

                                Hari ini waktunya memulihkan energi.
                                Istirahat adalah bagian penting
                                dari latihan.

                            @endif

                        </p>

                    </div>

                    <div class="train-bottom">

                        <span class="context">
                            {{ $profile->workout_location === 'gym' ? 'Gym' : 'Home Workout' }}
                            · {{ $profile->workout_days_per_week }}
                            hari / minggu
                        </span>

                        <a
                            class="cta"
                            href="{{ route('workout.schedule') }}"
                        >
                            {{ $schedules->isEmpty()
                                ? 'Buat Jadwal'
                                : ($todaySchedule ? 'Lihat Sesi' : 'Buka Jadwal') }}

                            <span aria-hidden="true">↗</span>
                        </a>

                    </div>

                </section>

                <!-- YOUR WEEK - ORIGINAL -->

                <section
                    class="schedule"
                    aria-labelledby="schedule-heading"
                >

                    <div class="card-head">

                        <h2 id="schedule-heading">
                            Your week
                        </h2>

                        <a
                            class="text-link"
                            href="{{ route('workout.schedule') }}"
                        >
                            Atur jadwal ↗
                        </a>

                    </div>

                    <div class="plan-count">
                        {{ $schedules->count() }}
                        <span>hari terjadwal</span>
                    </div>

                    <p class="plan-helper">
                        Ringkasan rencana latihan minggu ini
                    </p>

                    <div
                        class="week"
                        aria-label="Rencana latihan mingguan"
                    >

                        @foreach ($dayNames as $number => $dayName)

                            @php
                                $scheduledWorkout = $schedules->get($number);
                            @endphp

                            <div
                                class="week-day {{ $number === $todayNumber ? 'current' : '' }}"
                                title="{{ $scheduledWorkout ? ($workoutNames[$scheduledWorkout->workout_type] ?? 'Workout') : 'Rest' }}"
                                aria-label="{{ $dayName }}: {{ $scheduledWorkout ? ($workoutNames[$scheduledWorkout->workout_type] ?? 'Workout') : 'Istirahat' }}{{ $number === $todayNumber ? ', hari ini' : '' }}"
                            >

                                <span class="week-name">
                                    {{ mb_substr($dayName, 0, 2) }}
                                </span>

                                <span
                                    class="week-dot {{ $scheduledWorkout ? 'planned' : '' }}"
                                    aria-hidden="true"
                                ></span>

                            </div>

                        @endforeach

                    </div>

                    <p class="week-note">
                        <span style="color:var(--lime)">●</span>
                        Latihan dijadwalkan
                        &nbsp;·&nbsp;
                        Lingkaran gelap: istirahat
                    </p>

                </section>

            </div>

            <!-- FITNESS SUMMARY -->

            <section aria-labelledby="summary-heading">

                <div class="section-header">

                    <h2 id="summary-heading">
                        At a glance
                    </h2>

                    <p>
                        Ringkasan profil fitness
                    </p>

                </div>

                <div class="summary-grid">

                    <!-- BERAT BADAN -->

                    <article class="summary-card">

                        <span class="summary-label">
                            Berat Badan
                        </span>

                        <div class="summary-value">
                            {{ number_format($latestWeight, 1, ',', '.') }}
                            <small>kg</small>
                        </div>

                        <p class="summary-description">
                            {{ $latestWeightLog
                                ? 'Dari catatan timbang terbaru'
                                : 'Dari profil fitness' }}
                        </p>

                    </article>

                    <!-- TARGET KALORI -->

                    <article class="summary-card">

                        <span class="summary-label">
                            Target Kalori
                        </span>

                        @if ($profile->age >= 18)

                            <div class="summary-value">
                                {{ number_format($calories, 0, ',', '.') }}
                                <small>kkal</small>
                            </div>

                            <p class="summary-description">
                                Estimasi kebutuhan harian
                            </p>

                        @else

                            <div class="summary-value">
                                —
                            </div>

                            <p class="summary-description">
                                Lihat panduan nutrisi
                            </p>

                        @endif

                    </article>

                    <!-- TUJUAN FITNESS -->

                    <article class="summary-card">

                        <span class="summary-label">
                            Tujuan Fitness
                        </span>

                        <div class="summary-value">
                            {{ $goalLabel }}
                        </div>

                        <p class="summary-description">

                            {{ $profile->workout_location === 'gym'
                                ? 'Gym'
                                : 'Home Workout' }}

                            · {{ $profile->workout_days_per_week }}
                            × / minggu

                        </p>

                    </article>

                </div>

            </section>

            <!-- PROGRESS AND NUTRITION -->

            <section aria-labelledby="progress-heading">

                <div class="section-header">

                    <h2 id="progress-heading">
                        Keep your momentum
                    </h2>

                    <p>
                        Langkah kecil, progres nyata
                    </p>

                </div>

                <div class="insights-grid">

                    <!-- BODY PROGRESS -->

                    <a
                        class="insight-card"
                        href="{{ route('weight-tracking.index') }}"
                    >

                        <div class="insight-header">

                            <h3>
                                Body progress
                            </h3>

                            <span
                                class="insight-link"
                                aria-hidden="true"
                            >
                                ↗
                            </span>

                        </div>

                        <div>

                            <div class="insight-value">
                                {{ number_format($latestWeight, 1, ',', '.') }}
                                <small>kg</small>
                            </div>

                            <p class="insight-description">

                                @if ($weightChange !== null)

                                    {{ $weightChange > 0 ? '+' : '' }}

                                    {{ number_format($weightChange, 2, ',', '.') }}

                                    kg dari catatan sebelumnya.

                                @else

                                    Belum ada perubahan yang
                                    dapat dibandingkan.

                                @endif

                                @if ($targetWeight !== null)

                                    Target

                                    {{ number_format($targetWeight, 1, ',', '.') }}

                                    kg.

                                @endif

                            </p>

                        </div>

                    </a>

                    <!-- DAILY NUTRITION -->

                    <a
                        class="insight-card"
                        href="{{ route('nutrition.index') }}"
                    >

                        <div class="insight-header">

                            <h3>
                                Daily nutrition
                            </h3>

                            <span
                                class="insight-link"
                                aria-hidden="true"
                            >
                                ↗
                            </span>

                        </div>

                        <div>

                            @if ($profile->age >= 18)

                                <div class="insight-value">
                                    {{ number_format($protein, 0, ',', '.') }}
                                    <small>g protein</small>
                                </div>

                                <p class="insight-description">

                                    Target harian ·

                                    {{ number_format($calories, 0, ',', '.') }}

                                    kkal. Lihat detail dan catat
                                    makananmu.

                                </p>

                            @else

                                <div class="insight-value">
                                    Nutrition
                                    <small>guide</small>
                                </div>

                                <p class="insight-description">
                                    Rekomendasi kebutuhan nutrisi
                                    dewasa tidak ditampilkan
                                    untuk pengguna di bawah
                                    18 tahun.
                                </p>

                            @endif

                        </div>

                    </a>

                </div>

                <!-- PENGINGAT TIMBANG -->

                @if ($needsWeighIn)

                    <div
                        class="weight-reminder"
                        role="note"
                    >

                        <div class="reminder-content">

                            <strong>
                                Waktunya catat berat badan.
                            </strong>

                            <p>
                                {{ !$latestWeightLog
                                    ? 'Belum ada catatan penimbangan.'
                                    : 'Terakhir dicatat '.$daysSinceLastWeighIn.' hari lalu.' }}
                            </p>

                        </div>

                        <a href="{{ route('weight-tracking.index') }}">
                            Catat sekarang ↗
                        </a>

                    </div>

                @endif

            </section>

            <!-- FOOTNOTE -->

            <p class="footnote">
                Estimasi nutrisi bersifat edukatif,
                bukan diagnosis atau saran medis individual.
                Angka progres berasal dari data
                yang kamu simpan.
            </p>

        </div>
    </main>

</body>
</html>
