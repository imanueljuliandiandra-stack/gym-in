
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Workout Program | GYM IN Admin</title>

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
            --yellow: #ffc66d;
            --red: #ff7272;
        }

        *,
        *::before,
        *::after {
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

        button {
            font: inherit;
            cursor: pointer;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* LAYOUT */

        .main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            padding: 35px clamp(24px, 4vw, 55px) 75px;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
        }

        /* HEADER */

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding-bottom: 27px;
            margin-bottom: 25px;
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
            max-width: 650px;
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 17px;
            border: 0;
            border-radius: 8px;
            background: var(--green);
            color: #141b0d;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .2s;
        }

        .add-button:hover {
            background: #d1ff8e;
        }

        /* NOTIFIKASI */

        .alert {
            margin-bottom: 20px;
            padding: 14px 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            border-color: #465b30;
            background: #202b1c;
            color: var(--green);
        }

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        /* JUDUL DAFTAR */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .result-count {
            color: var(--muted);
            font-size: 11px;
        }

        /* GRID PROGRAM */

        .program-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: 15px;
        }

        .program-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 21px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .program-card:hover {
            border-color: #536047;
        }

        /* IDENTITAS PROGRAM */

        .program-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .program-name {
            min-width: 0;
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .status {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.active {
            background: var(--green);
            color: #141b0d;
        }

        .status.draft {
            border: 1px solid #66533a;
            background: #30281f;
            color: var(--yellow);
        }

        .program-description {
            margin: 0 0 17px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        /* INFORMASI PROGRAM */

        .program-details {
            display: grid;
            gap: 10px;
            padding: 15px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .detail-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            font-size: 11px;
            line-height: 1.6;
        }

        .detail-label {
            flex-shrink: 0;
            color: var(--muted);
        }

        .detail-value {
            color: var(--text);
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* TOMBOL AKSI */

        .program-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-top: auto;
            padding-top: 18px;
        }

        .program-actions form {
            min-width: 0;
            margin: 0;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 40px;
            padding: 9px 11px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            transition: background .2s;
        }

        .edit-button {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .edit-button:hover {
            background: #383e47;
        }

        .activate-button {
            background: var(--green);
            color: #141b0d;
        }

        .activate-button:hover {
            background: #d1ff8e;
        }

        .deactivate-button {
            border-color: #743d43;
            background: #352126;
            color: var(--red);
        }

        .deactivate-button:hover {
            background: #492930;
        }

        /* EMPTY STATE */

        .empty {
            padding: 55px 20px;
            border: 1px dashed var(--border);
            border-radius: 13px;
            background: var(--surface);
            text-align: center;
        }

        .empty h2 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .empty p {
            max-width: 450px;
            margin: 0 auto 20px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .pagination {
            margin-top: 25px;
        }

        .pagination a {
            color: var(--green);
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .program-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
            .main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 650px) {
            .program-grid {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
            }

            .add-button {
                width: 100%;
            }
        }

        @media (max-width: 430px) {
            .main {
                padding: 20px 16px 110px;
            }

            .program-card {
                padding: 18px;
            }

            .program-name {
                font-size: 16px;
            }
        }

        @media (max-width: 360px) {
            .program-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <x-admin-navigation />

    <main class="main">
        <div class="container">

            <!-- HEADER -->

            <header class="header">
                <div>
                    <div class="eyebrow">
                        GYM IN / ADMIN
                    </div>

                    <h1>Workout Program</h1>

                    <p class="subtitle">
                        Susun dan kelola program latihan
                        untuk pengguna GYM IN.
                    </p>
                </div>

                <a
                    href="{{ route('admin.workout-programs.create') }}"
                    class="add-button"
                >
                    + Buat Program
                </a>
            </header>

            <!-- NOTIFIKASI -->

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- DAFTAR PROGRAM -->

            <div class="section-heading">
                <h2>Daftar Program</h2>

                <span class="result-count">
                    {{ number_format($programs->total()) }}
                    program
                </span>
            </div>

            @if ($programs->count() > 0)

                <section class="program-grid">

                    @foreach ($programs as $program)

                        <article class="program-card">

                            <div class="program-top">

                                <h3 class="program-name">
                                    {{ $program->name }}
                                </h3>

                                <span
                                    class="status {{ $program->is_active ? 'active' : 'draft' }}"
                                >
                                    {{ $program->is_active ? 'AKTIF' : 'DRAFT' }}
                                </span>

                            </div>

                            <p class="program-description">
                                {{ $program->description ?: 'Belum ada deskripsi program.' }}
                            </p>

                            <!-- DETAIL PROGRAM -->

                            <div class="program-details">

                                <div class="detail-row">
                                    <span class="detail-label">
                                        Lokasi
                                    </span>

                                    <span class="detail-value">
                                        {{ $program->workout_location === 'gym'
                                            ? 'Gym'
                                            : 'Home Workout' }}
                                    </span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">
                                        Frekuensi
                                    </span>

                                    <span class="detail-value">
                                        {{ $program->days_per_week }}
                                        hari/minggu
                                    </span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">
                                        Total Sesi
                                    </span>

                                    <span class="detail-value">
                                        {{ $program->days_count }}
                                        sesi
                                    </span>
                                </div>

                            </div>

                            <!-- AKSI -->

                            <div class="program-actions">

                                <a
                                    href="{{ route('admin.workout-programs.edit', $program) }}"
                                    class="action-button edit-button"
                                >
                                    Edit Program
                                </a>

                                @if ($program->is_active)

                                    <form
                                        method="POST"
                                        action="{{ route('admin.workout-programs.deactivate', $program) }}"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan program ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button deactivate-button"
                                        >
                                            Nonaktifkan
                                        </button>
                                    </form>

                                @else

                                    <form
                                        method="POST"
                                        action="{{ route('admin.workout-programs.activate', $program) }}"
                                        onsubmit="return confirm('Aktifkan program workout ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button activate-button"
                                        >
                                            Aktifkan
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </article>

                    @endforeach

                </section>

                <!-- PAGINATION -->

                @if ($programs->hasPages())
                    <div class="pagination">
                        {{ $programs->links() }}
                    </div>
                @endif

            @else

                <section class="empty">
                    <h2>Belum Ada Workout Program</h2>

                    <p>
                        Buat program latihan pertama menggunakan
                        gerakan yang tersedia di Katalog GYM IN.
                    </p>

                    <a
                        href="{{ route('admin.workout-programs.create') }}"
                        class="add-button"
                    >
                        + Buat Program Pertama
                    </a>
                </section>

            @endif

        </div>
    </main>

    <x-gin-modal />

</body>
</html>
