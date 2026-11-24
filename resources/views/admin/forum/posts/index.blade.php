
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Kelola Postingan | GYM IN Admin</title>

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
            padding-bottom: 25px;
            margin-bottom: 23px;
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

        /* TAB MODERASI */

        .nav-tabs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .nav-tabs a {
            display: inline-flex;
            align-items: center;
            min-height: 43px;
            padding: 0 2px 12px;
            border-bottom: 2px solid transparent;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-tabs a:hover {
            color: var(--text);
        }

        .nav-tabs a.active {
            border-bottom-color: var(--green);
            color: var(--green);
        }

        /* STATISTIK */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 24px;
        }

        .stat {
            min-width: 0;
            padding: 19px 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .stat-label {
            margin-bottom: 11px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stat-value {
            margin: 0;
            font-size: clamp(25px, 2.6vw, 32px);
            font-weight: 600;
            line-height: 1.2;
        }

        .stat-value.green {
            color: var(--green);
        }

        .stat-value.red {
            color: var(--red);
        }

        /* FILTER */

        .list-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 17px;
        }

        .list-heading h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .filter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 35px;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface);
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            transition: background .2s;
        }

        .filter:hover {
            background: var(--surface-alt);
            color: var(--text);
        }

        .filter.active {
            border-color: #4b6134;
            background: #283521;
            color: var(--green);
        }

        /* NOTIFIKASI */

        .alert {
            margin-bottom: 19px;
            padding: 13px 16px;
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

        .alert-warning {
            border-color: #625139;
            background: #2c261e;
            color: var(--yellow);
        }

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        /* DAFTAR POSTINGAN */

        .post-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 15px;
        }

        .post-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .post-card:hover {
            border-color: #536047;
        }

        /* IDENTITAS POSTINGAN */

        .post-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .post-author {
            min-width: 0;
        }

        .author {
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .meta {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* STATUS POSTINGAN */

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

        .status.published {
            background: #283521;
            color: var(--green);
        }

        .status.hidden {
            background: #352126;
            color: var(--red);
        }

        /* KONTEN */

        .post-content {
            margin-bottom: 14px;
            color: #e2e5e9;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .post-image-link {
            display: block;
            margin-bottom: 16px;
        }

        .post-image {
            display: block;
            width: 100%;
            max-height: 250px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #101216;
            object-fit: contain;
        }

        /* METRIK */

        .metrics {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 15px;
            margin-top: auto;
            padding: 13px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .metric {
            white-space: nowrap;
        }

        .metric strong {
            color: var(--text);
            font-weight: 700;
        }

        .metric.danger,
        .metric.danger strong {
            color: var(--red);
        }

        /* TINDAKAN MODERASI */

        .actions {
            margin-top: 15px;
        }

        .actions form {
            margin: 0;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }

        .hide-button {
            border-color: #743d43;
            background: #352126;
            color: var(--red);
        }

        .hide-button:hover {
            background: #492930;
        }

        .restore-button {
            background: var(--green);
            color: #141b0d;
        }

        .restore-button:hover {
            background: #d1ff8e;
        }

        /* EMPTY STATE */

        .empty {
            padding: 45px 20px;
            border: 1px dashed var(--border);
            border-radius: 13px;
            background: var(--surface);
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 24px;
        }

        .pagination nav {
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            color: var(--green);
        }

        .pagination span {
            color: var(--muted);
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .post-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 850px) {
            .main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 650px) {
            .stats {
                gap: 10px;
            }

            .stat {
                padding: 15px;
            }

            .stat-value {
                font-size: 26px;
            }

            .stat-label {
                font-size: 10px;
            }

            .list-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .post-card {
                padding: 17px;
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 20px 16px 110px;
            }

            .header h1 {
                font-size: 29px;
            }

            .nav-tabs {
                gap: 15px;
            }

            .nav-tabs a {
                font-size: 11px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .post-top {
                flex-wrap: wrap;
            }

            .filters {
                width: 100%;
            }

            .filter {
                flex: 1;
            }

            .action-button {
                width: 100%;
            }

            .metrics {
                gap: 8px 12px;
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
                <div class="eyebrow">
                    GYM IN / ADMIN
                </div>

                <h1>Kelola Postingan</h1>

                <p class="subtitle">
                    Pantau postingan komunitas dan kelola
                    konten yang melanggar aturan.
                </p>
            </header>

            <!-- TAB MODERASI -->

            <nav
                class="nav-tabs"
                aria-label="Navigasi moderasi postingan"
            >
                <a
                    href="{{ route('admin.forum.posts.index') }}"
                    class="active"
                    aria-current="page"
                >
                    Semua Postingan
                </a>

                <a
                    href="{{ route('admin.forum.post-reports.index') }}"
                >
                    Laporan Postingan
                </a>
            </nav>

            <!-- NOTIFIKASI -->

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- STATISTIK -->

            <section class="stats">
                <article class="stat">
                    <div class="stat-label">
                        Total Postingan
                    </div>

                    <div class="stat-value">
                        {{ number_format($counts['all']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Ditampilkan
                    </div>

                    <div class="stat-value green">
                        {{ number_format($counts['published']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Disembunyikan
                    </div>

                    <div class="stat-value red">
                        {{ number_format($counts['hidden']) }}
                    </div>
                </article>
            </section>

            <!-- FILTER DAN JUDUL DAFTAR -->

            <div class="list-heading">
                <h2>Daftar Postingan</h2>

                <nav
                    class="filters"
                    aria-label="Filter status postingan"
                >
                    <a
                        href="{{ route('admin.forum.posts.index', ['status' => 'all']) }}"
                        class="filter {{ $status === 'all' ? 'active' : '' }}"
                        @if ($status === 'all')
                            aria-current="page"
                        @endif
                    >
                        Semua
                    </a>

                    <a
                        href="{{ route('admin.forum.posts.index', ['status' => 'published']) }}"
                        class="filter {{ $status === 'published' ? 'active' : '' }}"
                        @if ($status === 'published')
                            aria-current="page"
                        @endif
                    >
                        Ditampilkan
                    </a>

                    <a
                        href="{{ route('admin.forum.posts.index', ['status' => 'hidden']) }}"
                        class="filter {{ $status === 'hidden' ? 'active' : '' }}"
                        @if ($status === 'hidden')
                            aria-current="page"
                        @endif
                    >
                        Disembunyikan
                    </a>
                </nav>
            </div>

            <!-- DAFTAR POSTINGAN -->

            @if ($posts->count() > 0)

                <section class="post-grid">

                    @foreach ($posts as $post)

                        <article class="post-card">

                            <!-- IDENTITAS POSTINGAN -->

                            <div class="post-top">

                                <div class="post-author">
                                    <div class="author">
                                        {{ $post->user?->name ?? 'User tidak tersedia' }}
                                    </div>

                                    <div class="meta">
                                        Postingan #{{ $post->id }}
                                        &bull;
                                        {{ $post->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                        WIB
                                    </div>
                                </div>

                                <span class="status {{ $post->status === 'published' ? 'published' : 'hidden' }}">
                                    {{ $post->status === 'published'
                                        ? 'Ditampilkan'
                                        : 'Disembunyikan' }}
                                </span>

                            </div>

                            <!-- KONTEN -->

                            @if (filled($post->content))
                                <p class="post-content">{{ $post->content }}</p>
                            @endif

                            <!-- GAMBAR -->

                            @if ($post->image_path)

                                <a
                                    href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image_path) }}"
                                    class="post-image-link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Lihat gambar postingan #{{ $post->id }}"
                                >
                                    <img
                                        class="post-image"
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image_path) }}"
                                        alt="Gambar postingan #{{ $post->id }}"
                                        loading="lazy"
                                    >
                                </a>

                            @endif

                            <!-- METRIK -->

                            <div class="metrics">

                                <span class="metric">
                                    <strong>{{ $post->likes_count }}</strong>
                                    Like
                                </span>

                                <span class="metric">
                                    <strong>{{ $post->comments_count }}</strong>
                                    Komentar
                                </span>

                                <span class="metric {{ $post->pending_reports_count > 0 ? 'danger' : '' }}">
                                    <strong>{{ $post->pending_reports_count }}</strong>
                                    Laporan Pending
                                </span>

                                <span class="metric">
                                    <strong>{{ $post->reports_count }}</strong>
                                    Total Laporan
                                </span>

                            </div>

                            <!-- AKSI ADMIN -->

                            <div class="actions">

                                @if ($post->status === 'published')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.forum.posts.hide', $post) }}"
                                        onsubmit="return confirm('Sembunyikan postingan ini dari seluruh User?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button hide-button"
                                        >
                                            Sembunyikan Postingan
                                        </button>
                                    </form>

                                @else

                                    <form
                                        method="POST"
                                        action="{{ route('admin.forum.posts.restore', $post) }}"
                                        onsubmit="return confirm('Pulihkan postingan ini agar kembali terlihat oleh User?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button restore-button"
                                        >
                                            Pulihkan Postingan
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </article>

                    @endforeach

                </section>

                <!-- PAGINATION -->

                @if ($posts->hasPages())
                    <div class="pagination">
                        {{ $posts->links() }}
                    </div>
                @endif

            @else

                <div class="empty">
                    Tidak ada postingan untuk filter yang dipilih.
                </div>

            @endif

        </div>
    </main>

</body>
</html>
