<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="GYM IN adalah platform fitness untuk pemula. Pelajari gerakan latihan, ikuti program workout, catat nutrisi, dan pantau progresmu.">

    <meta name="theme-color" content="#111318">

    <title>GYM IN — Build Your Strength. Start Your Journey.</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #111318;
            --surface: #1b1e24;
            --surface-2: #22262d;
            --border: #30343d;
            --text: #f5f7f8;
            --muted: #9ba3af;
            --green: #b8ff3b;
            --green-light: #d0ff82;
            --green-dark: #192415;

            --font-body: 'Inter', sans-serif;
            --font-heading: 'Space Grotesk', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            min-width: 320px;
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
        }

        body.menu-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 4px;
        }

        img {
            display: block;
            max-width: 100%;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-heading);
        }

        ::selection {
            background: var(--green);
            color: #111318;
        }

        .container {
            width: min(100% - 48px, 1200px);
            margin-inline: auto;
        }

        .section {
            padding: 112px 0;
        }

        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-kicker::before {
            content: '';
            width: 23px;
            height: 2px;
            background: var(--green);
        }

        .section-title {
            max-width: 760px;
            margin: 0;
            font-size: clamp(32px, 4.5vw, 58px);
            line-height: 1.12;
            letter-spacing: -2px;
        }

        .section-title span {
            color: var(--green);
        }

        .section-description {
            max-width: 630px;
            margin: 20px 0 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
        }

        /* =====================================
           NAVBAR
        ===================================== */

        .navbar {
            position: fixed;
            inset: 0 0 auto 0;
            z-index: 1000;
            height: 82px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            background: rgba(17,19,24,.89);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            height: 100%;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            gap: 12px;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--green);
            color: #111318;
            font-family: var(--font-heading);
            font-size: 21px;
            font-weight: 700;
            transform: rotate(-5deg);
        }

        .brand-name {
            font-family: var(--font-heading);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -1.4px;
            white-space: nowrap;
        }

        .brand-name span {
            color: var(--green);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 29px;
        }

        .nav-links a {
            color: #b3bac4;
            font-size: 12px;
            font-weight: 700;
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .nav-login {
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-login:hover {
            color: var(--green);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 48px;
            padding: 14px 22px;
            border: 1px solid transparent;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.3;
            text-align: center;
            transition:
                transform .2s,
                background .2s,
                border-color .2s,
                color .2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--green);
            color: #111318;
        }

        .btn-primary:hover {
            background: var(--green-light);
        }

        .btn-outline {
            border-color: #5b626d;
            background: rgba(17,19,24,.45);
            color: var(--text);
        }

        .btn-outline:hover {
            border-color: var(--green);
            background: rgba(184,255,59,.08);
        }

        .btn-dark {
            background: #111318;
            color: var(--text);
        }

        .btn-dark:hover {
            background: #252a31;
        }

        .nav-cta {
            min-height: 42px;
            padding: 12px 17px;
            border-radius: 9px;
            white-space: nowrap;
        }

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 5px;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
        }

        .menu-toggle span {
            width: 19px;
            height: 2px;
            border-radius: 2px;
            background: var(--text);
            transition: transform .2s, opacity .2s;
        }

        .menu-toggle[aria-expanded="true"] span:first-child {
            transform: translateY(7px) rotate(45deg);
        }

        .menu-toggle[aria-expanded="true"] span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle[aria-expanded="true"] span:last-child {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* =====================================
           HERO
        ===================================== */

        .hero {
            position: relative;
            display: flex;
            align-items: center;
            min-height: min(850px, 100svh);
            min-height: max(700px, min(850px, 100svh));
            padding: 160px 0 110px;
            overflow: hidden;
            background: #111318;
            isolation: isolate;
        }

        .hero-photo {
            position: absolute;
            inset: 0 0 0 auto;
            z-index: -3;
            width: 75%;
            height: 100%;
            object-fit: cover;
            object-position: center 40%;
            filter: saturate(.75) contrast(1.12);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(
                    90deg,
                    #111318 0%,
                    rgba(17,19,24,.99) 27%,
                    rgba(17,19,24,.87) 47%,
                    rgba(17,19,24,.35) 78%,
                    rgba(17,19,24,.3) 100%
                ),
                linear-gradient(
                    0deg,
                    #111318 0%,
                    transparent 32%,
                    rgba(17,19,24,.15) 100%
                );
        }

        .hero-glow {
            position: absolute;
            z-index: -1;
            left: -220px;
            bottom: -300px;
            width: 750px;
            height: 750px;
            border-radius: 50%;
            background: radial-gradient(
                circle,
                rgba(184,255,59,.1),
                transparent 65%
            );
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            max-width: 740px;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 30px;
            padding: 10px 15px;
            border: 1px solid rgba(184,255,59,.22);
            border-radius: 99px;
            background: rgba(184,255,59,.07);
            color: #d9efba;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .hero-pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 15px rgba(184,255,59,.7);
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(50px, 7vw, 100px);
            font-weight: 700;
            line-height: .99;
            letter-spacing: -5px;
            text-transform: uppercase;
        }

        .hero h1 span {
            color: var(--green);
        }

        .hero-description {
            max-width: 550px;
            margin: 27px 0 33px;
            color: #bac1c9;
            font-size: 15px;
            line-height: 1.95;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
        }

        .hero-actions .btn {
            min-height: 53px;
            padding: 16px 25px;
        }

        .hero-bottom {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 29px;
            margin-top: 54px;
        }

        .hero-detail {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .hero-detail-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            border: 1px solid #3b4534;
            border-radius: 10px;
            background: rgba(184,255,59,.08);
            color: var(--green);
            font-size: 17px;
            font-weight: 800;
        }

        .hero-detail strong {
            display: block;
            margin-bottom: 3px;
            font-size: 12px;
        }

        .hero-detail small {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        .hero-side-label {
            position: absolute;
            right: 36px;
            bottom: 36px;
            color: rgba(255,255,255,.58);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            writing-mode: vertical-rl;
        }

        /* =====================================
           INTRO STRIP
        ===================================== */

        .intro-strip {
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: #171a20;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }

        .intro-item {
            padding: 28px 30px;
            text-align: center;
        }

        .intro-item + .intro-item {
            border-left: 1px solid var(--border);
        }

        .intro-item strong {
            display: block;
            margin-bottom: 7px;
            color: var(--text);
            font-family: var(--font-heading);
            font-size: 19px;
        }

        .intro-item span {
            color: var(--muted);
            font-size: 12px;
        }

        /* =====================================
           FEATURES
        ===================================== */

        .features-section {
            position: relative;
            overflow: hidden;
        }

        .features-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 35px;
            margin-bottom: 44px;
        }

        .features-header .section-description {
            max-width: 410px;
            margin: 0 0 5px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .feature-card {
            position: relative;
            min-height: 278px;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--surface);
            overflow: hidden;
            transition:
                border-color .25s,
                transform .25s,
                background .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #58733d;
            background: var(--surface-2);
        }

        .feature-number {
            position: absolute;
            top: 27px;
            right: 26px;
            color: #555e68;
            font-family: var(--font-heading);
            font-size: 13px;
            font-weight: 700;
        }

        .feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-bottom: 40px;
            border: 1px solid rgba(184,255,59,.18);
            border-radius: 16px;
            background: rgba(184,255,59,.08);
            color: var(--green);
            font-size: 25px;
            font-weight: 800;
        }

        .feature-card h3 {
            margin: 0 0 12px;
            font-size: 21px;
            line-height: 1.35;
        }

        .feature-card p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.85;
        }

        /* =====================================
           SPLIT SHOWCASE
        ===================================== */

        .showcase-section {
            background: #171a20;
        }

        .showcase-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 75px;
        }

        .showcase-image-wrap {
            position: relative;
            min-width: 0;
        }

        .showcase-image {
            width: 100%;
            height: 540px;
            border: 1px solid #3b4047;
            border-radius: 23px;
            object-fit: cover;
            object-position: center;
            background: #252a30;
            filter: saturate(.8);
        }

        .showcase-image-wrap::after {
            content: '';
            position: absolute;
            z-index: -1;
            right: -17px;
            bottom: -17px;
            width: 64%;
            height: 64%;
            border: 1px solid #536a3b;
            border-radius: 23px;
        }

        .showcase-floating {
            position: absolute;
            right: -22px;
            bottom: 35px;
            max-width: 210px;
            padding: 19px;
            border: 1px solid #46533c;
            border-radius: 15px;
            background: rgba(21,25,29,.94);
            box-shadow: 0 16px 45px rgba(0,0,0,.28);
            backdrop-filter: blur(10px);
        }

        .showcase-floating strong {
            display: block;
            margin-bottom: 7px;
            color: var(--green);
            font-family: var(--font-heading);
            font-size: 19px;
        }

        .showcase-floating span {
            color: #bdc6b6;
            font-size: 11px;
            line-height: 1.7;
        }

        .showcase-content .section-title {
            font-size: clamp(32px, 4vw, 51px);
        }

        .benefit-list {
            display: grid;
            gap: 23px;
            margin-top: 35px;
        }

        .benefit {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .benefit-check {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--green);
            color: #111318;
            font-size: 15px;
            font-weight: 900;
        }

        .benefit h3 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .benefit p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* =====================================
           HOW IT WORKS
        ===================================== */

        .steps-section .section-heading-center {
            text-align: center;
        }

        .section-heading-center .section-title,
        .section-heading-center .section-description {
            margin-inline: auto;
        }

        .section-heading-center .section-kicker::before {
            display: none;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-top: 60px;
        }

        .step-card {
            position: relative;
            padding: 27px 23px;
            border-top: 2px solid #4b6136;
            background: linear-gradient(
                180deg,
                rgba(184,255,59,.035),
                transparent
            );
        }

        .step-number {
            margin-bottom: 25px;
            color: var(--green);
            font-family: var(--font-heading);
            font-size: 42px;
            font-weight: 700;
            line-height: 1;
        }

        .step-card h3 {
            margin: 0 0 10px;
            font-size: 19px;
        }

        .step-card p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.85;
        }

        /* =====================================
           ABOUT
        ===================================== */

        .about-section {
            border-top: 1px solid var(--border);
        }

        .about-grid {
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            align-items: center;
            gap: 80px;
        }

        .about-art {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 420px;
            padding: 38px;
            border: 1px solid #3c4735;
            border-radius: 24px;
            background:
                radial-gradient(
                    circle at 80% 20%,
                    rgba(184,255,59,.12),
                    transparent 45%
                ),
                linear-gradient(135deg,#202820,#171a20);
            overflow: hidden;
        }

        .about-art::before {
            content: '';
            position: absolute;
            right: -140px;
            bottom: -195px;
            width: 400px;
            height: 400px;
            border: 45px solid rgba(184,255,59,.06);
            border-radius: 50%;
        }

        .about-art-label {
            position: relative;
            color: var(--green);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .about-art-title {
            position: relative;
            margin-top: 20px;
            font-family: var(--font-heading);
            font-size: clamp(65px, 8vw, 110px);
            font-weight: 700;
            line-height: .88;
            letter-spacing: -7px;
        }

        .about-art-title span {
            color: var(--green);
        }

        .about-art-bottom {
            position: relative;
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid #45513f;
            color: #b5c5ac;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .about-content .section-title {
            font-size: clamp(32px, 4vw, 50px);
        }

        .about-content p {
            color: var(--muted);
            font-size: 14px;
            line-height: 2;
        }

        .about-developer {
            margin-top: 27px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--surface);
        }

        .about-developer-label {
            margin-bottom: 8px;
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .about-developer strong {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .about-developer span {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* =====================================
           CALL TO ACTION
        ===================================== */

        .cta-section {
            padding: 35px 0 105px;
        }

        .cta-panel {
            position: relative;
            padding: 75px 35px;
            border: 1px solid #819d5e;
            border-radius: 27px;
            background:
                radial-gradient(
                    circle at 95% 15%,
                    rgba(255,255,255,.42),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #b8ff3b,
                    #9add2b
                );
            color: #131b0e;
            overflow: hidden;
            text-align: center;
        }

        .cta-panel::before,
        .cta-panel::after {
            content: '';
            position: absolute;
            width: 290px;
            height: 290px;
            border: 38px solid rgba(17,19,24,.06);
            border-radius: 50%;
            pointer-events: none;
        }

        .cta-panel::before {
            left: -145px;
            top: -145px;
        }

        .cta-panel::after {
            right: -145px;
            bottom: -165px;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-kicker {
            margin-bottom: 17px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .cta-panel h2 {
            max-width: 730px;
            margin: 0 auto;
            font-size: clamp(36px, 5vw, 66px);
            line-height: 1.08;
            letter-spacing: -2.5px;
        }

        .cta-panel p {
            max-width: 520px;
            margin: 20px auto 28px;
            color: #36452b;
            font-size: 14px;
            line-height: 1.85;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .footer {
            border-top: 1px solid var(--border);
            background: #0e1014;
        }

        .footer-main {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 70px;
            padding: 65px 0;
        }

        .footer-description {
            max-width: 320px;
            margin: 19px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .footer-column h3 {
            margin: 0 0 21px;
            color: var(--text);
            font-family: var(--font-body);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .footer-links {
            display: grid;
            gap: 15px;
        }

        .footer-links a,
        .footer-links span {
            color: var(--muted);
            font-size: 12px;
            transition: color .2s;
        }

        .footer-links a:hover {
            color: var(--green);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 24px 0;
            border-top: 1px solid var(--border);
            color: #7d8692;
            font-size: 11px;
        }

        .footer-bottom strong {
            color: var(--green);
        }

        /* =====================================
           SCROLL ANIMATION
        ===================================== */

        /* REVEAL YANG JELAS, TAPI TETAP HALUS */
        .js-reveal .reveal {
            opacity: 0;
            transform: translate3d(0, 56px, 0) scale(.975);
            filter: blur(5px);
            transition:
                opacity 950ms cubic-bezier(.2,.7,.2,1),
                transform 950ms cubic-bezier(.2,.7,.2,1),
                filter 950ms ease;
            transition-delay: var(--reveal-delay, 0ms);
        }

        .js-reveal .reveal.visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            filter: blur(0);
        }

        /* HERO MUNCUL SAAT HALAMAN PERTAMA DIBUKA */
        @media (prefers-reduced-motion: no-preference) {
            .hero-content {
                animation: hero-enter 1000ms cubic-bezier(.2,.7,.2,1) both;
            }
            .hero-photo {
                animation: hero-image-enter 1400ms ease both;
            }
            @keyframes hero-enter {
                from { opacity: 0; transform: translateY(35px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes hero-image-enter {
                from { opacity: .45; transform: scale(1.055); }
                to { opacity: 1; transform: scale(1); }
            }
            .feature-card.visible:hover {
                transform: translateY(-7px) !important;
                border-color: rgba(184,255,59,.5);
                box-shadow: 0 14px 42px rgba(0,0,0,.25);
            }
            .btn-primary:hover {
                box-shadow: 0 8px 26px rgba(184, 255, 59, .16);
            }
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1100px) {
            .nav-links {
                gap: 18px;
            }

            .showcase-grid {
                gap: 45px;
            }

            .about-grid {
                gap: 45px;
            }

            .feature-card {
                padding: 23px;
            }

            .feature-card h3 {
                font-size: 18px;
            }
        }

        @media (max-width: 900px) {
            .navbar {
                height: 72px;
            }

            .menu-toggle {
                display: flex;
            }

            .nav-links {
                position: fixed;
                top: 72px;
                left: 0;
                right: 0;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 15px 24px 25px;
                border-bottom: 1px solid var(--border);
                background: #171a20;
                box-shadow: 0 25px 35px rgba(0,0,0,.35);
            }

            .nav-links.open {
                display: flex;
            }

            .nav-links a {
                padding: 15px 4px;
                border-bottom: 1px solid var(--border);
                font-size: 14px;
            }

            .nav-links .mobile-auth {
                display: flex;
            }

            .nav-actions .nav-login {
                display: none;
            }

            .hero h1 {
                font-size: clamp(48px, 8vw, 82px);
            }

            .features-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .steps-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .showcase-grid,
            .about-grid {
                grid-template-columns: 1fr;
                gap: 55px;
            }

            .showcase-image {
                height: 470px;
            }

            .showcase-floating {
                right: 17px;
            }

            .about-art {
                min-height: 330px;
            }
        }

        @media (min-width: 901px) {
            .nav-links .mobile-auth {
                display: none;
            }
        }

        @media (max-width: 650px) {
            .container {
                width: min(100% - 36px, 1200px);
            }

            .section {
                padding: 78px 0;
            }

            .navbar {
                height: 68px;
            }

            .brand-mark {
                width: 36px;
                height: 36px;
                font-size: 18px;
            }

            .brand-name {
                font-size: 22px;
            }

            .nav-links {
                top: 68px;
            }

            .nav-cta {
                min-height: 39px;
                padding: 11px 13px;
                font-size: 11px;
            }

            .hero {
                align-items: end;
                min-height: 760px;
                padding: 150px 0 80px;
            }

            .hero-photo {
                width: 100%;
                height: 75%;
                object-position: center top;
            }

            .hero-overlay {
                background:
                    linear-gradient(
                        0deg,
                        #111318 4%,
                        rgba(17,19,24,.96) 22%,
                        rgba(17,19,24,.75) 50%,
                        rgba(17,19,24,.45) 100%
                    );
            }

            .hero h1 {
                font-size: clamp(47px, 11.2vw, 67px);
                letter-spacing: -3px;
            }

            .hero-description {
                font-size: 13px;
                line-height: 1.9;
            }

            .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .hero-actions .btn {
                width: 100%;
            }

            .hero-bottom {
                gap: 20px;
                margin-top: 39px;
            }

            .hero-side-label {
                display: none;
            }

            .intro-grid {
                grid-template-columns: 1fr;
            }

            .intro-item {
                padding: 22px 15px;
            }

            .intro-item + .intro-item {
                border-top: 1px solid var(--border);
                border-left: 0;
            }

            .section-title {
                font-size: clamp(31px, 8vw, 43px);
                letter-spacing: -1.2px;
            }

            .feature-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                min-height: auto;
                padding: 25px;
            }

            .feature-icon {
                margin-bottom: 25px;
            }

            .showcase-image {
                height: 390px;
            }

            .showcase-floating {
                right: 10px;
                bottom: 15px;
            }

            .steps-grid {
                margin-top: 42px;
            }

            .about-art {
                min-height: 300px;
                padding: 30px;
            }

            .about-art-title {
                font-size: 72px;
                letter-spacing: -4px;
            }

            .cta-section {
                padding: 15px 0 75px;
            }

            .cta-panel {
                padding: 65px 23px;
                border-radius: 20px;
            }

            .cta-panel h2 {
                font-size: clamp(33px, 8vw, 48px);
                letter-spacing: -1.5px;
            }

            .footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
                padding: 50px 0;
            }

            .footer-brand-column {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 380px) {
            .nav-cta {
                padding: 10px;
                font-size: 10px;
            }

            .brand {
                gap: 8px;
            }

            .brand-name {
                font-size: 20px;
            }

            .hero h1 {
                font-size: 43px;
            }

            .hero-pill {
                font-size: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }

            .js-reveal .reveal {
                opacity: 1;
                transform: none;
                filter: none;
                transition: none;
            }
        }

        /* LOGO RESMI GYM IN */
        .brand-logo {
            display: block;
            width: 64px;
            height: 64px;
            object-fit: contain;
            flex-shrink: 0;
            transition: transform .3s ease, filter .3s ease;
        }

        .brand:hover .brand-logo {
            transform: rotate(-5deg) scale(1.06);
            filter: drop-shadow(0 0 9px rgba(184, 255, 59, .18));
        }

        /* NAVBAR MENGIKUTI POSISI SCROLL */
        .navbar {
            transition: background .3s ease, box-shadow .3s ease, border-color .3s ease;
        }

        .navbar.scrolled {
            background: rgba(13, 15, 19, .96);
            border-bottom-color: rgba(184, 255, 59, .12);
            box-shadow: 0 10px 35px rgba(0, 0, 0, .2);
        }

        @media (max-width: 650px) {
            .brand-logo { width: 52px; height: 52px; }
        }
    </style>
</head>

<body>

<!-- ======================================
     PUBLIC NAVBAR
====================================== -->

<nav class="navbar" aria-label="Navigasi utama">
    <div class="container navbar-inner">

        <a href="{{ route('home') }}" class="brand" aria-label="GYM IN Beranda">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo GYM IN"
                class="brand-logo"
                width="64"
                height="64"
            >

            <span class="brand-name">
                GYM <span>IN.</span>
            </span>
        </a>

        <div class="nav-links" id="navLinks">

            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#about">About Us</a>

            @guest
                <a
                    href="{{ route('login') }}"
                    class="mobile-auth"
                >
                    Login
                </a>
            @endguest

        </div>

        <div class="nav-actions">

            @auth

                <a
                    href="{{ auth()->user()->role === 'user'
                        ? route('dashboard')
                        : route('admin.dashboard') }}"
                    class="btn btn-primary nav-cta"
                >
                    Dashboard <span aria-hidden="true">↗</span>
                </a>

            @else

                <a href="{{ route('login') }}" class="nav-login">
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="btn btn-primary nav-cta"
                >
                    Get Started <span aria-hidden="true">↗</span>
                </a>

            @endauth

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-controls="navLinks"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </div>
</nav>

<main>

<!-- ======================================
     HERO SECTION
====================================== -->

<section class="hero" id="home">

    <img
        class="hero-photo"
        src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1800&q=85"
        alt="Interior gym dengan perlengkapan latihan"
        fetchpriority="high"
    >

    <div class="hero-overlay"></div>
    <div class="hero-glow"></div>

    <div class="container">

        <div class="hero-content">

            <div class="hero-pill">
                <span class="hero-pill-dot"></span>
                YOUR FITNESS JOURNEY STARTS HERE
            </div>

            <h1>
                BUILD YOUR<br>
                <span>STRENGTH.</span><br>
                START YOUR<br>
                JOURNEY.
            </h1>

            <p class="hero-description">
                Setiap perjalanan besar dimulai dari langkah pertama.
                GYM IN hadir untuk membantu kamu memahami latihan,
                membangun kebiasaan sehat, dan mencapai tujuan fitness
                dengan lebih terarah.
            </p>

            <div class="hero-actions">

                @auth

                    <a
                        href="{{ auth()->user()->role === 'user'
                            ? route('dashboard')
                            : route('admin.dashboard') }}"
                        class="btn btn-primary"
                    >
                        Buka Dashboard
                        <span aria-hidden="true">↗</span>
                    </a>

                @else

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-primary"
                    >
                        Mulai Perjalananmu
                        <span aria-hidden="true">↗</span>
                    </a>

                @endauth

                <a href="#features" class="btn btn-outline">
                    Jelajahi Fitur
                    <span aria-hidden="true">↓</span>
                </a>

            </div>

            <div class="hero-bottom">

                <div class="hero-detail">
                    <div class="hero-detail-icon">✓</div>

                    <div>
                        <strong>Beginner Friendly</strong>
                        <small>Dirancang untuk pemula</small>
                    </div>
                </div>

                <div class="hero-detail">
                    <div class="hero-detail-icon">↗</div>

                    <div>
                        <strong>Track Your Progress</strong>
                        <small>Pantau perjalanan latihan</small>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="hero-side-label">
        GYM IN — STRONGER EVERY DAY
    </div>

</section>

<!-- ======================================
     INTRO STRIP
====================================== -->

<div class="intro-strip">

    <div class="container intro-grid">

        <div class="intro-item">
            <strong>GYM & HOME</strong>
            <span>Latihan sesuai tempatmu</span>
        </div>

        <div class="intro-item">
            <strong>3 / 5 / 6 DAYS</strong>
            <span>Program sesuai frekuensi latihan</span>
        </div>

        <div class="intro-item">
            <strong>ONE PLATFORM</strong>
            <span>Workout, nutrisi, dan progres</span>
        </div>

    </div>

</div>

<!-- ======================================
     FEATURES SECTION
====================================== -->

<section class="section features-section" id="features">

    <div class="container">

        <div class="features-header reveal">

            <div>
                <div class="section-kicker">
                    WHAT WE OFFER
                </div>

                <h2 class="section-title">
                    EVERYTHING YOU NEED<br>
                    TO <span>GET STRONGER.</span>
                </h2>
            </div>

            <p class="section-description">
                Kamu nggak harus memahami semuanya sejak hari pertama.
                GYM IN menyediakan berbagai fitur untuk membantu
                perjalanan fitnessmu dalam satu tempat.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card reveal">
                <span class="feature-number">01</span>

                <div class="feature-icon">↗</div>

                <h3>Workout Program</h3>

                <p>
                    Ikuti program latihan terstruktur berdasarkan
                    tempat latihan dan frekuensi mingguanmu.
                </p>
            </article>

            <article class="feature-card reveal">
                <span class="feature-number">02</span>

                <div class="feature-icon">◎</div>

                <h3>Exercise Library</h3>

                <p>
                    Pelajari gerakan latihan melalui panduan,
                    informasi kelompok otot, serta media tutorial.
                </p>
            </article>

            <article class="feature-card reveal">
                <span class="feature-number">03</span>

                <div class="feature-icon">◈</div>

                <h3>Nutrition Tracking</h3>

                <p>
                    Kenali estimasi kebutuhan nutrisi dan catat
                    makanan harian untuk mendukung tujuan fitnessmu.
                </p>
            </article>

            <article class="feature-card reveal">
                <span class="feature-number">04</span>

                <div class="feature-icon">⌁</div>

                <h3>Progress Tracking</h3>

                <p>
                    Pantau riwayat latihan, perkembangan kekuatan,
                    dan perubahan berat badan dari waktu ke waktu.
                </p>
            </article>

            <article class="feature-card reveal">
                <span class="feature-number">05</span>

                <div class="feature-icon">⌂</div>

                <h3>Gym & Home Workout</h3>

                <p>
                    Berlatih di gym atau dari rumah.
                    Pilih program yang sesuai dengan
                    perlengkapan dan kebutuhanmu.
                </p>
            </article>

            <article class="feature-card reveal">
                <span class="feature-number">06</span>

                <div class="feature-icon">✳</div>

                <h3>Community Forum</h3>

                <p>
                    Berbagi pengalaman, berdiskusi,
                    dan belajar bersama pengguna lain
                    di komunitas GYM IN.
                </p>
            </article>

        </div>

    </div>

</section>

<!-- ======================================
     SHOWCASE SECTION
====================================== -->

<section class="section showcase-section">

    <div class="container showcase-grid">

        <div class="showcase-image-wrap reveal">

            <img
                class="showcase-image"
                src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1000&q=85"
                alt="Seseorang sedang melakukan latihan kekuatan di gym"
                loading="lazy"
            >

            <div class="showcase-floating">
                <strong>START SMART.</strong>
                <span>
                    Latihan bukan sekadar mengangkat beban,
                    tetapi juga memahami prosesnya.
                </span>
            </div>

        </div>

        <div class="showcase-content reveal">

            <div class="section-kicker">
                TRAIN WITH PURPOSE
            </div>

            <h2 class="section-title">
                NOT JUST WORKOUT.<br>
                <span>WORKOUT SMARTER.</span>
            </h2>

            <p class="section-description">
                Bingung harus mulai dari mana? GYM IN membantu
                kamu menyusun langkah awal yang lebih jelas,
                mulai dari pemilihan program hingga pencatatan progres.
            </p>

            <div class="benefit-list">

                <div class="benefit">
                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Program yang Terarah</h3>

                        <p>
                            Latihan berdasarkan jadwal dan susunan
                            gerakan yang telah disiapkan.
                        </p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Nutrisi Sesuai Tujuan</h3>

                        <p>
                            Pelajari estimasi kebutuhan nutrisi untuk
                            bulking, cutting, atau maintenance.
                        </p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="benefit-check">✓</div>

                    <div>
                        <h3>Progres yang Tercatat</h3>

                        <p>
                            Simpan aktivitas latihan dan lihat
                            perkembanganmu secara berkala.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================
     HOW IT WORKS
====================================== -->

<section class="section steps-section" id="how-it-works">

    <div class="container">

        <div class="section-heading-center reveal">

            <div class="section-kicker">
                SIMPLE STEPS
            </div>

            <h2 class="section-title">
                YOUR JOURNEY.<br>
                <span>FOUR SIMPLE STEPS.</span>
            </h2>

            <p class="section-description">
                Nggak perlu bingung memulai.
                Ikuti langkah sederhana berikut untuk
                menggunakan GYM IN.
            </p>

        </div>

        <div class="steps-grid">

            <article class="step-card reveal">

                <div class="step-number">
                    01
                </div>

                <h3>Buat Akun</h3>

                <p>
                    Daftar ke GYM IN untuk mengakses
                    fitur latihan dan pencatatan progres.
                </p>

            </article>

            <article class="step-card reveal">

                <div class="step-number">
                    02
                </div>

                <h3>Lengkapi Profil</h3>

                <p>
                    Masukkan informasi dasar dan tentukan
                    tujuan fitness sesuai kebutuhanmu.
                </p>

            </article>

            <article class="step-card reveal">

                <div class="step-number">
                    03
                </div>

                <h3>Mulai Workout</h3>

                <p>
                    Ikuti program latihan dan pelajari
                    panduan gerakan yang tersedia.
                </p>

            </article>

            <article class="step-card reveal">

                <div class="step-number">
                    04
                </div>

                <h3>Pantau Progres</h3>

                <p>
                    Catat hasil latihan dan nutrisi,
                    lalu evaluasi perkembanganmu.
                </p>

            </article>

        </div>

    </div>

</section>

<!-- ======================================
     ABOUT GYM IN
====================================== -->

<section class="section about-section" id="about">

    <div class="container about-grid">

        <div class="about-art reveal">

            <div class="about-art-label">
                MORE THAN JUST FITNESS
            </div>

            <div class="about-art-title">
                GYM<br>
                <span>IN.</span>
            </div>

            <div class="about-art-bottom">
                BUILD YOUR STRENGTH.
                START YOUR JOURNEY.
            </div>

        </div>

        <div class="about-content reveal">

            <div class="section-kicker">
                ABOUT GYM IN
            </div>

            <h2 class="section-title">
                EVERY STRONGER YOU<br>
                <span>STARTS SOMEWHERE.</span>
            </h2>

            <p>
                GYM IN adalah platform fitness berbasis web
                yang dikembangkan untuk membantu pemula
                memahami dasar latihan, mengatur pola makan,
                dan mencatat perkembangan secara lebih terstruktur.
            </p>

            <p>
                Kami percaya bahwa perjalanan fitness tidak
                harus dimulai dengan sempurna. Yang terpenting
                adalah berani memulai, belajar, dan terus
                berkembang selangkah demi selangkah.
            </p>

            <div class="about-developer">

                <div class="about-developer-label">
                    ABOUT THE DEVELOPER
                </div>

                <strong>
                    Immanuel Julian Diandra
                </strong>

                <span>
                    Mahasiswa Pendidikan Teknik Informatika
                    dan Komputer, Universitas Negeri Semarang.
                </span>

            </div>

        </div>

    </div>

</section>

<!-- ======================================
     CALL TO ACTION
====================================== -->

<section class="cta-section">

    <div class="container">

        <div class="cta-panel reveal">

            <div class="cta-content">

                <div class="cta-kicker">
                    YOUR NEXT CHAPTER STARTS HERE
                </div>

                <h2>
                    READY TO BECOME<br>
                    A STRONGER YOU?
                </h2>

                <p>
                    Nggak ada waktu yang benar-benar sempurna
                    untuk memulai. Ambil langkah pertamamu
                    hari ini bersama GYM IN.
                </p>

                @auth

                    <a
                        href="{{ auth()->user()->role === 'user'
                            ? route('dashboard')
                            : route('admin.dashboard') }}"
                        class="btn btn-dark"
                    >
                        Buka Dashboard
                        <span aria-hidden="true">↗</span>
                    </a>

                @else

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-dark"
                    >
                        Join GYM IN Now
                        <span aria-hidden="true">↗</span>
                    </a>

                @endauth

            </div>

        </div>

    </div>

</section>

</main>

<!-- ======================================
     FOOTER
====================================== -->

<footer class="footer">

    <div class="container">

        <div class="footer-main">

            <div class="footer-brand-column">

                <a
                    href="{{ route('home') }}"
                    class="brand"
                    aria-label="GYM IN Beranda"
                >
                    <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo GYM IN"
                class="brand-logo"
                width="64"
                height="64"
            >

                    <span class="brand-name">
                        GYM <span>IN.</span>
                    </span>
                </a>

                <p class="footer-description">
                    Platform fitness untuk membantu pemula
                    membangun kebiasaan latihan, memahami nutrisi,
                    dan memantau perkembangan diri.
                </p>

            </div>

            <div class="footer-column">

                <h3>EXPLORE</h3>

                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#features">Features</a>
                    <a href="#how-it-works">How It Works</a>
                    <a href="#about">About Us</a>
                </div>

            </div>

            <div class="footer-column">

                <h3>GET STARTED</h3>

                <div class="footer-links">

                    @auth

                        <a
                            href="{{ auth()->user()->role === 'user'
                                ? route('dashboard')
                                : route('admin.dashboard') }}"
                        >
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('register') }}">
                            Create Account
                        </a>

                        <a href="{{ route('login') }}">
                            Login
                        </a>

                    @endauth

                    <span>GYM IN Fitness Platform</span>

                </div>

            </div>

        </div>

        <div class="footer-bottom">

            <span>
                © {{ date('Y') }}
                <strong>GYM IN.</strong>
                All Rights Reserved.
            </span>

            <span>
                BUILD YOUR STRENGTH.
                START YOUR JOURNEY.
            </span>

        </div>

    </div>

</footer>

<!-- ======================================
     JAVASCRIPT
====================================== -->

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Efek navbar ketika halaman digulir.
        const navbar = document.querySelector('.navbar');
        function updateNavbar() {
            if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 35);
        }
        window.addEventListener('scroll', updateNavbar, { passive: true });
        updateNavbar();


        /*
        |--------------------------------------------------------------------------
        | MOBILE NAVIGATION
        |--------------------------------------------------------------------------
        */

        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        function closeMenu() {
            if (!menuToggle || !navLinks) {
                return;
            }

            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute(
                'aria-label',
                'Buka menu navigasi'
            );

            navLinks.classList.remove('open');
            document.body.classList.remove('menu-open');
        }

        if (menuToggle && navLinks) {

            menuToggle.addEventListener('click', function () {
                const isOpen =
                    menuToggle.getAttribute('aria-expanded') === 'true';

                menuToggle.setAttribute(
                    'aria-expanded',
                    String(!isOpen)
                );

                menuToggle.setAttribute(
                    'aria-label',
                    isOpen
                        ? 'Buka menu navigasi'
                        : 'Tutup menu navigasi'
                );

                navLinks.classList.toggle('open', !isOpen);
                document.body.classList.toggle('menu-open', !isOpen);
            });

            navLinks.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            document.addEventListener('click', function (event) {
                const clickedInsideMenu = navLinks.contains(event.target);
                const clickedToggle = menuToggle.contains(event.target);

                if (!clickedInsideMenu && !clickedToggle) {
                    closeMenu();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) {
                    closeMenu();
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | SCROLL REVEAL
        |--------------------------------------------------------------------------
        */

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (!reducedMotion && 'IntersectionObserver' in window) {

            document.documentElement.classList.add('js-reveal');

            const revealElements =
                document.querySelectorAll('.reveal');

            // Stagger per kartu agar animasi terlihat saat section masuk layar.
            document.querySelectorAll('.feature-grid, .steps-grid').forEach(function (grid) {
                grid.querySelectorAll('.reveal').forEach(function (item, index) {
                    item.style.setProperty('--reveal-delay', (index % 3) * 130 + 'ms');
                });
            });

            const observer = new IntersectionObserver(
                function (entries, currentObserver) {

                    entries.forEach(function (entry) {

                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            currentObserver.unobserve(entry.target);
                        }

                    });

                },
                {
                    threshold: 0.18,
                    rootMargin: '0px 0px -35px 0px'
                }
            );

            revealElements.forEach(function (element) {
                observer.observe(element);
            });

        }

    });
</script>

</body>
</html>
