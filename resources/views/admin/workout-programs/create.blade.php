
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Buat Workout Program | GYM IN Admin</title>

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

        .alert strong {
            font-weight: 700;
        }

        .alert ul {
            margin: 6px 0 0;
            padding-left: 19px;
        }

        [hidden] {
            display: none !important;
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
            justify-content: space-between;
            align-items: center;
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

        .remove-exercise {
            min-height: 38px;
            padding: 9px 11px;
            border: 1px solid #743d43;
            border-radius: 7px;
            background: #352126;
            color: var(--red);
            font-size: 11px;
            font-weight: 700;
        }

        .remove-exercise:hover {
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

        .add-exercise:hover {
            background: #35442b;
        }

        .empty-note {
            padding: 18px;
            border: 1px dashed var(--border);
            border-radius: 9px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        /* KONFIRMASI INLINE */

        .confirm-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
            padding: 16px;
            border: 1px solid #625139;
            border-radius: 10px;
            background: #2c261e;
        }

        .confirm-box strong {
            display: block;
            margin-bottom: 4px;
            color: var(--yellow);
            font-size: 12px;
        }

        .confirm-box p {
            margin: 0;
            color: #cfc5b0;
            font-size: 11px;
        }

        .confirm-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* TOMBOL */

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
            cursor: pointer;
        }

        .btn-primary {
            background: var(--green);
            color: #141b0d;
        }

        .btn-primary:hover {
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

        .btn-warning {
            border-color: #80633c;
            background: #3f321f;
            color: var(--yellow);
        }

        .btn-warning:hover {
            background: #514029;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .exercise-row {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .exercise-choice {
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
            .remove-wrapper {
                grid-column: 1 / -1;
            }

            .remove-exercise {
                width: 100%;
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
            .remove-wrapper {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <x-admin-navigation />

    <main class="main">
        <div class="container">

            <header class="header">
                <div class="eyebrow">
                    GYM IN / ADMIN
                </div>

                <h1>Buat Workout Program</h1>

                <p class="subtitle">
                    Atur program, susun sesi, dan pilih gerakan
                    latihan untuk pengguna GYM IN.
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

                <!-- INFORMASI DRAFT -->

                <div class="alert alert-info">
                    Program baru disimpan sebagai
                    <strong>Draft</strong>.
                    Program dapat diaktifkan setelah selesai diperiksa.
                </div>

                <!-- PESAN VALIDASI JAVASCRIPT -->

                <div
                    id="formMessage"
                    class="alert alert-error"
                    role="alert"
                    aria-live="assertive"
                    hidden
                ></div>

                <!-- KONFIRMASI FREKUENSI -->

                <div
                    id="frequencyConfirm"
                    class="confirm-box"
                    role="group"
                    aria-label="Konfirmasi perubahan frekuensi"
                    hidden
                >
                    <div>
                        <strong>Ubah frekuensi latihan?</strong>
                        <p>
                            Susunan sesi yang sudah diisi
                            akan diatur ulang.
                        </p>
                    </div>

                    <div class="confirm-actions">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            id="cancelFrequency"
                        >
                            Batal
                        </button>

                        <button
                            type="button"
                            class="btn btn-warning"
                            id="confirmFrequency"
                        >
                            Ya, Atur Ulang
                        </button>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.workout-programs.store') }}"
                    id="programForm"
                >
                    @csrf

                    <!-- INFORMASI PROGRAM -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Informasi Program</h2>

                            <p class="panel-description">
                                Informasi dasar dan jadwal program.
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
                                    value="{{ old('name') }}"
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
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="workout_location">
                                    Lokasi Latihan
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="workout_location"
                                    name="workout_location"
                                    required
                                >
                                    <option
                                        value="gym"
                                        @selected(old('workout_location', 'gym') === 'gym')
                                    >
                                        Gym
                                    </option>

                                    <option
                                        value="home"
                                        @selected(old('workout_location') === 'home')
                                    >
                                        Home Workout
                                    </option>
                                </select>

                                @error('workout_location')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="days_per_week">
                                    Frekuensi Latihan
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="days_per_week"
                                    name="days_per_week"
                                    required
                                >
                                    <option
                                        value="3"
                                        @selected(old('days_per_week', 3) == 3)
                                    >
                                        3 Hari / Minggu
                                    </option>

                                    <option
                                        value="5"
                                        @selected(old('days_per_week') == 5)
                                    >
                                        5 Hari / Minggu
                                    </option>

                                    <option
                                        value="6"
                                        @selected(old('days_per_week') == 6)
                                    >
                                        6 Hari / Minggu
                                    </option>
                                </select>

                                @error('days_per_week')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </section>

                    <!-- SUSUNAN SESI -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Susunan Sesi Latihan</h2>

                            <p class="panel-description">
                                Sesi dibuat otomatis berdasarkan frekuensi.
                                Setiap sesi memerlukan minimal satu gerakan.
                            </p>
                        </div>

                        <div id="sessionContainer"></div>

                        <div
                            id="noExercisesNote"
                            class="empty-note"
                            hidden
                        >
                            Belum ada gerakan Published untuk lokasi ini.
                            Publikasikan gerakan melalui Katalog Gerakan
                            terlebih dahulu.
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
                            Simpan sebagai Draft
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </main>

    <script>
        'use strict';

        // DATA GERAKAN DARI LARAVEL

        const exercises = {{ Illuminate\Support\Js::from(
            $exercises->map(function ($exercise) {
                return [
                    'id' => $exercise->id,
                    'name' => $exercise->name,
                    'location' => $exercise->workout_location,
                ];
            })->values()->all()
        ) }};

        // DATA FORM LAMA JIKA VALIDASI GAGAL

        const oldDays = {{ Illuminate\Support\Js::from(old('days', [])) }};

        // TEMPLATE PROGRAM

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

        // ELEMEN HALAMAN

        const locationSelect = document.getElementById('workout_location');
        const daysSelect = document.getElementById('days_per_week');
        const sessionContainer = document.getElementById('sessionContainer');
        const noExercisesNote = document.getElementById('noExercisesNote');
        const saveButton = document.getElementById('saveProgram');
        const programForm = document.getElementById('programForm');
        const formMessage = document.getElementById('formMessage');

        const frequencyConfirm = document.getElementById('frequencyConfirm');
        const confirmFrequency = document.getElementById('confirmFrequency');
        const cancelFrequency = document.getElementById('cancelFrequency');

        let sessions = [];
        let pendingFrequency = null;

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
            formMessage.hidden = true;
            formMessage.textContent = '';
        }

        // FILTER GERAKAN SESUAI LOKASI

        function availableExercises() {
            const location = locationSelect.value;

            return exercises.filter(exercise => {
                return exercise.location === location ||
                       exercise.location === 'both';
            });
        }

        // MEMBUAT ELEMEN HTML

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

        // MEMBUAT FIELD INPUT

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

            return wrapper;
        }

        // MEMBUAT BARIS GERAKAN

        function createExerciseRow(sessionIndex, exerciseIndex, item) {
            const row = makeElement('div', 'exercise-row');

            const prefix =
                `days[${sessionIndex}][exercises][${exerciseIndex}]`;

            // PILIHAN GERAKAN

            const choiceWrapper = makeElement('div', 'exercise-choice');
            const choiceLabel = makeElement('label', '', 'Gerakan');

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

            if (!available.some(exercise =>
                String(exercise.id) === String(item.exercise_id)
            )) {
                select.value = '';
            }

            select.addEventListener('change', () => {
                item.exercise_id = select.value;
                hideMessage();
            });

            choiceWrapper.append(choiceLabel, select);

            // JUMLAH SET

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

            sets.querySelector('input').addEventListener('input', event => {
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

            repetitions.querySelector('input').addEventListener('input', event => {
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

            rest.querySelector('input').addEventListener('input', event => {
                item.rest_seconds = event.target.value;
            });

            // HAPUS GERAKAN

            const removeWrapper = makeElement('div', 'remove-wrapper');

            const remove = makeElement(
                'button',
                'remove-exercise',
                'Hapus'
            );

            remove.type = 'button';
            remove.setAttribute('aria-label', 'Hapus gerakan dari sesi');

            remove.addEventListener('click', () => {
                if (sessions[sessionIndex].exercises.length <= 1) {
                    showMessage(
                        'Setiap sesi harus mempunyai minimal satu gerakan.'
                    );
                    return;
                }

                sessions[sessionIndex].exercises.splice(exerciseIndex, 1);
                hideMessage();
                render();
            });

            removeWrapper.appendChild(remove);

            row.append(
                choiceWrapper,
                sets,
                repetitions,
                rest,
                removeWrapper
            );

            return row;
        }

        // RENDER SELURUH SESI

        function render() {
            sessionContainer.replaceChildren();

            const available = availableExercises();
            const hasExercises = available.length > 0;

            noExercisesNote.hidden = hasExercises;
            saveButton.disabled = !hasExercises;

            sessions.forEach((session, index) => {
                const card = makeElement('div', 'session-card');

                // HEADER SESI

                const header = makeElement('div', 'session-header');

                const heading = makeElement(
                    'h3',
                    'session-title',
                    session.name || `Sesi ${index + 1}`
                );

                const typeLabel = makeElement(
                    'span',
                    'session-type',
                    labels[session.type]
                );

                header.append(heading, typeLabel);

                // NAMA SESI

                const nameWrapper = makeElement(
                    'div',
                    'field session-name-field'
                );

                const nameLabel = makeElement('label', '', 'Nama Sesi');
                const nameInput = document.createElement('input');

                nameInput.name = `days[${index}][name]`;
                nameInput.value = session.name;
                nameInput.maxLength = 100;
                nameInput.placeholder =
                    `Contoh: ${labels[session.type]} A`;

                nameInput.addEventListener('input', event => {
                    session.name = event.target.value;
                    heading.textContent =
                        event.target.value || `Sesi ${index + 1}`;
                });

                nameWrapper.append(nameLabel, nameInput);

                // TIPE LATIHAN TERSEMBUNYI

                const workoutType = document.createElement('input');

                workoutType.type = 'hidden';
                workoutType.name = `days[${index}][workout_type]`;
                workoutType.value = session.type;

                // JUDUL DAFTAR GERAKAN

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

                exerciseHead.append(exerciseTitle, exerciseCount);

                // ISI DAFTAR GERAKAN

                const exerciseContainer = makeElement('div');

                session.exercises.forEach((item, exerciseIndex) => {
                    exerciseContainer.appendChild(
                        createExerciseRow(index, exerciseIndex, item)
                    );
                });

                // TOMBOL TAMBAH

                const addButton = makeElement(
                    'button',
                    'add-exercise',
                    '+ Tambah Gerakan'
                );

                addButton.type = 'button';

                addButton.addEventListener('click', () => {
                    session.exercises.push({
                        exercise_id: '',
                        sets: 3,
                        repetitions: '8-12',
                        rest_seconds: 90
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

        // MENYIAPKAN SESI OTOMATIS

        function prepareSessions(useOld = false) {
            const count = Number(daysSelect.value);
            const types = templates[count] || templates[3];

            sessions = types.map((type, index) => {
                const existing = useOld
                    ? (oldDays[index] || {})
                    : {};

                const previousExercises = existing.exercises
                    ? Object.values(existing.exercises)
                    : [];

                return {
                    type: type,
                    name: existing.name || '',
                    exercises: previousExercises.length
                        ? previousExercises.map(item => ({
                            exercise_id: item.exercise_id || '',
                            sets: item.sets ?? 3,
                            repetitions: item.repetitions ?? '8-12',
                            rest_seconds: item.rest_seconds ?? 90
                        }))
                        : [{
                            exercise_id: '',
                            sets: 3,
                            repetitions: '8-12',
                            rest_seconds: 90
                        }]
                };
            });

            hideMessage();
            render();
        }

        // KONFIRMASI PERUBAHAN FREKUENSI

        daysSelect.addEventListener('change', () => {
            const newFrequency = Number(daysSelect.value);

            if (newFrequency === sessions.length) {
                return;
            }

            pendingFrequency = newFrequency;

            // Pertahankan frekuensi lama sampai dikonfirmasi.
            daysSelect.value = String(sessions.length);

            frequencyConfirm.hidden = false;

            frequencyConfirm.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });

        confirmFrequency.addEventListener('click', () => {
            if (pendingFrequency === null) {
                return;
            }

            daysSelect.value = String(pendingFrequency);
            pendingFrequency = null;

            frequencyConfirm.hidden = true;

            prepareSessions();
        });

        cancelFrequency.addEventListener('click', () => {
            pendingFrequency = null;
            frequencyConfirm.hidden = true;
        });

        // PERUBAHAN LOKASI

        locationSelect.addEventListener('change', () => {
            hideMessage();
            render();
        });

        // VALIDASI SEBELUM SIMPAN

        programForm.addEventListener('submit', function (event) {
            hideMessage();

            if (!availableExercises().length) {
                event.preventDefault();

                showMessage(
                    'Belum ada gerakan Published untuk lokasi ini.'
                );

                return;
            }

            for (let index = 0; index < sessions.length; index++) {
                const session = sessions[index];

                // Cek pilihan gerakan valid untuk lokasi saat ini.
                const availableIds = new Set(
                    availableExercises().map(exercise =>
                        String(exercise.id)
                    )
                );

                const ids = session.exercises.map(item =>
                    String(item.exercise_id)
                );

                if (ids.some(id => !id || !availableIds.has(id))) {
                    event.preventDefault();

                    showMessage(
                        `Pilih gerakan yang valid pada Sesi ${index + 1}.`
                    );

                    return;
                }

                // Cek gerakan duplikat per sesi.
                if (new Set(ids).size !== ids.length) {
                    event.preventDefault();

                    showMessage(
                        `Gerakan yang sama tidak boleh dipilih dua kali pada Sesi ${index + 1}.`
                    );

                    return;
                }
            }
        });

        // RENDER AWAL DAN PULIHKAN INPUT LAMA

        prepareSessions(true);
    </script>

</body>
</html>
