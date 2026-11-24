
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#111318">
<title>Workout Session — GYM IN</title>

<link rel="icon" href="{{ asset('images/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#111318;
    --surface:#1b1e23;
    --surface2:#22262c;
    --surface3:#15181d;
    --line:#30353e;
    --text:#f4f5f5;
    --muted:#959da7;
    --lime:#b8ff3b;
    --orange:#f1b66e;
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

h1,h2,h3,p {margin-top:0}
h1,h2,h3 {font-family:'Space Grotesk',sans-serif}
a {color:inherit;text-decoration:none}
button,input {font:inherit}
button {cursor:pointer}
button:disabled {opacity:.38;cursor:not-allowed}

a:focus-visible,
button:focus-visible,
input:focus-visible,
summary:focus-visible {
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
    width:100%;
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

.topbar strong {color:#ebefed}

/* HEADER */

.page-header {margin:38px 0 26px}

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
    overflow-wrap:anywhere;
}

.subtitle {
    max-width:680px;
    margin:0;
    color:var(--muted);
    font-size:13px;
    line-height:1.8;
}

/* COMMON */

.card {
    min-width:0;
    padding:25px;
    border:1px solid var(--line);
    border-radius:15px;
    background:var(--surface);
}

.btn {
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    min-height:44px;
    padding:11px 18px;
    border:1px solid transparent;
    border-radius:9px;
    background:var(--lime);
    color:#12190e;
    font-size:12px;
    font-weight:800;
    text-align:center;
    white-space:nowrap;
}

.btn:hover:not(:disabled) {background:#d5ff94}

.btn.secondary {
    border-color:#454d55;
    background:#2b3037;
    color:#f2f4f3;
}

.btn.secondary:hover:not(:disabled) {background:#39404a}

.btn.warning {
    background:var(--orange);
    color:#21170e;
}

.btn.warning:hover:not(:disabled) {background:#ffd19b}

.btn.danger {
    border-color:#684349;
    background:#38272c;
    color:#ffc1c7;
}

.btn.danger:hover:not(:disabled) {background:#50343a}

.btn.small {
    min-height:37px;
    padding:8px 14px;
    font-size:11px;
}

.notice {
    padding:14px 17px;
    margin:0 0 18px;
    border-radius:11px;
    font-size:12px;
    line-height:1.8;
}

.notice.success {
    border:1px solid #48613e;
    background:#223024;
    color:#d6f9c7;
}

.notice.error {
    border:1px solid #70414b;
    background:#352327;
    color:#ffd0d6;
}

.notice.warning {
    border:1px solid #71583b;
    background:#332b20;
    color:#f3d9b1;
}

.status {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:27px;
    padding:5px 10px;
    border:1px solid #49663c;
    border-radius:7px;
    background:#293b25;
    color:#d0f6b9;
    font-size:10px;
    font-weight:800;
    white-space:nowrap;
}

.status.ready {
    border-color:#4a505b;
    background:#292e35;
    color:#cbd2d9;
}

.status.paused {
    border-color:#745638;
    background:#382c20;
    color:#f7c98c;
}

.muted {
    color:var(--muted);
    font-size:12px;
    line-height:1.8;
}

/* SESSION OVERVIEW */

.overview-card {
    margin-bottom:19px;
    padding:27px 29px;
    border-color:#43543a;
    background:linear-gradient(
        115deg,#242e23 0%,#1b1e23 72%
    );
}

.overview-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:20px;
}

.overview-label {
    margin-bottom:11px;
    color:#bac8b3;
    font-size:11px;
    font-weight:700;
}

.overview-title {
    margin:0 0 10px;
    font-size:21px;
    font-weight:600;
    letter-spacing:-.45px;
}

.overview-meta {
    display:flex;
    flex-wrap:wrap;
    gap:8px 19px;
    color:#afbbb0;
    font-size:12px;
}

.overview-actions {
    flex-shrink:0;
    display:flex;
    align-items:center;
    gap:9px;
}

.overview-actions form {margin:0}

.overview-divider {
    height:1px;
    margin:23px 0 19px;
    background:#40503d;
}

.progress-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:10px;
    font-size:12px;
    font-weight:700;
}

.progress-top strong {color:var(--lime)}

.progress-track {
    width:100%;
    height:8px;
    overflow:hidden;
    border-radius:999px;
    background:#3a4538;
}

.progress-fill {
    height:100%;
    border-radius:999px;
    background:var(--lime);
}

.progress-bottom {
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-top:9px;
    color:#a7b6a4;
    font-size:11px;
}

/* SESSION RESULT */

.result-card {
    margin-bottom:23px;
    padding:25px 28px;
    border-color:#47613d;
    background:var(--surface);
}

.result-heading {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:13px;
    margin-bottom:12px;
}

.result-heading h2 {
    margin:0;
    font-size:20px;
    font-weight:600;
}

.result-description {
    margin:0;
    color:#aeb8b2;
    font-size:12px;
    line-height:1.8;
}

.result-stats {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    margin-top:22px;
    padding-top:20px;
    border-top:1px solid var(--line);
}

.result-stat {
    min-width:0;
    padding:0 20px;
}

.result-stat:first-child {padding-left:0}
.result-stat:last-child {padding-right:0}

.result-stat+.result-stat {
    border-left:1px solid var(--line);
}

.result-stat-label {
    color:var(--muted);
    font-size:11px;
}

.result-stat-value {
    margin-top:7px;
    font:600 clamp(20px,2.6vw,28px)/1.25
        'Space Grotesk',sans-serif;
    letter-spacing:-.5px;
    overflow-wrap:anywhere;
}

.result-stat-value small {
    color:#b2bbb6;
    font:500 11px 'DM Sans',sans-serif;
}

/* ACTIVE WORKOUT */

.active-card {
    margin-bottom:18px;
    padding:27px 29px;
    border-color:#49613e;
    background:linear-gradient(
        115deg,#263323,#1b1e23 75%
    );
}

.active-card.paused {
    border-color:#745b3b;
    background:linear-gradient(
        115deg,#30291e,#1b1e23 75%
    );
}

.active-card .eyebrow {
    font-size:10px;
}

.active-card.paused .eyebrow {
    color:var(--orange);
}

.active-card.paused .eyebrow::before {
    background:var(--orange);
}

.active-title {
    margin:11px 0 9px;
    font-size:23px;
    font-weight:600;
    letter-spacing:-.5px;
    overflow-wrap:anywhere;
}

.active-description {
    margin:0;
    color:#b3beb0;
    font-size:12px;
    line-height:1.8;
}

.active-subhead {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    margin:17px 0;
}

.timer {
    margin:22px 0 10px;
    color:var(--lime);
    font:600 clamp(43px,7vw,62px)/1.1
        'Space Grotesk',sans-serif;
    letter-spacing:-1.5px;
    font-variant-numeric:tabular-nums;
}

.timer.paused {color:var(--orange)}

.timer-label {
    margin:0 0 20px;
    color:#bac7b2;
    font-size:12px;
}

.set-form {margin-top:20px}

.field-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
    margin:19px 0;
}

.field {min-width:0}

.field label {
    display:block;
    margin-bottom:8px;
    color:#d7dfd8;
    font-size:11px;
    font-weight:700;
}

.field input {
    display:block;
    width:100%;
    min-width:0;
    height:45px;
    padding:10px 12px;
    border:1px solid #48505a;
    border-radius:9px;
    outline:none;
    background:var(--surface3);
    color:#f2f5f2;
    font-size:12px;
}

.field input:focus {
    border-color:var(--lime);
    box-shadow:0 0 0 2px rgba(184,255,59,.09);
}

.field input::placeholder {color:#78838d}

/* END WORKOUT */

.finish-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:19px;
    margin-bottom:23px;
}

.finish-card h2 {
    margin:0 0 6px;
    font-size:17px;
    font-weight:600;
}

.finish-card p {
    margin:0;
    color:var(--muted);
    font-size:12px;
    line-height:1.7;
}

.finish-card form {flex-shrink:0}

/* EXERCISES */

.section-head {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:15px;
    margin:33px 0 17px;
}

.section-head h2 {
    margin:0;
    font-size:20px;
    font-weight:600;
    letter-spacing:-.4px;
}

.section-head p {
    margin:6px 0 0;
    color:var(--muted);
    font-size:12px;
    line-height:1.75;
}

.section-count {
    color:#a6b6a0;
    font-size:11px;
    font-weight:700;
    white-space:nowrap;
}

.exercise-list {
    display:grid;
    gap:13px;
}

.exercise-item {
    min-width:0;
    padding:20px 22px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--surface);
}

.exercise-item.current {
    border-color:#597448;
    background:linear-gradient(
        110deg,#202a20,#1b1e23 55%
    );
}

.exercise-item.changed {
    border-color:#a2d76d;
}

.exercise-top {
    display:flex;
    align-items:center;
    gap:14px;
    min-width:0;
}

.order-label {
    flex:0 0 19px;
    color:#829087;
    font-size:12px;
    font-weight:800;
    text-align:center;
}

.exercise-photo {
    display:block;
    flex-shrink:0;
    width:67px;
    height:67px;
    border-radius:10px;
    background:#303740;
    object-fit:cover;
}

.exercise-photo.placeholder {
    border:1px solid #414851;
    background:#242a30;
}

.exercise-info {
    flex:1;
    min-width:0;
}

.exercise-info h3 {
    margin:0 0 5px;
    font-size:16px;
    font-weight:600;
    line-height:1.4;
    overflow-wrap:anywhere;
}

.exercise-meta {
    color:var(--muted);
    font-size:11px;
    line-height:1.75;
}

.exercise-counter {
    flex-shrink:0;
    color:var(--lime);
    font-size:12px;
    font-weight:800;
    white-space:nowrap;
}

.order-controls {
    display:flex;
    align-items:center;
    gap:5px;
    flex-shrink:0;
    margin-left:4px;
}

.order-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:34px;
    height:34px;
    border:1px solid #47505a;
    border-radius:8px;
    background:#2a3038;
    color:#f1f3f1;
    font-size:17px;
    font-weight:700;
}

.order-btn:hover:not(:disabled) {
    border-color:var(--lime);
    background:#354429;
    color:var(--lime);
}

.locked-label {
    flex-shrink:0;
    margin-left:4px;
    color:#8f9ba3;
    font-size:10px;
    font-weight:700;
}

.set-summary {
    display:flex;
    flex-wrap:wrap;
    gap:7px;
    margin-top:17px;
    padding-top:16px;
    border-top:1px solid var(--line);
}

.set-chip {
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:7px 10px;
    border:1px solid #434a52;
    border-radius:7px;
    background:#262b31;
    color:#aeb8c0;
    font-size:11px;
}

.set-chip.done {
    border-color:#506c40;
    background:#263523;
    color:#d5f5c2;
}

/* TUTORIAL */

details.tutorial {
    margin-top:17px;
    padding-top:14px;
    border-top:1px solid var(--line);
}

details.tutorial summary {
    width:fit-content;
    color:#c9efa9;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
}

details.tutorial summary:hover {color:var(--lime)}

.tutorial-content {
    margin-top:17px;
    color:#bdc7c5;
    font-size:12px;
    line-height:1.9;
}

.tutorial-content strong {
    display:block;
    margin-bottom:6px;
    color:#e8eeea;
    font-size:12px;
}

.tutorial-content p {
    margin:0 0 15px;
    white-space:pre-line;
    overflow-wrap:anywhere;
}

.tutorial-video {
    display:block;
    width:100%;
    max-width:580px;
    aspect-ratio:16/9;
    margin:11px 0 0;
    border:1px solid #39414a;
    border-radius:10px;
    background:#000;
}

.order-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    margin-top:17px;
    padding:17px 19px;
    border:1px solid var(--line);
    border-radius:12px;
    background:var(--surface);
}

.order-message {
    color:var(--muted);
    font-size:11px;
}

/* COUNTDOWN */

.countdown-overlay {
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    background:rgba(10,13,16,.97);
}

.countdown-overlay.visible {display:flex}

.countdown-number {
    color:var(--lime);
    font:700 clamp(90px,25vw,150px)/1
        'Space Grotesk',sans-serif;
    letter-spacing:-5px;
}

/* RESPONSIVE */

@media(max-width:1050px) {
    .page {
        padding-left:25px;
        padding-right:25px;
    }
}

@media(max-width:850px) {
    .page {
        margin-left:0;
        padding:22px 24px 115px;
    }

    .topbar {display:none}
    .page-header {margin:18px 0 26px}
}

@media(max-width:680px) {
    .overview-header {
        flex-direction:column;
        align-items:flex-start;
    }

    .overview-actions {
        width:100%;
    }

    .overview-actions form,
    .overview-actions .btn {
        width:100%;
    }

    .result-stats {
        grid-template-columns:1fr;
        gap:15px;
    }

    .result-stat,
    .result-stat:first-child,
    .result-stat:last-child {
        padding:0;
    }

    .result-stat+.result-stat {
        border-left:0;
        border-top:1px solid var(--line);
        padding-top:15px;
    }

    .finish-card {
        align-items:flex-start;
        flex-direction:column;
    }

    .finish-card form,
    .finish-card .btn {
        width:100%;
    }

    .exercise-top {
        flex-wrap:wrap;
    }

    .exercise-info {
        flex-basis:calc(100% - 115px);
    }

    .exercise-counter {
        margin-left:33px;
    }

    .order-controls {
        margin-left:auto;
    }
}

@media(max-width:440px) {
    .page {padding:17px 17px 115px}

    .page-header h1 {
        font-size:31px;
        letter-spacing:-1px;
    }

    .subtitle {font-size:12px}

    .overview-card,
    .active-card,
    .result-card {
        padding:21px 19px;
    }

    .card {padding:19px}

    .overview-title {font-size:19px}
    .active-title {font-size:21px}
    .section-head h2 {font-size:18px}

    .exercise-item {padding:17px 14px}
    .exercise-top {gap:10px}
    .order-label {flex-basis:16px}

    .exercise-photo {
        width:54px;
        height:54px;
    }

    .exercise-info {
        flex-basis:calc(100% - 95px);
    }

    .exercise-info h3 {font-size:14px}

    .exercise-counter {
        margin-left:26px;
    }

    .set-chip {
        padding:6px 8px;
        font-size:10px;
    }

    .field-grid {
        grid-template-columns:1fr;
    }

    .active-card .btn,
    .finish-card .btn {
        width:100%;
    }
}

@media(max-width:350px) {
    .page {
        padding-left:12px;
        padding-right:12px;
    }

    .card,
    .overview-card,
    .active-card,
    .result-card {padding:16px}

    .exercise-item {padding:14px 11px}
    .exercise-photo {width:47px;height:47px}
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

@php
    $orderedExercises = $session->exercises
        ->sortBy([
            ['sort_order', 'asc'],
            ['id', 'asc'],
        ])
        ->values();

    $orderedSets = $orderedExercises
        ->flatMap(
            fn($exercise) => $exercise->sets
                ->sortBy('set_number')
                ->values()
        )
        ->values();

    $totalSets = $orderedSets->count();

    $completedSets = $orderedSets
        ->where('is_completed', true)
        ->count();

    $progressPercent = $totalSets > 0
        ? round($completedSets / $totalSets * 100)
        : 0;

    $isReady = $session->status === 'ready';
    $isRunning = $session->status === 'in_progress';
    $isCompleted = $session->status === 'completed';
    $isPaused = $isRunning && (bool) $session->is_paused;

    $currentIndex = $orderedSets->search(
        fn($set) => !$set->is_completed
    );

    $currentSet = $currentIndex !== false
        ? $orderedSets->get($currentIndex)
        : null;

    $previousSet = (
        $currentIndex !== false &&
        $currentIndex > 0
    )
        ? $orderedSets->get($currentIndex - 1)
        : null;

    $restEndsAt = $previousSet?->rest_ends_at;

    $isResting = (
        $isRunning &&
        $currentSet &&
        $currentSet->status === 'pending' &&
        $restEndsAt &&
        now()->lt($restEndsAt)
    );

    $currentExercise = $currentSet
        ? $orderedExercises->firstWhere(
            'id',
            $currentSet->workout_session_exercise_id
        )
        : null;

    $hasActiveSet = $orderedSets->contains(
        fn($set) => !$set->is_completed &&
            in_array(
                $set->status,
                ['running', 'logging'],
                true
            )
    );

    $allCompleted = $totalSets > 0 &&
        $completedSets === $totalSets;

    $canFinish = $isRunning &&
        !$isPaused &&
        !$hasActiveSet;

    $canReorder = ($isReady || $isRunning) && !$isPaused;

    $completedReps = (int) $orderedSets
        ->where('is_completed', true)
        ->sum('repetitions');

    $completedVolume = $orderedSets
        ->where('is_completed', true)
        ->sum(
            fn($set) =>
                (float) ($set->weight_kg ?? 0) *
                (int) ($set->repetitions ?? 0)
        );

    $durationSeconds = (int) ($session->duration_seconds ?? 0);

    $durationLabel = sprintf(
        '%02d:%02d:%02d',
        intdiv($durationSeconds, 3600),
        intdiv($durationSeconds % 3600, 60),
        $durationSeconds % 60
    );
@endphp

<main class="page">
<div class="container">

    <!-- TOP BAR -->

    <div class="topbar">
        GYM IN / <strong>Workout Session</strong>
    </div>

    <!-- HEADER -->

    <header class="page-header">

        <div class="eyebrow">
            {{ $isCompleted
                ? 'WORKOUT SUMMARY'
                : 'YOUR WORKOUT SESSION' }}
        </div>

        <h1>{{ $session->name }}</h1>

        <p class="subtitle">
            @if($isCompleted)
                Detail latihan yang sudah kamu selesaikan,
                termasuk jumlah set, hasil repetisi,
                beban, dan durasi workout.
            @else
                Selesaikan setiap set secara berurutan.
                Kamu dapat mengatur posisi gerakan
                yang belum dikerjakan.
            @endif
        </p>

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

    <!-- SESSION OVERVIEW + PROGRESS -->

    <section class="overview-card card">

        <div class="overview-header">

            <div>

                <div class="overview-label">
                    STATUS LATIHAN
                </div>

                <div style="margin-bottom:13px">

                    <span class="status {{ $isReady
                        ? 'ready'
                        : ($isPaused ? 'paused' : '') }}">

                        @if($isReady)
                            BELUM DIMULAI
                        @elseif($isPaused)
                            DIJEDA
                        @elseif($isRunning)
                            BERJALAN
                        @elseif($isCompleted)
                            SELESAI
                        @else
                            {{ strtoupper($session->status) }}
                        @endif

                    </span>

                </div>

                <div class="overview-meta">

                    <span>
                        {{ $orderedExercises->count() }}
                        Gerakan
                    </span>

                    <span>
                        {{ $totalSets }}
                        Set
                    </span>

                    <span>
                        {{ $session->workout_location === 'gym'
                            ? 'Gym'
                            : 'Home Workout' }}
                    </span>

                </div>

            </div>

            <div class="overview-actions">

                @if($isReady)

                    <form
                        id="start-workout-form"
                        method="POST"
                        action="{{ route(
                            'workout.sessions.start',
                            $session
                        ) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            id="start-workout-button"
                            type="submit"
                            class="btn"
                        >
                            Mulai Workout
                        </button>
                    </form>

                @elseif($isRunning)

                    @if($isPaused)

                        <form
                            method="POST"
                            action="{{ route(
                                'workout.sessions.resume',
                                $session
                            ) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn warning">
                                Resume Workout
                            </button>
                        </form>

                    @else

                        <form
                            method="POST"
                            action="{{ route(
                                'workout.sessions.pause',
                                $session
                            ) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn secondary">
                                Pause Workout
                            </button>
                        </form>

                    @endif

                @endif

            </div>

        </div>

        <div class="overview-divider"></div>

        <div class="progress-top">

            <span>Progres Workout</span>

            <strong>
                {{ $completedSets }}/{{ $totalSets }} Set
            </strong>

        </div>

        <div
            class="progress-track"
            role="progressbar"
            aria-label="Progres workout"
            aria-valuenow="{{ $progressPercent }}"
            aria-valuemin="0"
            aria-valuemax="100"
        >
            <div
                class="progress-fill"
                style="width:{{ $progressPercent }}%"
            ></div>
        </div>

        <div class="progress-bottom">

            <span>
                {{ $progressPercent }}% selesai
            </span>

            <span>
                {{ $totalSets - $completedSets }}
                set tersisa
            </span>

        </div>

    </section>

    <!-- COMPLETED WORKOUT SUMMARY -->

    @if($isCompleted)

        <section class="result-card card">

            <div class="result-heading">

                <span class="status">SELESAI</span>

                <h2>
                    Workout Berhasil Dicatat
                </h2>

            </div>

            <p class="result-description">
                @if($allCompleted)
                    Seluruh set latihan berhasil diselesaikan.
                @else
                    Sesi diakhiri dengan progres parsial.
                    Set yang telah dicatat tetap tersimpan.
                @endif
            </p>

            <div class="result-stats">

                <div class="result-stat">

                    <div class="result-stat-label">
                        Set Selesai
                    </div>

                    <div class="result-stat-value">
                        {{ $completedSets }}/{{ $totalSets }}
                    </div>

                </div>

                <div class="result-stat">

                    <div class="result-stat-label">
                        Total Repetisi
                    </div>

                    <div class="result-stat-value">
                        {{ number_format(
                            $completedReps,
                            0, ',', '.'
                        ) }}
                    </div>

                </div>

                <div class="result-stat">

                    <div class="result-stat-label">
                        Durasi Aktif
                    </div>

                    <div class="result-stat-value">
                        {{ $durationLabel }}
                    </div>

                </div>

            </div>

        </section>

    @elseif($isReady)

        <!-- BEFORE WORKOUT -->

        <section class="active-card card">

            <div class="eyebrow">
                PERSIAPAN
            </div>

            <h2 class="active-title">
                Siap Latihan?
            </h2>

            <p class="active-description">
                Periksa urutan gerakan dan tutorial terlebih dahulu.
                Tekan Mulai Workout ketika siap.
                Countdown tiga detik akan berjalan
                sebelum sesi dimulai.
            </p>

        </section>

    @elseif($isPaused)

        <!-- PAUSED -->

        <section class="active-card card paused">

            <div class="eyebrow">
                WORKOUT PAUSED
            </div>

            <h2 class="active-title">
                Latihan Dijeda
            </h2>

            @if($currentSet && $currentSet->status === 'running')

                <div
                    id="set-stopwatch"
                    class="timer paused"
                    data-started-at="{{ $currentSet->started_at?->toIso8601String() }}"
                    data-is-paused="1"
                    data-paused-at="{{ $session->paused_at?->toIso8601String() }}"
                >00:00</div>

                <p class="timer-label">
                    Stopwatch set berhenti sementara.
                </p>

            @endif

            @if($isResting)

                <div
                    id="rest-countdown"
                    class="timer paused"
                    data-rest-ends="{{ $restEndsAt->toIso8601String() }}"
                >02:00</div>

                <p class="timer-label">
                    Istirahat tetap berjalan saat Pause.
                </p>

            @endif

            <p class="active-description">
                Tekan Resume Workout untuk melanjutkan.
                Pencatatan set dan pengubahan urutan gerakan
                terkunci selama sesi dijeda.
            </p>

        </section>

    @elseif($isRunning && $currentSet)

        <!-- ACTIVE SET -->

        <section class="active-card card">

            <div class="eyebrow">
                GERAKAN AKTIF
            </div>

            <h2 class="active-title">
                {{ $currentExercise?->exercise_name
                    ?? 'Gerakan Latihan' }}
            </h2>

            <div class="active-subhead">

                <span class="muted">
                    Set {{ $currentSet->set_number }}
                    dari
                    {{ $currentExercise?->sets->count() ?? 0 }}
                </span>

                <span class="status">

                    @if($currentSet->status === 'pending')

                        {{ $isResting
                            ? 'ISTIRAHAT'
                            : 'SIAP' }}

                    @elseif($currentSet->status === 'running')
                        BERJALAN

                    @elseif($currentSet->status === 'logging')
                        CATAT HASIL

                    @else
                        {{ strtoupper($currentSet->status) }}
                    @endif

                </span>

            </div>

            @if($currentSet->status === 'pending')

                @if($isResting)

                    <div
                        id="rest-countdown"
                        class="timer"
                        data-rest-ends="{{ $restEndsAt->toIso8601String() }}"
                    >02:00</div>

                    <p
                        id="rest-message"
                        class="timer-label"
                    >
                        Istirahat wajib 120 detik.
                    </p>

                @else

                    <p class="active-description">
                        Tekan Mulai Set ketika siap.
                    </p>

                @endif

                <form
                    method="POST"
                    class="set-form"
                    action="{{ route(
                        'workout.sessions.sets.start',
                        [
                            'session' => $session->id,
                            'set' => $currentSet->id
                        ]
                    ) }}"
                >
                    @csrf

                    <button
                        id="start-set-button"
                        type="submit"
                        class="btn"
                        @disabled($isResting)
                    >
                        Mulai Set {{ $currentSet->set_number }}
                    </button>
                </form>

            @elseif($currentSet->status === 'running')

                <div
                    id="set-stopwatch"
                    class="timer"
                    data-started-at="{{ $currentSet->started_at?->toIso8601String() }}"
                    data-is-paused="0"
                    data-paused-at=""
                >00:00</div>

                <p class="timer-label">
                    Durasi set berjalan
                </p>

                <form
                    method="POST"
                    action="{{ route(
                        'workout.sessions.sets.finish',
                        [
                            'session' => $session->id,
                            'set' => $currentSet->id
                        ]
                    ) }}"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn warning">
                        Selesaikan Set
                    </button>
                </form>

            @elseif($currentSet->status === 'logging')

                <p class="active-description">
                    Durasi set:

                    <strong style="color:var(--lime)">
                        {{ sprintf(
                            '%02d:%02d',
                            intdiv(
                                (int) $currentSet->duration_seconds,
                                60
                            ),
                            (int) $currentSet->duration_seconds % 60
                        ) }}
                    </strong>
                </p>

                <form
                    method="POST"
                    class="set-form"
                    action="{{ route(
                        'workout.sessions.sets.result',
                        [
                            'session' => $session->id,
                            'set' => $currentSet->id
                        ]
                    ) }}"
                >
                    @csrf
                    @method('PATCH')

                    <div class="field-grid">

                        <div class="field">

                            <label for="repetitions">
                                Repetisi
                            </label>

                            <input
                                id="repetitions"
                                name="repetitions"
                                type="number"
                                min="1"
                                max="1000"
                                step="1"
                                required
                                value="{{ old(
                                    'repetitions',
                                    $currentSet->repetitions
                                ) }}"
                                placeholder="Contoh: 12"
                            >

                        </div>

                        <div class="field">

                            <label for="weight_kg">
                                Beban (kg)
                            </label>

                            <input
                                id="weight_kg"
                                name="weight_kg"
                                type="number"
                                min="0"
                                max="99999"
                                step="0.01"
                                value="{{ old(
                                    'weight_kg',
                                    $currentSet->weight_kg
                                ) }}"
                                placeholder="Contoh: 20"
                            >

                        </div>

                    </div>

                    <button type="submit" class="btn">
                        Simpan Hasil Set
                    </button>

                </form>

            @endif

        </section>

    @elseif($isRunning && $allCompleted)

        <section class="active-card card">

            <div class="eyebrow">
                ALL SETS COMPLETED
            </div>

            <h2 class="active-title">
                Semua Set Selesai!
            </h2>

            <p class="active-description">
                {{ $completedSets }} set berhasil dicatat.
                Akhiri workout untuk menyimpan durasi
                dan menyelesaikan sesi latihan.
            </p>

        </section>

    @endif

    <!-- FINISH SESSION -->

    @if($isRunning && $canFinish)

        <section class="finish-card card">

            <div>

                <h2>
                    {{ $allCompleted
                        ? 'Selesaikan Workout'
                        : 'Berhenti Lebih Awal?' }}
                </h2>

                <p>
                    Hasil set yang sudah dicatat
                    tetap tersimpan.
                </p>

            </div>

            <form
                method="POST"
                action="{{ route(
                    'workout.sessions.finish',
                    $session
                ) }}"
                onsubmit="return confirm('Yakin ingin mengakhiri Workout?')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $allCompleted ? '' : 'danger' }}"
                >
                    {{ $allCompleted
                        ? 'Selesaikan Workout'
                        : 'Akhiri Lebih Awal' }}
                </button>

            </form>

        </section>

    @endif

    <!-- EXERCISE LIST -->

    <section aria-labelledby="exercise-heading">

        <div class="section-head">

            <div>

                <h2 id="exercise-heading">
                    {{ $isCompleted
                        ? 'Detail Gerakan'
                        : 'Urutan Gerakan' }}
                </h2>

                <p>
                    @if($isCompleted)
                        Hasil setiap set dan tutorial
                        dari gerakan yang sudah dijalankan.
                    @else
                        Gunakan tombol naik/turun untuk
                        mengubah urutan gerakan yang belum dimulai.
                    @endif
                </p>

            </div>

            <span class="section-count">
                {{ $orderedExercises->count() }}
                Gerakan
            </span>

        </div>

        <form
            id="reorder-form"
            method="POST"
            action="{{ route(
                'workout.sessions.reorder',
                $session
            ) }}"
        >
            @csrf
            @method('PATCH')

            <div id="exercise-list" class="exercise-list">

                @forelse($orderedExercises as $sessionExercise)

                    @php
                        $exerciseSets = $sessionExercise->sets
                            ->sortBy('set_number')
                            ->values();

                        $exerciseDone = $exerciseSets
                            ->where('is_completed', true)
                            ->count();

                        $isCurrentExercise = $currentSet &&
                            (int) $currentSet->workout_session_exercise_id ===
                            (int) $sessionExercise->id;

                        $exercise = $sessionExercise->exercise;

                        $hasStartedSet = $exerciseSets->contains(
                            fn($set) =>
                                $set->is_completed ||
                                $set->started_at !== null ||
                                $set->completed_at !== null ||
                                $set->status !== 'pending'
                        );

                        $isLocked =
                            !$canReorder || $hasStartedSet;
                    @endphp

                    <article
                        class="exercise-item {{ $isCurrentExercise && $isRunning ? 'current' : '' }}"
                        data-exercise-id="{{ $sessionExercise->id }}"
                        data-locked="{{ $isLocked ? '1' : '0' }}"
                    >

                        <input
                            type="hidden"
                            name="exercise_ids[]"
                            value="{{ $sessionExercise->id }}"
                        >

                        <div class="exercise-top">

                            <span class="order-label">
                                {{ $loop->iteration }}
                            </span>

                            @if($exercise?->image_path)

                                <img
                                    class="exercise-photo"
                                    src="{{ asset(
                                        'storage/' . $exercise->image_path
                                    ) }}"
                                    alt="{{ $sessionExercise->exercise_name }}"
                                    loading="lazy"
                                >

                            @else

                                <div
                                    class="exercise-photo placeholder"
                                    aria-label="Tidak ada foto gerakan"
                                ></div>

                            @endif

                            <div class="exercise-info">

                                <h3>
                                    {{ $sessionExercise->exercise_name }}
                                </h3>

                                <div class="exercise-meta">
                                    {{ $exerciseSets->count() }}
                                    Set

                                    ·

                                    {{ $exercise?->equipment ?: 'Tanpa alat' }}
                                </div>

                            </div>

                            <span class="exercise-counter">
                                {{ $exerciseDone }}/{{ $exerciseSets->count() }}
                            </span>

                            @if($canReorder && !$isLocked)

                                <div class="order-controls">

                                    <button
                                        class="order-btn move-up"
                                        type="button"
                                        aria-label="Naikkan urutan {{ $sessionExercise->exercise_name }}"
                                        title="Naik"
                                    >
                                        ↑
                                    </button>

                                    <button
                                        class="order-btn move-down"
                                        type="button"
                                        aria-label="Turunkan urutan {{ $sessionExercise->exercise_name }}"
                                        title="Turun"
                                    >
                                        ↓
                                    </button>

                                </div>

                            @else

                                <span
                                    class="locked-label"
                                    title="Urutan terkunci"
                                >
                                    Terkunci
                                </span>

                            @endif

                        </div>

                        <!-- SET RESULTS -->

                        <div class="set-summary">

                            @foreach($exerciseSets as $set)

                                <span class="set-chip {{ $set->is_completed ? 'done' : '' }}">

                                    @if($set->is_completed)

                                        Set {{ $set->set_number }}

                                        ·

                                        {{ $set->repetitions }} reps

                                        @if($set->weight_kg !== null)

                                            ·

                                            {{ number_format(
                                                (float) $set->weight_kg,
                                                2, ',', '.'
                                            ) }}
                                            kg

                                        @endif

                                    @else

                                        Set {{ $set->set_number }}
                                        · Belum selesai

                                    @endif

                                </span>

                            @endforeach

                        </div>

                        <!-- TUTORIAL -->

                        @if($exercise)

                            <details class="tutorial">

                                <summary>
                                    Lihat Tutorial Gerakan
                                </summary>

                                <div class="tutorial-content">

                                    @if($exercise->description)
                                        <strong>Deskripsi</strong>
                                        <p>{{ $exercise->description }}</p>
                                    @endif

                                    @if($exercise->instructions)
                                        <strong>Cara Melakukan</strong>
                                        <p>{{ $exercise->instructions }}</p>
                                    @endif

                                    @if($exercise->equipment)
                                        <strong>Peralatan</strong>
                                        <p>{{ $exercise->equipment }}</p>
                                    @endif

                                    @if($exercise->video_path)

                                        <strong>Video Tutorial</strong>

                                        <video
                                            class="tutorial-video"
                                            controls
                                            preload="none"
                                            playsinline
                                        >
                                            <source
                                                src="{{ asset(
                                                    'storage/' . $exercise->video_path
                                                ) }}"
                                                type="video/mp4"
                                            >
                                            Browser tidak mendukung video.
                                        </video>

                                    @endif

                                </div>

                            </details>

                        @endif

                    </article>

                @empty

                    <div class="notice warning">
                        Belum ada gerakan dalam sesi latihan.
                    </div>

                @endforelse

            </div>

            @if($canReorder && $orderedExercises->count() > 1)

                <div class="order-footer">

                    <span
                        id="reorder-message"
                        class="order-message"
                        role="status"
                    >
                        Urutan belum diubah.
                    </span>

                    <button
                        id="save-order-button"
                        type="submit"
                        class="btn small"
                        disabled
                    >
                        Simpan Urutan
                    </button>

                </div>

            @endif

        </form>

    </section>

</div>
</main>

<!-- START COUNTDOWN -->

@if($isReady)

    <div
        id="countdown-overlay"
        class="countdown-overlay"
        aria-live="assertive"
    >

        <div class="eyebrow">
            GET READY
        </div>

        <div
            id="countdown-number"
            class="countdown-number"
        >
            3
        </div>

        <p class="muted">
            Workout akan segera dimulai
        </p>

    </div>

@endif

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* TIMER FORMAT */

    function formatTime(seconds) {

        seconds = Math.max(
            0,
            Math.floor(seconds)
        );

        const minutes = String(
            Math.floor(seconds / 60)
        ).padStart(2, '0');

        const remainingSeconds = String(
            seconds % 60
        ).padStart(2, '0');

        return `${minutes}:${remainingSeconds}`;
    }

    /* START WORKOUT COUNTDOWN */

    const workoutForm =
        document.getElementById('start-workout-form');

    const workoutButton =
        document.getElementById('start-workout-button');

    const overlay =
        document.getElementById('countdown-overlay');

    const countdownNumber =
        document.getElementById('countdown-number');

    let countdownRunning = false;

    if (
        workoutForm &&
        workoutButton &&
        overlay &&
        countdownNumber
    ) {

        workoutForm.addEventListener('submit', function (event) {

            event.preventDefault();

            if (countdownRunning) {
                return;
            }

            countdownRunning = true;
            workoutButton.disabled = true;
            overlay.classList.add('visible');

            let remaining = 3;

            countdownNumber.textContent = remaining;

            const interval = setInterval(function () {

                remaining--;

                if (remaining > 0) {

                    countdownNumber.textContent = remaining;
                    return;
                }

                clearInterval(interval);

                countdownNumber.textContent = 'GO!';

                HTMLFormElement.prototype.submit.call(
                    workoutForm
                );

            }, 1000);

        });

    }

    /* SET STOPWATCH */

    const stopwatch =
        document.getElementById('set-stopwatch');

    function updateStopwatch() {

        if (!stopwatch) return;

        const startedAt = stopwatch.dataset.startedAt;

        if (!startedAt) return;

        const start = new Date(startedAt).getTime();

        const isPaused =
            stopwatch.dataset.isPaused === '1';

        const pausedAt =
            stopwatch.dataset.pausedAt;

        let end = Date.now();

        if (isPaused && pausedAt) {
            end = new Date(pausedAt).getTime();
        }

        if (
            !Number.isFinite(start) ||
            !Number.isFinite(end)
        ) {
            return;
        }

        stopwatch.textContent = formatTime(
            (end - start) / 1000
        );
    }

    /* REST TIMER */

    const restTimer =
        document.getElementById('rest-countdown');

    const startSetButton =
        document.getElementById('start-set-button');

    const restMessage =
        document.getElementById('rest-message');

    function updateRestTimer() {

        if (!restTimer) return;

        const restEndsAt =
            restTimer.dataset.restEnds;

        if (!restEndsAt) return;

        const end = new Date(restEndsAt).getTime();

        if (!Number.isFinite(end)) return;

        const remaining = Math.max(
            0,
            Math.ceil((end - Date.now()) / 1000)
        );

        restTimer.textContent = formatTime(remaining);

        if (remaining === 0) {

            if (startSetButton) {
                startSetButton.disabled = false;
            }

            if (restMessage) {
                restMessage.textContent =
                    'Istirahat selesai. Kamu bisa memulai set berikutnya.';
            }

        }

    }

    /* EXERCISE REORDER */

    const exerciseList =
        document.getElementById('exercise-list');

    const reorderForm =
        document.getElementById('reorder-form');

    const saveOrderButton =
        document.getElementById('save-order-button');

    const reorderMessage =
        document.getElementById('reorder-message');

    if (exerciseList && reorderForm) {

        const originalOrder = Array.from(
            exerciseList.querySelectorAll('.exercise-item')
        ).map(item => item.dataset.exerciseId);

        function getItems() {
            return Array.from(
                exerciseList.querySelectorAll('.exercise-item')
            );
        }

        function updateOrderControls() {

            const items = getItems();

            items.forEach(function (item, index) {

                const label =
                    item.querySelector('.order-label');

                if (label) {
                    label.textContent = index + 1;
                }

                const upButton =
                    item.querySelector('.move-up');

                const downButton =
                    item.querySelector('.move-down');

                if (!upButton || !downButton) return;

                const previousItem = items[index - 1];
                const nextItem = items[index + 1];

                upButton.disabled =
                    !previousItem ||
                    previousItem.dataset.locked === '1';

                downButton.disabled =
                    !nextItem ||
                    nextItem.dataset.locked === '1';
            });

            const currentOrder = items.map(
                item => item.dataset.exerciseId
            );

            const hasChanges = currentOrder.some(
                (id, index) =>
                    id !== originalOrder[index]
            );

            if (saveOrderButton) {
                saveOrderButton.disabled = !hasChanges;
            }

            if (reorderMessage) {

                reorderMessage.textContent = hasChanges
                    ? 'Urutan berubah. Tekan Simpan Urutan.'
                    : 'Urutan belum diubah.';

            }

            items.forEach(function (item, index) {

                item.classList.toggle(
                    'changed',
                    item.dataset.exerciseId !==
                        originalOrder[index]
                );

            });

        }

        exerciseList.addEventListener('click', function (event) {

            const button =
                event.target.closest('.order-btn');

            if (!button || button.disabled) return;

            const item =
                button.closest('.exercise-item');

            if (!item || item.dataset.locked === '1') {
                return;
            }

            const items = getItems();

            const currentIndex = items.indexOf(item);

            const isUp =
                button.classList.contains('move-up');

            const targetIndex =
                currentIndex + (isUp ? -1 : 1);

            const target = items[targetIndex];

            if (
                !target ||
                target.dataset.locked === '1'
            ) {
                return;
            }

            if (isUp) {
                exerciseList.insertBefore(item, target);
            } else {
                exerciseList.insertBefore(target, item);
            }

            updateOrderControls();

        });

        reorderForm.addEventListener('submit', function (event) {

            const items = getItems();

            const currentOrder = items.map(
                item => item.dataset.exerciseId
            );

            const hasChanges = currentOrder.some(
                (id, index) =>
                    id !== originalOrder[index]
            );

            if (!hasChanges) {
                event.preventDefault();
                return;
            }

            if (saveOrderButton) {

                saveOrderButton.disabled = true;

                saveOrderButton.textContent =
                    'Menyimpan...';

            }

        });

        updateOrderControls();

    }

    /* RUN TIMERS */

    function updateTimers() {
        updateStopwatch();
        updateRestTimer();
    }

    updateTimers();

    if (stopwatch || restTimer) {
        setInterval(updateTimers, 1000);
    }

});
</script>

</body>
</html>
