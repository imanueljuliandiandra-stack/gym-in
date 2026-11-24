
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Manajemen Admin | GYM IN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gin-bg: #111318;
            --gin-panel: #1b1e24;
            --gin-border: #30343d;
            --gin-text: #f5f7f8;
            --gin-muted: #9ba3af;
            --gin-green: #b8ff3b;
            --gin-red: #ff7272;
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
            background: var(--gin-bg);
            color: var(--gin-text);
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
            outline: 2px solid var(--gin-green);
            outline-offset: 2px;
        }

        .gin-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            padding: 35px clamp(24px, 4vw, 55px) 75px;
        }

        .gin-container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
        }

        /* HEADER */

        .gin-header {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gin-border);
        }

        .gin-eyebrow {
            margin-bottom: 9px;
            color: var(--gin-green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .gin-header h1 {
            margin: 0 0 7px;
            font: 600 clamp(27px, 3vw, 36px)/1.2
                'Space Grotesk', sans-serif;
            letter-spacing: -1px;
        }

        .gin-subtitle {
            max-width: 670px;
            margin: 0;
            color: var(--gin-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* NOTIFIKASI */

        .gin-alert {
            margin-bottom: 16px;
            padding: 13px 16px;
            border: 1px solid var(--gin-border);
            border-radius: 9px;
            font-size: 12px;
        }

        .gin-alert.success {
            border-color: #465b30;
            background: #202b1c;
            color: var(--gin-green);
        }

        .gin-alert.error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        .gin-alert ul {
            margin: 6px 0 0;
            padding-left: 20px;
        }

        /* STATISTIK */

        .gin-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 22px;
        }

        .gin-stat {
            min-width: 0;
            padding: 19px 20px;
            border: 1px solid var(--gin-border);
            border-radius: 12px;
            background: var(--gin-panel);
        }

        .gin-stat-label {
            margin-bottom: 10px;
            color: var(--gin-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .gin-stat-value {
            color: var(--gin-text);
            font: 600 32px/1.2 'Space Grotesk', sans-serif;
        }

        .gin-stat-value.green {
            color: var(--gin-green);
        }

        .gin-stat-note {
            margin: 7px 0 0;
            color: var(--gin-muted);
            font-size: 10px;
        }

        /* PANEL */

        .gin-panel {
            min-width: 0;
            margin-bottom: 16px;
            padding: 22px;
            border: 1px solid var(--gin-border);
            border-radius: 12px;
            background: var(--gin-panel);
        }

        .gin-panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 5px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gin-border);
        }

        .gin-panel-header h2 {
            margin: 0 0 5px;
            font: 600 17px 'Space Grotesk', sans-serif;
        }

        .gin-panel-description {
            margin: 0;
            color: var(--gin-muted);
            font-size: 11px;
        }

        .gin-panel-count {
            color: var(--gin-muted);
            font-size: 11px;
        }

        /* TABEL */

        .gin-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .gin-table {
            width: 100%;
            min-width: 570px;
            border-collapse: collapse;
        }

        .gin-table th,
        .gin-table td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--gin-border);
            text-align: left;
            vertical-align: middle;
        }

        .gin-table th:first-child,
        .gin-table td:first-child {
            padding-left: 0;
        }

        .gin-table th:last-child,
        .gin-table td:last-child {
            padding-right: 0;
        }

        .gin-table th {
            color: var(--gin-muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .gin-table td {
            color: var(--gin-text);
            font-size: 11px;
        }

        .gin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .gin-person-name {
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .gin-person-email {
            color: var(--gin-muted);
            overflow-wrap: anywhere;
        }

        .gin-role {
            display: inline-flex;
            padding: 4px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
        }

        .gin-role.admin {
            background: #283521;
            color: var(--gin-green);
        }

        .gin-role.user {
            background: #2c3139;
            color: #c5cbd3;
        }

        /* TOMBOL AKSI */

        .gin-action-form {
            margin: 0;
        }

        .gin-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .gin-action.promote {
            background: var(--gin-green);
            color: #141b0d;
        }

        .gin-action.promote:hover {
            background: #d1ff8e;
        }

        .gin-action.demote {
            border-color: #743d43;
            background: #352126;
            color: var(--gin-red);
        }

        .gin-action.demote:hover {
            background: #492930;
        }

        /* EMPTY */

        .gin-empty {
            padding: 28px 15px;
            color: var(--gin-muted);
            font-size: 12px;
            text-align: center;
        }

        /* PAGINATION CUSTOM */

        .gin-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 17px;
            padding-top: 16px;
            border-top: 1px solid var(--gin-border);
        }

        .gin-page-info {
            color: var(--gin-muted);
            font-size: 11px;
        }

        .gin-page-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .gin-page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--gin-border);
            border-radius: 7px;
            background: #252930;
            color: var(--gin-text);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        a.gin-page-link:hover {
            border-color: var(--gin-green);
            color: var(--gin-green);
        }

        .gin-page-link.current {
            border-color: var(--gin-green);
            background: var(--gin-green);
            color: #141b0d;
        }

        .gin-page-link.disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .gin-page-ellipsis {
            color: var(--gin-muted);
            font-size: 11px;
            padding: 0 3px;
        }

        /* INFORMASI KEAMANAN */

        .gin-security-note {
            padding: 15px 17px;
            border: 1px solid var(--gin-border);
            border-radius: 10px;
            background: #171a20;
        }

        .gin-security-note strong {
            display: block;
            margin-bottom: 5px;
            font-size: 11px;
        }

        .gin-security-note p {
            margin: 0;
            color: var(--gin-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .gin-main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 650px) {
            .gin-panel {
                padding: 17px;
            }

            .gin-stat {
                padding: 15px;
            }

            .gin-stat-value {
                font-size: 27px;
            }

            .gin-pagination {
                flex-direction: column;
                align-items: stretch;
            }

            .gin-page-links {
                justify-content: center;
            }

            .gin-page-info {
                text-align: center;
            }
        }

        @media (max-width: 430px) {
            .gin-main {
                padding: 20px 16px 110px;
            }

            .gin-header h1 {
                font-size: 29px;
            }

            .gin-stats {
                gap: 10px;
            }

            .gin-panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <x-admin-navigation />

    <main class="gin-main">
        <div class="gin-container">

            <!-- HEADER -->

            <header class="gin-header">
                <div class="gin-eyebrow">
                    GYM IN / SUPER ADMIN
                </div>

                <h1>Manajemen Admin</h1>

                <p class="gin-subtitle">
                    Kelola hak akses tim GYM IN.
                    Angkat pengguna menjadi Admin atau
                    cabut akses Admin yang sudah diberikan.
                </p>
            </header>

            <!-- NOTIFIKASI -->

            @if (session('success'))
                <div class="gin-alert success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="gin-alert error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="gin-alert error" role="alert">
                    <strong>Periksa kembali permintaan:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- STATISTIK -->

            <section class="gin-stats">

                <article class="gin-stat">
                    <div class="gin-stat-label">
                        Total Admin
                    </div>

                    <div class="gin-stat-value green">
                        {{ number_format($totalAdmins) }}
                    </div>

                    <p class="gin-stat-note">
                        Admin bawahan yang dapat dikelola
                    </p>
                </article>

                <article class="gin-stat">
                    <div class="gin-stat-label">
                        Total Pengguna
                    </div>

                    <div class="gin-stat-value">
                        {{ number_format($totalUsers) }}
                    </div>

                    <p class="gin-stat-note">
                        Pengguna dengan role User
                    </p>
                </article>

            </section>

            <!-- DAFTAR ADMIN -->

            <section class="gin-panel">

                <header class="gin-panel-header">
                    <div>
                        <h2>Tim Admin</h2>

                        <p class="gin-panel-description">
                            Akun yang memiliki akses administrasi GYM IN.
                        </p>
                    </div>

                    <span class="gin-panel-count">
                        {{ number_format($totalAdmins) }} Admin
                    </span>
                </header>

                @if ($admins->count() > 0)

                    <div class="gin-table-wrap" tabindex="0"
                         aria-label="Daftar tim Admin">

                        <table class="gin-table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Tindakan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($admins as $admin)
                                    <tr>
                                        <td>
                                            <div class="gin-person-name">
                                                {{ $admin->name }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="gin-person-email">
                                                {{ $admin->email }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="gin-role admin">
                                                Admin
                                            </span>
                                        </td>

                                        <td>
                                            <form
                                                class="gin-action-form"
                                                method="POST"
                                                action="{{ route('admin.manage-admins.demote', $admin) }}"
                                                onsubmit="return confirm('Cabut akses Admin dari akun ini?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="gin-action demote"
                                                >
                                                    Cabut Admin
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>

                    <!-- PAGINATION ADMIN TANPA SVG -->

                    @if ($admins->hasPages())
                        <nav class="gin-pagination" aria-label="Halaman tim Admin">

                            <div class="gin-page-info">
                                {{ $admins->firstItem() }}
                                – {{ $admins->lastItem() }}
                                dari {{ $admins->total() }} Admin
                            </div>

                            <div class="gin-page-links">

                                @if ($admins->onFirstPage())
                                    <span class="gin-page-link disabled">
                                        Sebelumnya
                                    </span>
                                @else
                                    <a
                                        href="{{ $admins->previousPageUrl() }}"
                                        class="gin-page-link"
                                        rel="prev"
                                    >
                                        Sebelumnya
                                    </a>
                                @endif

                                @for (
                                    $page = max(1, $admins->currentPage() - 2);
                                    $page <= min($admins->lastPage(), $admins->currentPage() + 2);
                                    $page++
                                )
                                    @if ($page == $admins->currentPage())
                                        <span class="gin-page-link current"
                                              aria-current="page">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a
                                            href="{{ $admins->url($page) }}"
                                            class="gin-page-link"
                                        >
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($admins->hasMorePages())
                                    <a
                                        href="{{ $admins->nextPageUrl() }}"
                                        class="gin-page-link"
                                        rel="next"
                                    >
                                        Berikutnya
                                    </a>
                                @else
                                    <span class="gin-page-link disabled">
                                        Berikutnya
                                    </span>
                                @endif

                            </div>
                        </nav>
                    @endif

                @else

                    <div class="gin-empty">
                        Belum ada Admin bawahan yang dapat dikelola.
                    </div>

                @endif

            </section>

            <!-- DAFTAR USER -->

            <section class="gin-panel">

                <header class="gin-panel-header">
                    <div>
                        <h2>Pengguna Biasa</h2>

                        <p class="gin-panel-description">
                            Pilih pengguna yang ingin diberikan akses Admin.
                        </p>
                    </div>

                    <span class="gin-panel-count">
                        {{ number_format($totalUsers) }} Pengguna
                    </span>
                </header>

                @if ($users->count() > 0)

                    <div class="gin-table-wrap" tabindex="0"
                         aria-label="Daftar pengguna biasa">

                        <table class="gin-table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Tindakan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($users as $member)
                                    <tr>
                                        <td>
                                            <div class="gin-person-name">
                                                {{ $member->name }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="gin-person-email">
                                                {{ $member->email }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="gin-role user">
                                                User
                                            </span>
                                        </td>

                                        <td>
                                            <form
                                                class="gin-action-form"
                                                method="POST"
                                                action="{{ route('admin.manage-admins.promote', $member) }}"
                                                onsubmit="return confirm('Angkat pengguna ini menjadi Admin?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="gin-action promote"
                                                >
                                                    Jadikan Admin
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>

                    <!-- PAGINATION USER TANPA SVG -->

                    @if ($users->hasPages())
                        <nav class="gin-pagination" aria-label="Halaman pengguna biasa">

                            <div class="gin-page-info">
                                {{ $users->firstItem() }}
                                – {{ $users->lastItem() }}
                                dari {{ $users->total() }} Pengguna
                            </div>

                            <div class="gin-page-links">

                                @if ($users->onFirstPage())
                                    <span class="gin-page-link disabled">
                                        Sebelumnya
                                    </span>
                                @else
                                    <a
                                        href="{{ $users->previousPageUrl() }}"
                                        class="gin-page-link"
                                        rel="prev"
                                    >
                                        Sebelumnya
                                    </a>
                                @endif

                                @for (
                                    $page = max(1, $users->currentPage() - 2);
                                    $page <= min($users->lastPage(), $users->currentPage() + 2);
                                    $page++
                                )
                                    @if ($page == $users->currentPage())
                                        <span class="gin-page-link current"
                                              aria-current="page">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a
                                            href="{{ $users->url($page) }}"
                                            class="gin-page-link"
                                        >
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endfor

                                @if ($users->hasMorePages())
                                    <a
                                        href="{{ $users->nextPageUrl() }}"
                                        class="gin-page-link"
                                        rel="next"
                                    >
                                        Berikutnya
                                    </a>
                                @else
                                    <span class="gin-page-link disabled">
                                        Berikutnya
                                    </span>
                                @endif

                            </div>
                        </nav>
                    @endif

                @else

                    <div class="gin-empty">
                        Belum ada pengguna biasa yang dapat dijadikan Admin.
                    </div>

                @endif

            </section>

            <!-- KEAMANAN -->

            <div class="gin-security-note">
                <strong>Pengaturan Hak Akses</strong>

                <p>
                    Hanya Super Admin yang dapat mengelola akses Admin.
                    Akun Super Admin tidak termasuk dalam daftar ini.
                    Berikan akses hanya kepada pengguna terpercaya.
                </p>
            </div>

        </div>
    </main>

</body>
</html>
