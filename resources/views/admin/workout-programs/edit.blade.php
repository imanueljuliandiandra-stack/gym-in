
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">
    <title>Edit Workout Program | GYM IN Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-alt: #242830;
            --border: #30343d;
            --text: #f5f7f8;
            --muted: #9ba3af;
            --green: #b8ff3b;
            --red: #ff7272;
            --yellow: #ffc66d;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font: 13px/1.6 'Inter', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 2px;
        }

        [hidden] {
            display: none !important;
        }

        /* LAYOUT */

        .main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            padding: 35px clamp(24px, 4vw, 55px) 75px;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
        }

        .form-container {
            max-width: 960px;
        }

        /* HEADER */

        .header {
            padding-bottom: 25px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border);
        }

        .eyebrow {
            margin-bottom: 10px;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 600;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .subtitle {
            max-width: 680px;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .subtitle strong {
            color: var(--text);
        }

        /* NOTIFIKASI */

        .alert {
            margin-bottom: 16px;
            padding: 13px 16px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        .alert-info {
            border-color: #465b30;
            background: #20291e;
            color: #d2eeae;
        }

        .alert ul {
            margin: 6px 0 0;
            padding-left: 19px;
        }

        .alert strong {
            font-weight: 700;
        }

        /* PANEL */

        .panel {
            margin-bottom: 15px;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .panel-heading {
            margin-bottom: 21px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .panel-heading h2 {
            margin: 0 0 5px;
            font-size: 17px;
            font-weight: 600;
        }

        .panel-description {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label,
        .exercise-row label {
            display: block;
            margin-bottom: 7px;
            color: #e4e8eb;
            font-size: 11px;
            font-weight: 600;
        }

        .required {
            color: var(--green);
        }

        .field input,
        .field select,
        .field textarea,
        .exercise-row input,
        .exercise-row select {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #3c424b;
            border-radius: 8px;
            outline: none;
            background: #13161b;
            color: var(--text);
            font-size: 12px;
            transition: border-color .2s;
        }

        .field textarea {
            min-height: 90px;
            resize: vertical;
            line-height: 1.7;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus,
        .exercise-row input:focus,
        .exercise-row select:focus {
            border-color: var(--green);
        }

        .field input:disabled {
            background: #20242b;
            color: #b6bdc6;
            cursor: not-allowed;
        }

        input::placeholder,
        textarea::placeholder {
            color: #79818b;
        }

        select option {
            background: var(--surface);
            color: var(--text);
        }

        .field-error {
            margin-top: 6px;
            color: #ff9ba7;
            font-size: 11px;
        }

        .hint {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* STATUS */

        .status-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 6px;
        }

        .status-text {
            font-size: 11px;
            font-weight: 700;
        }

        .status-active {
            color: var(--green);
        }

        .status-draft {
            color: var(--yellow);
        }

        .status-note {
            margin: 0;
            color: #b7c2b1;
            font-size: 11px;
        }

        /* SESI */

        .session-card {
            margin-bottom: 13px;
            padding: 19px;
            border: 1px solid #373d46;
            border-radius: 10px;
            background: #171a20;
        }

        .session-card:last-child {
            margin-bottom: 0;
        }

        .session-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 17px;
        }

        .session-title {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .session-type {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
        }

        .session-name-field {
            margin-bottom: 16px;
        }

        .exercise-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 11px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .exercise-section-title {
            margin: 0;
            font-size: 12px;
            font-weight: 700;
        }

        .exercise-count {
            color: var(--muted);
            font-size: 10px;
        }

        /* BARIS GERAKAN */

        .exercise-row {
            display: grid;
            grid-template-columns:
                minmax(150px, 2fr)
                minmax(55px, .55fr)
                minmax(85px, .8fr)
                minmax(85px, .85fr)
                auto;
            align-items: end;
            gap: 9px;
            margin-bottom: 9px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #20242b;
        }

        .exercise-row > div {
            min-width: 0;
        }

        .exercise-row input,
        .exercise-row select {
            min-height: 38px;
            padding: 9px;
            font-size: 11px;
        }

        .exercise-row label {
            font-size: 10px;
        }

        /* AKSI GERAKAN */

        .exercise-actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .move-button,
        .remove-button {
            min-height: 38px;
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .move-button {
            min-width: 34px;
            border: 1px solid #4b515a;
            background: #30343d;
            color: var(--text);
        }

        .move-button:hover:not(:disabled) {
            background: #404650;
        }

        .move-button:disabled {
            opacity: .3;
            cursor: not-allowed;
        }

        .remove-button {
            border: 1px solid #743d43;
            background: #352126;
            color: var(--red);
        }

        .remove-button:hover {
            background: #492930;
        }

        .add-exercise {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            margin-top: 4px;
            padding: 9px 13px;
            border: 1px solid #465b30;
            border-radius: 7px;
            background: #273221;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .add-exercise:hover:not(:disabled) {
            background: #35442b;
        }

        .add-exercise:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .empty-note {
            padding: 18px;
            border: 1px dashed var(--border);
            border-radius: 9px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        /* TOMBOL UTAMA */

        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 23px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .btn-primary {
            background: var(--green);
            color: #141b0d;
        }

        .btn-primary:hover:not(:disabled) {
            background: #d1ff8e;
        }

        .btn-primary:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .btn-secondary {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .btn-secondary:hover {
            background: #383e47;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .exercise-row {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .exercise-choice,
            .exercise-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 850px) {
            .main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .field.full {
                grid-column: auto;
            }

            .panel {
                padding: 18px;
            }

            .session-card {
                padding: 15px;
            }

            .exercise-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .exercise-choice,
            .exercise-actions {
                grid-column: 1 / -1;
            }

            .actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 430px) {
            .main {
                padding: 20px 16px 110px;
            }

            .header h1 {
                font-size: 29px;
            }

            .panel {
                padding: 16px;
            }

            .session-card {
                padding: 12px;
            }

            .exercise-row {
                padding: 10px;
            }
        }

        @media (max-width: 350px) {
            .exercise-row {
                grid-template-columns: 1fr;
            }

            .exercise-choice,
            .exercise-actions {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>

    <x-admin-navigation />

    @php
        /*
         * Data sesi dan gerakan tersimpan.
         * Urutan sesi dan gerakan dipertahankan.
         */
        $savedDays = $workoutProgram->days
            ->sortBy('session_order')
            ->values()
            ->map(function ($day) {
                return [
                    'workout_type' => $day->workout_type,
                    'name' => $day->name ?? '',
                    'exercises' => $day->exercises
                        ->sortBy('sort_order')
                        ->values()
                        ->map(function ($item) {
                            return [
                                'exercise_id' => $item->exercise_id,
                                'sets' => $item->sets,
                                'repetitions' => $item->repetitions,
                                'rest_seconds' => $item->rest_seconds,
                            ];
                        })
                        ->all(),
                ];
            })
            ->all();

        $exerciseOptions = $exercises
            ->map(function ($exercise) {
                return [
                    'id' => $exercise->id,
                    'name' => $exercise->name,
                    'location' => $exercise->workout_location,
                ];
            })
            ->values()
            ->all();
    @endphp

    <main class="main">
        <div class="container">

            <!-- HEADER -->

            <header class="header">
                <div class="eyebrow">
                    GYM IN / ADMIN
                </div>

                <h1>Edit Workout Program</h1>

                <p class="subtitle">
                    Perbarui informasi dan susunan latihan
                    <strong>{{ $workoutProgram->name }}</strong>.
                </p>
            </header>

            <div class="form-container">

                <!-- VALIDASI LARAVEL -->

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Periksa kembali data program.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- STATUS PROGRAM -->

                <div class="alert alert-info">
                    <div class="status-info">
                        <strong>Status Program:</strong>

                        <span class="status-text {{ $workoutProgram->is_active ? 'status-active' : 'status-draft' }}">
                            {{ $workoutProgram->is_active ? 'AKTIF' : 'DRAFT / NONAKTIF' }}
                        </span>
                    </div>

                    <p class="status-note">
                        Perubahan template berlaku untuk penggunaan
                        berikutnya. Riwayat latihan pengguna
                        tidak diubah melalui halaman ini.
                    </p>
                </div>

                <!-- PESAN VALIDASI JAVASCRIPT -->

                <div
                    id="formMessage"
                    class="alert alert-error"
                    role="alert"
                    aria-live="assertive"
                    hidden
                ></div>

                <!-- FORM -->

                <form
                    method="POST"
                    action="{{ route('admin.workout-programs.update', $workoutProgram) }}"
                    id="programForm"
                >
                    @csrf
                    @method('PUT')

                    <!-- INFORMASI PROGRAM -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Informasi Program</h2>
                            <p class="panel-description">
                                Nama dan deskripsi dapat diedit.
                                Lokasi serta frekuensi tetap.
                            </p>
                        </div>

                        <div class="form-grid">

                            <div class="field full">
                                <label for="name">
                                    Nama Program
                                    <span class="required">*</span>
                                </label>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    maxlength="150"
                                    value="{{ old('name', $workoutProgram->name) }}"
                                    placeholder="Contoh: Gym Pemula 3 Hari"
                                    required
                                >

                                @error('name')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field full">
                                <label for="description">
                                    Deskripsi Program
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    placeholder="Jelaskan tujuan dan manfaat program..."
                                >{{ old('description', $workoutProgram->description) }}</textarea>

                                @error('description')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="locationDisplay">
                                    Lokasi Latihan
                                </label>

                                <input
                                    id="locationDisplay"
                                    type="text"
                                    value="{{ $workoutProgram->workout_location === 'gym' ? 'Gym' : 'Home Workout' }}"
                                    disabled
                                >

                                <input
                                    type="hidden"
                                    name="workout_location"
                                    value="{{ $workoutProgram->workout_location }}"
                                >

                                <p class="hint">
                                    Lokasi tidak dapat diubah.
                                </p>
                            </div>

                            <div class="field">
                                <label for="frequencyDisplay">
                                    Frekuensi Latihan
                                </label>

                                <input
                                    id="frequencyDisplay"
                                    type="text"
                                    value="{{ $workoutProgram->days_per_week }} Hari / Minggu"
                                    disabled
                                >

                                <input
                                    type="hidden"
                                    name="days_per_week"
                                    value="{{ $workoutProgram->days_per_week }}"
                                >

                                <p class="hint">
                                    Frekuensi mengikuti template awal.
                                </p>
                            </div>

                        </div>
                    </section>

                    <!-- SESI LATIHAN -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Susunan Sesi Latihan</h2>

                            <p class="panel-description">
                                Atur nama sesi, gerakan, set, repetisi,
                                waktu istirahat, serta urutan gerakan.
                            </p>
                        </div>

                        <div id="sessionContainer"></div>

                        <div
                            id="noExercisesNote"
                            class="empty-note"
                            hidden
                        >
                            Belum ada gerakan Published yang sesuai
                            dengan lokasi program ini.
                            Periksa Katalog Gerakan Admin.
                        </div>
                    </section>

                    <!-- AKSI -->

                    <div class="actions">
                        <a
                            href="{{ route('admin.workout-programs.index') }}"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="saveProgram"
                        >
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </main>

    <script>
        'use strict';

        // DATA LARAVEL

        const exercises = {{ Illuminate\Support\Js::from($exerciseOptions) }};
        const savedDays = {{ Illuminate\Support\Js::from($savedDays) }};
        const oldDays = {{ Illuminate\Support\Js::from(old('days', [])) }};
        const hasOldDays = {{ Illuminate\Support\Js::from(old('days') !== null) }};
        const programLocation = {{ Illuminate\Support\Js::from($workoutProgram->workout_location) }};
        const daysPerWeek = {{ Illuminate\Support\Js::from((int) $workoutProgram->days_per_week) }};

        const templates = {
            3: ['full_body', 'full_body', 'full_body'],
            5: ['push', 'pull', 'legs', 'upper', 'lower'],
            6: ['push', 'pull', 'legs', 'push', 'pull', 'legs']
        };

        const labels = {
            full_body: 'Full Body',
            push: 'Push',
            pull: 'Pull',
            legs: 'Legs',
            upper: 'Upper Body',
            lower: 'Lower Body'
        };

        const sessionContainer =
            document.getElementById('sessionContainer');

        const noExercisesNote =
            document.getElementById('noExercisesNote');

        const saveButton =
            document.getElementById('saveProgram');

        const programForm =
            document.getElementById('programForm');

        const formMessage =
            document.getElementById('formMessage');

        let sessions = [];

        // PESAN VALIDASI TANPA ALERT BROWSER

        function showMessage(message) {
            formMessage.textContent = message;
            formMessage.hidden = false;

            formMessage.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        function hideMessage() {
            formMessage.textContent = '';
            formMessage.hidden = true;
        }

        // GERAKAN SESUAI LOKASI

        function availableExercises() {
            return exercises.filter(exercise => {
                return exercise.location === programLocation ||
                       exercise.location === 'both';
            });
        }

        // MEMBUAT ELEMEN

        function makeElement(tag, className = '', text = '') {
            const element = document.createElement(tag);

            if (className) {
                element.className = className;
            }

            if (text) {
                element.textContent = text;
            }

            return element;
        }

        // MEMBUAT INPUT DINAMIS

        function buildInput(labelText, name, value, options = {}) {
            const wrapper = makeElement('div');
            const label = makeElement('label', '', labelText);
            const input = document.createElement('input');

            input.name = name;
            input.type = options.type || 'text';
            input.value = value ?? '';
            input.required = true;

            if (options.min !== undefined) {
                input.min = options.min;
            }

            if (options.max !== undefined) {
                input.max = options.max;
            }

            if (options.maxLength !== undefined) {
                input.maxLength = options.maxLength;
            }

            wrapper.append(label, input);

            return { wrapper, input };
        }

        // BARIS GERAKAN

        function createExerciseRow(sessionIndex, exerciseIndex, item) {
            const row = makeElement('div', 'exercise-row');

            const prefix =
                `days[${sessionIndex}][exercises][${exerciseIndex}]`;

            // PILIHAN GERAKAN

            const choiceWrapper =
                makeElement('div', 'exercise-choice');

            const choiceLabel =
                makeElement('label', '', 'Gerakan');

            const select = document.createElement('select');
            select.name = `${prefix}[exercise_id]`;
            select.required = true;

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Pilih gerakan';

            select.appendChild(placeholder);

            const available = availableExercises();

            available.forEach(exercise => {
                const option = document.createElement('option');

                option.value = String(exercise.id);
                option.textContent = exercise.name;

                if (
                    String(item.exercise_id) ===
                    String(exercise.id)
                ) {
                    option.selected = true;
                }

                select.appendChild(option);
            });

            // GERAKAN LAMA TIDAK TERSEDIA

            if (
                item.exercise_id &&
                !available.some(exercise =>
                    String(exercise.id) === String(item.exercise_id)
                )
            ) {
                const unavailable = document.createElement('option');

                unavailable.value = '';
                unavailable.textContent =
                    'Gerakan lama tidak tersedia — pilih pengganti';

                unavailable.selected = true;
                select.appendChild(unavailable);
            }

            select.addEventListener('change', () => {
                item.exercise_id = select.value;
                hideMessage();
            });

            choiceWrapper.append(choiceLabel, select);

            // SET

            const sets = buildInput(
                'Set',
                `${prefix}[sets]`,
                item.sets,
                {
                    type: 'number',
                    min: 1,
                    max: 10
                }
            );

            sets.input.addEventListener('input', event => {
                item.sets = event.target.value;
            });

            // REPETISI

            const repetitions = buildInput(
                'Repetisi',
                `${prefix}[repetitions]`,
                item.repetitions,
                {
                    maxLength: 30
                }
            );

            repetitions.input.addEventListener('input', event => {
                item.repetitions = event.target.value;
            });

            // ISTIRAHAT

            const rest = buildInput(
                'Istirahat (detik)',
                `${prefix}[rest_seconds]`,
                item.rest_seconds,
                {
                    type: 'number',
                    min: 0,
                    max: 600
                }
            );

            rest.input.addEventListener('input', event => {
                item.rest_seconds = event.target.value;
            });

            // TOMBOL URUTAN

            const actions =
                makeElement('div', 'exercise-actions');

            const up = makeElement(
                'button',
                'move-button',
                '↑'
            );

            up.type = 'button';
            up.title = 'Pindahkan gerakan ke atas';
            up.setAttribute(
                'aria-label',
                'Pindahkan gerakan ke atas'
            );

            up.disabled = exerciseIndex === 0;

            up.addEventListener('click', () => {
                const items = sessions[sessionIndex].exercises;

                if (exerciseIndex === 0) {
                    return;
                }

                [
                    items[exerciseIndex - 1],
                    items[exerciseIndex]
                ] = [
                    items[exerciseIndex],
                    items[exerciseIndex - 1]
                ];

                hideMessage();
                render();
            });

            const down = makeElement(
                'button',
                'move-button',
                '↓'
            );

            down.type = 'button';
            down.title = 'Pindahkan gerakan ke bawah';
            down.setAttribute(
                'aria-label',
                'Pindahkan gerakan ke bawah'
            );

            down.disabled =
                exerciseIndex ===
                sessions[sessionIndex].exercises.length - 1;

            down.addEventListener('click', () => {
                const items = sessions[sessionIndex].exercises;

                if (exerciseIndex >= items.length - 1) {
                    return;
                }

                [
                    items[exerciseIndex],
                    items[exerciseIndex + 1]
                ] = [
                    items[exerciseIndex + 1],
                    items[exerciseIndex]
                ];

                hideMessage();
                render();
            });

            // HAPUS GERAKAN DARI SESI

            const remove = makeElement(
                'button',
                'remove-button',
                'Hapus'
            );

            remove.type = 'button';
            remove.setAttribute(
                'aria-label',
                'Hapus gerakan dari sesi'
            );

            remove.addEventListener('click', () => {
                const items = sessions[sessionIndex].exercises;

                if (items.length <= 1) {
                    showMessage(
                        'Setiap sesi wajib mempunyai minimal satu gerakan.'
                    );
                    return;
                }

                items.splice(exerciseIndex, 1);

                hideMessage();
                render();
            });

            actions.append(up, down, remove);

            row.append(
                choiceWrapper,
                sets.wrapper,
                repetitions.wrapper,
                rest.wrapper,
                actions
            );

            return row;
        }

        // RENDER SESI

        function render() {
            sessionContainer.replaceChildren();

            const available = availableExercises();
            const hasExercises = available.length > 0;

            noExercisesNote.hidden = hasExercises;
            saveButton.disabled = !hasExercises;

            sessions.forEach((session, sessionIndex) => {
                const card = makeElement(
                    'div',
                    'session-card'
                );

                // HEADER

                const header = makeElement(
                    'div',
                    'session-header'
                );

                const heading = makeElement(
                    'h3',
                    'session-title',
                    session.name || `Sesi ${sessionIndex + 1}`
                );

                const typeLabel = makeElement(
                    'span',
                    'session-type',
                    labels[session.type]
                );

                header.append(heading, typeLabel);

                // NAMA SESI

                const nameWrapper =
                    makeElement('div', 'field session-name-field');

                const nameLabel =
                    makeElement('label', '', 'Nama Sesi');

                const nameInput =
                    document.createElement('input');

                nameInput.name =
                    `days[${sessionIndex}][name]`;

                nameInput.value = session.name;
                nameInput.maxLength = 100;
                nameInput.placeholder =
                    `Contoh: ${labels[session.type]} A`;

                nameInput.addEventListener('input', event => {
                    session.name = event.target.value;

                    heading.textContent =
                        session.name || `Sesi ${sessionIndex + 1}`;
                });

                nameWrapper.append(nameLabel, nameInput);

                // TIPE WORKOUT

                const workoutType =
                    document.createElement('input');

                workoutType.type = 'hidden';
                workoutType.name =
                    `days[${sessionIndex}][workout_type]`;
                workoutType.value = session.type;

                // JUDUL GERAKAN

                const exerciseHead = makeElement(
                    'div',
                    'exercise-section-head'
                );

                const exerciseTitle = makeElement(
                    'div',
                    'exercise-section-title',
                    'Daftar Gerakan'
                );

                const exerciseCount = makeElement(
                    'span',
                    'exercise-count',
                    `${session.exercises.length} gerakan`
                );

                exerciseHead.append(
                    exerciseTitle,
                    exerciseCount
                );

                // DAFTAR GERAKAN

                const exerciseContainer =
                    makeElement('div');

                session.exercises.forEach(
                    (item, exerciseIndex) => {
                        exerciseContainer.appendChild(
                            createExerciseRow(
                                sessionIndex,
                                exerciseIndex,
                                item
                            )
                        );
                    }
                );

                // TAMBAH GERAKAN

                const addButton = makeElement(
                    'button',
                    'add-exercise',
                    '+ Tambah Gerakan'
                );

                addButton.type = 'button';
                addButton.disabled = !hasExercises;

                addButton.addEventListener('click', () => {
                    session.exercises.push({
                        exercise_id: '',
                        sets: 3,
                        repetitions: '8-12',
                        rest_seconds: 120
                    });

                    hideMessage();
                    render();
                });

                card.append(
                    header,
                    nameWrapper,
                    workoutType,
                    exerciseHead,
                    exerciseContainer,
                    addButton
                );

                sessionContainer.appendChild(card);
            });
        }

        // MEMUAT DATA LAMA / DATA TERSIMPAN

        function prepareSessions() {
            const source = hasOldDays
                ? oldDays
                : savedDays;

            const types = templates[daysPerWeek] || [];

            sessions = types.map((type, index) => {
                const existing = source[index] || {};

                const previousExercises =
                    existing.exercises
                        ? Object.values(existing.exercises)
                        : [];

                return {
                    type: type,
                    name: existing.name || '',
                    exercises: previousExercises.length
                        ? previousExercises.map(item => ({
                            exercise_id: item.exercise_id ?? '',
                            sets: item.sets ?? 3,
                            repetitions: item.repetitions ?? '8-12',
                            rest_seconds: item.rest_seconds ?? 120
                        }))
                        : [{
                            exercise_id: '',
                            sets: 3,
                            repetitions: '8-12',
                            rest_seconds: 120
                        }]
                };
            });

            render();
        }

        // VALIDASI SEBELUM SIMPAN

        programForm.addEventListener('submit', function (event) {
            hideMessage();

            const availableIds = new Set(
                availableExercises().map(exercise =>
                    String(exercise.id)
                )
            );

            if (!availableIds.size) {
                event.preventDefault();

                showMessage(
                    'Belum ada gerakan Published yang cocok dengan lokasi program.'
                );

                return;
            }

            for (let index = 0; index < sessions.length; index++) {
                const session = sessions[index];

                const ids = session.exercises.map(item =>
                    String(item.exercise_id)
                );

                if (
                    ids.some(id =>
                        !id || !availableIds.has(id)
                    )
                ) {
                    event.preventDefault();

                    showMessage(
                        `Pilih semua gerakan yang valid pada Sesi ${index + 1}.`
                    );

                    return;
                }

                if (new Set(ids).size !== ids.length) {
                    event.preventDefault();

                    showMessage(
                        `Ada gerakan yang dipilih lebih dari sekali pada Sesi ${index + 1}.`
                    );

                    return;
                }
            }
        });

        // TAMPILKAN DATA AWAL

        prepareSessions();
    </script>

</body>
</html>
