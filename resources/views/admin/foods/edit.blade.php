
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Edit Makanan | GYM IN Admin</title>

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

        [hidden] {
            display: none !important;
        }

        /* LAYOUT ADMIN */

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
            width: 100%;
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
            border-color: #59614d;
            background: var(--surface-alt);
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
            margin-bottom: 22px;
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
            background: var(--surface);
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

        /* FOTO MAKANAN */

        .photo-section {
            grid-column: 1 / -1;
            padding-top: 2px;
        }

        .photo-label {
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .photo-row {
            display: flex;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 16px;
        }

        .photo-block {
            min-width: 0;
        }

        .current-photo,
        .image-preview {
            display: block;
            width: 160px;
            height: 160px;
            max-width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg);
            object-fit: cover;
        }

        .no-photo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 160px;
            height: 160px;
            max-width: 100%;
            padding: 12px;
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

        .preview-container {
            display: none;
        }

        .preview-container .photo-label {
            color: var(--green);
        }

        /* NUTRISI */

        .nutrition-note {
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .nutrition-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .nutrition-grid .field:last-child {
            grid-column: 1 / -1;
            max-width: calc(50% - 9px);
        }

        /* STATUS */

        .status-description {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* TOMBOL AKSI */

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
            border-color: var(--border);
            background: #292e35;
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

        @media (max-width: 600px) {
            .header {
                align-items: flex-start;
                gap: 16px;
            }

            .back-button {
                width: 100%;
            }

            .form-grid,
            .nutrition-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .field.full,
            .photo-section,
            .nutrition-grid .field:last-child {
                grid-column: auto;
                max-width: none;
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

            .current-photo,
            .image-preview,
            .no-photo {
                width: 140px;
                height: 140px;
            }

            .photo-row {
                gap: 12px;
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

                    <h1>Edit Makanan</h1>

                    <p class="subtitle">
                        Perbarui informasi dan kandungan nutrisi
                        <strong>{{ $food->name }}</strong>.
                    </p>
                </div>

                <a
                    href="{{ route('admin.foods.index') }}"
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
                        <strong>
                            Periksa kembali data makanan.
                        </strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($food->status === 'archived')
                    <div class="alert alert-warning" role="status">
                        Makanan ini sedang diarsipkan.
                        Jika perubahan disimpan, status akan
                        mengikuti pilihan Draft atau Published.
                    </div>
                @endif

                <!-- FORM EDIT -->

                <form
                    action="{{ route('admin.foods.update', $food) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <!-- INFORMASI MAKANAN -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Informasi Makanan</h2>

                            <p class="panel-description">
                                Identitas, kategori, deskripsi,
                                dan foto makanan.
                            </p>
                        </div>

                        <div class="form-grid">

                            <!-- NAMA -->

                            <div class="field">
                                <label for="name">
                                    Nama Makanan
                                    <span class="required">*</span>
                                </label>

                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    maxlength="255"
                                    value="{{ old('name', $food->name) }}"
                                    placeholder="Contoh: Nasi Putih Matang"
                                    required
                                >

                                @error('name')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- KATEGORI -->

                            <div class="field">
                                <label for="category">
                                    Kategori
                                </label>

                                <input
                                    id="category"
                                    name="category"
                                    type="text"
                                    maxlength="100"
                                    value="{{ old('category', $food->category) }}"
                                    placeholder="Contoh: Karbohidrat"
                                >

                                @error('category')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- DESKRIPSI -->

                            <div class="field full">
                                <label for="description">
                                    Deskripsi
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                    maxlength="3000"
                                    placeholder="Deskripsikan makanan, cara pengolahan, atau sumber data gizi..."
                                >{{ old('description', $food->description) }}</textarea>

                                @error('description')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- FOTO MAKANAN -->

                            <div class="field photo-section">

                                <label for="image">
                                    Foto Makanan
                                </label>

                                <div class="photo-row">

                                    <div class="photo-block">
                                        <div class="photo-label">
                                            Foto Saat Ini
                                        </div>

                                        @if ($food->image_path)
                                            <img
                                                src="{{ asset('storage/' . $food->image_path) }}"
                                                class="current-photo"
                                                alt="Foto {{ $food->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="no-photo">
                                                Belum ada foto
                                            </div>
                                        @endif
                                    </div>

                                    <div
                                        id="previewContainer"
                                        class="photo-block preview-container"
                                    >
                                        <div class="photo-label">
                                            Foto Pengganti
                                        </div>

                                        <img
                                            id="imagePreview"
                                            class="image-preview"
                                            alt="Pratinjau foto pengganti"
                                        >
                                    </div>

                                </div>

                                <input
                                    id="image"
                                    name="image"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                >

                                <p class="hint">
                                    Kosongkan jika tidak ingin mengganti
                                    foto lama. JPG, PNG, WebP · Maks. 5 MB ·
                                    Rasio disarankan 1:1.
                                </p>

                                @error('image')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>
                    </section>

                    <!-- KANDUNGAN GIZI -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Kandungan Gizi</h2>

                            <p class="panel-description">
                                Nilai nutrisi makanan per 100 gram.
                            </p>
                        </div>

                        <p class="nutrition-note">
                            Gunakan nilai nutrisi dari sumber terpercaya.
                            Pastikan data sesuai dengan kondisi makanan,
                            misalnya berat setelah dimasak.
                        </p>

                        <div class="nutrition-grid">

                            @php
                                $nutrients = [
                                    [
                                        'key' => 'calories',
                                        'label' => 'Kalori (kkal)',
                                    ],
                                    [
                                        'key' => 'protein_g',
                                        'label' => 'Protein (gram)',
                                    ],
                                    [
                                        'key' => 'carbs_g',
                                        'label' => 'Karbohidrat (gram)',
                                    ],
                                    [
                                        'key' => 'fat_g',
                                        'label' => 'Lemak (gram)',
                                    ],
                                    [
                                        'key' => 'fiber_g',
                                        'label' => 'Serat (gram)',
                                    ],
                                ];
                            @endphp

                            @foreach ($nutrients as $nutrient)

                                <div class="field">
                                    <label for="{{ $nutrient['key'] }}">
                                        {{ $nutrient['label'] }}
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        id="{{ $nutrient['key'] }}"
                                        name="{{ $nutrient['key'] }}"
                                        type="number"
                                        min="0"
                                        max="999999.99"
                                        step="0.01"
                                        value="{{ old($nutrient['key'], $food->{$nutrient['key']}) }}"
                                        required
                                    >

                                    @error($nutrient['key'])
                                        <div class="field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            @endforeach

                        </div>
                    </section>

                    <!-- STATUS PUBLIKASI -->

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Status Publikasi</h2>

                            <p class="panel-description">
                                Tentukan ketersediaan makanan
                                untuk pengguna.
                            </p>
                        </div>

                        @php
                            $selectedStatus = old(
                                'status',
                                $food->status === 'archived'
                                    ? 'draft'
                                    : $food->status
                            );
                        @endphp

                        <div class="field">
                            <label for="status">
                                Status Makanan
                                <span class="required">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                            >
                                <option
                                    value="draft"
                                    @selected($selectedStatus === 'draft')
                                >
                                    Draft
                                </option>

                                <option
                                    value="published"
                                    @selected($selectedStatus === 'published')
                                >
                                    Published
                                </option>
                            </select>

                            <p class="status-description">
                                Draft hanya terlihat oleh Admin.
                                Published tersedia untuk Food Tracking User.
                            </p>

                            @error('status')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    </section>

                    <!-- TOMBOL AKSI -->

                    <div class="actions">
                        <a
                            href="{{ route('admin.foods.index') }}"
                            class="btn btn-secondary"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </main>

    <!-- PREVIEW FOTO PENGGANTI -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageInput =
                document.getElementById('image');

            const imagePreview =
                document.getElementById('imagePreview');

            const previewContainer =
                document.getElementById('previewContainer');

            let previewUrl = null;

            if (!imageInput || !imagePreview || !previewContainer) {
                return;
            }

            imageInput.addEventListener('change', function () {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                const file = this.files && this.files[0];

                if (!file || !file.type.startsWith('image/')) {
                    imagePreview.removeAttribute('src');
                    previewContainer.style.display = 'none';
                    return;
                }

                previewUrl = URL.createObjectURL(file);

                imagePreview.src = previewUrl;
                previewContainer.style.display = 'block';
            });

            window.addEventListener('beforeunload', function () {
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }
            });
        });
    </script>

</body>
</html>
