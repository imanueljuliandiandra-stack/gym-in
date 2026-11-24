
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111318">

    <title>Verifikasi Email — GYM IN</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo.png') }}">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --border: #30343d;
            --text: #f5f7f8;
            --muted: #9ba3af;
            --green: #b8ff3b;
            --green-hover: #d0ff82;
            --danger: #ff7777;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            min-height: 100svh;
        }

        /* LEFT VISUAL PANEL */

        .visual-panel {
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100svh;
            min-height: 600px;
            padding: 42px 52px 36px;
            overflow: hidden;
            isolation: isolate;
            background: #171b17;
        }

        .visual-photo {
            position: absolute;
            inset: 0;
            z-index: -3;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: brightness(.65) saturate(.7);
            animation: photoEnter 1.4s ease both;
        }

        .visual-overlay {
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(
                    180deg,
                    rgba(7,10,9,.76) 0%,
                    rgba(7,10,9,.2) 35%,
                    rgba(7,10,9,.4) 65%,
                    rgba(7,10,9,.92) 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(10,15,10,.48),
                    transparent
                );
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            width: fit-content;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            transition: transform .3s;
        }

        .brand:hover .brand-logo {
            transform: rotate(-5deg) scale(1.06);
        }

        .brand-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -1.5px;
        }

        .brand-name span {
            color: var(--green);
        }

        .visual-content {
            margin-top: clamp(40px, 7vh, 70px);
            animation: fadeUp .9s ease both;
        }

        .visual-kicker {
            margin-bottom: 19px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.2px;
        }

        .visual-heading {
            max-width: 560px;
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(42px, 4vw, 69px);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -2.4px;
        }

        .visual-heading span {
            color: var(--green);
        }

        .visual-description {
            max-width: 430px;
            margin: 24px 0 0;
            color: #c6ceca;
            font-size: 14px;
            line-height: 1.9;
        }

        .visual-footer {
            margin-top: auto;
            padding-top: 35px;
            border-top: 1px solid rgba(255,255,255,.2);
            color: #c2c9c0;
            font-size: 11px;
            letter-spacing: .3px;
        }

        /* RIGHT FORM PANEL */

        .form-panel {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            min-width: 0;
            padding: 60px 48px 55px;
            background: var(--bg);
        }

        .form-container {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            animation: fadeUp .7s ease both;
        }

        .mobile-brand {
            display: none;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            transition: color .2s;
        }

        .back-home:hover {
            color: var(--green);
        }

        .form-kicker {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .form-kicker::before {
            content: '';
            width: 22px;
            height: 2px;
            background: var(--green);
        }

        .form-title {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(34px, 3vw, 46px);
            font-weight: 700;
            line-height: 1.14;
            letter-spacing: -1.8px;
        }

        .form-title span {
            color: var(--green);
        }

        .form-description {
            margin: 17px 0 28px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.85;
        }

        .email-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 27px;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .email-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 10px;
            background: rgba(184,255,59,.1);
            color: var(--green);
            font-size: 18px;
        }

        .email-info {
            min-width: 0;
        }

        .email-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .email-address {
            overflow-wrap: anywhere;
            font-size: 13px;
            font-weight: 700;
        }

        .field-label {
            display: block;
            margin-bottom: 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .otp-input {
            width: 100%;
            height: 74px;
            padding: 12px 20px;
            border: 1px solid #454b54;
            border-radius: 13px;
            outline: none;
            background: var(--surface);
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(28px, 5vw, 37px);
            font-weight: 700;
            letter-spacing: .55em;
            text-align: center;
            transition: border-color .2s, box-shadow .2s;
            font-variant-numeric: tabular-nums;
        }

        .otp-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(184,255,59,.08);
        }

        .otp-input::placeholder {
            color: #555c66;
        }

        .input-help {
            margin-top: 12px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .verify-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-height: 55px;
            margin-top: 27px;
            padding: 16px 20px;
            border: 0;
            border-radius: 11px;
            background: var(--green);
            color: #111318;
            font-size: 13px;
            font-weight: 800;
            transition: background .2s, transform .2s;
        }

        .verify-button:hover {
            background: var(--green-hover);
            transform: translateY(-2px);
        }

        .verify-button:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        .resend-area {
            margin-top: 31px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .resend-label {
            margin-bottom: 13px;
            color: var(--muted);
            font-size: 12px;
        }

        .resend-button {
            padding: 7px;
            border: 0;
            background: none;
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
        }

        .resend-button:hover {
            text-decoration: underline;
        }

        .security-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 30px;
            padding: 17px;
            border: 1px solid #384332;
            border-radius: 12px;
            background: rgba(184,255,59,.04);
            color: #bfc9b5;
            font-size: 11px;
            line-height: 1.8;
        }

        .security-note span {
            color: var(--green);
            font-size: 17px;
        }

        .alert {
            margin-bottom: 24px;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            border: 1px solid #496b37;
            background: rgba(184,255,59,.08);
            color: #d7f0b8;
        }

        .alert-error {
            border: 1px solid #854444;
            background: rgba(255,100,100,.07);
            color: #ffabab;
        }

        .alert-error ul {
            margin: 5px 0 0;
            padding-left: 17px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes photoEnter {
            from {
                opacity: .6;
                transform: scale(1.05);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 1100px) {
            .visual-panel {
                padding: 35px;
            }

            .form-panel {
                padding: 52px 35px;
            }

            .visual-heading {
                font-size: 45px;
            }
        }

        @media (max-width: 850px) {
            .page {
                display: block;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                min-height: 100svh;
                padding: 35px 25px 55px;
            }

            .form-container {
                max-width: 460px;
                margin: 0 auto;
            }

            .mobile-brand {
                display: inline-flex;
                margin-bottom: 33px;
            }

            .mobile-brand .brand-logo {
                width: 54px;
                height: 54px;
            }

            .mobile-brand .brand-name {
                font-size: 24px;
            }

            .back-home {
                margin-bottom: 35px;
            }
        }

        @media (max-width: 480px) {
            .form-panel {
                padding: 25px 24px 45px;
            }

            .form-title {
                font-size: 37px;
            }

            .otp-input {
                height: 69px;
                font-size: 30px;
                letter-spacing: .4em;
            }

            .email-box {
                padding: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<main class="page">

    <!-- LEFT PANEL -->

    <aside class="visual-panel">

        <img
            class="visual-photo"
            src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1400&q=85"
            alt="Suasana latihan di gym"
        >

        <div class="visual-overlay"></div>

        <a href="{{ route('home') }}" class="brand">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo GYM IN"
                class="brand-logo"
            >
            <span class="brand-name">
                GYM <span>IN.</span>
            </span>
        </a>

        <div class="visual-content">

            <div class="visual-kicker">
                ONE MORE STEP
            </div>

            <h1 class="visual-heading">
                YOUR JOURNEY.<br>
                <span>STARTS HERE.</span>
            </h1>

            <p class="visual-description">
                Langkah pertama menuju versi terbaik dirimu
                dimulai dari sini. Verifikasi emailmu,
                lalu bersiap memulai perjalanan fitness bersama GYM IN.
            </p>

        </div>

        <div class="visual-footer">
            © {{ date('Y') }} GYM IN — BUILD YOUR STRENGTH.
        </div>

    </aside>

    <!-- RIGHT PANEL -->

    <section class="form-panel">

        <div class="form-container">

            <a href="{{ route('home') }}" class="brand mobile-brand">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo GYM IN"
                    class="brand-logo"
                >
                <span class="brand-name">
                    GYM <span>IN.</span>
                </span>
            </a>

            <a href="{{ route('home') }}" class="back-home">
                <span aria-hidden="true">←</span>
                Kembali ke Beranda
            </a>

            <div class="form-kicker">
                ACCOUNT SECURITY
            </div>

            <h2 class="form-title">
                Verify Your <span>Email.</span>
            </h2>

            <p class="form-description">
                Masukkan kode verifikasi 6 digit untuk
                mengaktifkan akun GYM IN kamu.
            </p>

            <!-- EMAIL INFO -->

            <div class="email-box">

                <div class="email-icon" aria-hidden="true">
                    ✉
                </div>

                <div class="email-info">
                    <div class="email-label">
                        Email yang diverifikasi
                    </div>

                    <div class="email-address">
                        {{ $email }}
                    </div>
                </div>

            </div>

            <!-- SUCCESS MESSAGE -->

            @if (session('status'))
                <div class="alert alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERROR MESSAGE -->

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Verifikasi belum berhasil.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- OTP VERIFY FORM -->

            <form
                method="POST"
                action="{{ route('email.otp.verify') }}"
                id="verifyForm"
            >
                @csrf

                <label for="otp" class="field-label">
                    Kode Verifikasi
                </label>

                <input
                    type="text"
                    id="otp"
                    name="otp"
                    class="otp-input"
                    placeholder="000000"
                    maxlength="6"
                    minlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    value="{{ old('otp') }}"
                    required
                    autofocus
                    aria-describedby="otpHelp"
                >

                <div class="input-help" id="otpHelp">
                    Kode hanya berlaku selama 5 menit
                    dan dapat digunakan satu kali.
                </div>

                <button
                    type="submit"
                    class="verify-button"
                    id="verifyButton"
                >
                    Verifikasi Email
                    <span aria-hidden="true">→</span>
                </button>

            </form>

            <!-- RESEND OTP -->

            <div class="resend-area">

                <div class="resend-label">
                    Belum menerima kode verifikasi?
                </div>

                <form
                    method="POST"
                    action="{{ route('email.otp.send') }}"
                    id="resendForm"
                >
                    @csrf

                    <button
                        type="submit"
                        class="resend-button"
                        id="resendButton"
                    >
                        Kirim Ulang Kode OTP
                    </button>

                </form>

            </div>

            <!-- SECURITY MESSAGE -->

            <div class="security-note">
                <span aria-hidden="true">✓</span>
                <div>
                    Demi keamanan akun, jangan bagikan kode OTP
                    kepada siapa pun, termasuk pihak yang
                    mengaku sebagai tim GYM IN.
                </div>
            </div>

        </div>

    </section>

</main>

<script>
    const otpInput = document.getElementById('otp');
    const verifyForm = document.getElementById('verifyForm');
    const verifyButton = document.getElementById('verifyButton');

    const resendForm = document.getElementById('resendForm');
    const resendButton = document.getElementById('resendButton');

    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });

    verifyForm.addEventListener('submit', function (event) {
        if (!verifyForm.checkValidity()) {
            return;
        }

        verifyButton.disabled = true;
        verifyButton.textContent = 'Memverifikasi...';
    });

    resendForm.addEventListener('submit', function () {
        resendButton.disabled = true;
        resendButton.textContent = 'Memproses...';
    });
</script>

</body>
</html>
