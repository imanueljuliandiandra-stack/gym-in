
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Tambah Gerakan | GYM IN Admin</title>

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

        h1,
        h2,
        h3,
        p {
            margin-top: 0;
        }

        h1,
        h2,
        h3 {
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
            margin: 0;
            max-width: 650px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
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

        /* VALIDATION */

        .alert-error {
            margin-bottom: 20px;
            padding: 15px 18px;
            border: 1px solid #754044;
            border-radius: 10px;
            background: #2b1d22;
            color: #ffb5bb;
            font-size: 12px;
        }

        .alert-error strong {
            display: block;
            margin-bottom: 8px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 19px;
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
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .media-description {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .field input[type="file"] {
            min-height: 44px;
            padding: 8px;
            font-size: 11px;
            color: var(--muted);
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
            margin-top: 14px;
        }

        .preview-label {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .image-preview {
            display: none;
            width: 160px;
            height: 160px;
            max-width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg);
            object-fit: cover;
        }

        .video-preview {
            display: none;
            width: 100%;
            max-width: 420px;
            aspect-ratio: 16 / 9;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #000;
            object-fit: contain;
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
                flex-direction: column-reverse;
                align-items: stretch;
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

                    <h1>Tambah Gerakan</h1>

                    <p class="subtitle">
                        Tambahkan informasi dan media tutorial
                        untuk gerakan latihan baru.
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

                <!-- ERROR VALIDASI -->

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <strong>
                            Periksa kembali data gerakan.
                        </strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM TAMBAH GERAKAN -->

                <form
                    method="POST"
                    action="{{ route('admin.exercises.store') }}"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <!--
                        NILAI DEFAULT INTERNAL

                        Field waktu istirahat tidak ditampilkan.
                        Controller masih memerlukan rest_seconds.
                        Nilai 120 digunakan agar validasi tetap lolos.
                    -->

                    <input
                        type="hidden"
                        name="rest_seconds"
                        value="120"
                    >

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

                            <!-- NAMA GERAKAN -->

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
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Dumbbell Bench Press"
                                    required
                                >

                                @error('name')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- KELOMPOK OTOT -->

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
                                    <option value="">
                                        Pilih Kelompok Otot
                                    </option>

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
                                            @selected(old('muscle_group') === $value)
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

                            <!-- LOKASI LATIHAN -->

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
                                    <option value="">
                                        Pilih Lokasi
                                    </option>

                                    <option
                                        value="gym"
                                        @selected(old('workout_location') === 'gym')
                                    >
                                        Gym
                                    </option>

                                    <option
                                        value="home"
                                        @selected(old('workout_location') === 'home')
                                    >
                                        Home Workout
                                    </option>

                                    <option
                                        value="both"
                                        @selected(old('workout_location') === 'both')
                                    >
                                        Gym &amp; Home
                                    </option>
                                </select>

                                @error('workout_location')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- PERALATAN -->

                            <div class="field full">
                                <label for="equipment">
                                    Alat yang Digunakan
                                </label>

                                <input
                                    id="equipment"
                                    name="equipment"
                                    type="text"
                                    maxlength="255"
                                    value="{{ old('equipment') }}"
                                    placeholder="Contoh: Dumbbell, Bench"
                                >

                                @error('equipment')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- DESKRIPSI -->

                            <div class="field full">
                                <label for="description">
                                    Deskripsi Gerakan
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    maxlength="5000"
                                    placeholder="Jelaskan manfaat dan otot yang dilatih..."
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- PANDUAN -->

                            <div class="field full">
                                <label for="instructions">
                                    Panduan Gerakan
                                </label>

                                <textarea
                                    id="instructions"
                                    name="instructions"
                                    rows="4"
                                    maxlength="10000"
                                    placeholder="Tuliskan langkah-langkah gerakan secara benar dan aman..."
                                >{{ old('instructions') }}</textarea>

                                @error('instructions')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </section>

                    <!-- STATUS GERAKAN -->

                    <section class="panel">

                        <div class="panel-heading">
                            <h2>Status Gerakan</h2>

                            <p class="panel-description">
                                Tentukan apakah gerakan disimpan sebagai
                                draft atau dipublikasikan untuk pengguna.
                            </p>
                        </div>

                        <div class="field">

                            <label for="status">
                                Status Publikasi
                                <span class="required">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                            >
                                <option
                                    value="draft"
                                    @selected(old('status', 'draft') === 'draft')
                                >
                                    Draft
                                </option>

                                <option
                                    value="published"
                                    @selected(old('status') === 'published')
                                >
                                    Published
                                </option>
                            </select>

                            <p class="hint">
                                Draft hanya tersedia untuk Admin.
                                Published dapat dilihat oleh User.
                            </p>

                            @error('status')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>
                    </section>

                    <!-- MEDIA TUTORIAL -->

                    <section class="panel">

                        <div class="panel-heading">
                            <h2>Media Tutorial</h2>

                            <p class="panel-description">
                                Upload foto dan video untuk membantu
                                pengguna memahami gerakan.
                            </p>
                        </div>

                        <p class="media-note">
                            Media bersifat opsional dan dapat
                            ditambahkan nanti melalui Edit Gerakan.
                        </p>

                        <div class="media-grid">

                            <!-- FOTO GERAKAN -->

                            <div class="media-box">

                                <h3 class="media-title">
                                    Foto Gerakan
                                </h3>

                                <p class="media-description">
                                    Rasio 1:1 · JPG, PNG, WebP · Maks. 5 MB
                                </p>

                                <div class="field">

                                    <label for="image">
                                        Pilih Foto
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

                                <!-- PREVIEW FOTO -->

                                <div class="media-preview">

                                    <div
                                        id="imagePreviewLabel"
                                        class="preview-label"
                                        hidden
                                    >
                                        Pratinjau Foto
                                    </div>

                                    <img
                                        id="imagePreview"
                                        class="image-preview"
                                        alt="Pratinjau foto gerakan"
                                    >

                                </div>
                            </div>

                            <!-- VIDEO TUTORIAL -->

                            <div class="media-box">

                                <h3 class="media-title">
                                    Video Tutorial
                                </h3>

                                <p class="media-description">
                                    Rasio 16:9 · MP4 · Maks. 50 MB
                                </p>

                                <div class="field">

                                    <label for="video">
                                        Pilih Video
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

                                <!-- PREVIEW VIDEO -->

                                <div class="media-preview">

                                    <div
                                        id="videoPreviewLabel"
                                        class="preview-label"
                                        hidden
                                    >
                                        Pratinjau Video
                                    </div>

                                    <video
                                        id="videoPreview"
                                        class="video-preview"
                                        controls
                                        preload="metadata"
                                        playsinline
                                    ></video>

                                </div>
                            </div>

                        </div>
                    </section>

                    <!-- TOMBOL AKSI -->

                    <div class="actions">

                        <a
                            href="{{ route('admin.exercises.index') }}"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Simpan Gerakan
                        </button>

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

            const imagePreviewLabel =
                document.getElementById('imagePreviewLabel');

            const videoPreviewLabel =
                document.getElementById('videoPreviewLabel');

            let imageUrl = null;
            let videoUrl = null;

            // PREVIEW FOTO

            if (imageInput && imagePreview) {

                imageInput.addEventListener('change', function () {

                    if (imageUrl) {
                        URL.revokeObjectURL(imageUrl);
                        imageUrl = null;
                    }

                    const file = this.files && this.files[0];

                    if (!file || !file.type.startsWith('image/')) {
                        imagePreview.removeAttribute('src');
                        imagePreview.style.display = 'none';
                        imagePreviewLabel.hidden = true;
                        return;
                    }

                    imageUrl = URL.createObjectURL(file);

                    imagePreview.src = imageUrl;
                    imagePreview.style.display = 'block';
                    imagePreviewLabel.hidden = false;
                });
            }

            // PREVIEW VIDEO

            if (videoInput && videoPreview) {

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
                        videoPreviewLabel.hidden = true;
                        return;
                    }

                    videoUrl = URL.createObjectURL(file);

                    videoPreview.src = videoUrl;
                    videoPreview.style.display = 'block';
                    videoPreviewLabel.hidden = false;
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
