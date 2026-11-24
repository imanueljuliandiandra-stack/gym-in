<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah dari Riwayat | GYM IN</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-soft: #242830;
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
            font-family: Inter, sans-serif;
        }

        h1, h2, h3 {
            font-family: 'Space Grotesk', sans-serif;
        }

        a {
            text-decoration: none;
        }

        button, input, select {
            font-family: inherit;
        }

        .page {
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            padding: 38px;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: var(--muted);
            font-size: 13px;
        }

        .back:hover {
            color: var(--green);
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

        .subtitle {
            max-width: 750px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .layout {
            display: grid;
            grid-template-columns:
                minmax(0, 1.2fr)
                minmax(290px, 1fr);
            align-items: start;
            gap: 20px;
            margin-top: 28px;
        }

        .panel {
            min-width: 0;
            padding: 25px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 17px;
        }

        .panel h2 {
            margin: 0 0 22px;
            font-size: 22px;
        }

        .source-card {
            padding: 19px;
            margin-bottom: 24px;
            background: #25321f;
            border: 1px solid #4b6238;
            border-radius: 13px;
        }

        .source-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .source-name {
            margin: 10px 0;
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .source-detail {
            color: #c0d1b3;
            font-size: 12px;
            line-height: 1.8;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 800;
        }

        input, select {
            width: 100%;
            min-height: 46px;
            padding: 12px 14px;
            border: 1px solid #454d57;
            border-radius: 10px;
            background: #111318;
            color: #fff;
            font-size: 13px;
        }

        input:focus, select:focus {
            outline: 2px solid var(--green);
            border-color: transparent;
        }

        input[type="date"] {
            color-scheme: dark;
        }

        .hint {
            margin-top: 8px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .error-box {
            padding: 16px 19px;
            margin-top: 20px;
            border: 1px solid #8a3e48;
            border-radius: 12px;
            background: #46272f;
            color: #ffd9de;
            font-size: 13px;
        }

        .nutrient-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .nutrient {
            padding: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .nutrient-label {
            color: var(--muted);
            font-size: 11px;
        }

        .nutrient-value {
            margin-top: 8px;
            font: 700 23px 'Space Grotesk', sans-serif;
            font-variant-numeric: tabular-nums;
        }

        .nutrient-value small {
            font: 500 12px Inter, sans-serif;
            color: var(--muted);
        }

        .calories {
            grid-column: 1 / -1;
            border-color: #4d6636;
            background: #26351e;
        }

        .calories .nutrient-value {
            color: var(--green);
            font-size: 38px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 45px;
            padding: 12px 18px;
            border: 0;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .btn-primary {
            flex: 1;
            background: var(--green);
            color: #111318;
        }

        .btn-primary:disabled {
            cursor: not-allowed;
            opacity: .5;
        }

        .btn-secondary {
            background: #30353d;
            color: #fff;
        }

        .notice {
            padding: 16px;
            margin-top: 17px;
            background: #222c1d;
            border: 1px solid #435539;
            border-radius: 11px;
            color: #d0e2c2;
            font-size: 12px;
            line-height: 1.8;
        }

        @media (max-width: 1000px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 850px) {
            .page {
                margin-left: 0;
                padding: 26px 18px 105px;
            }
        }

        @media (max-width: 520px) {
            .panel {
                padding: 19px;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

<main class="page">
    <div class="container">

        <a
            href="{{ route('nutrition.index') }}"
            class="back"
        >
            ← Kembali ke Nutrition Dashboard
        </a>

        <div class="eyebrow">
            GYM IN / NUTRITION / HISTORY
        </div>

        <h1>Tambah dari Riwayat</h1>

        <p class="subtitle">
            Gunakan kembali makanan yang pernah kamu catat.
            Ubah jumlah gram, waktu makan, dan tanggal
            tanpa memengaruhi riwayat sebelumnya.
        </p>

        @if ($errors->any())
            <div class="error-box" role="alert">
                <strong>Periksa kembali data:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="layout">

            <!-- FORM -->

            <section class="panel">

                <h2>Informasi Konsumsi Baru</h2>

                <div class="source-card">
                    <div class="source-label">
                        MAKANAN DARI RIWAYAT
                    </div>

                    <div class="source-name">
                        {{ $foodLog->food_name }}
                    </div>

                    <div class="source-detail">
                        Porsi sebelumnya:
                        {{ number_format($foodLog->grams, 2, ',', '.') }}
                        gram
                        ·
                        {{ number_format($foodLog->calories, 2, ',', '.') }}
                        kkal
                    </div>
                </div>

                <form
                    action="{{ route('nutrition.food-logs.from-history.store', $foodLog) }}"
                    method="POST"
                >
                    @csrf

                    <div class="field">
                        <label for="grams">
                            Berat Makanan Baru (gram) *
                        </label>

                        <input
                            id="grams"
                            name="grams"
                            type="number"
                            min="0.01"
                            max="10000"
                            step="0.01"
                            value="{{ old('grams', $foodLog->grams) }}"
                            required
                        >

                        <p class="hint">
                            Kamu bisa menggunakan berat yang sama
                            atau menggantinya sesuai porsi baru.
                        </p>
                    </div>

                    <div class="field">
                        <label for="meal_type">
                            Waktu Makan *
                        </label>

                        <select
                            id="meal_type"
                            name="meal_type"
                            required
                        >
                            <option
                                value="breakfast"
                                @selected(old('meal_type', $foodLog->meal_type) === 'breakfast')
                            >
                                Sarapan
                            </option>

                            <option
                                value="lunch"
                                @selected(old('meal_type', $foodLog->meal_type) === 'lunch')
                            >
                                Makan Siang
                            </option>

                            <option
                                value="dinner"
                                @selected(old('meal_type', $foodLog->meal_type) === 'dinner')
                            >
                                Makan Malam
                            </option>

                            <option
                                value="snack"
                                @selected(old('meal_type', $foodLog->meal_type) === 'snack')
                            >
                                Camilan
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="consumed_date">
                            Tanggal Konsumsi *
                        </label>

                        <input
                            id="consumed_date"
                            name="consumed_date"
                            type="date"
                            max="{{ $date }}"
                            value="{{ old('consumed_date', $date) }}"
                            required
                        >
                    </div>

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
                        >
                            Simpan Catatan Baru
                        </button>
                    </div>

                </form>

            </section>

            <!-- PRATINJAU -->

            <aside class="panel">

                <h2>Pratinjau Nutrisi</h2>

                <div class="nutrient-grid">

                    <div class="nutrient calories">
                        <div class="nutrient-label">
                            Total Kalori
                        </div>

                        <div class="nutrient-value">
                            <span id="previewCalories">0</span>
                            <small>kkal</small>
                        </div>
                    </div>

                    <div class="nutrient">
                        <div class="nutrient-label">
                            Protein
                        </div>

                        <div class="nutrient-value">
                            <span id="previewProtein">0</span>
                            <small>g</small>
                        </div>
                    </div>

                    <div class="nutrient">
                        <div class="nutrient-label">
                            Karbohidrat
                        </div>

                        <div class="nutrient-value">
                            <span id="previewCarbs">0</span>
                            <small>g</small>
                        </div>
                    </div>

                    <div class="nutrient">
                        <div class="nutrient-label">
                            Lemak
                        </div>

                        <div class="nutrient-value">
                            <span id="previewFat">0</span>
                            <small>g</small>
                        </div>
                    </div>

                    <div class="nutrient">
                        <div class="nutrient-label">
                            Serat
                        </div>

                        <div class="nutrient-value">
                            <span id="previewFiber">0</span>
                            <small>g</small>
                        </div>
                    </div>

                </div>

                <div class="notice">
                    Nutrisi dihitung dari catatan sebelumnya,
                    kemudian disesuaikan dengan berat baru.

                    Nilai ini merupakan estimasi, dan
                    riwayat lama tidak akan berubah.
                </div>

            </aside>

        </div>

    </div>
</main>

<script>
    const gramsInput = document.getElementById('grams');
    const submitButton = document.getElementById('submitButton');

    const oldGrams = @json((float) $foodLog->grams);

    const originalNutrition = {
        calories: @json((float) $foodLog->calories),
        protein: @json((float) $foodLog->protein_g),
        carbs: @json((float) $foodLog->carbs_g),
        fat: @json((float) $foodLog->fat_g),
        fiber: @json((float) $foodLog->fiber_g)
    };

    const formatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    });

    function displayNutrition(id, value) {
        document.getElementById(id).textContent =
            formatter.format(value);
    }

    function updatePreview() {
        const newGrams = Number(gramsInput.value);

        const valid =
            Number.isFinite(newGrams) &&
            newGrams > 0 &&
            newGrams <= 10000 &&
            oldGrams > 0;

        if (!valid) {
            displayNutrition('previewCalories', 0);
            displayNutrition('previewProtein', 0);
            displayNutrition('previewCarbs', 0);
            displayNutrition('previewFat', 0);
            displayNutrition('previewFiber', 0);

            submitButton.disabled = true;
            return;
        }

        const ratio = newGrams / oldGrams;

        const calculate = (value) => {
            return Math.round(
                (value * ratio + Number.EPSILON) * 100
            ) / 100;
        };

        displayNutrition(
            'previewCalories',
            calculate(originalNutrition.calories)
        );

        displayNutrition(
            'previewProtein',
            calculate(originalNutrition.protein)
        );

        displayNutrition(
            'previewCarbs',
            calculate(originalNutrition.carbs)
        );

        displayNutrition(
            'previewFat',
            calculate(originalNutrition.fat)
        );

        displayNutrition(
            'previewFiber',
            calculate(originalNutrition.fiber)
        );

        submitButton.disabled = false;
    }

    gramsInput.addEventListener('input', updatePreview);

    updatePreview();
</script>

</body>
</html>
