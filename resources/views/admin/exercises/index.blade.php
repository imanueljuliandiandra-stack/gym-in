
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Katalog Gerakan | GYM IN Admin</title>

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
        button:focus-visible,
        summary:focus-visible {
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
            border: 1px solid #465b30;
            border-radius: 10px;
            background: #202b1c;
            color: var(--green);
            font-size: 12px;
        }

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffaaaa;
        }

        /* HEADING DAFTAR */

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

        /*
        |--------------------------------------------------------------------------
        | GRID - KARTU SEJAJAR
        |--------------------------------------------------------------------------
        */

        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: 15px;
        }

        .exercise-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .exercise-card:hover {
            border-color: #536047;
        }

        /* FOTO */

        .image-wrap {
            position: relative;
            flex-shrink: 0;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            background: #252a30;
        }

        .exercise-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            color: var(--muted);
            font-size: 12px;
        }

        /* STATUS */

        .exercise-status {
            position: absolute;
            top: 12px;
            right: 12px;
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
        }

        .exercise-status.published {
            background: var(--green);
            color: #11180c;
        }

        .exercise-status.draft {
            background: var(--yellow);
            color: #292113;
        }

        .exercise-status.archived {
            background: #39404b;
            color: #f0f2f5;
        }

        /*
        |--------------------------------------------------------------------------
        | KONTEN KARTU
        |--------------------------------------------------------------------------
        */

        .card-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
            padding: 19px;
        }

        .card-title {
            margin: 0 0 11px;
            font-size: 17px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 13px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: #c5cbd3;
            font-size: 10px;
            font-weight: 600;
        }

        .tag-primary {
            color: var(--green);
            border-color: #425436;
        }

        .description {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        /*
        |--------------------------------------------------------------------------
        | DETAIL GERAKAN
        |--------------------------------------------------------------------------
        */

        .details {
            display: grid;
            gap: 9px;
            padding: 14px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .detail-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            font-size: 11px;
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

        /*
        |--------------------------------------------------------------------------
        | VIDEO
        |--------------------------------------------------------------------------
        */

        .media-area {
            margin-top: 14px;
        }

        .video-details {
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        .video-details summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            color: var(--text);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            list-style: none;
        }

        .video-details summary::-webkit-details-marker {
            display: none;
        }

        .video-details summary::after {
            content: '+';
            color: var(--green);
            font-size: 17px;
            font-weight: 500;
        }

        .video-details[open] summary::after {
            content: '−';
        }

        .video-details video {
            display: block;
            width: calc(100% - 24px);
            aspect-ratio: 16 / 9;
            margin: 0 12px 12px;
            border-radius: 6px;
            background: #000;
        }

        .media-note {
            color: var(--muted);
            font-size: 10px;
        }

        /*
        |--------------------------------------------------------------------------
        | AKSI - POSISI KONSISTEN
        |--------------------------------------------------------------------------
        */

        .actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-template-rows: 39px 39px;
            gap: 9px;
            margin-top: auto;
            padding-top: 20px;
        }

        .actions form {
            min-width: 0;
            margin: 0;
        }

        .action-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 39px;
            padding: 9px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            transition: background .2s;
        }

        .edit-button {
            background: var(--green);
            color: #141b0d;
        }

        .edit-button:hover {
            background: #d1ff8e;
        }

        .archive-button {
            border-color: #66533a;
            background: #30281f;
            color: var(--yellow);
        }

        .archive-button:hover {
            background: #403322;
        }

        .restore-button {
            border-color: #465a35;
            background: #283322;
            color: var(--green);
        }

        .restore-button:hover {
            background: #35452b;
        }

        .delete-form {
            grid-column: 1 / -1;
            grid-row: 2;
        }

        .delete-button {
            border-color: #743d43;
            background: #352126;
            color: var(--red);
        }

        .delete-button:hover {
            background: #492930;
        }

        /*
        | Menjaga ruang baris kedua ketika gerakan
        | belum diarsipkan. Tidak ada tombol palsu.
        */

        .action-space {
            grid-column: 1 / -1;
            grid-row: 2;
            height: 39px;
            pointer-events: none;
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
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 12px;
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION TANPA SVG
        |--------------------------------------------------------------------------
        */

        .gin-exercise-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
            padding: 17px 20px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
        }

        .gin-pagination-info {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .gin-pagination-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .gin-page-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            min-height: 36px;
            padding: 8px 12px;
            border: 1px solid #3b414b;
            border-radius: 8px;
            background: #252930;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            text-decoration: none;
            white-space: nowrap;
        }

        a.gin-page-button:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .gin-page-button.current {
            border-color: var(--green);
            background: var(--green);
            color: #141b0d;
        }

        .gin-page-button.disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .gin-page-ellipsis {
            padding: 0 4px;
            color: var(--muted);
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .exercise-grid {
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
            .exercise-grid {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
            }

            .add-button {
                width: 100%;
            }

            .gin-exercise-pagination {
                flex-direction: column;
                align-items: stretch;
                padding: 15px;
            }

            .gin-pagination-info {
                text-align: center;
            }

            .gin-pagination-links {
                justify-content: center;
            }
        }

        @media (max-width: 430px) {
            .main {
                padding: 20px 16px 110px;
            }

            .card-content {
                padding: 17px;
            }

            .gin-page-button {
                min-height: 34px;
                min-width: 32px;
                padding: 7px 9px;
                font-size: 10px;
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

                    <h1>Katalog Gerakan</h1>

                    <p class="subtitle">
                        Kelola gerakan, foto, video tutorial,
                        dan status publikasi latihan.
                    </p>
                </div>

                <a
                    href="{{ route('admin.exercises.create') }}"
                    class="add-button"
                >
                    + Tambah Gerakan
                </a>
            </header>

            <!-- NOTIFIKASI -->

            @if (session('success'))
                <div class="alert" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- JUDUL DAFTAR -->

            <div class="section-heading">
                <h2>Daftar Gerakan</h2>

                <span class="result-count">
                    {{ number_format($exercises->total()) }}
                    gerakan
                </span>
            </div>

            <!-- DAFTAR GERAKAN -->

            @if ($exercises->count() > 0)

                <section class="exercise-grid">

                    @foreach ($exercises as $exercise)

                        <article class="exercise-card">

                            <!-- FOTO -->

                            <div class="image-wrap">

                                @if ($exercise->image_path)
                                    <img
                                        class="exercise-image"
                                        src="{{ asset('storage/' . $exercise->image_path) }}"
                                        alt="Foto {{ $exercise->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="image-placeholder">
                                        Foto belum tersedia
                                    </div>
                                @endif

                                <span class="exercise-status {{ $exercise->status }}">
                                    {{ match ($exercise->status) {
                                        'published' => 'PUBLISHED',
                                        'draft' => 'DRAFT',
                                        'archived' => 'DIARSIPKAN',
                                        default => strtoupper($exercise->status),
                                    } }}
                                </span>

                            </div>

                            <!-- KONTEN -->

                            <div class="card-content">

                                <h2 class="card-title">
                                    {{ $exercise->name }}
                                </h2>

                                <!-- TAG -->

                                <div class="tags">
                                    <span class="tag tag-primary">
                                        {{ ucfirst($exercise->muscle_group) }}
                                    </span>

                                    <span class="tag">
                                        @if ($exercise->workout_location === 'gym')
                                            Gym
                                        @elseif ($exercise->workout_location === 'home')
                                            Home Workout
                                        @else
                                            Gym & Home
                                        @endif
                                    </span>
                                </div>

                                <!-- DESKRIPSI -->

                                @if ($exercise->description)
                                    <p class="description">
                                        {{ $exercise->description }}
                                    </p>
                                @endif

                                <!-- DETAIL -->

                                <div class="details">

                                    <div class="detail-row">
                                        <span class="detail-label">
                                            Peralatan
                                        </span>

                                        <span class="detail-value">
                                            {{ $exercise->equipment ?: 'Tidak ada' }}
                                        </span>
                                    </div>

                                    <div class="detail-row">
                                        <span class="detail-label">
                                            Istirahat
                                        </span>

                                        <span class="detail-value">
                                            {{ $exercise->rest_seconds }}
                                            detik
                                        </span>
                                    </div>

                                </div>

                                <!-- VIDEO -->

                                <div class="media-area">

                                    @if ($exercise->video_path)

                                        <details class="video-details">
                                            <summary>
                                                Video Tutorial
                                            </summary>

                                            <video
                                                controls
                                                preload="none"
                                                playsinline
                                            >
                                                <source
                                                    src="{{ asset('storage/' . $exercise->video_path) }}"
                                                    type="video/mp4"
                                                >

                                                Browser tidak mendukung video.
                                            </video>
                                        </details>

                                    @else

                                        <div class="media-note">
                                            Video tutorial belum tersedia
                                        </div>

                                    @endif

                                </div>

                                <!-- AKSI -->

                                <div class="actions">

                                    <a
                                        href="{{ route('admin.exercises.edit', $exercise) }}"
                                        class="action-button edit-button"
                                    >
                                        Edit
                                    </a>

                                    @if ($exercise->status === 'archived')

                                        <form
                                            method="POST"
                                            action="{{ route('admin.exercises.restore', $exercise) }}"
                                            onsubmit="return confirm('Pulihkan gerakan ini menjadi Draft?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-button restore-button"
                                            >
                                                Pulihkan
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.exercises.destroy', $exercise) }}"
                                            class="delete-form js-delete-exercise"
                                            data-exercise-name="{{ $exercise->name }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-button delete-button"
                                            >
                                                Hapus Permanen
                                            </button>
                                        </form>

                                    @else

                                        <form
                                            method="POST"
                                            action="{{ route('admin.exercises.archive', $exercise) }}"
                                            onsubmit="return confirm('Arsipkan gerakan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-button archive-button"
                                            >
                                                Arsipkan
                                            </button>
                                        </form>

                                        <!-- Ruang baris kedua untuk menyamakan tinggi -->
                                        <div
                                            class="action-space"
                                            aria-hidden="true"
                                        ></div>

                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </section>

                <!-- PAGINATION CUSTOM -->

                @if ($exercises->hasPages())

                    <nav
                        class="gin-exercise-pagination"
                        aria-label="Navigasi halaman katalog gerakan"
                    >

                        <div class="gin-pagination-info">
                            Menampilkan
                            {{ $exercises->firstItem() }}
                            – {{ $exercises->lastItem() }}
                            dari {{ $exercises->total() }}
                            gerakan
                        </div>

                        <div class="gin-pagination-links">

                            @if ($exercises->onFirstPage())
                                <span class="gin-page-button disabled">
                                    Sebelumnya
                                </span>
                            @else
                                <a
                                    href="{{ $exercises->previousPageUrl() }}"
                                    class="gin-page-button"
                                    rel="prev"
                                >
                                    Sebelumnya
                                </a>
                            @endif

                            @php
                                $currentPage = $exercises->currentPage();
                                $lastPage = $exercises->lastPage();

                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($lastPage, $currentPage + 2);
                            @endphp

                            @if ($startPage > 1)
                                <a
                                    href="{{ $exercises->url(1) }}"
                                    class="gin-page-button"
                                >
                                    1
                                </a>

                                @if ($startPage > 2)
                                    <span class="gin-page-ellipsis">
                                        ...
                                    </span>
                                @endif
                            @endif

                            @for ($page = $startPage; $page <= $endPage; $page++)

                                @if ($page === $currentPage)
                                    <span
                                        class="gin-page-button current"
                                        aria-current="page"
                                    >
                                        {{ $page }}
                                    </span>
                                @else
                                    <a
                                        href="{{ $exercises->url($page) }}"
                                        class="gin-page-button"
                                    >
                                        {{ $page }}
                                    </a>
                                @endif

                            @endfor

                            @if ($endPage < $lastPage)

                                @if ($endPage < $lastPage - 1)
                                    <span class="gin-page-ellipsis">
                                        ...
                                    </span>
                                @endif

                                <a
                                    href="{{ $exercises->url($lastPage) }}"
                                    class="gin-page-button"
                                >
                                    {{ $lastPage }}
                                </a>

                            @endif

                            @if ($exercises->hasMorePages())
                                <a
                                    href="{{ $exercises->nextPageUrl() }}"
                                    class="gin-page-button"
                                    rel="next"
                                >
                                    Berikutnya
                                </a>
                            @else
                                <span class="gin-page-button disabled">
                                    Berikutnya
                                </span>
                            @endif

                        </div>
                    </nav>

                @endif

            @else

                <div class="empty">
                    <h2>Belum Ada Gerakan</h2>

                    <p>
                        Tambahkan gerakan pertama untuk memulai
                        katalog latihan GYM IN.
                    </p>

                    <a
                        href="{{ route('admin.exercises.create') }}"
                        class="add-button"
                    >
                        + Tambah Gerakan
                    </a>
                </div>

            @endif

        </div>
    </main>

    <!-- MODAL HAPUS -->

    <x-gin-modal />

    <script>
        (function () {
            'use strict';

            document
                .querySelectorAll('.js-delete-exercise')
                .forEach(function (form) {

                    form.addEventListener('submit', function (event) {
                        event.preventDefault();

                        if (
                            !window.GinModal ||
                            typeof window.GinModal.confirm !== 'function'
                        ) {
                            return;
                        }

                        const name =
                            form.dataset.exerciseName || 'gerakan ini';

                        window.GinModal.confirm({
                            title: 'Hapus Gerakan Permanen?',
                            message:
                                'Hapus "' + name + '" secara permanen? ' +
                                'Tindakan ini tidak dapat dibatalkan. ' +
                                'Gerakan yang masih digunakan dalam program atau ' +
                                'riwayat workout tidak dapat dihapus.',
                            type: 'danger',
                            confirmText: 'Ya, Hapus Permanen',
                            onConfirm: function () {
                                HTMLFormElement.prototype.submit.call(form);
                            }
                        });
                    });
                });
        })();
    </script>

</body>
</html>
