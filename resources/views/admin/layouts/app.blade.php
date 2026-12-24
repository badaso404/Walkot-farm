
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('page-title', 'Dashboard Admin | Walkot Farm')
    </title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #25382f;
            background: #f5f7f5;
            overflow: hidden;
        }

        a {
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }


        /* =================================
           MAIN LAYOUT
        ================================= */

        .dashboard-wrapper {
            display: grid;

            grid-template-columns: 248px minmax(0, 1fr);
            grid-template-rows: 76px minmax(0, 1fr);

            width: 100%;
            height: 100vh;
            height: 100dvh;

            overflow: hidden;
            background: #f5f7f5;
        }


        /* =================================
           HEADER
        ================================= */

        .header {
            grid-column: 1 / -1;
            grid-row: 1;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 32px;

            background: #145d49;
            color: white;

            position: relative;
            z-index: 10;

            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        .header-title {
            font-size: 22px;
            font-weight: 650;
            letter-spacing: -.3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-info {
            font-size: 13px;
            color: rgba(255,255,255,.92);
            white-space: nowrap;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-width: 105px;
            height: 40px;

            padding: 0 18px;

            border: 1px solid rgba(255,255,255,.24);
            border-radius: 8px;

            background: #6fa88a;
            color: white;

            font-size: 13px;
            font-weight: 600;

            cursor: pointer;
        }

        .logout-button:hover {
            background: #80b99a;
        }


        /* =================================
           SIDEBAR
        ================================= */

        .sidebar {
            grid-column: 1;
            grid-row: 2;

            min-width: 0;
            min-height: 0;

            padding: 24px 16px;

            background: linear-gradient(
                180deg,
                #388b60 0%,
                #26734f 48%,
                #174f3a 100%
            );

            color: white;

            overflow-y: auto;
            overflow-x: hidden;
        }


        /* =================================
   LOGO PEMKOT
================================= */

.logo-container {
    width: 100%;
    min-height: 190px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 22px;
    padding: 0;
}

.logo-image {
    width: 180px;
    height: 180px;

    max-width: 100%;

    display: block;
    object-fit: contain;
    object-position: center;

    border-radius: 0;
}

.logo-placeholder {
    width: 180px;
    height: 180px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: transparent;
    border: none;

    color: white;
    font-size: 13px;
    text-align: center;
}


        /* =================================
           SIDEBAR MENU
        ================================= */

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            min-height: 46px;

            padding: 11px 14px;

            border-radius: 10px;

            color: rgba(255,255,255,.88);

            font-size: 13px;
            font-weight: 500;

            white-space: nowrap;

            transition: .2s;
        }

        .menu-link:hover {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .menu-link.active {
            background: rgba(255,255,255,.22);
            color: white;

            font-weight: 650;

            box-shadow: inset 3px 0 0 #d0f0d9;
        }

        .menu-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 19px;
            height: 19px;

            flex-shrink: 0;
        }

        .menu-icon svg {
            width: 100%;
            height: 100%;

            fill: none;
            stroke: currentColor;

            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* =================================
           MAIN CONTENT
        ================================= */

        .main-content {
            grid-column: 2;
            grid-row: 2;

            width: 100%;
            min-width: 0;
            min-height: 0;

            background: #f5f7f5;

            overflow-y: auto;
            overflow-x: hidden;
        }


        /* =================================
           TABLET
        ================================= */

        @media screen and (max-width: 900px) {

            .dashboard-wrapper {
                grid-template-columns: 220px minmax(0, 1fr);
                grid-template-rows: 70px minmax(0, 1fr);
            }

            .header {
                padding: 0 23px;
            }

            .header-title {
                font-size: 19px;
            }

            .sidebar {
                padding: 20px 13px;
            }

            /* Ukuran logo tablet */

.logo-container {
    min-height: 175px;
    margin-bottom: 18px;
}

.logo-image {
    width: 160px;
    height: 160px;
}

.logo-placeholder {
    width: 160px;
    height: 160px;
}
        }


        /* =================================
           MOBILE
        ================================= */

        @media screen and (max-width: 640px) {

            .dashboard-wrapper {
                display: flex;
                flex-direction: column;

                height: 100vh;
                height: 100dvh;
            }

            .header {
                flex: 0 0 65px;

                min-height: 65px;
                padding: 0 16px;
                gap: 10px;
            }

            .header-title {
                font-size: 15px;
            }

            .admin-info {
                display: none;
            }

            .logout-button {
                min-width: auto;
                height: 36px;
                padding: 0 12px;
                font-size: 11px;
            }

            .sidebar {
                flex: 0 0 auto;

                width: 100%;

                padding: 12px 14px;

                overflow: visible;

                background: linear-gradient(
                    90deg,
                    #287b53,
                    #195c40
                );
            }

            .logo-container {
                display: none;
            }

            .sidebar-menu {
                flex-direction: row;
                align-items: center;

                width: 100%;

                gap: 7px;

                overflow-x: auto;
                overflow-y: hidden;

                flex-wrap: nowrap;
            }

            .menu-link {
                flex: 0 0 auto;

                width: auto;
                min-height: 40px;

                padding: 9px 12px;

                gap: 8px;

                font-size: 11px;
            }

            .main-content {
                flex: 1 1 auto;

                width: 100%;
                min-height: 0;

                overflow-y: auto;
            }
        }


        /* =================================
           SMALL MOBILE
        ================================= */

        @media screen and (max-width: 380px) {

            .header {
                padding: 0 11px;
            }

            .header-title {
                font-size: 13px;
            }

            .sidebar {
                padding: 10px 9px;
            }

            .menu-link {
                padding: 8px 10px;
                font-size: 10px;
            }
        }


        /* =================================
           STYLE DARI HALAMAN CHILD
        ================================= */

        @stack('styles')

    </style>

</head>


<body>

<div class="dashboard-wrapper">


    {{-- =================================
         HEADER
    ================================== --}}

    <header class="header">

        <h1 class="header-title">
            @yield('header-title', 'Dashboard Admin')
        </h1>

        <div class="header-right">

            <span class="admin-info">
                {{ auth()->user()->name ?? 'Admin' }}
                - Walkot Farm
            </span>

            <form
                action="{{ route('admin.logout') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    Log out
                </button>

            </form>

        </div>

    </header>


    {{-- =================================
         SIDEBAR
    ================================== --}}

    <aside class="sidebar">


        {{-- LOGO PEMKOT --}}

        <div class="logo-container">

            @if (file_exists(public_path('images/logo-pemkot.png')))

                <img
                    src="{{ asset('images/logo-pemkot.png') }}"
                    alt="Logo Pemkot"
                    class="logo-image"
                >

            @else

                <div class="logo-placeholder">
                    Logo Pemkot
                </div>

            @endif

        </div>


        {{-- MENU NAVIGASI --}}

        <nav class="sidebar-menu">


            {{-- DASHBOARD --}}

            <a
                href="{{ route('admin.dashboard') }}"
                class="menu-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>

                </span>

                <span>Dashboard</span>

            </a>


            {{-- SIAP PANEN --}}

            <a
                href="{{ url('/admin/siap-panen') }}"
                class="menu-link {{ request()->is('admin/siap-panen*') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="M12 21v-9"/>
                        <path d="M12 13C6 13 4 9 4 5c5 0 8 2 8 8Z"/>
                        <path d="M12 16c0-5 3-8 8-8 0 5-3 8-8 8Z"/>
                    </svg>

                </span>

                <span>Siap Panen</span>

            </a>


            {{-- KATALOG --}}

            <a
                href="{{ url('/admin/katalog') }}"
                class="menu-link {{ request()->is('admin/katalog*') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                        <path d="M3 8v9l9 5 9-5V8"/>
                        <path d="M12 13v9"/>
                    </svg>

                </span>

                <span>Katalog</span>

            </a>


            {{-- STOK PENJUALAN --}}

            <a
                href="{{ url('/admin/stok-penjualan') }}"
                class="menu-link {{ request()->is('admin/stok-penjualan*') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="M4 20V11"/>
                        <path d="M10 20V5"/>
                        <path d="M16 20v-8"/>
                        <path d="M22 20H2"/>
                    </svg>

                </span>

                <span>Stok Penjualan</span>

            </a>


            {{-- HISTORY & AUDIT --}}

            <a
                href="{{ route('admin.history-audit') }}"
                class="menu-link {{ request()->is('admin/history-audit*') || request()->is('admin/log-aktivitas*') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>

                </span>

                <span>History & Audit</span>

            </a>


            {{-- PENGGUNA & HAK AKSES --}}

            <a
                href="{{ route('admin.pengguna-hak-akses') }}"
                class="menu-link {{ request()->is('admin/pengguna-hak-akses*') ? 'active' : '' }}"
            >

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20c0-4 2-6 6-6s6 2 6 6"/>
                        <path d="M17 11a3 3 0 0 0 0-6"/>
                        <path d="M18 14c2 .5 3 2 3 5"/>
                    </svg>

                </span>

                <span>Pengguna & Hak Akses</span>

            </a>


        </nav>

    </aside>


    {{-- =================================
         MAIN CONTENT
    ================================== --}}

    <main class="main-content">

        @yield('content')

    </main>


</div>


{{-- SCRIPT DARI HALAMAN CHILD --}}

@stack('scripts')


</body>
</html>
