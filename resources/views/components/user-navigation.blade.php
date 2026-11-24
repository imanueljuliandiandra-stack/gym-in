{{-- GYM IN — USER NAVIGATION V2 --}}
{{-- Desktop Sidebar + Mobile Bottom Navigation --}}

@php
    $currentRoute = request()->route()?->getName() ?? '';

    $isDashboardActive = request()->routeIs('dashboard');
    $isExerciseActive = request()->routeIs('exercises.*');
    $isNutritionActive = request()->routeIs('nutrition.*');
    $isWeightActive = request()->routeIs('weight-tracking.*');
    $isProgressActive = request()->routeIs('workout.progress.*');
    $isHistoryActive = request()->routeIs('workout.history.*');
    $isForumActive = request()->routeIs('forum.*');
    $isProfileActive = request()->routeIs('profile.*');

    $isScheduleActive =
        request()->routeIs('workout.schedule*') ||
        request()->routeIs('workout.sessions.*');

    if (request()->routeIs('workout.sessions.show')) {
        $routeSession = request()->route('session');

        if (
            $routeSession instanceof \App\Models\WorkoutSession &&
            $routeSession->status === 'completed'
        ) {
            $isHistoryActive = true;
            $isScheduleActive = false;
        }
    }

    $isMoreActive =
        $isWeightActive ||
        $isProgressActive ||
        $isHistoryActive ||
        $isForumActive ||
        $isProfileActive;

    $navUser = auth()->user();
    $navAvatarUrl = $navUser?->avatar_url;
    $navAvatarInitial = $navUser?->avatar_initial ?? 'U';
@endphp

<style>
    /* ========================================
       GYM IN — NAVIGATION DESIGN SYSTEM
    ======================================== */

    .gin-sidebar,
    .gin-sidebar *,
    .gin-mobile-nav,
    .gin-mobile-nav *,
    .gin-more-panel,
    .gin-more-panel * {
        box-sizing: border-box;
    }

    .gin-sidebar {
        --gin-bg: #171a1e;
        --gin-surface: #22262b;
        --gin-line: #30353e;
        --gin-text: #e8ebeb;
        --gin-muted: #8f98a2;
        --gin-accent: #b8ff3b;

        position: fixed;
        inset: 0 auto 0 0;
        z-index: 90;
        display: flex;
        flex-direction: column;
        width: 250px;
        height: 100vh;
        height: 100dvh;
        padding: 27px 15px 20px;
        border-right: 1px solid var(--gin-line);
        background: var(--gin-bg);
        font-family: 'DM Sans', 'Inter', sans-serif;
    }

    /* ========================================
       BRAND
    ======================================== */

    .gin-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        min-height: 60px;
        margin: 0 9px 33px;
        color: #f4f5f5;
        text-decoration: none;
    }

    .gin-brand-logo {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        object-fit: contain;
        transition: transform .3s ease;
    }

    .gin-brand:hover .gin-brand-logo {
        transform: rotate(-5deg) scale(1.06);
    }

    .gin-brand-text {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -1.4px;
        white-space: nowrap;
    }

    .gin-brand-text span {
        color: #b8ff3b;
    }

    /* ========================================
       SECTION LABEL
    ======================================== */

    .gin-section-label {
        padding: 0 15px;
        margin: 0 0 13px;
        color: #78828b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
        text-transform: uppercase;
    }

    /* ========================================
       NAV LINKS
    ======================================== */

    .gin-nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 0 2px 12px;
        scrollbar-width: thin;
        scrollbar-color: #3b4148 transparent;
    }

    .gin-nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        min-height: 43px;
        padding: 11px 13px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #a3abb3;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
        transition:
            background .2s ease,
            color .2s ease,
            border-color .2s ease;
    }

    .gin-nav-link:hover {
        background: #24292d;
        color: #f2f5f2;
    }

    .gin-nav-link.active {
        border-color: rgba(184, 255, 59, .12);
        background: #293322;
        color: #b8ff3b;
        font-weight: 700;
    }

    .gin-nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 12px;
        bottom: 12px;
        width: 3px;
        border-radius: 3px;
        background: #b8ff3b;
    }

    .gin-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .gin-icon svg {
        display: block;
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .gin-nav-label {
        min-width: 0;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    /* ========================================
       SIDEBAR FOOTER
    ======================================== */

    .gin-sidebar-footer {
        margin-top: auto;
        padding: 15px 5px 0;
        border-top: 1px solid #30353e;
        flex-shrink: 0;
    }

    .gin-account {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 7px 6px 15px;
        min-width: 0;
    }

    .gin-account-avatar {
        display: grid;
        place-items: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border: 1px solid #44553b;
        border-radius: 50%;
        overflow: hidden;
        background: #2a3523;
        color: #b8ff3b;
        font-size: 13px;
        font-weight: 800;
    }

    .gin-account-details {
        min-width: 0;
        flex: 1;
    }

    .gin-account-name {
        overflow: hidden;
        color: #f2f4f3;
        font-size: 12px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gin-account-role {
        margin-top: 3px;
        color: #8f98a2;
        font-size: 10px;
        letter-spacing: .2px;
    }

    .gin-logout-form {
        margin: 0;
    }

    .gin-logout {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #aab1b8;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition:
            background .2s ease,
            color .2s ease;
    }

    .gin-logout:hover {
        background: rgba(255, 115, 115, .08);
        color: #ff9a9a;
    }

    .gin-logout svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .gin-sidebar a:focus-visible,
    .gin-sidebar button:focus-visible,
    .gin-mobile-nav a:focus-visible,
    .gin-mobile-nav button:focus-visible,
    .gin-more-panel a:focus-visible,
    .gin-more-panel button:focus-visible {
        outline: 2px solid #b8ff3b;
        outline-offset: 2px;
    }

    /* ========================================
       MOBILE NAV — HIDDEN ON DESKTOP
    ======================================== */

    .gin-mobile-nav {
        display: none;
    }

    .gin-more-backdrop {
        display: none;
    }

    .gin-more-panel {
        display: none;
    }

    /* ========================================
       MOBILE
    ======================================== */

    @media (max-width: 850px) {

        .gin-sidebar {
            display: none;
        }

        .gin-mobile-nav {
            position: fixed;
            inset: auto 0 0;
            z-index: 100;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            align-items: stretch;
            gap: 2px;
            height: calc(68px + env(safe-area-inset-bottom));
            padding:
                7px 9px
                calc(7px + env(safe-area-inset-bottom));
            border-top: 1px solid #30353e;
            background: rgba(23, 26, 30, .97);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            font-family: 'DM Sans', 'Inter', sans-serif;
        }

        .gin-mobile-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-width: 0;
            padding: 7px 2px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #929ba4;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition:
                color .2s,
                background .2s;
        }

        .gin-mobile-link.active {
            background: #293322;
            color: #b8ff3b;
        }

        .gin-mobile-link:hover {
            color: #e7f0df;
        }

        .gin-mobile-link svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* BACKDROP */

        .gin-more-backdrop.open {
            position: fixed;
            inset: 0;
            z-index: 101;
            display: block;
            background: rgba(0, 0, 0, .66);
            backdrop-filter: blur(3px);
        }

        /* BOTTOM SHEET */

        .gin-more-panel.open {
            position: fixed;
            left: 12px;
            right: 12px;
            bottom: calc(78px + env(safe-area-inset-bottom));
            z-index: 102;
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-width: 520px;
            max-height: calc(
                100dvh - 110px - env(safe-area-inset-bottom)
            );
            margin: 0 auto;
            padding: 22px 18px 17px;
            overflow-y: auto;
            border: 1px solid #394047;
            border-radius: 19px;
            background: #20242a;
            box-shadow: 0 -15px 60px rgba(0, 0, 0, .45);
            font-family: 'DM Sans', 'Inter', sans-serif;
        }

        .gin-more-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 11px;
        }

        .gin-more-title {
            margin: 0;
            color: #f4f5f5;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .gin-more-close-icon {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border: 1px solid #394047;
            border-radius: 10px;
            background: #292e35;
            color: #d9dddf;
            font-size: 21px;
            cursor: pointer;
        }

        .gin-more-link {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 47px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: #b8c0c7;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .gin-more-link:hover {
            background: #2b3037;
            color: #f4f5f5;
        }

        .gin-more-link.active {
            border-color: rgba(184, 255, 59, .12);
            background: #293322;
            color: #b8ff3b;
        }

        .gin-more-link svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .gin-more-separator {
            height: 1px;
            margin: 12px 0 9px;
            background: #353b43;
        }

        .gin-more-account {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 7px 9px 10px;
            min-width: 0;
        }

        .gin-more-account-info {
            min-width: 0;
        }

        .gin-more-account-info strong {
            display: block;
            overflow: hidden;
            color: #f2f4f3;
            font-size: 12px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .gin-more-account-info small {
            color: #929ba4;
            font-size: 10px;
        }

        .gin-more-logout {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 13px;
            border: 1px solid #454047;
            border-radius: 11px;
            background: rgba(255, 115, 115, .045);
            color: #e3a2a2;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
        }

        .gin-more-logout svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
    }

    @media (max-width: 360px) {
        .gin-mobile-nav {
            padding-left: 5px;
            padding-right: 5px;
        }

        .gin-mobile-link {
            font-size: 9px;
        }

        .gin-mobile-link svg {
            width: 19px;
            height: 19px;
        }

        .gin-more-panel.open {
            left: 8px;
            right: 8px;
            padding: 19px 14px 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gin-sidebar *,
        .gin-mobile-nav *,
        .gin-more-panel * {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

{{-- ==========================================
     SVG ICON LIBRARY
     Tidak membutuhkan CDN ikon
========================================== --}}

<svg
    xmlns="http://www.w3.org/2000/svg"
    width="0"
    height="0"
    style="position:absolute;overflow:hidden"
    aria-hidden="true"
    focusable="false"
>
    <symbol id="gin-i-home" viewBox="0 0 24 24">
        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
        <path d="M9 21v-8h6v8"/>
    </symbol>

    <symbol id="gin-i-dumbbell" viewBox="0 0 24 24">
        <path d="m6.5 6.5 11 11"/>
        <path d="m4 4 4 4M2 6l4-4M16 16l4 4m-2 2 4-4"/>
        <path d="m8 4-4 4m16 8-4 4"/>
    </symbol>

    <symbol id="gin-i-calendar" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="16" rx="2"/>
        <path d="M7 3v4M17 3v4M3 10h18"/>
        <path d="M8 15h3m3 0h2"/>
    </symbol>

    <symbol id="gin-i-food" viewBox="0 0 24 24">
        <path d="M4 3v7a3 3 0 0 0 6 0V3"/>
        <path d="M7 3v18"/>
        <path d="M20 21V3c-4 2-6 6-6 11h6"/>
    </symbol>

    <symbol id="gin-i-scale" viewBox="0 0 24 24">
        <rect x="3" y="4" width="18" height="17" rx="3"/>
        <path d="M8 11a4 4 0 0 1 8 0"/>
        <path d="m12 11 2-3"/>
        <path d="M7 17h10"/>
    </symbol>

    <symbol id="gin-i-history" viewBox="0 0 24 24">
        <path d="M3 12a9 9 0 1 0 3-6.7"/>
        <path d="M3 4v5h5"/>
        <path d="M12 7v5l3 2"/>
    </symbol>

    <symbol id="gin-i-chart" viewBox="0 0 24 24">
        <path d="M3 3v18h18"/>
        <path d="m6 16 5-5 4 3 6-8"/>
    </symbol>

    <symbol id="gin-i-users" viewBox="0 0 24 24">
        <circle cx="9" cy="8" r="3"/>
        <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
        <path d="M17 5a3 3 0 0 1 0 6"/>
        <path d="M18 14a5 5 0 0 1 3 5v1"/>
    </symbol>

    <symbol id="gin-i-user" viewBox="0 0 24 24">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 21a8 8 0 0 1 16 0"/>
    </symbol>

    <symbol id="gin-i-menu" viewBox="0 0 24 24">
        <path d="M4 6h16M4 12h16M4 18h16"/>
    </symbol>

    <symbol id="gin-i-logout" viewBox="0 0 24 24">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <path d="m16 17 5-5-5-5"/>
        <path d="M21 12H9"/>
    </symbol>
</svg>

{{-- ==========================================
     DESKTOP SIDEBAR
========================================== --}}

<aside class="gin-sidebar" aria-label="Navigasi GYM IN">

    <a
        href="{{ route('dashboard') }}"
        class="gin-brand"
        aria-label="GYM IN Dashboard"
    >
        <img
            src="{{ asset('images/logo.png') }}"
            class="gin-brand-logo"
            alt="Logo GYM IN"
            width="53"
            height="53"
        >

        <span class="gin-brand-text">
            GYM <span>IN.</span>
        </span>
    </a>

    <div class="gin-section-label">
        MAIN MENU
    </div>

    <nav class="gin-nav" aria-label="Menu utama">

        <a
            href="{{ route('dashboard') }}"
            class="gin-nav-link {{ $isDashboardActive ? 'active' : '' }}"
            @if($isDashboardActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-home"/></svg>
            </span>
            <span class="gin-nav-label">Dashboard</span>
        </a>

        <a
            href="{{ route('exercises.index') }}"
            class="gin-nav-link {{ $isExerciseActive ? 'active' : '' }}"
            @if($isExerciseActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-dumbbell"/></svg>
            </span>
            <span class="gin-nav-label">Katalog Gerakan</span>
        </a>

        <a
            href="{{ route('workout.schedule') }}"
            class="gin-nav-link {{ $isScheduleActive ? 'active' : '' }}"
            @if($isScheduleActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-calendar"/></svg>
            </span>
            <span class="gin-nav-label">Jadwal Latihan</span>
        </a>

        <a
            href="{{ route('nutrition.index') }}"
            class="gin-nav-link {{ $isNutritionActive ? 'active' : '' }}"
            @if($isNutritionActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-food"/></svg>
            </span>
            <span class="gin-nav-label">Nutrition</span>
        </a>

        <a
            href="{{ route('weight-tracking.index') }}"
            class="gin-nav-link {{ $isWeightActive ? 'active' : '' }}"
            @if($isWeightActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-scale"/></svg>
            </span>
            <span class="gin-nav-label">Weight Tracking</span>
        </a>

        <a
            href="{{ route('workout.history.index') }}"
            class="gin-nav-link {{ $isHistoryActive ? 'active' : '' }}"
            @if($isHistoryActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-history"/></svg>
            </span>
            <span class="gin-nav-label">Riwayat Latihan</span>
        </a>

        <a
            href="{{ route('workout.progress.index') }}"
            class="gin-nav-link {{ $isProgressActive ? 'active' : '' }}"
            @if($isProgressActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-chart"/></svg>
            </span>
            <span class="gin-nav-label">Progress Latihan</span>
        </a>

        <a
            href="{{ route('forum.index') }}"
            class="gin-nav-link {{ $isForumActive ? 'active' : '' }}"
            @if($isForumActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-users"/></svg>
            </span>
            <span class="gin-nav-label">Komunitas</span>
        </a>

        <a
            href="{{ route('profile.edit') }}"
            class="gin-nav-link {{ $isProfileActive ? 'active' : '' }}"
            @if($isProfileActive) aria-current="page" @endif
        >
            <span class="gin-icon">
                <svg><use href="#gin-i-user"/></svg>
            </span>
            <span class="gin-nav-label">Profil Fitness</span>
        </a>

    </nav>

    {{-- USER ACCOUNT & LOGOUT --}}

    <div class="gin-sidebar-footer">

        <div class="gin-account">

            <div class="gin-account-avatar">
            @if($navAvatarUrl)
        <img
            src="{{ $navAvatarUrl }}"
            alt="Foto profil {{ $navUser->name }}"
            style="width:100%;height:100%;object-fit:cover;border-radius:50%;"
        >
            @else
                {{ $navAvatarInitial }}
            @endif
    </div>

            <div class="gin-account-details">
                <div
                    class="gin-account-name"
                    title="{{ $navUser->name }}"
                >
                    {{ $navUser->name }}
                </div>

                <div class="gin-account-role">
                    GYM IN Member
                </div>
            </div>

        </div>

        <form
            method="POST"
            action="{{ route('logout') }}"
            class="gin-logout-form"
        >
            @csrf

            <button type="submit" class="gin-logout">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <use href="#gin-i-logout"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>

    </div>

</aside>

{{-- ==========================================
     MOBILE BOTTOM NAVIGATION
========================================== --}}

<nav
    class="gin-mobile-nav"
    aria-label="Navigasi mobile"
>

    <a
        href="{{ route('dashboard') }}"
        class="gin-mobile-link {{ $isDashboardActive ? 'active' : '' }}"
        @if($isDashboardActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-home"/>
        </svg>
        <span>Beranda</span>
    </a>

    <a
        href="{{ route('exercises.index') }}"
        class="gin-mobile-link {{ $isExerciseActive ? 'active' : '' }}"
        @if($isExerciseActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-dumbbell"/>
        </svg>
        <span>Gerakan</span>
    </a>

    <a
        href="{{ route('workout.schedule') }}"
        class="gin-mobile-link {{ $isScheduleActive ? 'active' : '' }}"
        @if($isScheduleActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-calendar"/>
        </svg>
        <span>Jadwal</span>
    </a>

    <a
        href="{{ route('nutrition.index') }}"
        class="gin-mobile-link {{ $isNutritionActive ? 'active' : '' }}"
        @if($isNutritionActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-food"/>
        </svg>
        <span>Nutrition</span>
    </a>

    <button
        type="button"
        id="gin-more-toggle"
        class="gin-mobile-link {{ $isMoreActive ? 'active' : '' }}"
        aria-controls="gin-more-panel"
        aria-expanded="false"
        aria-label="Buka menu lainnya"
    >
        <svg aria-hidden="true">
            <use href="#gin-i-menu"/>
        </svg>
        <span>Lainnya</span>
    </button>

</nav>

{{-- ==========================================
     MOBILE MORE MENU
========================================== --}}

<div
    class="gin-more-backdrop"
    id="gin-more-backdrop"
    aria-hidden="true"
></div>

<section
    class="gin-more-panel"
    id="gin-more-panel"
    aria-label="Menu lainnya"
    aria-hidden="true"
    inert
>

    <div class="gin-more-heading">

        <h2 class="gin-more-title">
            Menu Lainnya
        </h2>

        <button
            type="button"
            class="gin-more-close-icon"
            id="gin-more-close"
            aria-label="Tutup menu"
        >
            ×
        </button>

    </div>

    <a
        href="{{ route('weight-tracking.index') }}"
        class="gin-more-link {{ $isWeightActive ? 'active' : '' }}"
        @if($isWeightActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-scale"/>
        </svg>
        Weight Tracking
    </a>

    <a
        href="{{ route('workout.progress.index') }}"
        class="gin-more-link {{ $isProgressActive ? 'active' : '' }}"
        @if($isProgressActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-chart"/>
        </svg>
        Progress Latihan
    </a>

    <a
        href="{{ route('workout.history.index') }}"
        class="gin-more-link {{ $isHistoryActive ? 'active' : '' }}"
        @if($isHistoryActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-history"/>
        </svg>
        Riwayat Latihan
    </a>

    <a
        href="{{ route('forum.index') }}"
        class="gin-more-link {{ $isForumActive ? 'active' : '' }}"
        @if($isForumActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-users"/>
        </svg>
        Komunitas
    </a>

    <a
        href="{{ route('profile.edit') }}"
        class="gin-more-link {{ $isProfileActive ? 'active' : '' }}"
        @if($isProfileActive) aria-current="page" @endif
    >
        <svg aria-hidden="true">
            <use href="#gin-i-user"/>
        </svg>
        Profil Fitness
    </a>

    <div class="gin-more-separator"></div>

    <div class="gin-more-account">

        <div class="gin-account-avatar">
            {{ mb_strtoupper(mb_substr($navUser->name, 0, 1)) }}
        </div>

        <div class="gin-more-account-info">

            <strong>
                {{ $navUser->name }}
            </strong>

            <small>GYM IN Member</small>

        </div>

    </div>

    <form
        method="POST"
        action="{{ route('logout') }}"
        class="gin-logout-form"
    >
        @csrf

        <button type="submit" class="gin-more-logout">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <use href="#gin-i-logout"/>
            </svg>
            Logout
        </button>
    </form>

</section>

{{-- Reusable confirmation modal shared by User and Admin interfaces --}}
<x-gin-modal />

{{-- ==========================================
     MOBILE MENU SCRIPT
========================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Both desktop and mobile logout buttons share one confirmation behavior.
    document.querySelectorAll('.gin-logout-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (form.dataset.ginSubmitting === '1') return;

            const submitLogout = function () {
                form.dataset.ginSubmitting = '1';
                HTMLFormElement.prototype.submit.call(form);
            };

            if (window.GinModal && typeof window.GinModal.confirm === 'function') {
                window.GinModal.confirm({
                    title: 'Keluar dari GYM IN?',
                    message: 'Apakah kamu yakin ingin keluar dari akunmu?',
                    type: 'warning',
                    confirmText: 'Ya, Logout',
                    onConfirm: submitLogout
                });
            } else if (window.confirm('Apakah kamu yakin ingin logout?')) {
                // Safety fallback only when the shared modal is unavailable.
                submitLogout();
            }
        });
    });

    const toggle = document.getElementById('gin-more-toggle');
    const panel = document.getElementById('gin-more-panel');
    const backdrop = document.getElementById('gin-more-backdrop');
    const close = document.getElementById('gin-more-close');

    if (!toggle || !panel || !backdrop || !close) {
        return;
    }

    let lastFocusedElement = null;

    function setOpen(open) {

        panel.classList.toggle('open', open);
        backdrop.classList.toggle('open', open);

        panel.inert = !open;

        toggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        panel.setAttribute(
            'aria-hidden',
            String(!open)
        );

        backdrop.setAttribute(
            'aria-hidden',
            String(!open)
        );

        document.body.style.overflow = open ? 'hidden' : '';

        if (open) {
            lastFocusedElement = document.activeElement;
            close.focus();
        } else {
            const target = lastFocusedElement || toggle;

            if (target && typeof target.focus === 'function') {
                target.focus();
            }
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!panel.classList.contains('open'));
    });

    close.addEventListener('click', function () {
        setOpen(false);
    });

    backdrop.addEventListener('click', function () {
        setOpen(false);
    });

    document.addEventListener('keydown', function (event) {

        if (!panel.classList.contains('open')) {
            return;
        }

        if (event.key === 'Escape') {
            setOpen(false);
            return;
        }

        if (event.key === 'Tab') {

            const items = panel.querySelectorAll(
                'a[href], button:not([disabled])'
            );

            if (!items.length) return;

            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }

    });

    window.addEventListener('resize', function () {
        if (
            window.innerWidth > 850 &&
            panel.classList.contains('open')
        ) {
            setOpen(false);
        }
    });

});
</script>
