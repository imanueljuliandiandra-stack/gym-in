@php
    /*
    |--------------------------------------------------------------------------
    | STATUS NAVIGASI ADMIN
    |--------------------------------------------------------------------------
    */

    $isModerationActive = request()->routeIs('admin.forum.*');

    // Kelola Postingan aktif juga saat melihat laporan postingan.
    $isPostsActive = request()->routeIs(
        'admin.forum.posts.*',
        'admin.forum.post-reports.*'
    );

    // Kelola Komentar aktif juga saat melihat laporan komentar.
    $isCommentsActive = request()->routeIs(
        'admin.forum.comments.*',
        'admin.forum.reports.*'
    );
@endphp

<style>
    /*
    |--------------------------------------------------------------------------
    | RESET KOMPONEN
    |--------------------------------------------------------------------------
    */

    .gin-admin-sidebar,
    .gin-admin-sidebar *,
    .gin-admin-mobile-nav,
    .gin-admin-mobile-nav * {
        box-sizing: border-box;
    }

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR DESKTOP
    |--------------------------------------------------------------------------
    */

    .gin-admin-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 50;
        width: 250px;
        padding: 30px 18px;
        background: #191c22;
        border-right: 1px solid #30353d;
        display: flex;
        flex-direction: column;
        font-family: 'Inter', sans-serif;
    }

    .gin-admin-brand {
        display: block;
        margin: 0 12px 30px;
        color: #b8ff3b;
        font: 700 28px 'Space Grotesk', sans-serif;
        text-decoration: none;
    }

    .gin-admin-role-label {
        margin: 0 12px 14px;
        color: #858e9b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    /*
    |--------------------------------------------------------------------------
    | MENU ADMIN
    |--------------------------------------------------------------------------
    */

    .gin-admin-menu {
        display: grid;
        align-content: start;
        gap: 5px;
        overflow-y: auto;
        min-height: 0;
        padding-right: 3px;
        scrollbar-width: thin;
        scrollbar-color: #414851 transparent;
    }

    .gin-admin-link {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 43px;
        padding: 10px 13px;
        border-radius: 9px;
        color: #aab0b9;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s, color .2s;
    }

    .gin-admin-link:hover {
        background: #292e36;
        color: #fff;
    }

    .gin-admin-link.active {
        background: #303d22;
        color: #b8ff3b;
    }

    .gin-admin-link-icon {
        width: 22px;
        flex-shrink: 0;
        text-align: center;
        font-size: 19px;
    }

    /*
    |--------------------------------------------------------------------------
    | KELOMPOK MODERASI KOMUNITAS
    |--------------------------------------------------------------------------
    */

    .gin-admin-menu-group {
        margin: 11px 0 3px;
        padding: 11px 13px 4px;
        color: #858e9b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        border-top: 1px solid #30353d;
    }

    .gin-admin-menu-group.active {
        color: #b8ff3b;
    }

    .gin-admin-moderation-link {
        padding-left: 17px;
    }

    /*
    |--------------------------------------------------------------------------
    | FOOTER ADMIN
    |--------------------------------------------------------------------------
    */

    .gin-admin-footer {
        margin-top: auto;
        padding: 16px 12px 0;
        border-top: 1px solid #30353d;
        flex-shrink: 0;
    }

    .gin-admin-user {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
    }

    .gin-admin-user-role {
        margin: 5px 0 13px;
        color: #aab0b9;
        font-size: 12px;
    }

    .gin-admin-logout {
        width: 100%;
        padding: 10px;
        border: 1px solid #454c56;
        border-radius: 9px;
        background: #292e36;
        color: #fff;
        font: 600 13px 'Inter', sans-serif;
        cursor: pointer;
    }

    .gin-admin-logout:hover {
        background: #393f49;
    }

    /*
    |--------------------------------------------------------------------------
    | MOBILE NAVIGATION
    |--------------------------------------------------------------------------
    */

    .gin-admin-mobile-nav {
        display: none;
    }

    @media (max-width: 850px) {

        .gin-admin-sidebar {
            display: none;
        }

        .gin-admin-mobile-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            height: calc(70px + env(safe-area-inset-bottom));
            padding: 8px 5px calc(8px + env(safe-area-inset-bottom));
            background: #191c22;
            border-top: 1px solid #30353d;
            font-family: 'Inter', sans-serif;
        }

        .gin-admin-mobile-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-width: 0;
            padding: 4px 2px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #aab0b9;
            text-decoration: none;
            font: 600 9px 'Inter', sans-serif;
            cursor: pointer;
        }

        .gin-admin-mobile-link.active {
            background: #303d22;
            color: #b8ff3b;
        }

        .gin-admin-mobile-icon {
            font-size: 19px;
            line-height: 1;
        }

        .gin-admin-mobile-link span:last-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        /*
        |--------------------------------------------------------------------------
        | MENU LAINNYA DI MOBILE
        |--------------------------------------------------------------------------
        */

        .gin-admin-mobile-extra {
            position: fixed;
            right: 8px;
            bottom: calc(79px + env(safe-area-inset-bottom));
            width: min(260px, calc(100vw - 16px));
            max-height: min(75vh, 520px);
            overflow-y: auto;
            padding: 8px;
            background: #22262d;
            border: 1px solid #414851;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .45);
            display: grid;
            gap: 5px;
        }

        .gin-admin-mobile-extra .gin-admin-link {
            min-height: 42px;
            font-size: 12px;
        }

        .gin-admin-mobile-extra .gin-admin-menu-group {
            margin-top: 4px;
        }

        .gin-admin-mobile-more {
            position: relative;
            min-width: 0;
        }

        .gin-admin-mobile-more > summary {
            list-style: none;
        }

        .gin-admin-mobile-more > summary::-webkit-details-marker {
            display: none;
        }

        .gin-admin-mobile-more[open] > summary {
            background: #303d22;
            color: #b8ff3b;
        }
    }
</style>

<!--
==================================================
SIDEBAR ADMIN - DESKTOP
==================================================
-->

<aside class="gin-admin-sidebar">

    <!-- LOGO -->

    <a
        class="gin-admin-brand"
        href="{{ route('admin.dashboard') }}"
    >
        GYM IN.
    </a>

    <div class="gin-admin-role-label">
        ADMIN PANEL
    </div>

    <!-- MENU UTAMA -->

    <nav
        class="gin-admin-menu"
        aria-label="Navigasi Admin"
    >

        <!-- DASHBOARD -->

        <a
            href="{{ route('admin.dashboard') }}"
            class="gin-admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            @if (request()->routeIs('admin.dashboard'))
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">⌂</span>
            Dashboard
        </a>

        <!-- KATALOG GERAKAN -->

        <a
            href="{{ route('admin.exercises.index') }}"
            class="gin-admin-link {{ request()->routeIs('admin.exercises.*') ? 'active' : '' }}"
            @if (request()->routeIs('admin.exercises.*'))
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">▤</span>
            Katalog Gerakan
        </a>

        <!-- PROGRAM WORKOUT -->

        <a
            href="{{ route('admin.workout-programs.index') }}"
            class="gin-admin-link {{ request()->routeIs('admin.workout-programs.*') ? 'active' : '' }}"
            @if (request()->routeIs('admin.workout-programs.*'))
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">▦</span>
            Program Workout
        </a>

        <!-- KATALOG MAKANAN -->

        <a
            href="{{ route('admin.foods.index') }}"
            class="gin-admin-link {{ request()->routeIs('admin.foods.*') ? 'active' : '' }}"
            @if (request()->routeIs('admin.foods.*'))
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">♨</span>
            Katalog Makanan
        </a>

        <!--
        ==================================================
        MODERASI KOMUNITAS
        HANYA 2 MENU UTAMA
        ==================================================
        -->

        <div
            class="gin-admin-menu-group {{ $isModerationActive ? 'active' : '' }}"
        >
            Moderasi Komunitas
        </div>

        <!-- KELOLA POSTINGAN -->

        <a
            href="{{ route('admin.forum.posts.index') }}"
            class="gin-admin-link gin-admin-moderation-link {{ $isPostsActive ? 'active' : '' }}"
            @if ($isPostsActive)
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">▣</span>
            Kelola Postingan
        </a>

        <!-- KELOLA KOMENTAR -->

        <a
            href="{{ route('admin.forum.comments.index') }}"
            class="gin-admin-link gin-admin-moderation-link {{ $isCommentsActive ? 'active' : '' }}"
            @if ($isCommentsActive)
                aria-current="page"
            @endif
        >
            <span class="gin-admin-link-icon">☷</span>
            Kelola Komentar
        </a>

        <!-- KHUSUS SUPER ADMIN -->

        @if (auth()->user()->role === 'super_admin')

            <a
                href="{{ route('admin.manage-admins') }}"
                class="gin-admin-link {{ request()->routeIs('admin.manage-admins*') ? 'active' : '' }}"
                @if (request()->routeIs('admin.manage-admins*'))
                    aria-current="page"
                @endif
            >
                <span class="gin-admin-link-icon">♙</span>
                Manajemen Admin
            </a>

        @endif

    </nav>

    <!-- FOOTER -->

    <div class="gin-admin-footer">

        <div class="gin-admin-user">
            {{ auth()->user()->name }}
        </div>

        <div class="gin-admin-user-role">
            {{ auth()->user()->role === 'super_admin'
                ? 'Super Admin'
                : 'Admin' }}
        </div>

        <form
            method="POST"
            action="{{ route('logout') }}"
        >
            @csrf

            <button
                class="gin-admin-logout"
                type="submit"
            >
                Logout
            </button>
        </form>

    </div>

</aside>

<!--
==================================================
NAVIGASI MOBILE
==================================================
-->

<nav
    class="gin-admin-mobile-nav"
    aria-label="Navigasi Admin Mobile"
>

    <!-- BERANDA -->

    <a
        href="{{ route('admin.dashboard') }}"
        class="gin-admin-mobile-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
    >
        <span class="gin-admin-mobile-icon">⌂</span>
        <span>Beranda</span>
    </a>

    <!-- GERAKAN -->

    <a
        href="{{ route('admin.exercises.index') }}"
        class="gin-admin-mobile-link {{ request()->routeIs('admin.exercises.*') ? 'active' : '' }}"
    >
        <span class="gin-admin-mobile-icon">▤</span>
        <span>Gerakan</span>
    </a>

    <!-- PROGRAM -->

    <a
        href="{{ route('admin.workout-programs.index') }}"
        class="gin-admin-mobile-link {{ request()->routeIs('admin.workout-programs.*') ? 'active' : '' }}"
    >
        <span class="gin-admin-mobile-icon">▦</span>
        <span>Program</span>
    </a>

    <!-- MAKANAN -->

    <a
        href="{{ route('admin.foods.index') }}"
        class="gin-admin-mobile-link {{ request()->routeIs('admin.foods.*') ? 'active' : '' }}"
    >
        <span class="gin-admin-mobile-icon">♨</span>
        <span>Makanan</span>
    </a>

    <!-- MENU LAINNYA -->

    <details class="gin-admin-mobile-more">

        <summary
            class="gin-admin-mobile-link {{ $isModerationActive || request()->routeIs('admin.manage-admins*') ? 'active' : '' }}"
            style="height:100%;"
        >
            <span class="gin-admin-mobile-icon">☰</span>
            <span>Lainnya</span>
        </summary>

        <div class="gin-admin-mobile-extra">

            <!-- MODERASI KOMUNITAS -->

            <div
                class="gin-admin-menu-group {{ $isModerationActive ? 'active' : '' }}"
            >
                Moderasi Komunitas
            </div>

            <!-- KELOLA POSTINGAN -->

            <a
                href="{{ route('admin.forum.posts.index') }}"
                class="gin-admin-link {{ $isPostsActive ? 'active' : '' }}"
            >
                <span class="gin-admin-link-icon">▣</span>
                Kelola Postingan
            </a>

            <!-- KELOLA KOMENTAR -->

            <a
                href="{{ route('admin.forum.comments.index') }}"
                class="gin-admin-link {{ $isCommentsActive ? 'active' : '' }}"
            >
                <span class="gin-admin-link-icon">☷</span>
                Kelola Komentar
            </a>

            <!-- KHUSUS SUPER ADMIN -->

            @if (auth()->user()->role === 'super_admin')

                <a
                    href="{{ route('admin.manage-admins') }}"
                    class="gin-admin-link {{ request()->routeIs('admin.manage-admins*') ? 'active' : '' }}"
                >
                    <span class="gin-admin-link-icon">♙</span>
                    Manajemen Admin
                </a>

            @endif

            <!-- LOGOUT -->

            <form
                method="POST"
                action="{{ route('logout') }}"
                style="margin:0;"
            >
                @csrf

                <button
                    type="submit"
                    class="gin-admin-logout"
                >
                    Logout
                </button>
            </form>

        </div>

    </details>

</nav>
<x-gin-modal />