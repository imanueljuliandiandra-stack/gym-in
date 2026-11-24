
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Laporan Postingan | GYM IN Admin</title>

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

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3,
        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px;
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

        /* TAB NAVIGASI */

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
            grid-template-columns: repeat(4, minmax(0, 1fr));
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

        .stat-value.yellow {
            color: var(--yellow);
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

        /* JUDUL DAN FILTER */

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

        /* DAFTAR LAPORAN */

        .report-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 15px;
        }

        .report-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .report-card:hover {
            border-color: #536047;
        }

        /* HEADER LAPORAN */

        .report-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .report-id {
            margin: 0 0 5px;
            font-size: 15px;
            font-weight: 600;
        }

        .report-date {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.pending {
            background: #332a20;
            color: var(--yellow);
        }

        .status.reviewed {
            background: #283521;
            color: var(--green);
        }

        .status.rejected {
            background: #352126;
            color: var(--red);
        }

        /* DETAIL LAPORAN */

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 16px;
            margin-bottom: 18px;
            padding: 15px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .detail {
            min-width: 0;
        }

        .detail-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .detail-value {
            color: var(--text);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* KONTEN LAPORAN */

        .section-label {
            margin: 0 0 9px;
            color: #d8dde3;
            font-size: 11px;
            font-weight: 700;
        }

        .reported-post {
            margin-bottom: 17px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #15181e;
        }

        .post-text {
            margin: 0 0 12px;
            color: #e2e5e9;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .post-text:last-child {
            margin-bottom: 0;
        }

        .post-image-link {
            display: block;
        }

        .post-image {
            display: block;
            width: 100%;
            max-height: 250px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #101216;
            object-fit: contain;
        }

        .post-status {
            margin-top: 12px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .post-status strong {
            font-weight: 700;
        }

        .post-status .published {
            color: var(--green);
        }

        .post-status .hidden {
            color: var(--red);
        }

        /* KETERANGAN PELAPOR */

        .description {
            margin-bottom: 17px;
            padding: 13px 14px;
            border-left: 2px solid #566b42;
            border-radius: 0 7px 7px 0;
            background: #171c19;
            color: #cfd5cf;
            font-size: 11px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* AKSI MODERASI */

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--border);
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

        .reject-button {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .reject-button:hover {
            background: #383e47;
        }

        /* RIWAYAT PENANGANAN */

        .review-info {
            display: grid;
            gap: 5px;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .review-info strong {
            color: var(--text);
            font-weight: 600;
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
            .report-list {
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

            .list-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .report-card {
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

            .report-top {
                flex-wrap: wrap;
            }

            .filters {
                width: 100%;
            }

            .filter {
                flex: 1;
            }

            .details {
                gap: 13px;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .actions form,
            .action-button {
                width: 100%;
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

                <h1>Laporan Postingan</h1>

                <p class="subtitle">
                    Periksa laporan pengguna dan tindak lanjuti
                    postingan yang melanggar aturan komunitas.
                </p>
            </header>

            <!-- TAB MODERASI -->

            <nav
                class="nav-tabs"
                aria-label="Navigasi moderasi postingan"
            >
                <a
                    href="{{ route('admin.forum.posts.index') }}"
                >
                    Semua Postingan
                </a>

                <a
                    href="{{ route('admin.forum.post-reports.index') }}"
                    class="active"
                    aria-current="page"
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

            <!-- ALASAN LAPORAN -->

            @php
                $reasonLabels = [
                    'spam' => 'Spam',
                    'harassment' => 'Pelecehan / Penghinaan',
                    'inappropriate' => 'Konten Tidak Pantas',
                    'other' => 'Lainnya',
                ];
            @endphp

            <!-- STATISTIK -->

            <section class="stats">

                <article class="stat">
                    <div class="stat-label">
                        Total Laporan
                    </div>

                    <div class="stat-value">
                        {{ number_format($counts['all']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Menunggu Pemeriksaan
                    </div>

                    <div class="stat-value yellow">
                        {{ number_format($counts['pending']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Ditindaklanjuti
                    </div>

                    <div class="stat-value green">
                        {{ number_format($counts['reviewed']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Ditolak
                    </div>

                    <div class="stat-value red">
                        {{ number_format($counts['rejected']) }}
                    </div>
                </article>

            </section>

            <!-- JUDUL DAN FILTER -->

            <div class="list-heading">
                <h2>Daftar Laporan</h2>

                <nav
                    class="filters"
                    aria-label="Filter status laporan"
                >
                    <a
                        href="{{ route('admin.forum.post-reports.index', ['status' => 'pending']) }}"
                        class="filter {{ $status === 'pending' ? 'active' : '' }}"
                        @if ($status === 'pending')
                            aria-current="page"
                        @endif
                    >
                        Menunggu
                    </a>

                    <a
                        href="{{ route('admin.forum.post-reports.index', ['status' => 'reviewed']) }}"
                        class="filter {{ $status === 'reviewed' ? 'active' : '' }}"
                        @if ($status === 'reviewed')
                            aria-current="page"
                        @endif
                    >
                        Ditindaklanjuti
                    </a>

                    <a
                        href="{{ route('admin.forum.post-reports.index', ['status' => 'rejected']) }}"
                        class="filter {{ $status === 'rejected' ? 'active' : '' }}"
                        @if ($status === 'rejected')
                            aria-current="page"
                        @endif
                    >
                        Ditolak
                    </a>

                    <a
                        href="{{ route('admin.forum.post-reports.index', ['status' => 'all']) }}"
                        class="filter {{ $status === 'all' ? 'active' : '' }}"
                        @if ($status === 'all')
                            aria-current="page"
                        @endif
                    >
                        Semua
                    </a>
                </nav>
            </div>

            <!-- DAFTAR LAPORAN -->

            @if ($reports->count() > 0)

                <section class="report-list">

                    @foreach ($reports as $report)

                        @php
                            $post = $report->post;

                            $statusLabel = match ($report->status) {
                                'pending' => 'Menunggu',
                                'reviewed' => 'Ditindaklanjuti',
                                'rejected' => 'Ditolak',
                                default => 'Tidak diketahui',
                            };
                        @endphp

                        <article class="report-card">

                            <!-- IDENTITAS LAPORAN -->

                            <div class="report-top">

                                <div>
                                    <h3 class="report-id">
                                        Laporan #{{ $report->id }}
                                    </h3>

                                    <div class="report-date">
                                        Dikirim
                                        {{ $report->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                        WIB
                                    </div>
                                </div>

                                <span class="status {{ $report->status }}">
                                    {{ $statusLabel }}
                                </span>

                            </div>

                            <!-- DETAIL PELAPOR -->

                            <div class="details">

                                <div class="detail">
                                    <div class="detail-label">
                                        Pelapor
                                    </div>

                                    <div class="detail-value">
                                        {{ $report->user?->name ?? 'User tidak tersedia' }}
                                    </div>
                                </div>

                                <div class="detail">
                                    <div class="detail-label">
                                        Pemilik Postingan
                                    </div>

                                    <div class="detail-value">
                                        {{ $post?->user?->name ?? 'User tidak tersedia' }}
                                    </div>
                                </div>

                                <div class="detail">
                                    <div class="detail-label">
                                        Alasan Laporan
                                    </div>

                                    <div class="detail-value">
                                        {{ $reasonLabels[$report->reason] ?? ucfirst($report->reason) }}
                                    </div>
                                </div>

                                <div class="detail">
                                    <div class="detail-label">
                                        ID Postingan
                                    </div>

                                    <div class="detail-value">
                                        {{ $post ? '#' . $post->id : 'Tidak tersedia' }}
                                    </div>
                                </div>

                            </div>

                            <!-- POSTINGAN DILAPORKAN -->

                            <div class="section-label">
                                Postingan yang Dilaporkan
                            </div>

                            <div class="reported-post">

                                @if ($post)

                                    @if (filled($post->content))
                                        <p class="post-text">{{ $post->content }}</p>
                                    @endif

                                    @if ($post->image_path)

                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image_path) }}"
                                            class="post-image-link"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Lihat gambar postingan #{{ $post->id }}"
                                        >
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image_path) }}"
                                                class="post-image"
                                                alt="Gambar postingan #{{ $post->id }} yang dilaporkan"
                                                loading="lazy"
                                            >
                                        </a>

                                    @endif

                                    <div class="post-status">
                                        Status Postingan:

                                        @if ($post->status === 'published')
                                            <strong class="published">
                                                Ditampilkan
                                            </strong>
                                        @else
                                            <strong class="hidden">
                                                Disembunyikan
                                            </strong>
                                        @endif
                                    </div>

                                @else

                                    <p class="post-text">
                                        Postingan tidak tersedia
                                        atau sudah dihapus.
                                    </p>

                                @endif

                            </div>

                            <!-- KETERANGAN PELAPOR -->

                            @if (filled($report->description))

                                <div class="section-label">
                                    Keterangan Tambahan Pelapor
                                </div>

                                <div class="description">{{ $report->description }}</div>

                            @endif

                            <!-- TINDAKAN ADMIN -->

                            @if ($report->status === 'pending')

                                <div class="actions">

                                    @if ($post)

                                        <form
                                            method="POST"
                                            action="{{ route('admin.forum.post-reports.hide', $report) }}"
                                            onsubmit="return confirm('Sembunyikan postingan ini dan selesaikan seluruh laporan yang masih menunggu?')"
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

                                    @endif

                                    <form
                                        method="POST"
                                        action="{{ route('admin.forum.post-reports.reject', $report) }}"
                                        onsubmit="return confirm('Tolak laporan ini tanpa mengubah status postingan?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="action-button reject-button"
                                        >
                                            Tolak Laporan
                                        </button>
                                    </form>

                                </div>

                            @else

                                <!-- RIWAYAT PEMERIKSAAN -->

                                <div class="review-info">

                                    <div>
                                        Ditangani oleh:
                                        <strong>
                                            {{ $report->reviewer?->name ?? 'Admin tidak tersedia' }}
                                        </strong>
                                    </div>

                                    @if ($report->reviewed_at)
                                        <div>
                                            Waktu:
                                            <strong>
                                                {{ $report->reviewed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                                WIB
                                            </strong>
                                        </div>
                                    @endif

                                </div>

                            @endif

                        </article>

                    @endforeach

                </section>

                <!-- PAGINATION -->

                @if ($reports->hasPages())
                    <div class="pagination">
                        {{ $reports->links() }}
                    </div>
                @endif

            @else

                <div class="empty">
                    Belum ada laporan postingan dengan status ini.
                </div>

            @endif

        </div>
    </main>

</body>
</html>
