
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Katalog Makanan | GYM IN Admin</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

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

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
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

        /* TOMBOL */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 39px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            white-space: nowrap;
            transition: background .2s, border-color .2s;
        }

        .btn-primary {
            background: var(--green);
            color: #141b0d;
        }

        .btn-primary:hover {
            background: #d1ff8e;
        }

        .btn-outline {
            border-color: var(--border);
            background: #292e35;
            color: var(--text);
        }

        .btn-outline:hover {
            background: #383e47;
        }

        .btn-secondary {
            border-color: #465b30;
            background: #273221;
            color: var(--green);
        }

        .btn-secondary:hover {
            background: #35442b;
        }

        .btn-warning {
            border-color: #66533a;
            background: #30281f;
            color: var(--yellow);
        }

        .btn-warning:hover {
            background: #403322;
        }

        .btn-danger {
            border-color: #743d43;
            background: #352126;
            color: var(--red);
        }

        .btn-danger:hover {
            background: #492930;
        }

        .add-button {
            min-height: 42px;
            padding: 10px 17px;
            font-size: 12px;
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

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        /* STATISTIK */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 23px;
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
            color: var(--text);
            font-size: clamp(25px, 2.6vw, 32px);
            font-weight: 600;
            line-height: 1.2;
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

        /* PENCARIAN DAN FILTER */

        .filter-card {
            margin-bottom: 26px;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .filter-form {
            display: grid;
            grid-template-columns:
                minmax(180px, 2fr)
                minmax(145px, 1fr)
                auto;
            align-items: end;
            gap: 12px;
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

        .filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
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

        .section-info {
            color: var(--muted);
            font-size: 11px;
        }

        /* GRID MAKANAN */

        .food-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 15px;
        }

        .food-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            transition: border-color .2s;
        }

        .food-card:hover {
            border-color: #536047;
        }

        /* IDENTITAS MAKANAN */

        .food-top {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .food-image {
            display: block;
            flex-shrink: 0;
            width: 77px;
            height: 77px;
            border-radius: 9px;
            background: #30353d;
            object-fit: cover;
        }

        .food-image.placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            color: var(--muted);
            font-size: 10px;
            text-align: center;
        }

        .food-info {
            flex: 1;
            min-width: 0;
        }

        .food-name {
            margin: 0 0 5px;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .food-category {
            color: var(--muted);
            font-size: 11px;
        }

        .food-description {
            display: -webkit-box;
            margin: 8px 0 0;
            overflow: hidden;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        /* STATUS */

        .food-status {
            margin-top: 13px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.published {
            color: var(--green);
            background: #283521;
        }

        .status.draft {
            color: var(--yellow);
            background: #332a20;
        }

        .status.archived {
            color: var(--red);
            background: #352126;
        }

        /* NUTRISI */

        .nutrition {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
            margin-top: 16px;
            padding: 15px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .nutrition-item {
            min-width: 0;
            text-align: center;
        }

        .nutrition-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .nutrition-value {
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .nutrition-value small {
            color: var(--muted);
            font-size: 9px;
            font-weight: 500;
        }

        /* AKSI ADMIN */

        .food-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: auto;
            padding-top: 16px;
        }

        .food-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .food-actions form {
            margin: 0;
        }

        .food-id {
            color: var(--muted);
            font-size: 10px;
        }

        /* EMPTY STATE */

        .empty {
            grid-column: 1 / -1;
            padding: 50px 20px;
            border: 1px dashed var(--border);
            border-radius: 13px;
            background: var(--surface);
            text-align: center;
        }

        .empty h3 {
            margin: 0 0 9px;
            font-size: 19px;
            font-weight: 600;
        }

        .empty p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* PAGINATION */

        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .pagination-info {
            color: var(--muted);
            font-size: 11px;
        }

        .pagination-buttons {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 35px;
            height: 35px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface);
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
        }

        a.page-btn:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .page-btn.active {
            border-color: var(--green);
            background: var(--green);
            color: #141b0d;
        }

        .page-btn.disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .page-dots {
            color: var(--muted);
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .nutrition {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                row-gap: 13px;
            }
        }

        @media (max-width: 1000px) {
            .food-grid {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: 1 / -1;
            }

            .nutrition {
                grid-template-columns: repeat(5, minmax(0, 1fr));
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
                padding: 16px;
            }

            .stat-value {
                font-size: 27px;
            }

            .header {
                align-items: flex-start;
            }

            .add-button {
                width: 100%;
            }

            .pagination {
                flex-direction: column;
                align-items: stretch;
            }

            .pagination-info {
                text-align: center;
            }

            .pagination-buttons {
                justify-content: center;
            }
        }

        @media (max-width: 520px) {
            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
            }

            .filter-actions .btn {
                flex: 1;
            }

            .nutrition {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .food-card {
                padding: 17px;
            }

            .food-image {
                width: 68px;
                height: 68px;
            }

            .food-name {
                font-size: 15px;
            }

            .food-actions {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .nutrition {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition: none !important;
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

                    <h1>Katalog Makanan</h1>

                    <p class="subtitle">
                        Kelola makanan dan kandungan gizi
                        untuk Food Tracking pengguna.
                    </p>
                </div>

                <a
                    href="{{ route('admin.foods.create') }}"
                    class="btn btn-primary add-button"
                >
                    + Tambah Makanan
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
                        Total Makanan
                    </div>

                    <div class="stat-value">
                        {{ number_format($counts['all']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Dipublikasikan
                    </div>

                    <div class="stat-value green">
                        {{ number_format($counts['published']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Draft
                    </div>

                    <div class="stat-value yellow">
                        {{ number_format($counts['draft']) }}
                    </div>
                </article>

                <article class="stat">
                    <div class="stat-label">
                        Diarsipkan
                    </div>

                    <div class="stat-value red">
                        {{ number_format($counts['archived']) }}
                    </div>
                </article>

            </section>

            <!-- PENCARIAN DAN FILTER -->

            <section class="filter-card">
                <form
                    method="GET"
                    action="{{ route('admin.foods.index') }}"
                    class="filter-form"
                >

                    <div class="field">
                        <label for="search">
                            Cari Makanan
                        </label>

                        <input
                            id="search"
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama makanan..."
                        >
                    </div>

                    <div class="field">
                        <label for="status">
                            Filter Status
                        </label>

                        <select id="status" name="status">
                            <option value="">
                                Semua Status
                            </option>

                            <option
                                value="published"
                                @selected($status === 'published')
                            >
                                Dipublikasikan
                            </option>

                            <option
                                value="draft"
                                @selected($status === 'draft')
                            >
                                Draft
                            </option>

                            <option
                                value="archived"
                                @selected($status === 'archived')
                            >
                                Diarsipkan
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Cari
                        </button>

                        <a
                            href="{{ route('admin.foods.index') }}"
                            class="btn btn-outline"
                        >
                            Reset
                        </a>
                    </div>

                </form>
            </section>

            <!-- DAFTAR MAKANAN -->

            <div class="section-heading">
                <h2>Daftar Makanan</h2>

                <span class="section-info">
                    {{ number_format($foods->total()) }}
                    hasil · Nutrisi per 100 gram
                </span>
            </div>

            <section class="food-grid">

                @forelse ($foods as $food)

                    <article class="food-card">

                        <!-- IDENTITAS -->

                        <div class="food-top">

                            @if ($food->image_path)
                                <img
                                    src="{{ asset('storage/' . $food->image_path) }}"
                                    alt="Foto {{ $food->name }}"
                                    class="food-image"
                                    loading="lazy"
                                >
                            @else
                                <div class="food-image placeholder">
                                    Tanpa Foto
                                </div>
                            @endif

                            <div class="food-info">
                                <h3 class="food-name">
                                    {{ $food->name }}
                                </h3>

                                <div class="food-category">
                                    {{ $food->category ?: 'Tanpa kategori' }}
                                </div>

                                @if ($food->description)
                                    <p class="food-description">
                                        {{ $food->description }}
                                    </p>
                                @endif
                            </div>

                        </div>

                        <!-- STATUS MAKANAN -->

                        <div class="food-status">
                            <span class="status {{ $food->status }}">
                                {{ match ($food->status) {
                                    'published' => 'DIPUBLIKASIKAN',
                                    'draft' => 'DRAFT',
                                    'archived' => 'DIARSIPKAN',
                                    default => strtoupper($food->status),
                                } }}
                            </span>
                        </div>

                        <!-- NUTRISI -->

                        <div class="nutrition">

                            <div class="nutrition-item">
                                <div class="nutrition-label">
                                    Kalori
                                </div>

                                <div class="nutrition-value">
                                    {{ number_format($food->calories, 1, ',', '.') }}
                                    <small>kkal</small>
                                </div>
                            </div>

                            <div class="nutrition-item">
                                <div class="nutrition-label">
                                    Protein
                                </div>

                                <div class="nutrition-value">
                                    {{ number_format($food->protein_g, 1, ',', '.') }}
                                    <small>g</small>
                                </div>
                            </div>

                            <div class="nutrition-item">
                                <div class="nutrition-label">
                                    Karbo
                                </div>

                                <div class="nutrition-value">
                                    {{ number_format($food->carbs_g, 1, ',', '.') }}
                                    <small>g</small>
                                </div>
                            </div>

                            <div class="nutrition-item">
                                <div class="nutrition-label">
                                    Lemak
                                </div>

                                <div class="nutrition-value">
                                    {{ number_format($food->fat_g, 1, ',', '.') }}
                                    <small>g</small>
                                </div>
                            </div>

                            <div class="nutrition-item">
                                <div class="nutrition-label">
                                    Serat
                                </div>

                                <div class="nutrition-value">
                                    {{ number_format($food->fiber_g, 1, ',', '.') }}
                                    <small>g</small>
                                </div>
                            </div>

                        </div>

                        <!-- AKSI ADMIN -->

                        <div class="food-footer">

                            <div class="food-actions">

                                <a
                                    href="{{ route('admin.foods.edit', $food) }}"
                                    class="btn btn-outline"
                                >
                                    Edit
                                </a>

                                @if ($food->status === 'draft')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.foods.publish', $food) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-secondary"
                                        >
                                            Publish
                                        </button>
                                    </form>

                                @endif

                                @if ($food->status !== 'archived')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.foods.archive', $food) }}"
                                        onsubmit="return confirm('Arsipkan makanan ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-warning"
                                        >
                                            Arsipkan
                                        </button>
                                    </form>

                                @else

                                    <form
                                        method="POST"
                                        action="{{ route('admin.foods.restore', $food) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-secondary"
                                        >
                                            Pulihkan
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.foods.destroy', $food) }}"
                                        onsubmit="return confirm('PERINGATAN!\n\nHapus permanen makanan ini?\n\nTindakan tidak dapat dibatalkan. Makanan yang sudah digunakan dalam riwayat pengguna tidak dapat dihapus.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                            aria-label="Hapus permanen {{ $food->name }}"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                @endif

                            </div>

                            <span class="food-id">
                                ID #{{ $food->id }}
                            </span>

                        </div>

                    </article>

                @empty

                    <div class="empty">
                        <h3>Tidak Ada Makanan</h3>

                        <p>
                            Tidak ditemukan makanan yang sesuai
                            dengan pencarian atau filter saat ini.
                        </p>
                    </div>

                @endforelse

            </section>

            <!-- PAGINATION -->

            @if ($foods->hasPages())

                @php
                    $currentPage = $foods->currentPage();
                    $lastPage = $foods->lastPage();
                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($lastPage, $currentPage + 2);
                @endphp

                <nav
                    class="pagination"
                    aria-label="Navigasi halaman makanan"
                >

                    <div class="pagination-info">
                        Menampilkan {{ $foods->firstItem() }}
                        – {{ $foods->lastItem() }}
                        dari {{ number_format($foods->total()) }} makanan
                    </div>

                    <div class="pagination-buttons">

                        @if ($foods->onFirstPage())
                            <span class="page-btn disabled">
                                Sebelumnya
                            </span>
                        @else
                            <a
                                href="{{ $foods->previousPageUrl() }}"
                                class="page-btn"
                                rel="prev"
                            >
                                Sebelumnya
                            </a>
                        @endif

                        @if ($startPage > 1)
                            <a
                                href="{{ $foods->url(1) }}"
                                class="page-btn"
                            >
                                1
                            </a>

                            @if ($startPage > 2)
                                <span class="page-dots">...</span>
                            @endif
                        @endif

                        @for ($page = $startPage; $page <= $endPage; $page++)

                            @if ($page === $currentPage)
                                <span
                                    class="page-btn active"
                                    aria-current="page"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $foods->url($page) }}"
                                    class="page-btn"
                                >
                                    {{ $page }}
                                </a>
                            @endif

                        @endfor

                        @if ($endPage < $lastPage)
                            @if ($endPage < $lastPage - 1)
                                <span class="page-dots">...</span>
                            @endif

                            <a
                                href="{{ $foods->url($lastPage) }}"
                                class="page-btn"
                            >
                                {{ $lastPage }}
                            </a>
                        @endif

                        @if ($foods->hasMorePages())
                            <a
                                href="{{ $foods->nextPageUrl() }}"
                                class="page-btn"
                                rel="next"
                            >
                                Berikutnya
                            </a>
                        @else
                            <span class="page-btn disabled">
                                Berikutnya
                            </span>
                        @endif

                    </div>

                </nav>

            @endif

        </div>
    </main>

</body>
</html>
