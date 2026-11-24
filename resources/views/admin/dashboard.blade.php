<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">
    <title>Dashboard Admin | GYM IN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-alt: #22262d;
            --border: #30343d;
            --text: #f5f7f8;
            --muted: #9ba3af;
            --green: #b8ff3b;
            --yellow: #ffc66d;
            --red: #ff7272;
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
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        a:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3,
        .stat-value {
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
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 27px;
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
            margin-bottom: 8px;
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 600;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .subtitle strong {
            color: var(--text);
            font-weight: 600;
        }

        .role {
            flex-shrink: 0;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* SECTION */

        .section {
            margin-top: 32px;
        }

        .section-heading {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -.3px;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        /* STATISTIK */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .stat-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 135px;
            padding: 20px 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .stat-label {
            margin-bottom: 15px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.5;
        }

        .stat-value {
            margin: 0;
            color: var(--text);
            font-size: clamp(25px, 2.6vw, 34px);
            font-weight: 600;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .stat-value.green {
            color: var(--green);
        }

        .stat-value.yellow {
            color: var(--yellow);
        }

        .stat-value.red {
            color: var(--red);
        }

        .stat-note {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* MODERASI */

        .moderation-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .moderation-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 160px;
            padding: 20px 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            transition: border-color .2s;
        }

        .moderation-card:hover {
            border-color: #58634b;
        }

        .moderation-card .stat-label {
            margin-bottom: 12px;
        }

        .moderation-card .stat-value {
            margin-bottom: 12px;
        }

        .stat-link {
            display: inline-block;
            align-self: flex-start;
            margin-top: auto;
            padding-top: 12px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        .stat-link:hover {
            text-decoration: underline;
        }

        .moderation-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 13px;
            padding: 16px 20px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
        }

        .moderation-summary.warning {
            border-color: #5b4c32;
        }

        .moderation-summary strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 700;
        }

        .moderation-summary p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        /* PENGELOLAAN */

        .management-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .management-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-width: 0;
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            transition: border-color .2s;
        }

        .management-card:hover {
            border-color: #59664b;
        }

        .management-info {
            min-width: 0;
        }

        .management-info h3 {
            margin: 0 0 6px;
            font-size: 15px;
            font-weight: 600;
        }

        .management-info p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .management-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            min-height: 36px;
            padding: 9px 13px;
            border: 1px solid #48523c;
            border-radius: 8px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .2s;
        }

        .management-card:hover .management-action {
            background: #2b3524;
        }

        /* SUPER ADMIN */

        .owner-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 23px;
            border: 1px solid #43533a;
            border-radius: 13px;
            background: linear-gradient(
                110deg,
                #212b20,
                var(--surface) 75%
            );
        }

        .owner-card h3 {
            margin: 0 0 7px;
            font-size: 17px;
            font-weight: 600;
        }

        .owner-card p {
            max-width: 620px;
            margin: 0;
            color: #b2bdb0;
            font-size: 12px;
            line-height: 1.7;
        }

        .owner-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 10px 17px;
            border-radius: 8px;
            background: var(--green);
            color: #141b0d;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .owner-button:hover {
            background: #d1ff8e;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .stats-grid,
            .moderation-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .management-card {
                align-items: flex-start;
                flex-direction: column;
                gap: 16px;
            }
        }

        @media (max-width: 850px) {
            .main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 600px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .management-list {
                grid-template-columns: 1fr;
            }

            .management-card {
                flex-direction: row;
                align-items: center;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
            }

            .owner-card {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 430px) {
            .main {
                padding: 20px 16px 110px;
            }

            .header h1 {
                font-size: 29px;
            }

            .stats-grid,
            .moderation-grid {
                gap: 10px;
            }

            .stat-card,
            .moderation-card {
                padding: 17px 15px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-value {
                font-size: 27px;
            }

            .management-card {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
            }

            .management-action {
                width: 100%;
            }

            .owner-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGASI ADMIN -->
    <x-admin-navigation />

    <main class="main">
        <div class="container">

            <!-- HEADER -->
            <header class="header">
                <div>
                    <div class="eyebrow">
                        GYM IN / ADMIN
                    </div>

                    <h1>Dashboard Admin</h1>

                    <p class="subtitle">
                        Selamat datang,
                        <strong>{{ $user->name }}</strong>.
                        Berikut ringkasan aktivitas GYM IN.
                    </p>
                </div>

                <div class="role">
                    {{ $user->role === 'super_admin'
                        ? 'Super Admin'
                        : 'Admin' }}
                </div>
            </header>

            <!-- STATISTIK PLATFORM -->
            <section class="section">
                <div class="section-heading">
                    <h2>Statistik Platform</h2>
                    <p>Ringkasan data utama</p>
                </div>

                <div class="stats-grid">

                    <article class="stat-card">
                        <div class="stat-label">
                            Total User
                        </div>

                        <div class="stat-value">
                            {{ number_format($totalUsers) }}
                        </div>

                        <p class="stat-note">
                            Pengguna terdaftar
                        </p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">
                            Tim Admin
                        </div>

                        <div class="stat-value">
                            {{ number_format($totalAdmins) }}
                        </div>

                        <p class="stat-note">
                            Termasuk Super Admin
                        </p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">
                            Total Gerakan
                        </div>

                        <div class="stat-value">
                            {{ number_format($totalExercises) }}
                        </div>

                        <p class="stat-note">
                            Seluruh status
                        </p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">
                            Gerakan Aktif
                        </div>

                        <div class="stat-value green">
                            {{ number_format($publishedExercises) }}
                        </div>

                        <p class="stat-note">
                            Gerakan published
                        </p>
                    </article>

                </div>
            </section>

            <!-- MODERASI KOMUNITAS -->
            <section class="section">
                <div class="section-heading">
                    <h2>Moderasi Komunitas</h2>
                    <p>Aktivitas dan laporan forum</p>
                </div>

                <div class="moderation-grid">

                    <article class="moderation-card">
                        <div class="stat-label">
                            Total Postingan
                        </div>

                        <div class="stat-value">
                            {{ number_format($totalPosts) }}
                        </div>

                        <a
                            href="{{ route('admin.forum.posts.index') }}"
                            class="stat-link"
                        >
                            Lihat postingan →
                        </a>
                    </article>

                    <article class="moderation-card">
                        <div class="stat-label">
                            Postingan Tersembunyi
                        </div>

                        <div class="stat-value {{ $hiddenPosts > 0 ? 'red' : '' }}">
                            {{ number_format($hiddenPosts) }}
                        </div>

                        <a
                            href="{{ route('admin.forum.posts.index', ['status' => 'hidden']) }}"
                            class="stat-link"
                        >
                            Lihat postingan →
                        </a>
                    </article>

                    <article class="moderation-card">
                        <div class="stat-label">
                            Laporan Postingan
                        </div>

                        <div class="stat-value {{ $pendingPostReports > 0 ? 'yellow' : '' }}">
                            {{ number_format($pendingPostReports) }}
                        </div>

                        <a
                            href="{{ route('admin.forum.post-reports.index', ['status' => 'pending']) }}"
                            class="stat-link"
                        >
                            Periksa laporan →
                        </a>
                    </article>

                    <article class="moderation-card">
                        <div class="stat-label">
                            Laporan Komentar
                        </div>

                        <div class="stat-value {{ $pendingCommentReports > 0 ? 'yellow' : '' }}">
                            {{ number_format($pendingCommentReports) }}
                        </div>

                        <a
                            href="{{ route('admin.forum.reports.index', ['status' => 'pending']) }}"
                            class="stat-link"
                        >
                            Periksa laporan →
                        </a>
                    </article>

                </div>

                @php
                    $totalPendingReports =
                        $pendingPostReports + $pendingCommentReports;
                @endphp

                <div class="moderation-summary {{ $totalPendingReports > 0 ? 'warning' : '' }}">
                    <div>
                        @if ($totalPendingReports > 0)
                            <strong>
                                {{ number_format($totalPendingReports) }}
                                laporan menunggu pemeriksaan
                            </strong>

                            <p>
                                Periksa laporan komunitas untuk
                                menentukan tindakan moderasi.
                            </p>
                        @else
                            <strong>
                                Semua laporan telah ditangani
                            </strong>

                            <p>
                                Tidak ada laporan komunitas
                                yang menunggu pemeriksaan.
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            <!-- PENGELOLAAN PLATFORM -->
            <section class="section">
                <div class="section-heading">
                    <h2>Pengelolaan Platform</h2>
                    <p>Akses pengelolaan konten</p>
                </div>

                <div class="management-list">

                    <a
                        class="management-card"
                        href="{{ route('admin.exercises.index') }}"
                    >
                        <div class="management-info">
                            <h3>Gerakan Latihan</h3>
                            <p>
                                Kelola gerakan, kelompok otot,
                                foto, dan video tutorial.
                            </p>
                        </div>

                        <span class="management-action">
                            Kelola →
                        </span>
                    </a>

                    <a
                        class="management-card"
                        href="{{ route('admin.workout-programs.index') }}"
                    >
                        <div class="management-info">
                            <h3>Workout Program</h3>
                            <p>
                                Atur program latihan Gym
                                dan Home Workout.
                            </p>
                        </div>

                        <span class="management-action">
                            Kelola →
                        </span>
                    </a>

                    <a
                        class="management-card"
                        href="{{ route('admin.foods.index') }}"
                    >
                        <div class="management-info">
                            <h3>Katalog Makanan</h3>
                            <p>
                                Kelola makanan dan informasi
                                nilai nutrisi.
                            </p>
                        </div>

                        <span class="management-action">
                            Kelola →
                        </span>
                    </a>

                    <a
                        class="management-card"
                        href="{{ route('admin.forum.posts.index') }}"
                    >
                        <div class="management-info">
                            <h3>Forum Komunitas</h3>
                            <p>
                                Kelola postingan dan
                                moderasi konten pengguna.
                            </p>
                        </div>

                        <span class="management-action">
                            Kelola →
                        </span>
                    </a>

                </div>
            </section>

            <!-- KHUSUS SUPER ADMIN -->
            @if ($user->role === 'super_admin')
                <section class="section">
                    <div class="section-heading">
                        <h2>Kontrol Super Admin</h2>
                        <p>Pengelolaan tim</p>
                    </div>

                    <div class="owner-card">
                        <div>
                            <h3>Manajemen Admin</h3>
                            <p>
                                Kelola anggota tim Admin
                                dan hak akses pengelolaan GYM IN.
                            </p>
                        </div>

                        @if (Route::has('admin.manage-admins'))
                            <a
                                href="{{ route('admin.manage-admins') }}"
                                class="owner-button"
                            >
                                Kelola Tim Admin
                            </a>
                        @endif
                    </div>
                </section>
            @endif

        </div>
    </main>

</body>
</html>
