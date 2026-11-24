
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Kelola Komentar | GYM IN Admin</title>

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

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3,
        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
        }

        /* LAYOUT ADMIN */

        .admin-main {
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

        /* NAVIGASI MODERASI */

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
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat {
            min-width: 0;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .stat-label {
            margin-bottom: 10px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.5;
        }

        .stat-value {
            margin: 0;
            color: var(--text);
            font-size: clamp(24px, 2.4vw, 31px);
            font-weight: 600;
            line-height: 1.2;
        }

        .stat-value.green {
            color: var(--green);
        }

        .stat-value.red {
            color: var(--red);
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

        /* PENCARIAN */

        .search-panel {
            margin-bottom: 25px;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .search-form {
            display: grid;
            grid-template-columns:
                minmax(180px, 2fr)
                minmax(120px, 1fr)
                minmax(120px, 1fr)
                auto;
            align-items: end;
            gap: 11px;
        }

        .field {
            min-width: 0;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #e4e8eb;
            font-size: 11px;
            font-weight: 600;
        }

        .field input,
        .field select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 40px;
            padding: 9px 12px;
            border: 1px solid #3c424b;
            border-radius: 8px;
            outline: none;
            background: #13161b;
            color: var(--text);
            font-size: 12px;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--green);
        }

        .field input::placeholder {
            color: #79818b;
        }

        .field select option {
            background: var(--surface);
            color: var(--text);
        }

        .search-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--green);
            color: #141b0d;
        }

        .btn-primary:hover {
            background: #d1ff8e;
        }

        .btn-secondary {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .btn-secondary:hover {
            background: #383e47;
        }

        /* JUDUL DAFTAR */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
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

        /* DAFTAR KOMENTAR */

        .comment-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 15px;
        }

        .comment-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .comment-card:hover {
            border-color: #536047;
        }

        /* IDENTITAS KOMENTAR */

        .comment-top {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 11px;
            margin-bottom: 15px;
        }

        .comment-author {
            width: 100%;
            min-width: 0;
        }

        .author {
            margin-bottom: 5px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: break-word;
        }

        .meta {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
            overflow-wrap: break-word;
        }

        /* STATUS KOMENTAR */

        .statuses {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 6px;
            width: 100%;
            min-width: 0;
        }

        .comment-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            width: auto;
            min-width: 0;
            min-height: 25px;
            margin: 0;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.4;
            white-space: nowrap;
        }

        .comment-status.is-published {
            color: var(--green);
            background: #283521;
        }

        .comment-status.is-hidden {
            color: var(--red);
            background: #352126;
        }

        .comment-status.is-main,
        .comment-status.is-reply {
            color: #c5cbd3;
            background: #2c3139;
        }

        .comment-status.is-warning {
            color: var(--yellow);
            background: #332a20;
        }

        /* ISI KOMENTAR */

        .comment-content {
            margin: 0 0 15px;
            color: #e2e5e9;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* KONTEKS BALASAN */

        .parent-context {
            margin-bottom: 15px;
            padding: 12px 14px;
            border-left: 2px solid #66717d;
            border-radius: 0 7px 7px 0;
            background: #171b21;
        }

        .context-label {
            margin-bottom: 6px;
            color: #d3d9e1;
            font-size: 10px;
            font-weight: 700;
        }

        .context-content {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .context-warning {
            margin-top: 8px;
            color: var(--yellow);
            font-size: 10px;
            line-height: 1.6;
        }

        /* METRIK KOMENTAR */

        .metrics {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 14px;
            padding: 12px 0;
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

        .metric.warning,
        .metric.warning strong {
            color: var(--yellow);
        }

        /* KONTEKS POSTINGAN */

        .post-context {
            margin-top: 14px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #15181e;
        }

        .post-context-title {
            margin-bottom: 7px;
            color: #d8dde3;
            font-size: 11px;
            font-weight: 700;
        }

        .post-context-text {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* AKSI ADMIN */

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 16px;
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

        .report-button {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .report-button:hover {
            background: #383e47;
        }

        .action-note {
            flex-basis: 100%;
            color: var(--yellow);
            font-size: 10px;
            line-height: 1.7;
        }

        /* DATA KOSONG */

        .empty {
            padding: 45px 20px;
            border: 1px dashed var(--border);
            border-radius: 13px;
            background: var(--surface);
            text-align: center;
        }

        .empty h3 {
            margin: 0 0 8px;
            color: var(--text);
            font-size: 17px;
            font-weight: 600;
        }

        .empty p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .empty .btn {
            margin-top: 15px;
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

        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .search-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1050px) {
            .comment-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 850px) {
            .admin-main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 650px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .comment-card {
                padding: 17px;
            }
        }

        @media (max-width: 560px) {
            .search-form {
                grid-template-columns: 1fr;
            }

            .search-actions {
                width: 100%;
            }

            .search-actions > * {
                flex: 1;
            }

            .actions {
                align-items: stretch;
                flex-direction: column;
            }

            .actions form,
            .actions .action-button {
                width: 100%;
            }

            .nav-tabs {
                gap: 15px;
            }

            .nav-tabs a {
                font-size: 11px;
            }
        }

        @media (max-width: 430px) {
            .admin-main {
                padding: 20px 16px 110px;
            }

            .header h1 {
                font-size: 29px;
            }

            .search-panel {
                padding: 16px;
            }

            .comment-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <x-admin-navigation />

    <main class="admin-main">
        <div class="container">

            <!-- HEADER -->

            <header class="header">
                <div class="eyebrow">
                    GYM IN / ADMIN
                </div>

                <h1>Kelola Komentar</h1>

                <p class="subtitle">
                    Pantau komentar dan balasan komunitas,
                    serta kelola konten yang melanggar aturan.
                </p>
            </header>

            <!-- TAB MODERASI -->

            <nav
                class="nav-tabs"
                aria-label="Navigasi moderasi komentar"
            >
                <a
                    href="{{ route('admin.forum.comments.index') }}"
                    class="active"
                    aria-current="page"
                >
                    Semua Komentar
                </a>

                <a
                    href="{{ route('admin.forum.reports.index') }}"
                >
                    Laporan Komentar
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
                    <div class="stat-label">Total Komentar</div>
                    <div class="stat-value">
                        {{ number_format($counts['all']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">Ditampilkan</div>
                    <div class="stat-value green">
                        {{ number_format($counts['published']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">Disembunyikan</div>
                    <div class="stat-value red">
                        {{ number_format($counts['hidden']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">Komentar Utama</div>
                    <div class="stat-value">
                        {{ number_format($counts['main']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">Total Balasan</div>
                    <div class="stat-value">
                        {{ number_format($counts['reply']) }}
                    </div>
                </article>

            </section>

            <!-- PENCARIAN -->

            <section class="search-panel">
                <form
                    method="GET"
                    action="{{ route('admin.forum.comments.index') }}"
                    class="search-form"
                >

                    <div class="field">
                        <label for="search">
                            Cari Komentar / Pengguna
                        </label>

                        <input
                            id="search"
                            type="search"
                            name="search"
                            maxlength="100"
                            value="{{ $search }}"
                            placeholder="Cari komentar atau nama user..."
                        >
                    </div>

                    <div class="field">
                        <label for="status">Status</label>

                        <select id="status" name="status">
                            <option
                                value="all"
                                @selected($status === 'all')
                            >
                                Semua Status
                            </option>

                            <option
                                value="published"
                                @selected($status === 'published')
                            >
                                Ditampilkan
                            </option>

                            <option
                                value="hidden"
                                @selected($status === 'hidden')
                            >
                                Disembunyikan
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="type">Jenis Komentar</label>

                        <select id="type" name="type">
                            <option
                                value="all"
                                @selected($type === 'all')
                            >
                                Semua Jenis
                            </option>

                            <option
                                value="main"
                                @selected($type === 'main')
                            >
                                Komentar Utama
                            </option>

                            <option
                                value="reply"
                                @selected($type === 'reply')
                            >
                                Balasan
                            </option>
                        </select>
                    </div>

                    <div class="search-actions">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Terapkan
                        </button>

                        <a
                            href="{{ route('admin.forum.comments.index') }}"
                            class="btn btn-secondary"
                        >
                            Reset
                        </a>
                    </div>

                </form>
            </section>

            <!-- DAFTAR KOMENTAR -->

            <div class="section-heading">
                <h2>Daftar Komentar</h2>

                <span class="result-count">
                    {{ number_format($comments->total()) }}
                    komentar ditemukan
                </span>
            </div>

            @if ($comments->count() > 0)

                <section class="comment-grid">

                    @foreach ($comments as $comment)

                        @php
                            $isReply = $comment->parent_id !== null;

                            $parentComment = $isReply
                                ? $comment->parent
                                : null;

                            $postIsHidden = !$comment->post
                                || $comment->post->status !== 'published';

                            $parentIsHidden = $isReply
                                && (
                                    !$parentComment
                                    || $parentComment->status !== 'published'
                                );

                            $notVisibleToUser =
                                $comment->status !== 'published'
                                || $postIsHidden
                                || $parentIsHidden;
                        @endphp

                        <article class="comment-card">

                            <!-- IDENTITAS KOMENTAR -->

                            <div class="comment-top">

                                <div class="comment-author">
                                    <div class="author">
                                        {{ $comment->user?->name ?? 'User tidak tersedia' }}
                                    </div>

                                    <div class="meta">
                                        Komentar #{{ $comment->id }}
                                        &bull;
                                        {{ $comment->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                        WIB
                                    </div>
                                </div>

                                <!-- STATUS: CLASS TIDAK BENTROK -->

                                <div class="statuses">

                                    @if ($isReply)
                                        <span class="comment-status is-reply">
                                            Balasan
                                        </span>
                                    @else
                                        <span class="comment-status is-main">
                                            Komentar Utama
                                        </span>
                                    @endif

                                    @if ($comment->status === 'published')
                                        <span class="comment-status is-published">
                                            Ditampilkan
                                        </span>
                                    @else
                                        <span class="comment-status is-hidden">
                                            Disembunyikan
                                        </span>
                                    @endif

                                    @if (
                                        $comment->status === 'published'
                                        && $notVisibleToUser
                                    )
                                        <span class="comment-status is-warning">
                                            Tidak Tampil di Forum
                                        </span>
                                    @endif

                                </div>

                            </div>

                            <!-- KOMENTAR INDUK -->

                            @if ($isReply)
                                <div class="parent-context">
                                    <div class="context-label">
                                        Membalas komentar
                                        {{ $parentComment?->user?->name ?? 'User tidak tersedia' }}
                                    </div>

                                    @if ($parentComment)

                                        <div class="context-content">{{ $parentComment->content }}</div>

                                        @if ($parentComment->status === 'hidden')
                                            <div class="context-warning">
                                                Komentar induk disembunyikan.
                                                Seluruh thread tidak tampil
                                                di Forum User.
                                            </div>
                                        @endif

                                    @else
                                        <div class="context-content">
                                            Komentar induk tidak tersedia.
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- ISI KOMENTAR -->

                            <div class="comment-content">{{ $comment->content }}</div>

                            <!-- METRIK -->

                            <div class="metrics">

                                <span class="metric">
                                    Postingan
                                    <strong>#{{ $comment->forum_post_id }}</strong>
                                </span>

                                <span class="metric">
                                    <strong>{{ $comment->reports_count }}</strong>
                                    Total Laporan
                                </span>

                                @if ($comment->pending_reports_count > 0)
                                    <span class="metric danger">
                                        <strong>{{ $comment->pending_reports_count }}</strong>
                                        Laporan Menunggu
                                    </span>
                                @endif

                                @if ($isReply)
                                    <span class="metric">
                                        Induk
                                        <strong>#{{ $comment->parent_id }}</strong>
                                    </span>
                                @endif

                                @if ($postIsHidden)
                                    <span class="metric warning">
                                        Postingan Tidak Aktif
                                    </span>
                                @endif

                            </div>

                            <!-- KONTEKS POSTINGAN -->

                            <div class="post-context">
                                <div class="post-context-title">
                                    Konteks Postingan
                                </div>

                                @if ($comment->post)
                                    <div class="post-context-text">{{ $comment->post->content ?: 'Postingan berupa gambar atau tanpa teks.' }}</div>
                                @else
                                    <div class="post-context-text">
                                        Postingan sudah tidak tersedia.
                                    </div>
                                @endif
                            </div>

                            <!-- MODERASI -->

                            <div class="actions">

                                @if ($comment->status === 'published')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.forum.comments.hide', $comment) }}"
                                        onsubmit="return confirm('Yakin ingin menyembunyikan komentar ini? Jika komentar utama disembunyikan, seluruh balasannya juga tidak akan tampil di Forum User.')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button hide-button"
                                        >
                                            {{ $isReply
                                                ? 'Sembunyikan Balasan'
                                                : 'Sembunyikan Komentar' }}
                                        </button>
                                    </form>

                                @else

                                    <form
                                        method="POST"
                                        action="{{ route('admin.forum.comments.restore', $comment) }}"
                                        onsubmit="return confirm('Yakin ingin memulihkan komentar atau balasan ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button restore-button"
                                        >
                                            {{ $isReply
                                                ? 'Pulihkan Balasan'
                                                : 'Pulihkan Komentar' }}
                                        </button>
                                    </form>

                                @endif

                                @if ($comment->reports_count > 0)
                                    <a
                                        href="{{ route('admin.forum.reports.index', ['status' => 'all']) }}"
                                        class="action-button report-button"
                                    >
                                        Lihat Laporan
                                    </a>
                                @endif

                                @if (
                                    $isReply
                                    && $parentIsHidden
                                    && $comment->status === 'hidden'
                                )
                                    <span class="action-note">
                                        Pulihkan komentar induknya
                                        terlebih dahulu sebelum
                                        memulihkan balasan.
                                    </span>
                                @endif

                            </div>

                        </article>

                    @endforeach

                </section>

                <!-- PAGINATION -->

                @if ($comments->hasPages())
                    <div class="pagination">
                        {{ $comments->links() }}
                    </div>
                @endif

            @else

                <div class="empty">
                    <h3>Tidak Ada Komentar</h3>

                    <p>
                        Tidak ditemukan komentar atau balasan
                        yang sesuai dengan pencarian dan filter.
                    </p>

                    <a
                        href="{{ route('admin.forum.comments.index') }}"
                        class="btn btn-secondary"
                    >
                        Tampilkan Semua
                    </a>
                </div>

            @endif

        </div>
    </main>

</body>
</html>
