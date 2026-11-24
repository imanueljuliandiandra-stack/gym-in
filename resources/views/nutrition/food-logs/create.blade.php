<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#111318">

<title>Catat Makanan — GYM IN</title>

<link rel="icon" href="{{ asset('images/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#111318;
    --surface:#1b1e23;
    --surface-dark:#15181d;
    --surface-soft:#22262b;
    --line:#30353e;
    --text:#f4f5f5;
    --muted:#959da7;
    --lime:#b8ff3b;
}

*,*::before,*::after {
    box-sizing:border-box;
}

html {
    -webkit-text-size-adjust:100%;
}

body {
    margin:0;
    min-width:320px;
    min-height:100vh;
    background:var(--bg);
    color:var(--text);
    font:14px/1.6 'DM Sans',sans-serif;
}

h1,h2,h3,p {
    margin-top:0;
}

h1,h2,h3 {
    font-family:'Space Grotesk',sans-serif;
}

a {
    color:inherit;
    text-decoration:none;
}

button,input,select {
    font:inherit;
}

button {
    cursor:pointer;
}

button:disabled {
    opacity:.4;
    cursor:not-allowed;
}

a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible {
    outline:2px solid var(--lime);
    outline-offset:3px;
}

/* PAGE */

.page {
    min-height:100vh;
    margin-left:250px;
    padding:32px clamp(24px,4.2vw,62px) 90px;
}

.container {
    width:100%;
    max-width:1180px;
    min-width:0;
    margin:0 auto;
}

.topbar {
    padding-bottom:23px;
    border-bottom:1px solid var(--line);
    color:#87919b;
    font-size:12px;
    font-weight:600;
}

.topbar strong {
    color:#ebefed;
}

/* HEADER */

.page-header {
    margin:38px 0 29px;
}

.eyebrow {
    display:flex;
    align-items:center;
    gap:9px;
    color:var(--lime);
    font-size:10px;
    font-weight:800;
    letter-spacing:.16em;
    text-transform:uppercase;
}

.eyebrow::before {
    content:'';
    width:6px;
    height:6px;
    border-radius:50%;
    background:var(--lime);
}

.page-header h1 {
    margin:12px 0 10px;
    font-size:clamp(30px,3.5vw,42px);
    font-weight:600;
    letter-spacing:-1.4px;
    line-height:1.2;
}

.page-header h1 span {
    color:var(--lime);
}

.subtitle {
    max-width:670px;
    margin:0;
    color:var(--muted);
    font-size:13px;
    line-height:1.8;
}

/* LAYOUT */

.layout {
    display:grid;
    grid-template-columns:minmax(0,1.18fr) minmax(300px,1fr);
    align-items:start;
    gap:15px;
}

.panel {
    min-width:0;
    padding:26px;
    border:1px solid var(--line);
    border-radius:15px;
    background:var(--surface);
}

.panel-header {
    margin-bottom:25px;
}

.panel-header h2 {
    margin:0 0 7px;
    font-size:19px;
    font-weight:600;
    letter-spacing:-.4px;
}

.panel-header p {
    margin:0;
    color:var(--muted);
    font-size:12px;
    line-height:1.75;
}

/* FORM */

.field {
    margin-bottom:21px;
}

.field label {
    display:block;
    margin-bottom:8px;
    color:#d9dfe1;
    font-size:11px;
    font-weight:700;
}

.required {
    color:var(--lime);
}

.control {
    display:block;
    width:100%;
    min-width:0;
    min-height:46px;
    padding:11px 13px;
    border:1px solid #424951;
    border-radius:9px;
    background:var(--surface-dark);
    color:var(--text);
    font-size:12px;
    outline:none;
    transition:border-color .15s,box-shadow .15s;
}

.control:focus {
    border-color:var(--lime);
    box-shadow:0 0 0 2px rgba(184,255,59,.09);
}

.control:disabled {
    opacity:.5;
    cursor:not-allowed;
}

select.control {
    cursor:pointer;
}

input[type="date"] {
    color-scheme:dark;
}

.field-hint {
    margin:8px 0 0;
    color:var(--muted);
    font-size:11px;
    line-height:1.75;
}

.form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    column-gap:15px;
}

.form-grid .field {
    min-width:0;
}

.actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:10px;
    margin-top:5px;
    padding-top:22px;
    border-top:1px solid var(--line);
}

.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:44px;
    padding:11px 18px;
    border:1px solid transparent;
    border-radius:9px;
    font-size:12px;
    font-weight:800;
    text-align:center;
    white-space:nowrap;
}

.btn-primary {
    background:var(--lime);
    color:#12190e;
}

.btn-primary:hover:not(:disabled) {
    background:#d5ff94;
}

.btn-secondary {
    border-color:#454d55;
    background:#292e35;
    color:#e6ece6;
}

.btn-secondary:hover {
    background:#363d46;
}

/* ERROR */

.error-box {
    margin:0 0 20px;
    padding:15px 18px;
    border:1px solid #75414d;
    border-radius:11px;
    background:#37242b;
    color:#ffd0d8;
    font-size:12px;
    line-height:1.8;
}

.error-box ul {
    padding-left:18px;
    margin:8px 0 0;
}

.error-box li+li {
    margin-top:4px;
}

/* PREVIEW */

.preview-panel {
    position:sticky;
    top:22px;
}

.preview-food {
    padding:17px 19px;
    margin-bottom:17px;
    border:1px solid #455c3e;
    border-radius:11px;
    background:#222c21;
}

.preview-food-label {
    margin-bottom:7px;
    color:#aabca1;
    font-size:10px;
    font-weight:800;
    letter-spacing:.09em;
    text-transform:uppercase;
}

.preview-food-name {
    color:#eef5eb;
    font-size:14px;
    font-weight:700;
    line-height:1.6;
    overflow-wrap:anywhere;
}

/* CALORIES */

.calorie-preview {
    padding:22px 23px;
    margin-bottom:17px;
    border:1px solid #4c643e;
    border-radius:12px;
    background:linear-gradient(
        110deg,
        #293824,
        #202a20 65%,
        #1d2420
    );
}

.calorie-label {
    color:#c1d7b5;
    font-size:11px;
    font-weight:700;
}

.calorie-value {
    margin:11px 0 5px;
    color:var(--lime);
    font:600 clamp(36px,4vw,46px)/1.15
        'Space Grotesk',sans-serif;
    letter-spacing:-1.5px;
    font-variant-numeric:tabular-nums;
    overflow-wrap:anywhere;
}

.calorie-value small {
    color:#b5c5ab;
    font:500 13px 'DM Sans',sans-serif;
    letter-spacing:0;
}

.calorie-note {
    margin:0;
    color:#a5b49d;
    font-size:11px;
}

/* MACROS */

.macro-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:0;
    border:1px solid var(--line);
    border-radius:12px;
    overflow:hidden;
}

.macro-item {
    min-width:0;
    padding:20px;
    background:#1c2025;
}

.macro-item:nth-child(odd) {
    border-right:1px solid var(--line);
}

.macro-item:nth-child(n+3) {
    border-top:1px solid var(--line);
}

.macro-label {
    color:#a9b2bb;
    font-size:11px;
    font-weight:700;
}

.macro-value {
    margin-top:10px;
    font:600 27px/1.2 'Space Grotesk',sans-serif;
    letter-spacing:-.7px;
    font-variant-numeric:tabular-nums;
    overflow-wrap:anywhere;
}

.macro-value small {
    color:var(--muted);
    font:500 12px 'DM Sans',sans-serif;
}

/* PREVIEW INFO */

.preview-info {
    margin:20px 0 0;
    padding-top:17px;
    border-top:1px solid var(--line);
    color:var(--muted);
    font-size:11px;
    line-height:1.85;
}

.preview-info strong {
    color:#dce6d7;
}

/* CATALOG NOTICE */

.catalog-notice {
    margin-top:18px;
    padding:15px 17px;
    border:1px solid #4c5c3f;
    border-radius:10px;
    background:#252d21;
    color:#c0d3b6;
    font-size:12px;
    line-height:1.8;
}

/* RESPONSIVE */

@media(max-width:1100px) {
    .layout {
        grid-template-columns:1fr;
    }

    .preview-panel {
        position:static;
    }
}

@media(max-width:850px) {
    .page {
        margin-left:0;
        padding:22px 24px 115px;
    }

    .topbar {
        display:none;
    }

    .page-header {
        margin:18px 0 27px;
    }
}

@media(max-width:600px) {
    .panel {
        padding:22px;
    }
}

@media(max-width:440px) {
    .page {
        padding:17px 17px 115px;
    }

    .page-header h1 {
        font-size:31px;
        letter-spacing:-1px;
    }

    .subtitle {
        font-size:12px;
    }

    .panel {
        padding:19px;
    }

    .panel-header h2 {
        font-size:18px;
    }

    .form-grid {
        grid-template-columns:1fr;
    }

    .actions {
        flex-direction:column-reverse;
    }

    .actions .btn {
        width:100%;
    }

    .calorie-preview {
        padding:20px;
    }

    .calorie-value {
        font-size:40px;
    }

    .macro-item {
        padding:17px;
    }

    .macro-value {
        font-size:24px;
    }
}

@media(max-width:350px) {
    .page {
        padding-left:12px;
        padding-right:12px;
    }

    .panel {
        padding:15px;
    }

    .macro-item {
        padding:13px;
    }

    .macro-value {
        font-size:21px;
    }
}

@media(prefers-reduced-motion:reduce) {
    *,*::before,*::after {
        transition:none!important;
    }
}
</style>
</head>

<body>

<x-user-navigation />

<main class="page">
<div class="container">

    <!-- TOP BAR -->

    <div class="topbar">
        GYM IN / Nutrition / <strong>Catat Makanan</strong>
    </div>

    <!-- HEADER -->

    <header class="page-header">

        <div class="eyebrow">
            YOUR FOOD TRACKING
        </div>

        <h1>
            Catat <span>Makanan.</span>
        </h1>

        <p class="subtitle">
            Pilih makanan dari katalog, masukkan
            berat porsinya, dan periksa estimasi nutrisi
            sebelum menyimpan catatan konsumsi.
        </p>

    </header>

    <!-- VALIDATION ERRORS -->

    @if($errors->any())

        <div class="error-box" role="alert">

            <strong>
                Periksa kembali input makanan:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <div class="layout">

        <!-- FORM -->

        <section class="panel">

            <div class="panel-header">

                <h2>
                    Informasi Konsumsi
                </h2>

                <p>
                    Lengkapi detail makanan
                    yang ingin kamu catat.
                </p>

            </div>

            <form
                id="foodLogForm"
                action="{{ route('nutrition.food-logs.store') }}"
                method="POST"
            >
                @csrf

                <!-- FOOD -->

                <div class="field">

                    <label for="food_id">
                        Pilih Makanan
                        <span class="required">*</span>
                    </label>

                    <select
                        id="food_id"
                        name="food_id"
                        class="control"
                        required
                    >

                        <option value="">
                            Pilih makanan dari katalog
                        </option>

                        @foreach($foods as $food)

                            <option
                                value="{{ $food->id }}"
                                data-name="{{ $food->name }}"
                                data-calories="{{ $food->calories }}"
                                data-protein="{{ $food->protein_g }}"
                                data-carbs="{{ $food->carbs_g }}"
                                data-fat="{{ $food->fat_g }}"
                                data-fiber="{{ $food->fiber_g }}"
                                @selected(
                                    (string) old('food_id') ===
                                    (string) $food->id
                                )
                            >
                                {{ $food->name }}
                                ({{ $food->category ?: 'Umum' }})
                            </option>

                        @endforeach

                    </select>

                    <p class="field-hint">
                        Daftar berisi makanan yang
                        sudah dipublikasikan Admin.
                    </p>

                </div>

                <!-- GRAMS -->

                <div class="field">

                    <label for="grams">
                        Berat Makanan (gram)
                        <span class="required">*</span>
                    </label>

                    <input
                        id="grams"
                        name="grams"
                        type="number"
                        class="control"
                        min="0.01"
                        max="10000"
                        step="0.01"
                        value="{{ old('grams', 100) }}"
                        placeholder="Contoh: 150"
                        required
                    >

                    <p class="field-hint">
                        Gunakan berat sesuai kondisi
                        makanan pada katalog.
                        Contoh: 150 untuk porsi 150 gram.
                    </p>

                </div>

                <!-- MEAL AND DATE -->

                <div class="form-grid">

                    <div class="field">

                        <label for="meal_type">
                            Waktu Makan
                            <span class="required">*</span>
                        </label>

                        <select
                            id="meal_type"
                            name="meal_type"
                            class="control"
                            required
                        >

                            <option
                                value="breakfast"
                                @selected(old('meal_type') === 'breakfast')
                            >
                                Sarapan
                            </option>

                            <option
                                value="lunch"
                                @selected(old('meal_type') === 'lunch')
                            >
                                Makan Siang
                            </option>

                            <option
                                value="dinner"
                                @selected(old('meal_type') === 'dinner')
                            >
                                Makan Malam
                            </option>

                            <option
                                value="snack"
                                @selected(old('meal_type') === 'snack')
                            >
                                Camilan
                            </option>

                        </select>

                    </div>

                    <div class="field">

                        <label for="consumed_date">
                            Tanggal Konsumsi
                            <span class="required">*</span>
                        </label>

                        <input
                            id="consumed_date"
                            name="consumed_date"
                            type="date"
                            class="control"
                            max="{{ $date }}"
                            value="{{ old('consumed_date', $date) }}"
                            required
                        >

                    </div>

                </div>

                <!-- BUTTONS -->

                <div class="actions">

                    <a
                        href="{{ route('nutrition.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                    <button
                        id="submitButton"
                        type="submit"
                        class="btn btn-primary"
                        @disabled($foods->isEmpty())
                    >
                        Simpan Catatan Makanan
                    </button>

                </div>

            </form>

            @if($foods->isEmpty())

                <div class="catalog-notice">
                    Belum ada makanan yang dipublikasikan
                    di katalog. Catatan dari katalog dapat
                    dibuat setelah Admin menambahkan makanan.
                </div>

            @endif

        </section>

        <!-- LIVE PREVIEW -->

        <aside class="panel preview-panel">

            <div class="panel-header">

                <h2>
                    Pratinjau Nutrisi
                </h2>

                <p>
                    Estimasi nilai gizi berdasarkan
                    makanan dan berat yang dipilih.
                </p>

            </div>

            <!-- SELECTED FOOD -->

            <div class="preview-food">

                <div class="preview-food-label">
                    MAKANAN DIPILIH
                </div>

                <div
                    id="previewName"
                    class="preview-food-name"
                    aria-live="polite"
                >
                    Belum ada makanan dipilih
                </div>

            </div>

            <!-- CALORIE PREVIEW -->

            <div class="calorie-preview">

                <div class="calorie-label">
                    Total Kalori
                </div>

                <div class="calorie-value">
                    <span id="previewCalories">0</span>
                    <small>kkal</small>
                </div>

                <p class="calorie-note">
                    Estimasi untuk porsi yang dipilih
                </p>

            </div>

            <!-- MACRO PREVIEW -->

            <div class="macro-grid">

                <div class="macro-item">

                    <div class="macro-label">
                        Protein
                    </div>

                    <div class="macro-value">
                        <span id="previewProtein">0</span>
                        <small>g</small>
                    </div>

                </div>

                <div class="macro-item">

                    <div class="macro-label">
                        Karbohidrat
                    </div>

                    <div class="macro-value">
                        <span id="previewCarbs">0</span>
                        <small>g</small>
                    </div>

                </div>

                <div class="macro-item">

                    <div class="macro-label">
                        Lemak
                    </div>

                    <div class="macro-value">
                        <span id="previewFat">0</span>
                        <small>g</small>
                    </div>

                </div>

                <div class="macro-item">

                    <div class="macro-label">
                        Serat
                    </div>

                    <div class="macro-value">
                        <span id="previewFiber">0</span>
                        <small>g</small>
                    </div>

                </div>

            </div>

            <p class="preview-info">

                <strong>Catatan:</strong>
                Perhitungan menggunakan nilai nutrisi
                per 100 gram dari katalog makanan.
                Hasil pratinjau bersifat estimasi.
                Nilai final dihitung kembali oleh
                server saat catatan disimpan.

            </p>

        </aside>

    </div>

</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const foodSelect =
        document.getElementById('food_id');

    const gramsInput =
        document.getElementById('grams');

    const submitButton =
        document.getElementById('submitButton');

    const previewName =
        document.getElementById('previewName');

    const formatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    });

    function setText(id, value) {

        const element = document.getElementById(id);

        if (element) {
            element.textContent = formatter.format(value);
        }

    }

    function resetPreview(message) {

        previewName.textContent = message;

        setText('previewCalories', 0);
        setText('previewProtein', 0);
        setText('previewCarbs', 0);
        setText('previewFat', 0);
        setText('previewFiber', 0);

        submitButton.disabled = true;

    }

    function updateNutritionPreview() {

        const selected = foodSelect.selectedOptions[0];

        const grams = Number(gramsInput.value);

        const validFood =
            selected && selected.value !== '';

        const validGrams =
            gramsInput.value.trim() !== '' &&
            Number.isFinite(grams) &&
            grams > 0 &&
            grams <= 10000;

        if (!validFood) {

            resetPreview('Belum ada makanan dipilih');
            return;

        }

        if (!validGrams) {

            resetPreview('Masukkan berat makanan yang valid');
            return;

        }

        const multiplier = grams / 100;

        function calculate(attribute) {

            const per100 = Number(
                selected.dataset[attribute] || 0
            );

            const result = per100 * multiplier;

            return Math.round(
                (result + Number.EPSILON) * 100
            ) / 100;

        }

        previewName.textContent =
            `${selected.dataset.name} — ${formatter.format(grams)} gram`;

        setText(
            'previewCalories',
            calculate('calories')
        );

        setText(
            'previewProtein',
            calculate('protein')
        );

        setText(
            'previewCarbs',
            calculate('carbs')
        );

        setText(
            'previewFat',
            calculate('fat')
        );

        setText(
            'previewFiber',
            calculate('fiber')
        );

        submitButton.disabled = false;

    }

    foodSelect.addEventListener(
        'change',
        updateNutritionPreview
    );

    gramsInput.addEventListener(
        'input',
        updateNutritionPreview
    );

    updateNutritionPreview();

});
</script>

</body>
</html>
