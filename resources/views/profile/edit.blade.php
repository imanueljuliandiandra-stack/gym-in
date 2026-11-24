<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Profil Pengguna | GYM IN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e23;
            --surface-dark: #15181d;
            --border: #30353e;
            --text: #f4f5f5;
            --muted: #959da7;
            --green: #b8ff3b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .profile-page {
            min-height: 100vh;
            margin-left: 250px;
            padding: 36px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .eyebrow {
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        h1,
        h2 {
            font-family: 'Space Grotesk', sans-serif;
        }

        h1 {
            margin: 12px 0;
            font-size: clamp(30px, 4vw, 42px);
            letter-spacing: -1px;
        }

        h1 span {
            color: var(--green);
        }

        .subtitle {
            max-width: 650px;
            margin: 0 0 30px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .profile-form {
            display: grid;
            gap: 18px;
        }

        .card {
            padding: 28px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .card-header {
            margin-bottom: 25px;
        }

        .card-header h2 {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 600;
        }

        .card-header p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .account-layout {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 28px;
        }

        /* FOTO PROFIL */

        .avatar-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 22px;
            background: var(--surface-dark);
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: center;
        }

        .avatar-frame {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 125px;
            height: 125px;
            overflow: hidden;
            background: #303b2a;
            border: 3px solid #52683c;
            border-radius: 50%;
            color: var(--green);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 46px;
            font-weight: 700;
        }

        .avatar-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-frame img[hidden],
        .avatar-frame span[hidden] {
            display: none;
        }

        .avatar-title {
            margin: 16px 0 5px;
            font-size: 13px;
            font-weight: 700;
        }

        .avatar-help {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .avatar-input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .avatar-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .avatar-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 9px 12px;
            background: #292f36;
            border: 1px solid #46515a;
            border-radius: 8px;
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .avatar-btn:hover {
            background: #353d45;
        }

        .avatar-btn.remove {
            background: #35272b;
            border-color: #64434b;
            color: #f2bfc6;
        }

        .avatar-btn.remove:hover {
            background: #493036;
        }

        .avatar-btn[hidden] {
            display: none;
        }

        /* INPUT */

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .field {
            min-width: 0;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #d9dfe1;
            font-size: 12px;
            font-weight: 700;
        }

        .control {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 46px;
            padding: 12px 14px;
            background: var(--surface-dark);
            border: 1px solid #424951;
            border-radius: 9px;
            color: white;
            font-size: 13px;
        }

        .control:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 2px rgba(184, 255, 59, .12);
        }

        .control:disabled {
            background: #20242a;
            color: #a4adb4;
            cursor: not-allowed;
        }

        .control::placeholder {
            color: #77818b;
        }

        select.control {
            cursor: pointer;
        }

        .field-help {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .account-fields {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* BAGIAN FITNESS */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
        }

        .section-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #263122;
            border: 1px solid #425339;
            border-radius: 8px;
            color: var(--green);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 700;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 19px;
            font-weight: 600;
        }

        /* BERAT BADAN */

        .weight-display {
            height: 100%;
            padding: 17px;
            background: #222d22;
            border: 1px solid #44593a;
            border-radius: 10px;
        }

        .weight-label {
            margin-bottom: 8px;
            color: #b7c5b0;
            font-size: 12px;
            font-weight: 700;
        }

        .weight-value {
            color: var(--green);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
        }

        .weight-value span {
            color: #b7c1b4;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
        }

        .weight-note {
            margin: 10px 0 14px;
            color: #afbeaa;
            font-size: 11px;
            line-height: 1.8;
        }

        .weight-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 35px;
            padding: 9px 13px;
            background: #304325;
            border: 1px solid #5c793e;
            border-radius: 8px;
            color: #d9f6c3;
            font-size: 11px;
            font-weight: 700;
        }

        .weight-link:hover {
            background: #415a30;
        }

        /* INFORMASI */

        .info-note {
            margin-top: 23px;
            padding: 15px 18px;
            background: #222922;
            border: 1px solid #45533f;
            border-radius: 10px;
            color: #b9c9b4;
            font-size: 12px;
            line-height: 1.8;
        }

        /* PESAN */

        .notice {
            margin-bottom: 18px;
            padding: 15px 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.7;
        }

        .notice.success {
            background: #223022;
            border: 1px solid #47623c;
            color: #d6f9c7;
        }

        .notice.error {
            background: #37242b;
            border: 1px solid #75414d;
            color: #ffd0d8;
        }

        .notice ul {
            margin: 8px 0 0;
            padding-left: 18px;
        }

        /* TOMBOL SIMPAN */

        .form-actions {
            display: flex;
            justify-content: flex-end;
            padding-top: 6px;
        }

        .submit-btn {
            min-height: 46px;
            padding: 12px 25px;
            background: var(--green);
            border: 0;
            border-radius: 9px;
            color: #12190e;
            font-size: 13px;
            font-weight: 800;
        }

        .submit-btn:hover {
            background: #d5ff94;
        }

        .submit-btn:disabled {
            opacity: .65;
            cursor: wait;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .profile-page {
                margin-left: 0;
                padding: 25px 20px 115px;
            }
        }

        @media (max-width: 680px) {
            .account-layout {
                grid-template-columns: 1fr;
            }

            .avatar-section {
                align-items: center;
            }
        }

        @media (max-width: 520px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 21px;
            }

            .profile-page {
                padding-left: 16px;
                padding-right: 16px;
            }

            .page-header h1 {
                font-size: 31px;
            }

            .submit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<x-user-navigation />

@php
    $user = $user ?? auth()->user();

    $avatarUrl = $user->avatar_url;

    $avatarInitial = $user->avatar_initial;
@endphp

<main class="profile-page">
    <div class="container">

        <!-- HEADER -->

        <header class="page-header">
            <div class="eyebrow">
                YOUR PERSONAL PROFILE
            </div>

            <h1>
                Profil <span>Pengguna.</span>
            </h1>

            <p class="subtitle">
                Kelola identitas akun, foto profil, data tubuh,
                tujuan fitness, dan preferensi latihanmu.
            </p>
        </header>

        <!-- NOTIFIKASI -->

        @if(session('success'))
            <div class="notice success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="notice error">
                <strong>
                    Periksa kembali data profil:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM UTAMA -->

        <form
            id="profileForm"
            class="profile-form"
            method="POST"
            action="{{ route('profile.update') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <!-- PROFIL AKUN -->

            <section class="card">
                <div class="card-header">
                    <h2>Profil Akun</h2>

                    <p>
                        Kelola identitas yang ditampilkan
                        pada akun GYM IN.
                    </p>
                </div>

                <div class="account-layout">

                    <!-- FOTO PROFIL -->

                    <div class="avatar-section">

                        <div
                            class="avatar-frame"
                            id="avatarFrame"
                        >
                            <img
                                id="avatarPreview"
                                src="{{ $avatarUrl ?? '' }}"
                                alt="Foto profil"
                                @if(!$avatarUrl) hidden @endif
                            >

                            <span
                                id="avatarInitial"
                                @if($avatarUrl) hidden @endif
                            >
                                {{ $avatarInitial }}
                            </span>
                        </div>

                        <p class="avatar-title">
                            Foto Profil
                        </p>

                        <p class="avatar-help">
                            JPG, PNG, atau WebP.
                            Maksimal 2 MB.
                        </p>

                        <input
                            id="avatar"
                            class="avatar-input"
                            type="file"
                            name="avatar"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <input
                            id="remove_avatar"
                            type="hidden"
                            name="remove_avatar"
                            value="0"
                        >

                        <div class="avatar-buttons">

                            <label
                                for="avatar"
                                class="avatar-btn"
                            >
                                Ganti Foto
                            </label>

                            <button
                                id="removeAvatarButton"
                                class="avatar-btn remove"
                                type="button"
                                @if(!$avatarUrl) hidden @endif
                            >
                                Hapus Foto
                            </button>

                        </div>

                    </div>

                    <!-- INFORMASI AKUN -->

                    <div class="account-fields">

                        <div class="field">
                            <label for="name">
                                Nama Pengguna
                            </label>

                            <input
                                id="name"
                                class="control"
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                minlength="2"
                                maxlength="255"
                                required
                            >

                            <p class="field-help">
                                Nama ini digunakan sebagai
                                identitas akun GYM IN.
                            </p>
                        </div>

                        <div class="field">
                            <label for="email">
                                Alamat Email
                            </label>

                            <input
                                id="email"
                                class="control"
                                type="email"
                                value="{{ $user->email }}"
                                disabled
                            >

                            <p class="field-help">
                                Email tidak dapat diubah dari halaman ini
                                agar verifikasi akun tetap terjaga.
                            </p>
                        </div>

                    </div>
                </div>
            </section>

            <!-- DATA TUBUH -->

            <section class="card">

                <div class="section-heading">
                    <span class="section-number">01</span>
                    <h2>Data Tubuh</h2>
                </div>

                <div class="grid">

                    <div class="field">
                        <label for="age">
                            Usia
                        </label>

                        <input
                            id="age"
                            class="control"
                            type="number"
                            name="age"
                            min="13"
                            max="100"
                            value="{{ old('age', $profile->age) }}"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="gender">
                            Jenis Kelamin
                        </label>

                        <select
                            id="gender"
                            class="control"
                            name="gender"
                            required
                        >
                            <option
                                value="male"
                                @selected(old('gender', $profile->gender) === 'male')
                            >
                                Pria
                            </option>

                            <option
                                value="female"
                                @selected(old('gender', $profile->gender) === 'female')
                            >
                                Wanita
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="height_cm">
                            Tinggi Badan (cm)
                        </label>

                        <input
                            id="height_cm"
                            class="control"
                            type="number"
                            name="height_cm"
                            step="0.1"
                            min="100"
                            max="250"
                            value="{{ old('height_cm', $profile->height_cm) }}"
                            required
                        >
                    </div>

                    <!-- BERAT BADAN -->

                    <div class="field">
                        <div class="weight-display">

                            <div class="weight-label">
                                Berat Badan Terkini
                            </div>

                            <div class="weight-value">
                                {{ number_format($currentWeight, 1, ',', '.') }}
                                <span>kg</span>
                            </div>

                            <p class="weight-note">
                                @if($latestWeightLog)
                                    Terakhir dicatat:
                                    {{ $latestWeightLog->recorded_date->format('d/m/Y') }}.
                                @else
                                    Berdasarkan berat awal
                                    saat onboarding.
                                @endif

                                Pembaruan berat badan dilakukan
                                melalui Weight Tracking.
                            </p>

                            <a
                                href="{{ route('weight-tracking.index') }}"
                                class="weight-link"
                            >
                                Catat Berat
                            </a>

                        </div>
                    </div>

                </div>
            </section>

            <!-- TUJUAN FITNESS -->

            <section class="card">

                <div class="section-heading">
                    <span class="section-number">02</span>
                    <h2>Tujuan Fitness</h2>
                </div>

                <div class="grid">

                    <div class="field">
                        <label for="activity_level">
                            Aktivitas Harian
                        </label>

                        <select
                            id="activity_level"
                            class="control"
                            name="activity_level"
                            required
                        >
                            @foreach([
                                'sedentary' => 'Minim aktivitas',
                                'light' => 'Aktivitas ringan',
                                'moderate' => 'Aktivitas sedang',
                                'high' => 'Aktivitas tinggi',
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(
                                        old('activity_level', $profile->activity_level)
                                        === $value
                                    )
                                >
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="goal">
                            Tujuan Fitness
                        </label>

                        <select
                            id="goal"
                            class="control"
                            name="goal"
                            required
                        >
                            @foreach([
                                'bulking' => 'Bulking',
                                'cutting' => 'Cutting',
                                'maintenance' => 'Maintenance',
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(
                                        old('goal', $profile->goal)
                                        === $value
                                    )
                                >
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="target_weight_kg">
                            Target Berat Badan (kg)
                        </label>

                        <input
                            id="target_weight_kg"
                            class="control"
                            type="number"
                            name="target_weight_kg"
                            step="0.1"
                            min="20"
                            max="400"
                            value="{{ old('target_weight_kg', $profile->target_weight_kg) }}"
                            placeholder="Opsional"
                        >

                        <p class="field-help">
                            Kosongkan jika belum memiliki
                            target berat tertentu.
                        </p>
                    </div>

                </div>
            </section>

            <!-- PREFERENSI LATIHAN -->

            <section class="card">

                <div class="section-heading">
                    <span class="section-number">03</span>
                    <h2>Preferensi Latihan</h2>
                </div>

                <div class="grid">

                    <div class="field">
                        <label for="workout_location">
                            Tempat Latihan
                        </label>

                        <select
                            id="workout_location"
                            class="control"
                            name="workout_location"
                            required
                        >
                            <option
                                value="gym"
                                @selected(
                                    old('workout_location', $profile->workout_location)
                                    === 'gym'
                                )
                            >
                                Gym
                            </option>

                            <option
                                value="home"
                                @selected(
                                    old('workout_location', $profile->workout_location)
                                    === 'home'
                                )
                            >
                                Home Workout
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="workout_days_per_week">
                            Hari Latihan per Minggu
                        </label>

                        <select
                            id="workout_days_per_week"
                            class="control"
                            name="workout_days_per_week"
                            required
                        >
                            @foreach([3, 5, 6] as $days)
                                <option
                                    value="{{ $days }}"
                                    @selected(
                                        old('workout_days_per_week', $profile->workout_days_per_week)
                                        == $days
                                    )
                                >
                                    {{ $days }} Hari
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="info-note">
                    Jika jumlah hari latihan diubah,
                    jadwal mingguan akan dibuat ulang
                    berdasarkan template baru.

                    Riwayat latihan yang sudah tercatat
                    tetap tersimpan.

                    Kamu dapat mengatur ulang hari latihan
                    melalui menu Jadwal Latihan.
                </div>

            </section>

            <!-- SIMPAN -->

            <div class="form-actions">
                <button
                    id="submitButton"
                    class="submit-btn"
                    type="submit"
                >
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarInitial = document.getElementById('avatarInitial');
    const removeInput = document.getElementById('remove_avatar');
    const removeButton = document.getElementById('removeAvatarButton');
    const nameInput = document.getElementById('name');
    const profileForm = document.getElementById('profileForm');
    const submitButton = document.getElementById('submitButton');

    const originalAvatar = @json($avatarUrl);

    let previewObjectUrl = null;
    let avatarRemoved = false;

    function clearPreviewObjectUrl() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }
    }

    function updateInitial() {
        const name = nameInput.value.trim();

        avatarInitial.textContent = name
            ? Array.from(name)[0].toLocaleUpperCase('id-ID')
            : 'U';
    }

    function displayAvatar(url) {
        if (url) {
            avatarPreview.src = url;
            avatarPreview.hidden = false;
            avatarInitial.hidden = true;
            removeButton.hidden = false;
        } else {
            avatarPreview.removeAttribute('src');
            avatarPreview.hidden = true;
            avatarInitial.hidden = false;
            removeButton.hidden = true;

            updateInitial();
        }
    }

    avatarInput.addEventListener('change', function () {
        const file = avatarInput.files[0];

        if (!file) {
            return;
        }

        const validTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!validTypes.includes(file.type)) {
            alert('Gunakan foto JPG, PNG, atau WebP.');
            avatarInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            avatarInput.value = '';
            return;
        }

        clearPreviewObjectUrl();

        previewObjectUrl = URL.createObjectURL(file);

        removeInput.value = '0';
        avatarRemoved = false;

        displayAvatar(previewObjectUrl);
    });

    removeButton.addEventListener('click', function () {
        clearPreviewObjectUrl();

        avatarInput.value = '';

        removeInput.value = '1';
        avatarRemoved = true;

        displayAvatar(null);
    });

    nameInput.addEventListener('input', function () {
        if (avatarPreview.hidden) {
            updateInitial();
        }
    });

    avatarPreview.addEventListener('error', function () {
        if (!avatarPreview.hidden) {
            displayAvatar(null);
        }
    });

    profileForm.addEventListener('submit', function () {
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
    });

    window.addEventListener('pagehide', function () {
        clearPreviewObjectUrl();
    });

    updateInitial();

    if (!originalAvatar && !avatarRemoved) {
        displayAvatar(null);
    }
});
</script>

</body>
</html>