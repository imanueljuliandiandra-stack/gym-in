
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Komunitas | GYM IN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-dark: #14171c;
            --border: #353a42;
            --green: #b8ff3b;
            --muted: #aab0b9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        button, input, textarea, select {
            font-family: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            cursor: pointer;
        }

        .page {
            min-height: 100vh;
            min-width: 0;
            margin-left: 250px;
            padding: 38px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .eyebrow {
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        h1 {
            margin: 12px 0;
            font-size: clamp(30px, 4vw, 44px);
        }

        .accent {
            color: var(--green);
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 20px;
            min-width: 0;
        }

        .notice {
            padding: 15px 18px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .notice.success {
            background: #263921;
            border: 1px solid #4f7739;
            color: #d7ffc0;
        }

        .notice.error {
            background: #41252a;
            border: 1px solid #78414a;
            color: #ffd1d1;
        }

        .notice ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .composer-header,
        .post-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /*
        |--------------------------------------------------------------------------
        | AVATAR PENGGUNA
        |--------------------------------------------------------------------------
        */

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #354428;
            border: 1px solid #536d3b;
            color: var(--green);

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;
            overflow: hidden;

            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .identity {
            flex: 1;
            min-width: 0;
        }

        .identity strong {
            display: block;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .identity small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .composer-title {
            margin: 0;
            font-size: 17px;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM POSTINGAN
        |--------------------------------------------------------------------------
        */

        .post-composer textarea {
            width: 100%;
            min-height: 115px;
            margin-top: 18px;
            padding: 15px;
            border: 1px solid #454b54;
            border-radius: 12px;
            background: var(--surface-dark);
            color: #fff;
            font-size: 13px;
            line-height: 1.8;
            outline: none;
            resize: vertical;
        }

        textarea:focus,
        select:focus {
            border-color: var(--green) !important;
            outline: none;
        }

        textarea::placeholder {
            color: #848c96;
        }

        .composer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .upload-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            background: #292f35;
            border: 1px solid #49525e;
            border-radius: 9px;
            color: #dce1e7;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .upload-label:hover {
            border-color: var(--green);
        }

        .upload-label input {
            display: none;
        }

        .publish-btn {
            padding: 12px 22px;
            background: var(--green);
            border: none;
            border-radius: 9px;
            color: #111318;
            font-size: 12px;
            font-weight: 800;
        }

        .publish-btn:hover {
            background: #d1ff88;
        }

        .publish-btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /*
        |--------------------------------------------------------------------------
        | PREVIEW GAMBAR
        |--------------------------------------------------------------------------
        */

        .image-preview {
            display: none;
            margin-top: 15px;
            padding: 12px;
            border: 1px solid #414a53;
            border-radius: 12px;
            background: #16191f;
        }

        .image-preview img {
            display: block;
            max-width: 100%;
            max-height: 300px;
            margin: auto;
            border-radius: 9px;
            object-fit: contain;
        }

        .preview-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            color: var(--muted);
            font-size: 11px;
        }

        .remove-image {
            border: none;
            background: transparent;
            color: #ffaaaa;
            font-size: 11px;
            font-weight: 700;
        }

        .helper {
            margin: 12px 0 0;
            color: #929aa5;
            font-size: 11px;
            line-height: 1.6;
        }

        /*
        |--------------------------------------------------------------------------
        | FEED POSTINGAN
        |--------------------------------------------------------------------------
        */

        .feed-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 30px 0 16px;
        }

        .feed-heading h2 {
            margin: 0;
            font-size: 21px;
        }

        .feed-label {
            padding: 8px 12px;
            border-radius: 999px;
            color: var(--green);
            background: #2c3b22;
            font-size: 11px;
            font-weight: 800;
        }

        .post-content {
            margin: 18px 0;
            color: #e0e5ea;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .post-photo {
            display: block;
            max-width: 100%;
            width: 100%;
            max-height: 540px;
            object-fit: contain;
            background: #111318;
            border: 1px solid #353a42;
            border-radius: 12px;
            margin: 15px 0;
        }

        /*
        |--------------------------------------------------------------------------
        | TOMBOL AKSI POSTINGAN
        |--------------------------------------------------------------------------
        */

        .post-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #343b44;
        }

        .action-form {
            display: inline;
            margin: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid #464e59;
            border-radius: 9px;
            background: #282d35;
            color: #e0e4e9;
            font-size: 12px;
            font-weight: 700;
        }

        .action-btn:hover {
            border-color: var(--green);
        }

        .action-btn.liked {
            color: var(--green);
            background: #2d3e23;
            border-color: #577b3a;
        }

        .action-btn.report-toggle {
            color: #ffb9b9;
            border-color: #72434a;
            background: #38252a;
        }

        .action-btn.report-toggle:hover {
            border-color: #ff9696;
        }

        .delete-btn {
            margin-left: auto;
            color: #ffb6b6;
            border-color: #72434a;
            background: #38252a;
        }

        .delete-btn:hover {
            border-color: #ff9999;
        }

        .action-btn.already-reported {
            color: #aab0b9;
            background: #252a30;
            border-color: #3c444c;
            opacity: .75;
            cursor: not-allowed;
        }

        .action-btn.already-reported:hover {
            border-color: #3c444c;
        }

        /*
        |--------------------------------------------------------------------------
        | LAPORAN POSTINGAN
        |--------------------------------------------------------------------------
        */

        .post-report-panel {
            margin-top: 16px;
            padding: 18px;
            border-radius: 13px;
            background: #15191e;
            border: 1px solid #4e454a;
        }

        .post-report-panel[hidden] {
            display: none;
        }

        .report-heading {
            margin: 0 0 7px;
            color: #ffbdbd;
            font-size: 14px;
            font-weight: 800;
        }

        .report-description {
            margin: 0 0 17px;
            font-size: 12px;
            line-height: 1.7;
            color: var(--muted);
        }

        .report-field {
            margin-bottom: 14px;
        }

        .report-field label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .report-field select,
        .report-field textarea {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            background: #111318;
            border: 1px solid #48515b;
            color: #fff;
            font-size: 12px;
        }

        .report-field textarea {
            min-height: 90px;
            resize: vertical;
            line-height: 1.7;
        }

        .report-submit {
            padding: 11px 16px;
            background: #67343b;
            border: 1px solid #96515c;
            color: #ffe1e1;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
        }

        .report-submit:hover {
            background: #794047;
        }

        .report-cancel {
            padding: 11px 14px;
            background: transparent;
            border: 1px solid #48515b;
            color: #e0e4e9;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            margin-left: 6px;
        }

        /*
        |--------------------------------------------------------------------------
        | EMPTY STATE
        |--------------------------------------------------------------------------
        */

        .empty-state {
            text-align: center;
            padding: 48px 24px;
        }

        .empty-icon {
            font-size: 39px;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-size: 20px;
            margin: 0 0 9px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            padding: 10px 14px;
            border: 1px solid #48515b;
            border-radius: 9px;
            color: #fff;
            font-weight: 700;
        }

        .pagination a:hover {
            border-color: var(--green);
        }

        .pagination .disabled {
            opacity: .4;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 850px) {
            .page {
                margin-left: 0;
                padding: 26px 18px 105px;
            }
        }

        @media (max-width: 540px) {
            .card {
                padding: 17px;
            }

            .post-actions {
                gap: 8px;
            }

            .action-btn {
                font-size: 11px;
                padding: 9px;
            }

            .composer-bottom {
                align-items: stretch;
            }

            .publish-btn {
                flex: 1;
            }

            .delete-btn {
                margin-left: 0;
            }

            .post-report-panel {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

@php
    $forumUser = auth()->user();

    $reportedPostIds = \App\Models\ForumPostReport::query()
        ->where('user_id', auth()->id())
        ->whereIn(
            'forum_post_id',
            $posts->getCollection()->pluck('id')
        )
        ->pluck('forum_post_id')
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<main class="page">
    <div class="container">

        <!-- HEADER -->

        <div class="eyebrow">
            GYM IN / COMMUNITY
        </div>

        <h1>
            Komunitas <span class="accent">GYM IN.</span>
        </h1>

        <p class="subtitle">
            Tempat berbagi cerita, pengalaman, dan semangat
            bersama pengguna GYM IN lainnya.
        </p>

        <!-- NOTIFIKASI -->

        @if(session('success'))
            <div class="notice success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="notice error" role="alert">
                <strong>Gagal memproses permintaan:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM BUAT POSTINGAN -->

        <section class="card">

            <div class="composer-header">

                <!-- AVATAR AKUN YANG LOGIN -->

                <div class="avatar">

                    @if($forumUser->avatar_url)

                        <img
                            src="{{ $forumUser->avatar_url }}"
                            alt="Foto profil {{ $forumUser->name }}"
                        >

                    @else

                        {{ $forumUser->avatar_initial }}

                    @endif

                </div>

                <div class="identity">

                    <strong>
                        {{ $forumUser->name }}
                    </strong>

                    <small>
                        Bagikan sesuatu dengan komunitas
                    </small>

                </div>

            </div>

            <form
                method="POST"
                action="{{ route('forum.store') }}"
                enctype="multipart/form-data"
                id="postForm"
                class="post-composer"
            >
                @csrf

                <textarea
                    name="content"
                    id="postContent"
                    maxlength="3000"
                    placeholder="Apa yang ingin kamu bagikan hari ini?"
                >{{ old('content') }}</textarea>

                <!-- PREVIEW GAMBAR -->

                <div class="image-preview" id="imagePreview">

                    <img
                        id="previewImage"
                        alt="Pratinjau gambar postingan"
                    >

                    <div class="preview-actions">

                        <span id="imageName">
                            Gambar dipilih
                        </span>

                        <button
                            type="button"
                            class="remove-image"
                            id="removeImage"
                        >
                            Hapus gambar
                        </button>

                    </div>

                </div>

                <div class="composer-bottom">

                    <label class="upload-label">

                        <span>▧</span>
                        Tambah Foto

                        <input
                            type="file"
                            name="image"
                            id="postImage"
                            accept="image/jpeg,image/png,image/webp"
                        >

                    </label>

                    <button
                        type="submit"
                        class="publish-btn"
                        id="publishBtn"
                    >
                        Kirim Postingan
                    </button>

                </div>

                <p class="helper">
                    Posting teks, satu gambar, atau keduanya.
                    Maksimal 3.000 karakter dan 5 MB per gambar.
                </p>

            </form>

        </section>

        <!-- FEED POSTINGAN -->

        <div class="feed-heading">

            <h2>Postingan Terbaru</h2>

            <span class="feed-label">
                KOMUNITAS
            </span>

        </div>

        @forelse($posts as $post)

            <article class="card">

                <!-- IDENTITAS PEMILIK POSTINGAN -->

                <div class="post-header">

                    <div class="avatar">

                        @if($post->user?->avatar_url)

                            <img
                                src="{{ $post->user->avatar_url }}"
                                alt="Foto profil {{ $post->user->name }}"
                                loading="lazy"
                            >

                        @else

                            {{ $post->user?->avatar_initial ?? 'U' }}

                        @endif

                    </div>

                    <div class="identity">

                        <strong>
                            {{ $post->user?->name ?? 'Pengguna GYM IN' }}
                        </strong>

                        <small
                            title="{{ $post->created_at->format('d M Y H:i') }}"
                        >
                            {{ $post->created_at->diffForHumans() }}
                        </small>

                    </div>

                </div>

                <!-- ISI POSTINGAN -->

                @if($post->content)

                    <div class="post-content">{{ $post->content }}</div>

                @endif

                <!-- GAMBAR POSTINGAN -->

                @if($post->image_path)

                    <a href="{{ route('forum.show', $post) }}">

                        <img
                            src="{{ asset('storage/' . $post->image_path) }}"
                            alt="Gambar postingan pengguna"
                            class="post-photo"
                            loading="lazy"
                        >

                    </a>

                @endif

                <!-- AKSI POSTINGAN -->

                <div class="post-actions">

                    <!-- LIKE -->

                    <form
                        class="action-form"
                        method="POST"
                        action="{{ route('forum.likes.toggle', $post) }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="action-btn {{ $post->liked_by_me ? 'liked' : '' }}"
                            aria-label="{{ $post->liked_by_me ? 'Batalkan like' : 'Sukai postingan' }}"
                        >
                            ♥
                            {{ $post->likes_count }}
                            {{ $post->liked_by_me ? 'Disukai' : 'Suka' }}
                        </button>

                    </form>

                    <!-- KOMENTAR -->

                    <a
                        href="{{ route('forum.show', $post) }}"
                        class="action-btn"
                    >
                        ◉ {{ $post->comments_count }} Komentar
                    </a>

                    <!-- HAPUS POSTINGAN SENDIRI -->

                    @if((int) $post->user_id === (int) auth()->id())

                        <form
                            method="POST"
                            action="{{ route('forum.destroy', $post) }}"
                            class="action-form"
                            onsubmit="return confirm('Yakin ingin menghapus postingan ini beserta seluruh komentarnya?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="action-btn delete-btn"
                            >
                                Hapus
                            </button>

                        </form>

                    @else

                        <!-- STATUS LAPORAN POSTINGAN -->

                        @if(in_array((int) $post->id, $reportedPostIds, true))

                            <button
                                type="button"
                                class="action-btn already-reported"
                                disabled
                                aria-label="Postingan sudah dilaporkan"
                            >
                                ✓ Sudah Dilaporkan
                            </button>

                        @else

                            <button
                                type="button"
                                class="action-btn report-toggle"
                                onclick="togglePostReport({{ $post->id }})"
                                aria-controls="post-report-{{ $post->id }}"
                                aria-expanded="false"
                                id="post-report-toggle-{{ $post->id }}"
                            >
                                ⚑ Laporkan
                            </button>

                        @endif

                    @endif

                </div>

                <!-- FORM LAPORAN POSTINGAN -->

                @if(
                    (int) $post->user_id !== (int) auth()->id()
                    && !in_array((int) $post->id, $reportedPostIds, true)
                )

                    <div
                        id="post-report-{{ $post->id }}"
                        class="post-report-panel"
                        hidden
                    >

                        <h3 class="report-heading">
                            Laporkan Postingan
                        </h3>

                        <p class="report-description">
                            Pilih alasan laporan. Admin akan memeriksa
                            postingan sebelum mengambil tindakan.
                        </p>

                        <form
                            method="POST"
                            action="{{ route('forum.posts.report', $post) }}"
                            onsubmit="return confirm('Kirim laporan postingan ini ke Admin?')"
                        >
                            @csrf

                            <div class="report-field">

                                <label for="post-reason-{{ $post->id }}">
                                    Alasan Laporan
                                </label>

                                <select
                                    name="reason"
                                    id="post-reason-{{ $post->id }}"
                                    required
                                >
                                    <option value="">
                                        Pilih alasan laporan
                                    </option>

                                    <option value="spam">
                                        Spam
                                    </option>

                                    <option value="harassment">
                                        Pelecehan atau Penghinaan
                                    </option>

                                    <option value="inappropriate">
                                        Konten Tidak Pantas
                                    </option>

                                    <option value="other">
                                        Lainnya
                                    </option>
                                </select>

                            </div>

                            <div class="report-field">

                                <label for="post-description-{{ $post->id }}">
                                    Penjelasan Tambahan (Opsional)
                                </label>

                                <textarea
                                    name="description"
                                    id="post-description-{{ $post->id }}"
                                    maxlength="1000"
                                    placeholder="Jelaskan bagian postingan yang menurutmu bermasalah..."
                                ></textarea>

                            </div>

                            <button
                                type="submit"
                                class="report-submit"
                            >
                                Kirim Laporan
                            </button>

                            <button
                                type="button"
                                class="report-cancel"
                                onclick="togglePostReport({{ $post->id }})"
                            >
                                Batal
                            </button>

                        </form>

                    </div>

                @endif

            </article>

        @empty

            <!-- BELUM ADA POSTINGAN -->

            <div class="card empty-state">

                <div class="empty-icon">💬</div>

                <h3>Belum Ada Postingan</h3>

                <p>
                    Jadilah orang pertama yang berbagi cerita
                    di komunitas GYM IN!
                </p>

            </div>

        @endforelse

        <!-- PAGINATION -->

        @if($posts->hasPages())

            <nav
                class="pagination"
                aria-label="Navigasi halaman forum"
            >

                @if($posts->onFirstPage())

                    <span class="disabled">
                        ← Sebelumnya
                    </span>

                @else

                    <a href="{{ $posts->previousPageUrl() }}">
                        ← Sebelumnya
                    </a>

                @endif

                <span>
                    Halaman {{ $posts->currentPage() }}
                    dari {{ $posts->lastPage() }}
                </span>

                @if($posts->hasMorePages())

                    <a href="{{ $posts->nextPageUrl() }}">
                        Berikutnya →
                    </a>

                @else

                    <span class="disabled">
                        Berikutnya →
                    </span>

                @endif

            </nav>

        @endif

    </div>
</main>

<script>
    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN / TUTUP FORM LAPORAN
    |--------------------------------------------------------------------------
    */

    function togglePostReport(postId) {
        const panel = document.getElementById(
            'post-report-' + postId
        );

        const button = document.getElementById(
            'post-report-toggle-' + postId
        );

        if (!panel) {
            return;
        }

        panel.hidden = !panel.hidden;

        if (button) {
            button.setAttribute(
                'aria-expanded',
                String(!panel.hidden)
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORM POSTINGAN DAN PREVIEW GAMBAR
    |--------------------------------------------------------------------------
    */

    document.addEventListener('DOMContentLoaded', function () {
        const postForm = document.getElementById('postForm');
        const postContent = document.getElementById('postContent');
        const postImage = document.getElementById('postImage');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const imageName = document.getElementById('imageName');
        const removeImage = document.getElementById('removeImage');
        const publishBtn = document.getElementById('publishBtn');

        let previewUrl = null;

        function clearPreview() {
            if (previewUrl !== null) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            postImage.value = '';
            previewImage.removeAttribute('src');
            imagePreview.style.display = 'none';
        }

        postImage.addEventListener('change', function () {
            const file = postImage.files[0];

            if (previewUrl !== null) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            previewImage.removeAttribute('src');
            imagePreview.style.display = 'none';

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Gunakan gambar JPG, PNG, atau WebP.');
                postImage.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 5 MB.');
                postImage.value = '';
                return;
            }

            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;
            imageName.textContent = file.name;
            imagePreview.style.display = 'block';
        });

        removeImage.addEventListener('click', clearPreview);

        postForm.addEventListener('submit', function (event) {
            const text = postContent.value.trim();
            const hasImage = postImage.files.length > 0;

            if (!text && !hasImage) {
                event.preventDefault();
                alert(
                    'Isi postingan atau tambahkan gambar terlebih dahulu.'
                );
                return;
            }

            publishBtn.disabled = true;
            publishBtn.textContent = 'Mengirim...';
        });
    });
</script>

</body>
</html>
