
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Postingan | GYM IN</title>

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

        a {
            color: inherit;
            text-decoration: none;
        }

        button, textarea, select {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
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
            margin: 12px 0 25px;
            font-size: clamp(28px, 4vw, 38px);
        }

        .accent {
            color: var(--green);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            margin-bottom: 23px;
            border: 1px solid #47505a;
            border-radius: 9px;
            color: #d6dbe1;
            font-size: 12px;
            font-weight: 700;
        }

        .back-link:hover {
            border-color: var(--green);
        }

        .card {
            padding: 23px;
            margin-bottom: 19px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            min-width: 0;
        }

        .post-header,
        .comment-header {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0;
            padding: 0;
        }

        /*
        |--------------------------------------------------------------------------
        | FOTO PROFIL PENGGUNA
        |--------------------------------------------------------------------------
        */

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            overflow: hidden;
            border: 1px solid #57733e;
            border-radius: 50%;
            background: #324328;
            color: var(--green);
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar.small {
            width: 35px;
            height: 35px;
            font-size: 13px;
        }

        .avatar.reply-avatar {
            width: 31px;
            height: 31px;
            font-size: 12px;
        }

        .identity {
            min-width: 0;
            flex: 1;
        }

        .identity strong {
            display: block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .identity small {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        /*
        |--------------------------------------------------------------------------
        | POSTINGAN UTAMA
        |--------------------------------------------------------------------------
        */

        .post-content {
            margin: 20px 0;
            color: #e1e5e9;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .post-photo {
            display: block;
            width: 100%;
            max-width: 100%;
            max-height: 600px;
            margin: 15px 0;
            object-fit: contain;
            background: #111318;
            border: 1px solid #343a42;
            border-radius: 12px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 16px;
            margin-top: 18px;
            border-top: 1px solid #343a42;
        }

        .actions form,
        .comment-actions form {
            display: inline-flex;
            margin: 0;
            padding: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #48505a;
            border-radius: 9px;
            background: #282e35;
            color: #e5e9ed;
            font-size: 12px;
            font-weight: 700;
        }

        .action-btn:hover:not(:disabled) {
            border-color: var(--green);
        }

        .action-btn.liked {
            border-color: #567e36;
            background: #2b3c21;
            color: var(--green);
        }

        .action-btn.danger {
            border-color: #7c464d;
            background: #39262a;
            color: #ffbaba;
        }

        .action-btn.already-reported {
            color: #aab0b9;
            background: #252a30;
            border-color: #3c444c;
            opacity: .75;
            cursor: not-allowed;
        }

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        .notice {
            padding: 15px 18px;
            margin-bottom: 20px;
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.7;
        }

        .notice.success {
            background: #263921;
            border: 1px solid #4f7739;
            color: #d7ffc0;
        }

        .notice.error {
            background: #43272c;
            border: 1px solid #824751;
            color: #ffd4d4;
        }

        .notice ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        /*
        |--------------------------------------------------------------------------
        | JUDUL KOMENTAR
        |--------------------------------------------------------------------------
        */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 26px 0 17px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 22px;
        }

        .count {
            padding: 8px 12px;
            background: #2c3d22;
            color: var(--green);
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM KOMENTAR DAN BALASAN
        |--------------------------------------------------------------------------
        */

        .comment-form textarea,
        .reply-form textarea {
            display: block;
            width: 100%;
            min-height: 100px;
            margin: 0 0 12px;
            padding: 14px;
            background: var(--surface-dark);
            border: 1px solid #48505a;
            border-radius: 10px;
            color: #fff;
            font-size: 13px;
            line-height: 1.8;
            resize: vertical;
            outline: none;
        }

        .reply-form textarea {
            min-height: 85px;
        }

        .comment-form textarea:focus,
        .reply-form textarea:focus,
        .report-fields select:focus,
        .report-fields textarea:focus {
            border-color: var(--green);
            outline: none;
        }

        .send-btn {
            padding: 12px 19px;
            border: 0;
            border-radius: 9px;
            background: var(--green);
            color: #111318;
            font-size: 12px;
            font-weight: 800;
        }

        .send-btn:hover {
            background: #d2ff89;
        }

        /*
        |--------------------------------------------------------------------------
        | KOMENTAR UTAMA
        |--------------------------------------------------------------------------
        */

        .comment-item {
            padding: 20px 0;
            border-bottom: 1px solid #343a42;
            min-width: 0;
        }

        .comment-item:first-child {
            padding-top: 0;
        }

        .comment-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .comment-text {
            display: block;
            margin: 11px 0 12px;
            padding: 0;
            min-height: 0;
            color: #dce1e6;
            font-size: 13px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .comment-actions {
            display: flex;
            align-items: center;
            gap: 13px;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
        }

        .small-btn {
            border: none;
            padding: 5px 0;
            background: transparent;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .small-btn:hover:not(:disabled) {
            color: var(--green);
        }

        .small-btn.danger {
            color: #ffadad;
        }

        .small-btn.already-reported {
            color: #8f98a3;
            opacity: .8;
            cursor: not-allowed;
        }

        .small-btn.reply-trigger {
            color: var(--green);
        }

        .small-btn.reply-trigger:hover {
            color: #d1ff8a;
        }

        /*
        |--------------------------------------------------------------------------
        | BALASAN KOMENTAR
        |--------------------------------------------------------------------------
        */

        .reply-count {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 15px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
        }

        .replies-container {
            margin: 13px 0 0 17px;
            padding-left: 17px;
            border-left: 2px solid #3d4e32;
        }

        .reply-item {
            display: block;
            padding: 13px 0;
            margin: 0;
            border-bottom: 1px solid #30363e;
            min-width: 0;
        }

        .reply-item:first-child {
            padding-top: 0;
        }

        .reply-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .reply-item .comment-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reply-item .comment-text {
            margin: 9px 0 11px;
        }

        .reply-item .comment-actions {
            gap: 14px;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM BALAS KOMENTAR
        |--------------------------------------------------------------------------
        */

        .reply-panel {
            margin-top: 15px;
            padding: 15px;
            background: #151a1e;
            border: 1px solid #43513b;
            border-radius: 12px;
        }

        .reply-panel[hidden] {
            display: none;
        }

        .reply-panel-heading {
            margin-bottom: 11px;
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
        }

        .reply-target {
            display: inline-block;
            margin-bottom: 12px;
            padding: 7px 10px;
            background: #2d3a25;
            border-radius: 7px;
            color: #d6ffbd;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .reply-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .reply-cancel {
            padding: 11px 15px;
            border-radius: 9px;
            border: 1px solid #48515b;
            background: transparent;
            color: #dce1e6;
            font-size: 12px;
            font-weight: 700;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM LAPORAN
        |--------------------------------------------------------------------------
        */

        .report-menu {
            margin-top: 15px;
            padding: 17px;
            background: #171b21;
            border: 1px solid #464d58;
            border-radius: 11px;
        }

        .report-menu[hidden] {
            display: none;
        }

        .report-menu h3 {
            margin: 0 0 8px;
            color: #ffb7b7;
            font-size: 14px;
        }

        .report-note {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .report-fields label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 700;
        }

        .report-fields select,
        .report-fields textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 14px;
            background: #111318;
            color: #fff;
            border: 1px solid #48515b;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
        }

        .report-fields textarea {
            min-height: 75px;
            resize: vertical;
            line-height: 1.7;
        }

        .report-btn {
            padding: 10px 15px;
            border: 1px solid #845057;
            border-radius: 9px;
            background: #4b2a30;
            color: #ffcece;
            font-size: 12px;
            font-weight: 700;
        }

        .report-btn:hover {
            background: #60363d;
        }

        .report-cancel {
            margin-left: 6px;
            padding: 10px 15px;
            border: 1px solid #48515b;
            border-radius: 9px;
            background: transparent;
            color: #e5e9ed;
            font-size: 12px;
            font-weight: 700;
        }

        /*
        |--------------------------------------------------------------------------
        | EMPTY STATE DAN PAGINATION
        |--------------------------------------------------------------------------
        */

        .empty-state {
            padding: 24px 10px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination a {
            padding: 10px 13px;
            border: 1px solid #48515b;
            border-radius: 9px;
            color: #fff;
            font-weight: 700;
        }

        .disabled {
            opacity: .4;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE MOBILE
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

            .action-btn {
                font-size: 11px;
                padding: 9px 10px;
            }

            .section-heading h2 {
                font-size: 19px;
            }

            .report-menu {
                padding: 14px;
            }

            .replies-container {
                margin-left: 7px;
                padding-left: 12px;
            }

            .reply-panel {
                padding: 12px;
            }

            .comment-actions,
            .reply-item .comment-actions {
                gap: 11px;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

@php
    $forumUser = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | STATUS LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    $hasReportedPost = \App\Models\ForumPostReport::query()
        ->where('forum_post_id', $post->id)
        ->where('user_id', auth()->id())
        ->exists();

    /*
    |--------------------------------------------------------------------------
    | ID KOMENTAR DAN BALASAN YANG DITAMPILKAN
    |--------------------------------------------------------------------------
    */

    $visibleCommentIds = collect();

    foreach ($comments->getCollection() as $comment) {
        $visibleCommentIds->push($comment->id);

        foreach ($comment->replies as $reply) {
            $visibleCommentIds->push($reply->id);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS LAPORAN KOMENTAR DAN BALASAN
    |--------------------------------------------------------------------------
    */

    $reportedCommentIds = \App\Models\ForumCommentReport::query()
        ->where('user_id', auth()->id())
        ->whereIn('forum_comment_id', $visibleCommentIds)
        ->pluck('forum_comment_id')
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<main class="page">
    <div class="container">

        <!-- HEADER -->

        <div class="eyebrow">
            GYM IN / COMMUNITY / POST
        </div>

        <h1>
            Detail <span class="accent">Postingan.</span>
        </h1>

        <a
            href="{{ route('forum.index') }}"
            class="back-link"
        >
            ← Kembali ke Komunitas
        </a>

        <!-- NOTIFIKASI -->

        @if(session('success'))
            <div class="notice success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="notice error" role="alert">
                <strong>Periksa kembali:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- POSTINGAN UTAMA -->

        <article class="card">

            <div class="post-header">

                <!-- FOTO PROFIL PEMILIK POSTINGAN -->

                <div class="avatar">

                    @if($post->user?->avatar_url)

                        <img
                            src="{{ $post->user->avatar_url }}"
                            alt="Foto profil {{ $post->user->name }}"
                        >

                    @else

                        {{ $post->user?->avatar_initial ?? 'U' }}

                    @endif

                </div>

                <div class="identity">

                    <strong>
                        {{ $post->user?->name ?? 'Pengguna GYM IN' }}
                    </strong>

                    <small>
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
                <img
                    src="{{ asset('storage/' . $post->image_path) }}"
                    class="post-photo"
                    alt="Gambar postingan komunitas"
                >
            @endif

            <!-- AKSI POSTINGAN -->

            <div class="actions">

                <!-- LIKE -->

                <form
                    method="POST"
                    action="{{ route('forum.likes.toggle', $post) }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="action-btn {{ $post->liked_by_me ? 'liked' : '' }}"
                    >
                        ♥ {{ $post->likes_count }}
                        {{ $post->liked_by_me ? 'Disukai' : 'Suka' }}
                    </button>
                </form>

                <!-- JUMLAH KOMENTAR -->

                <span class="action-btn">
                    ◉ {{ $post->comments_count }} Komentar
                </span>

                @if((int) $post->user_id === (int) auth()->id())

                    <!-- HAPUS POSTINGAN SENDIRI -->

                    <form
                        method="POST"
                        action="{{ route('forum.destroy', $post) }}"
                        onsubmit="return confirm('Hapus postingan ini beserta seluruh komentarnya?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="action-btn danger"
                        >
                            Hapus Postingan
                        </button>
                    </form>

                @elseif($hasReportedPost)

                    <button
                        type="button"
                        class="action-btn already-reported"
                        disabled
                    >
                        ✓ Sudah Dilaporkan
                    </button>

                @else

                    <button
                        type="button"
                        class="action-btn danger"
                        onclick="togglePostReport()"
                        id="post-report-toggle"
                        aria-controls="post-report-panel"
                        aria-expanded="false"
                    >
                        ⚑ Laporkan Postingan
                    </button>

                @endif

            </div>

            <!-- FORM LAPORAN POSTINGAN -->

            @if(
                (int) $post->user_id !== (int) auth()->id()
                && !$hasReportedPost
            )

                <div
                    class="report-menu"
                    id="post-report-panel"
                    hidden
                >

                    <h3>Laporkan Postingan</h3>

                    <p class="report-note">
                        Laporan akan diperiksa oleh Admin.
                        Postingan tidak otomatis dihapus setelah dilaporkan.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('forum.posts.report', $post) }}"
                        onsubmit="return confirm('Kirim laporan postingan ini ke Admin?')"
                    >
                        @csrf

                        <div class="report-fields">

                            <label for="post-report-reason">
                                Alasan Laporan
                            </label>

                            <select
                                id="post-report-reason"
                                name="reason"
                                required
                            >
                                <option value="">Pilih alasan</option>
                                <option value="spam">Spam</option>
                                <option value="harassment">
                                    Pelecehan atau Penghinaan
                                </option>
                                <option value="inappropriate">
                                    Konten Tidak Pantas
                                </option>
                                <option value="other">Lainnya</option>
                            </select>

                            <label for="post-report-description">
                                Penjelasan Tambahan (Opsional)
                            </label>

                            <textarea
                                id="post-report-description"
                                name="description"
                                maxlength="1000"
                                placeholder="Jelaskan alasan kamu melaporkan postingan ini..."
                            ></textarea>

                            <button
                                type="submit"
                                class="report-btn"
                            >
                                Kirim Laporan Postingan
                            </button>

                            <button
                                type="button"
                                class="report-cancel"
                                onclick="togglePostReport()"
                            >
                                Batal
                            </button>

                        </div>
                    </form>
                </div>

            @endif

        </article>

        <!-- HEADER KOMENTAR -->

        <div class="section-heading">

            <h2>Komentar</h2>

            <span class="count">
                {{ $post->comments_count }} Komentar
            </span>

        </div>

        <!-- FORM KOMENTAR BARU -->

        <section class="card">

            <div
                class="post-header"
                style="margin-bottom:15px;"
            >

                <!-- FOTO PROFIL USER LOGIN -->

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
                        Tulis komentar sebagai pengguna GYM IN
                    </small>

                </div>

            </div>

            <form
                class="comment-form"
                method="POST"
                action="{{ route('forum.comments.store', $post) }}"
            >
                @csrf

                <input
                    type="hidden"
                    name="parent_id"
                    value=""
                >

                <textarea
                    name="content"
                    maxlength="2000"
                    required
                    placeholder="Tulis komentar kamu..."
                >{{ old('content') }}</textarea>

                <button
                    type="submit"
                    class="send-btn"
                >
                    Kirim Komentar
                </button>

            </form>

        </section>

        <!-- DAFTAR KOMENTAR DAN BALASAN -->

        <section class="card">

            @forelse($comments as $comment)

                @php
                    $hasReportedComment = in_array(
                        (int) $comment->id,
                        $reportedCommentIds,
                        true
                    );
                @endphp

                <article
                    class="comment-item"
                    id="comment-{{ $comment->id }}"
                >

                    <!-- IDENTITAS KOMENTATOR -->

                    <div class="comment-header">

                        <!-- FOTO PROFIL KOMENTATOR -->

                        <div class="avatar small">

                            @if($comment->user?->avatar_url)

                                <img
                                    src="{{ $comment->user->avatar_url }}"
                                    alt="Foto profil {{ $comment->user->name }}"
                                    loading="lazy"
                                >

                            @else

                                {{ $comment->user?->avatar_initial ?? 'U' }}

                            @endif

                        </div>

                        <div class="identity">

                            <strong>
                                {{ $comment->user?->name ?? 'Pengguna GYM IN' }}
                            </strong>

                            <small>
                                {{ $comment->created_at->diffForHumans() }}
                            </small>

                        </div>

                    </div>

                    <!-- ISI KOMENTAR -->

                    <div class="comment-text">{{ $comment->content }}</div>

                    <!-- AKSI KOMENTAR -->

                    <div class="comment-actions">

                        <button
                            type="button"
                            class="small-btn reply-trigger"
                            onclick="openReplyForm({{ $comment->id }}, {{ $comment->id }}, @js($comment->user?->name ?? 'Pengguna GYM IN'))"
                        >
                            ↳ Balas
                        </button>

                        @if((int) $comment->user_id === (int) auth()->id())

                            <form
                                method="POST"
                                action="{{ route('forum.comments.destroy', $comment) }}"
                                onsubmit="return confirm('Yakin ingin menghapus komentar ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="small-btn danger"
                                >
                                    Hapus Komentar
                                </button>
                            </form>

                        @elseif($hasReportedComment)

                            <button
                                type="button"
                                class="small-btn already-reported"
                                disabled
                            >
                                ✓ Sudah Dilaporkan
                            </button>

                        @else

                            <button
                                type="button"
                                class="small-btn danger"
                                onclick="toggleReport({{ $comment->id }})"
                                aria-controls="report-{{ $comment->id }}"
                            >
                                ⚑ Laporkan Komentar
                            </button>

                        @endif

                    </div>

                    <!-- FORM LAPORAN KOMENTAR -->

                    @if(
                        (int) $comment->user_id !== (int) auth()->id()
                        && !$hasReportedComment
                    )

                        <div
                            id="report-{{ $comment->id }}"
                            class="report-menu"
                            hidden
                        >

                            <form
                                method="POST"
                                action="{{ route('forum.comments.report', $comment) }}"
                            >
                                @csrf

                                <div class="report-fields">

                                    <label for="reason-{{ $comment->id }}">
                                        Alasan Laporan
                                    </label>

                                    <select
                                        id="reason-{{ $comment->id }}"
                                        name="reason"
                                        required
                                    >
                                        <option value="">Pilih alasan</option>
                                        <option value="spam">Spam</option>
                                        <option value="harassment">
                                            Pelecehan atau Penghinaan
                                        </option>
                                        <option value="inappropriate">
                                            Konten Tidak Pantas
                                        </option>
                                        <option value="other">Lainnya</option>
                                    </select>

                                    <label for="description-{{ $comment->id }}">
                                        Penjelasan Tambahan (Opsional)
                                    </label>

                                    <textarea
                                        id="description-{{ $comment->id }}"
                                        name="description"
                                        maxlength="1000"
                                        placeholder="Jelaskan alasan laporan jika diperlukan..."
                                    ></textarea>

                                    <button
                                        type="submit"
                                        class="report-btn"
                                        onclick="return confirm('Kirim laporan komentar ini ke Admin?')"
                                    >
                                        Kirim Laporan
                                    </button>

                                </div>
                            </form>
                        </div>

                    @endif

                    <!-- BALASAN KOMENTAR -->

                    @if($comment->replies->isNotEmpty())

                        <div class="reply-count">
                            <span>↳</span>
                            <span>
                                {{ $comment->replies->count() }} Balasan
                            </span>
                        </div>

                        <div class="replies-container">

                            @foreach($comment->replies as $reply)

                                @php
                                    $hasReportedReply = in_array(
                                        (int) $reply->id,
                                        $reportedCommentIds,
                                        true
                                    );
                                @endphp

                                <article
                                    class="reply-item"
                                    id="comment-{{ $reply->id }}"
                                >

                                    <!-- IDENTITAS PEMBALAS -->

                                    <div class="comment-header">

                                        <!-- FOTO PROFIL PEMBALAS -->

                                        <div class="avatar reply-avatar">

                                            @if($reply->user?->avatar_url)

                                                <img
                                                    src="{{ $reply->user->avatar_url }}"
                                                    alt="Foto profil {{ $reply->user->name }}"
                                                    loading="lazy"
                                                >

                                            @else

                                                {{ $reply->user?->avatar_initial ?? 'U' }}

                                            @endif

                                        </div>

                                        <div class="identity">

                                            <strong>
                                                {{ $reply->user?->name ?? 'Pengguna GYM IN' }}
                                            </strong>

                                            <small>
                                                {{ $reply->created_at->diffForHumans() }}
                                                · Balasan
                                            </small>

                                        </div>

                                    </div>

                                    <!-- ISI BALASAN -->

                                    <div class="comment-text">{{ $reply->content }}</div>

                                    <!-- AKSI BALASAN -->

                                    <div class="comment-actions">

                                        <button
                                            type="button"
                                            class="small-btn reply-trigger"
                                            onclick="openReplyForm({{ $comment->id }}, {{ $reply->id }}, @js($reply->user?->name ?? 'Pengguna GYM IN'))"
                                        >
                                            ↳ Balas
                                        </button>

                                        @if((int) $reply->user_id === (int) auth()->id())

                                            <form
                                                method="POST"
                                                action="{{ route('forum.comments.destroy', $reply) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus balasan ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="small-btn danger"
                                                >
                                                    Hapus Balasan
                                                </button>

                                            </form>

                                        @elseif($hasReportedReply)

                                            <button
                                                type="button"
                                                class="small-btn already-reported"
                                                disabled
                                            >
                                                ✓ Sudah Dilaporkan
                                            </button>

                                        @else

                                            <button
                                                type="button"
                                                class="small-btn danger"
                                                onclick="toggleReport({{ $reply->id }})"
                                                aria-controls="report-{{ $reply->id }}"
                                            >
                                                ⚑ Laporkan
                                            </button>

                                        @endif

                                    </div>

                                    <!-- FORM LAPORAN BALASAN -->

                                    @if(
                                        (int) $reply->user_id !== (int) auth()->id()
                                        && !$hasReportedReply
                                    )

                                        <div
                                            id="report-{{ $reply->id }}"
                                            class="report-menu"
                                            hidden
                                        >

                                            <form
                                                method="POST"
                                                action="{{ route('forum.comments.report', $reply) }}"
                                            >
                                                @csrf

                                                <div class="report-fields">

                                                    <label for="reason-{{ $reply->id }}">
                                                        Alasan Laporan
                                                    </label>

                                                    <select
                                                        id="reason-{{ $reply->id }}"
                                                        name="reason"
                                                        required
                                                    >
                                                        <option value="">Pilih alasan</option>
                                                        <option value="spam">Spam</option>
                                                        <option value="harassment">
                                                            Pelecehan atau Penghinaan
                                                        </option>
                                                        <option value="inappropriate">
                                                            Konten Tidak Pantas
                                                        </option>
                                                        <option value="other">Lainnya</option>
                                                    </select>

                                                    <label for="description-{{ $reply->id }}">
                                                        Penjelasan Tambahan (Opsional)
                                                    </label>

                                                    <textarea
                                                        id="description-{{ $reply->id }}"
                                                        name="description"
                                                        maxlength="1000"
                                                        placeholder="Jelaskan alasan laporan jika diperlukan..."
                                                    ></textarea>

                                                    <button
                                                        type="submit"
                                                        class="report-btn"
                                                        onclick="return confirm('Kirim laporan balasan ini ke Admin?')"
                                                    >
                                                        Kirim Laporan
                                                    </button>

                                                </div>
                                            </form>

                                        </div>

                                    @endif

                                </article>

                            @endforeach

                        </div>

                    @endif

                    <!-- FORM BALAS KOMENTAR ATAU BALASAN -->

                    <div
                        class="reply-panel"
                        id="reply-panel-{{ $comment->id }}"
                        hidden
                    >

                        <div class="reply-panel-heading">
                            ↳ Tulis Balasan
                        </div>

                        <div
                            class="reply-target"
                            id="reply-target-{{ $comment->id }}"
                        >
                            Membalas komentar
                        </div>

                        <form
                            class="reply-form"
                            method="POST"
                            action="{{ route('forum.comments.store', $post) }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="parent_id"
                                id="reply-parent-{{ $comment->id }}"
                                value="{{ $comment->id }}"
                            >

                            <textarea
                                name="content"
                                id="reply-content-{{ $comment->id }}"
                                maxlength="2000"
                                required
                                placeholder="Tulis balasan kamu..."
                            ></textarea>

                            <div class="reply-actions">

                                <button
                                    type="submit"
                                    class="send-btn"
                                >
                                    Kirim Balasan
                                </button>

                                <button
                                    type="button"
                                    class="reply-cancel"
                                    onclick="closeReplyForm({{ $comment->id }})"
                                >
                                    Batal
                                </button>

                            </div>

                        </form>

                    </div>

                </article>

            @empty

                <div class="empty-state">
                    Belum ada komentar pada postingan ini.
                    Jadilah orang pertama yang berkomentar.
                </div>

            @endforelse

        </section>

        <!-- PAGINATION -->

        @if($comments->hasPages())

            <nav
                class="pagination"
                aria-label="Halaman komentar"
            >

                @if($comments->onFirstPage())

                    <span class="disabled">
                        ← Sebelumnya
                    </span>

                @else

                    <a href="{{ $comments->previousPageUrl() }}">
                        ← Sebelumnya
                    </a>

                @endif

                <span>
                    {{ $comments->currentPage() }}
                    / {{ $comments->lastPage() }}
                </span>

                @if($comments->hasMorePages())

                    <a href="{{ $comments->nextPageUrl() }}">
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
    | BUKA / TUTUP FORM LAPORAN KOMENTAR
    |--------------------------------------------------------------------------
    */

    function toggleReport(commentId) {
        const panel = document.getElementById(
            'report-' + commentId
        );

        if (!panel) {
            return;
        }

        panel.hidden = !panel.hidden;
    }

    /*
    |--------------------------------------------------------------------------
    | BUKA / TUTUP LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    function togglePostReport() {
        const panel = document.getElementById(
            'post-report-panel'
        );

        const button = document.getElementById(
            'post-report-toggle'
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
    | BUKA FORM BALAS KOMENTAR
    |--------------------------------------------------------------------------
    */

    function openReplyForm(threadId, targetId, targetName) {
        const panel = document.getElementById(
            'reply-panel-' + threadId
        );

        const parentInput = document.getElementById(
            'reply-parent-' + threadId
        );

        const textarea = document.getElementById(
            'reply-content-' + threadId
        );

        const targetLabel = document.getElementById(
            'reply-target-' + threadId
        );

        if (
            !panel ||
            !parentInput ||
            !textarea ||
            !targetLabel
        ) {
            return;
        }

        // Tutup form balasan lainnya.
        document.querySelectorAll('.reply-panel')
            .forEach(function (otherPanel) {
                if (otherPanel !== panel) {
                    otherPanel.hidden = true;
                }
            });

        // Simpan ID komentar yang dibalas.
        parentInput.value = targetId;

        // Tampilkan nama pengguna yang dibalas.
        targetLabel.textContent = 'Membalas ' + targetName;

        // Tampilkan form.
        panel.hidden = false;

        // Tambah mention ketika membalas sebuah balasan.
        if (
            Number(targetId) !== Number(threadId) &&
            textarea.value.trim() === ''
        ) {
            textarea.value = '@' + targetName + ' ';
        }

        panel.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });

        textarea.focus();
    }

    /*
    |--------------------------------------------------------------------------
    | TUTUP FORM BALASAN
    |--------------------------------------------------------------------------
    */

    function closeReplyForm(threadId) {
        const panel = document.getElementById(
            'reply-panel-' + threadId
        );

        const textarea = document.getElementById(
            'reply-content-' + threadId
        );

        const parentInput = document.getElementById(
            'reply-parent-' + threadId
        );

        if (!panel) {
            return;
        }

        panel.hidden = true;

        if (textarea) {
            textarea.value = '';
        }

        if (parentInput) {
            parentInput.value = threadId;
        }
    }
</script>

</body>
</html>
