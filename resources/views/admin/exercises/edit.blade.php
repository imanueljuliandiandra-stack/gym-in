
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Edit Gerakan | GYM IN Admin</title>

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

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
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

        .form-container {
            max-width: 900px;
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
            overflow-wrap: anywhere;
        }

        .subtitle strong {
            color: var(--text);
            font-weight: 600;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .2s, border-color .2s;
        }

        .back-button:hover {
            background: var(--surface-alt);
            border-color: #59614d;
        }

        /* NOTIFIKASI */

        .alert {
            margin-bottom: 17px;
            padding: 14px 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert strong {
            display: block;
            margin-bottom: 6px;
        }

        .alert ul {
            margin: 0;
            padding-left: 19px;
        }

        .alert-error {
            border-color: #754044;
            background: #2b1d22;
            color: #ffb5bb;
        }

        .alert-warning {
            border-color: #625139;
            background: #2c261e;
            color: var(--yellow);
        }

        .alert-success {
            border-color: #465b30;
            background: #202b1c;
            color: var(--green);
        }

        /* PANEL */

        .panel {
            margin-bottom: 15px;
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .panel-heading {
            margin-bottom: 23px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .panel-heading h2 {
            margin: 0 0 5px;
            font-size: 17px;
            font-weight: 600;
        }

        .panel-description {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #e4e8eb;
            font-size: 11px;
            font-weight: 600;
        }

        .required {
            color: var(--green);
        }

        .field input,
        .field select,
        .field textarea {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 11px 13px;
            border: 1px solid #3c424b;
            border-radius: 8px;
            outline: none;
            background: #13161b;
            color: var(--text);
            font-size: 12px;
            transition: border-color .2s;
        }

        .field input,
        .field select {
            min-height: 42px;
        }

        .field textarea {
            min-height: 95px;
            resize: vertical;
            line-height: 1.7;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--green);
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: #79818b;
        }

        .field select option {
            background: #1b1e24;
            color: var(--text);
        }

        .field select:disabled {
            opacity: .75;
            cursor: not-allowed;
        }

        .hint {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .field-error {
            margin-top: 7px;
            color: #ff9ba7;
            font-size: 11px;
            line-height: 1.6;
        }

        /* MEDIA */

        .media-note {
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 14px;
        }

        .media-box {
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #171a20;
        }

        .media-title {
            margin: 0 0 5px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .media-description {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .media-label {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .current-media {
            margin-bottom: 16px;
        }

        .current-image,
        .preview-image {
            display: block;
            width: 160px;
            height: 160px;
            max-width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg);
            object-fit: cover;
        }

        .current-video,
        .preview-video {
            display: block;
            width: 100%;
            max-width: 420px;
            aspect-ratio: 16 / 9;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #000;
            object-fit: contain;
        }

        .empty-media {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 105px;
            padding: 15px;
            border: 1px dashed var(--border);
            border-radius: 8px;
            background: #13161b;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        .field input[type="file"] {
            min-height: 44px;
            padding: 8px;
            color: var(--muted);
            font-size: 11px;
        }

        .field input[type="file"]::file-selector-button {
            margin-right: 10px;
            padding: 8px 11px;
            border: 0;
            border-radius: 6px;
            background: #303d22;
            color: var(--green);
            font: 600 11px 'Inter', sans-serif;
            cursor: pointer;
        }

        /* PREVIEW */

        .media-preview {
            display: none;
            margin-top: 14px;
        }

        .media-preview .media-label {
            color: var(--green);
        }

        /* ACTION */

        .actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            transition: background .2s;
        }

        .btn-primary {
            background: var(--green);
            color: #141b0d;
        }

        .btn-primary:hover {
            background: #d1ff8e;
        }

        .btn-secondary {
            background: #292e35;
            border-color: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: #383e47;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .main {
                margin-left: 0;
                padding: 26px 23px 115px;
            }
        }

        @media (max-width: 700px) {
            .media-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .header {
                align-items: flex-start;
                gap: 16px;
            }

            .back-button {
                width: 100%;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .field.full {
                grid-column: auto;
            }

            .panel {
                padding: 20px;
            }

            .actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 430px) {
            .main {
                padding: 20px 16px 110px;
            }

            .header h1 {
                font-size: 29px;
            }

            .panel {
                padding: 18px;
            }

            .media-box {
                padding: 15px;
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

                    <h1>Edit Gerakan</h1>

                    <p class="subtitle">
                        Perbarui informasi dan media tutorial
                        <strong>{{ $exercise->name }}</strong>.
                    </p>
                </div>

                <a
                    href="{{ route('admin.exercises.index') }}"
                    class="back-button"
                >
                    Kembali ke Katalog
                </a>
            </header>

            <div class="form-container">

                <!-- NOTIFIKASI -->

                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Periksa kembali data gerakan.</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($exercise->status === 'archived')
                    <div class="alert alert-warning" role="status">
                        Gerakan ini sedang diarsipkan.
                        Pulihkan melalui Katalog Gerakan
                        sebelum melakukan perubahan.
                    </div>
                @endif

                <!-- FORM EDIT -->

                <form
                    method="POST"
                    action="{{ route('admin.exercises.update', $exercise) }}"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <!-- INFORMASI GERAKAN -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Informasi Gerakan</h2>
                            <p class="panel-description">
                                Informasi dasar dan panduan
                                melakukan gerakan.
                            </p>
                        </div>

                        <div class="form-grid">

                            <div class="field full">
                                <label for="name">
                                    Nama Gerakan
                                    <span class="required">*</span>
                                </label>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    maxlength="150"
                                    value="{{ old('name', $exercise->name) }}"
                                    placeholder="Contoh: Dumbbell Bench Press"
                                    required
                                >

                                @error('name')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="muscle_group">
                                    Kelompok Otot
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="muscle_group"
                                    name="muscle_group"
                                    required
                                >
                                    @foreach ([
                                        'chest' => 'Chest',
                                        'back' => 'Back',
                                        'shoulder' => 'Shoulder',
                                        'tricep' => 'Tricep',
                                        'bicep' => 'Bicep',
                                        'legs' => 'Legs',
                                        'forearm' => 'Forearm',
                                        'abs' => 'Abs',
                                        'glutes' => 'Glutes',
                                    ] as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected(
                                                old('muscle_group', $exercise->muscle_group) === $value
                                            )
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('muscle_group')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="workout_location">
                                    Lokasi Latihan
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="workout_location"
                                    name="workout_location"
                                    required
                                >
                                    @foreach ([
                                        'gym' => 'Gym',
                                        'home' => 'Home Workout',
                                        'both' => 'Gym & Home',
                                    ] as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected(
                                                old('workout_location', $exercise->workout_location) === $value
                                            )
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('workout_location')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field full">
                                <label for="equipment">
                                    Alat yang Digunakan
                                </label>

                                <input
                                    id="equipment"
                                    name="equipment"
                                    type="text"
                                    maxlength="255"
                                    value="{{ old('equipment', $exercise->equipment) }}"
                                    placeholder="Contoh: Dumbbell, Bench"
                                >

                                @error('equipment')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field full">
                                <label for="description">
                                    Deskripsi Gerakan
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    maxlength="5000"
                                    placeholder="Jelaskan manfaat gerakan..."
                                >{{ old('description', $exercise->description) }}</textarea>

                                @error('description')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field full">
                                <label for="instructions">
                                    Panduan Gerakan
                                </label>

                                <textarea
                                    id="instructions"
                                    name="instructions"
                                    rows="4"
                                    maxlength="10000"
                                    placeholder="Tuliskan langkah-langkah gerakan..."
                                >{{ old('instructions', $exercise->instructions) }}</textarea>

                                @error('instructions')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </section>

                    <!-- PENGATURAN LATIHAN -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Pengaturan Latihan</h2>

                            <p class="panel-description">
                                Waktu istirahat dan status publikasi.
                            </p>
                        </div>

                        <div class="form-grid">

                            <div class="field">
                                <label for="rest_seconds">
                                    Istirahat Antar Set (detik)
                                    <span class="required">*</span>
                                </label>

                                <input
                                    id="rest_seconds"
                                    name="rest_seconds"
                                    type="number"
                                    min="0"
                                    max="600"
                                    step="1"
                                    value="{{ old('rest_seconds', $exercise->rest_seconds) }}"
                                    required
                                >

                                <p class="hint">
                                    120 detik = 2 menit.
                                </p>

                                @error('rest_seconds')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="status">
                                    Status Gerakan
                                    <span class="required">*</span>
                                </label>

                                @if ($exercise->status === 'archived')

                                    <select id="status" disabled>
                                        <option selected>
                                            Archived
                                        </option>
                                    </select>

                                    <p class="hint">
                                        Pulihkan gerakan melalui Katalog
                                        sebelum mengubah status.
                                    </p>

                                @else

                                    <select
                                        id="status"
                                        name="status"
                                        required
                                    >
                                        <option
                                            value="draft"
                                            @selected(old('status', $exercise->status) === 'draft')
                                        >
                                            Draft
                                        </option>

                                        <option
                                            value="published"
                                            @selected(old('status', $exercise->status) === 'published')
                                        >
                                            Published
                                        </option>
                                    </select>

                                    <p class="hint">
                                        Draft hanya untuk Admin.
                                        Published tersedia bagi User.
                                    </p>

                                @endif

                                @error('status')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </section>

                    <!-- MEDIA TUTORIAL -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Media Tutorial</h2>

                            <p class="panel-description">
                                Lihat media yang tersimpan atau
                                upload media baru sebagai pengganti.
                            </p>
                        </div>

                        <p class="media-note">
                            Biarkan input kosong jika tidak ingin
                            mengganti media lama.
                        </p>

                        <div class="media-grid">

                            <!-- FOTO -->

                            <div class="media-box">
                                <h3 class="media-title">
                                    Foto Gerakan
                                </h3>

                                <p class="media-description">
                                    Rasio 1:1 · JPG, PNG, WebP · Maks. 5 MB
                                </p>

                                <div class="current-media">
                                    <div class="media-label">
                                        Foto Saat Ini
                                    </div>

                                    @if ($exercise->image_path)
                                        <img
                                            class="current-image"
                                            src="{{ asset('storage/' . $exercise->image_path) }}"
                                            alt="Foto {{ $exercise->name }}"
                                        >
                                    @else
                                        <div class="empty-media">
                                            Belum ada foto gerakan.
                                        </div>
                                    @endif
                                </div>

                                <div class="field">
                                    <label for="image">
                                        Ganti Foto (Opsional)
                                    </label>

                                    <input
                                        id="image"
                                        name="image"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    >

                                    @error('image')
                                        <div class="field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div
                                    id="imagePreviewContainer"
                                    class="media-preview"
                                >
                                    <div class="media-label">
                                        Pratinjau Foto Baru
                                    </div>

                                    <img
                                        id="imagePreview"
                                        class="preview-image"
                                        alt="Pratinjau foto pengganti"
                                    >
                                </div>
                            </div>

                            <!-- VIDEO -->

                            <div class="media-box">
                                <h3 class="media-title">
                                    Video Tutorial
                                </h3>

                                <p class="media-description">
                                    Rasio 16:9 · MP4 · Maks. 50 MB
                                </p>

                                <div class="current-media">
                                    <div class="media-label">
                                        Video Saat Ini
                                    </div>

                                    @if ($exercise->video_path)
                                        <video
                                            class="current-video"
                                            controls
                                            preload="metadata"
                                            playsinline
                                        >
                                            <source
                                                src="{{ asset('storage/' . $exercise->video_path) }}"
                                                type="video/mp4"
                                            >
                                            Browser tidak mendukung video.
                                        </video>
                                    @else
                                        <div class="empty-media">
                                            Belum ada video tutorial.
                                        </div>
                                    @endif
                                </div>

                                <div class="field">
                                    <label for="video">
                                        Ganti Video (Opsional)
                                    </label>

                                    <input
                                        id="video"
                                        name="video"
                                        type="file"
                                        accept=".mp4,video/mp4"
                                    >

                                    @error('video')
                                        <div class="field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div
                                    id="videoPreviewContainer"
                                    class="media-preview"
                                >
                                    <div class="media-label">
                                        Pratinjau Video Baru
                                    </div>

                                    <video
                                        id="videoPreview"
                                        class="preview-video"
                                        controls
                                        preload="metadata"
                                        playsinline
                                    ></video>
                                </div>
                            </div>

                        </div>
                    </section>

                    <!-- AKSI -->

                    <div class="actions">
                        <a
                            href="{{ route('admin.exercises.index') }}"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        @if ($exercise->status !== 'archived')
                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Simpan Perubahan
                            </button>
                        @endif
                    </div>

                </form>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput = document.getElementById('image');
            const videoInput = document.getElementById('video');

            const imagePreview = document.getElementById('imagePreview');
            const videoPreview = document.getElementById('videoPreview');

            const imagePreviewContainer =
                document.getElementById('imagePreviewContainer');

            const videoPreviewContainer =
                document.getElementById('videoPreviewContainer');

            let imageUrl = null;
            let videoUrl = null;

            // PREVIEW FOTO BARU

            if (imageInput && imagePreview && imagePreviewContainer) {
                imageInput.addEventListener('change', function () {
                    if (imageUrl) {
                        URL.revokeObjectURL(imageUrl);
                        imageUrl = null;
                    }

                    const file = this.files && this.files[0];

                    if (!file || !file.type.startsWith('image/')) {
                        imagePreview.removeAttribute('src');
                        imagePreview.style.display = 'none';
                        imagePreviewContainer.style.display = 'none';
                        return;
                    }

                    imageUrl = URL.createObjectURL(file);

                    imagePreview.src = imageUrl;
                    imagePreview.style.display = 'block';
                    imagePreviewContainer.style.display = 'block';
                });
            }

            // PREVIEW VIDEO BARU

            if (videoInput && videoPreview && videoPreviewContainer) {
                videoInput.addEventListener('change', function () {
                    videoPreview.pause();
                    videoPreview.removeAttribute('src');
                    videoPreview.load();

                    if (videoUrl) {
                        URL.revokeObjectURL(videoUrl);
                        videoUrl = null;
                    }

                    const file = this.files && this.files[0];

                    if (!file || file.type !== 'video/mp4') {
                        videoPreview.style.display = 'none';
                        videoPreviewContainer.style.display = 'none';
                        return;
                    }

                    videoUrl = URL.createObjectURL(file);

                    videoPreview.src = videoUrl;
                    videoPreview.style.display = 'block';
                    videoPreviewContainer.style.display = 'block';
                });
            }

            // BERSIHKAN OBJECT URL

            window.addEventListener('beforeunload', function () {
                if (imageUrl) {
                    URL.revokeObjectURL(imageUrl);
                }

                if (videoUrl) {
                    URL.revokeObjectURL(videoUrl);
                }
            });
        });
    </script>

</body>
</html>
