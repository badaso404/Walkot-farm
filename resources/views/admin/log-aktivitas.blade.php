<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Walkot Farm</title>

    <style>
        :root {
            --green: #17634f;
            --green-dark: #174e3c;
            --green-light: #2d805c;
            --background: #f2f4f3;
            --white: #ffffff;
            --text: #26332e;
            --muted: #7d8983;
            --border: #e8ece9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font: inherit;
        }

        /* =========================
           HEADER
        ========================= */

        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 50px;
            background: var(--green);
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            z-index: 1000;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-title {
            font-size: 19px;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 12px;
        }

        .logout-button {
            background: rgba(255,255,255,.13);
            color: white;
            border: 1px solid rgba(255,255,255,.25);
            padding: 9px 19px;
            border-radius: 5px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.25);
        }

        .menu-toggle {
            display: none;
            background: transparent;
            color: white;
            border: none;
            font-size: 23px;
            cursor: pointer;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 50px;
            left: 0;
            bottom: 0;
            width: 155px;
            background: linear-gradient(
                180deg,
                #2d805c 0%,
                #1c593f 100%
            );
            padding: 14px 10px;
            overflow-y: auto;
            z-index: 900;
        }

        .logo-box {
            width: 68px;
            height: 68px;
            margin: 0 auto 20px;
            background: rgba(255,255,255,.20);
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 9px;
            text-align: center;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            color: rgba(255,255,255,.9);
            font-size: 11px;
            border-radius: 22px;
            transition: .2s;
            white-space: nowrap;
        }

        .nav-link svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.15);
        }

        .nav-link.active {
            background: rgba(255,255,255,.28);
            color: white;
            font-weight: 600;
        }

        .sidebar-overlay {
            display: none;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main-content {
            margin-left: 155px;
            padding: 70px 20px 30px;
            min-height: 100vh;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .page-heading h1 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .page-heading p {
            font-size: 11px;
            color: var(--muted);
        }

        .download-button {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            background: white;
            border: 1px solid #80a394;
            color: var(--green);
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .download-button:hover {
            background: var(--green);
            color: white;
        }

        .download-button svg {
            width: 13px;
            height: 13px;
        }

        /* =========================
           TABS
        ========================= */

        .tabs {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 14px;
            border-bottom: 1px solid #e2e7e4;
            width: fit-content;
        }

        .tab-link {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 9px 9px;
            font-size: 11px;
            color: #68746e;
            border-bottom: 2px solid transparent;
        }

        .tab-link.active {
            color: var(--green);
            font-weight: 600;
            border-bottom-color: var(--green);
        }

        .tab-count {
            background: #e8eeeb;
            color: #61716a;
            padding: 3px 7px;
            border-radius: 10px;
            font-size: 9px;
        }

        .tab-link.active .tab-count {
            background: var(--green);
            color: white;
        }

        .tab-icon {
            width: 13px;
            height: 13px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
        }

        /* =========================
           ACTIVITY CARD
        ========================= */

        .activity-card {
            background: white;
            border-radius: 11px;
            padding: 13px;
            box-shadow: 0 2px 9px rgba(0,0,0,.025);
            border: 1px solid #edf0ee;
        }

        /* =========================
           FILTER
        ========================= */

        .filter-container {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .search-box {
            position: relative;
            width: 168px;
        }

        .search-box svg {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            width: 13px;
            height: 13px;
            stroke: #8b9690;
            fill: none;
            stroke-width: 2;
        }

        .search-box input,
        .filter-select {
            width: 100%;
            height: 29px;
            padding: 0 10px;
            border: 1px solid #d9dfdb;
            border-radius: 7px;
            background: white;
            color: #53615a;
            font-size: 10px;
            outline: none;
        }

        .search-box input {
            padding-left: 28px;
        }

        .search-box input:focus,
        .filter-select:focus {
            border-color: var(--green-light);
        }

        .filter-select {
            width: 120px;
            cursor: pointer;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .activity-table th {
            text-align: left;
            font-size: 9px;
            font-weight: 500;
            color: #77847d;
            padding: 10px 6px;
            border-bottom: 1px solid #e5eae7;
        }

        .activity-table td {
            padding: 10px 6px;
            font-size: 10px;
            color: #37443d;
            border-bottom: 1px solid #edf0ee;
            white-space: nowrap;
        }

        .activity-table tbody tr:hover {
            background: #f8faf9;
        }

        .activity-table tbody tr:last-child td {
            border-bottom: 1px solid #edf0ee;
        }

        /* =========================
           ACTION BADGES
        ========================= */

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-login {
            color: #176d43;
            background: #dff3e8;
        }

        .badge-logout {
            color: #66736c;
            background: #e9eeeb;
        }

        .badge-export {
            color: #285d9b;
            background: #e2edff;
        }

        .badge-reset {
            color: #806019;
            background: #fff0c9;
        }

        .badge-failed {
            color: #a43a3a;
            background: #ffe1e1;
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {
            display: none;
            padding: 35px 15px;
            text-align: center;
            color: #8b9690;
            font-size: 12px;
        }

        /* =========================
           TABLE FOOTER
        ========================= */

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            color: #89938d;
            font-size: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .page-button {
            width: 25px;
            height: 25px;
            border: none;
            background: transparent;
            border-radius: 5px;
            color: #47534c;
            font-size: 10px;
            cursor: pointer;
        }

        .page-button.active {
            background: var(--green);
            color: white;
        }

        .page-button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            .topbar {
                padding: 0 14px;
            }

            .topbar-title {
                font-size: 14px;
            }

            .topbar-right {
                gap: 8px;
            }

            .topbar-role {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
                width: 220px;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 50px 0 0;
                background: rgba(0,0,0,.35);
                z-index: 850;
            }

            .main-content {
                margin-left: 0;
                padding: 70px 14px 25px;
            }

            .filter-container {
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .filter-select {
                flex: 1;
                min-width: 100px;
            }
        }

        @media (max-width: 480px) {

            .topbar-title {
                font-size: 12px;
            }

            .logout-button {
                padding: 7px 10px;
                font-size: 10px;
            }

            .page-heading h1 {
                font-size: 17px;
            }

            .page-heading p {
                font-size: 10px;
            }

            .tabs {
                gap: 5px;
            }

            .tab-link {
                font-size: 10px;
                padding: 9px 6px;
            }

            .activity-card {
                padding: 10px;
            }

            .table-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination {
                align-self: flex-end;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- =========================
         HEADER
    ========================== -->

    <header class="topbar">

        <div class="topbar-left">

            <button class="menu-toggle" id="menuToggle"
                    type="button" aria-label="Buka menu">
                ☰
            </button>

            <div class="topbar-title">
                Selamat datang, Admin Panen
            </div>

        </div>

        <div class="topbar-right">

            <span class="topbar-role">
                Admin Panen · Walkot Farm
            </span>

            <form action="{{ url('/admin/logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    Log out
                </button>
            </form>

        </div>

    </header>


    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="sidebar" id="sidebar">

        <div class="logo-box">
            Logo Pemkot
        </div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link">

                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7"/>
                    <rect x="14" y="3" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/>
                </svg>

                Dashboard
            </a>


            <a href="#" class="nav-link">
                <svg viewBox="0 0 24 24">
                    <path d="M12 21V11"/>
                    <path d="M12 15C5 15 5 7 5 7s8-1 8 7"/>
                    <path d="M12 12c0-6 7-8 7-8s1 8-7 8"/>
                </svg>

                Siap Panen
            </a>


            <a href="#" class="nav-link">
                <svg viewBox="0 0 24 24">
                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                    <path d="M3 8v9l9 5 9-5V8"/>
                    <path d="M12 13v9"/>
                </svg>

                Katalog
            </a>


            <a href="#" class="nav-link">
                <svg viewBox="0 0 24 24">
                    <path d="M4 20V10"/>
                    <path d="M10 20V4"/>
                    <path d="M16 20v-7"/>
                    <path d="M22 20H2"/>
                </svg>

                Stok penjualan
            </a>


            <a href="{{ route('admin.history-audit') }}"
               class="nav-link active">

                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>

                History & Audit
            </a>


            <a href="#" class="nav-link">
                <svg viewBox="0 0 24 24">
                    <circle cx="9" cy="8" r="3"/>
                    <path d="M3 20c0-4 2-6 6-6s6 2 6 6"/>
                    <path d="M17 11a3 3 0 0 0 0-6"/>
                    <path d="M18 14c2 .5 3 2 3 5"/>
                </svg>

                Pengguna & Hak Akses
            </a>

        </nav>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main class="main-content">

        <!-- PAGE HEADING -->

        <div class="page-heading">

            <div>
                <h1>History & Audit</h1>

                <p>
                    Riwayat aktivitas pengguna dalam sistem Walkot Farm.
                </p>
            </div>

            <button class="download-button" id="downloadCsv"
                    type="button">

                <svg viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <path d="M7 10l5 5 5-5"/>
                    <path d="M12 15V3"/>
                </svg>

                Unduh log
            </button>

        </div>


        <!-- TABS -->

        <div class="tabs">

            <a href="{{ route('admin.history-audit') }}"
               class="tab-link">

                <svg class="tab-icon" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>

                Audit Trail

                <span class="tab-count">1.248</span>

            </a>


            <a href="{{ route('admin.log-aktivitas') }}"
               class="tab-link active">

                <svg class="tab-icon" viewBox="0 0 24 24">
                    <path d="M5 3h10l5 5v13H5z"/>
                    <path d="M15 3v5h5"/>
                    <path d="M9 13h7"/>
                    <path d="M9 17h7"/>
                </svg>

                Log Aktivitas

                <span class="tab-count" id="totalBadge">7</span>

            </a>

        </div>


        <!-- ACTIVITY CARD -->

        <section class="activity-card">

            <!-- FILTER -->

            <div class="filter-container">

                <div class="search-box">

                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 5 5"/>
                    </svg>

                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari pengguna..."
                    >

                </div>


                <select class="filter-select" id="dateFilter">

                    <option value="">Semua tanggal</option>
                    <option value="2026-12-17">17 Des 2026</option>
                    <option value="2026-12-16">16 Des 2026</option>

                </select>


                <select class="filter-select" id="actionFilter">

                    <option value="">Semua aksi</option>
                    <option value="ekspor">Ekspor</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                    <option value="reset-password">Reset Pass</option>
                    <option value="gagal-login">Gagal Login</option>

                </select>


                <select class="filter-select" id="moduleFilter">

                    <option value="">Semua modul</option>
                    <option value="akses">Akses</option>

                </select>

            </div>


            <!-- TABLE -->

            <div class="table-wrapper">

                <table class="activity-table" id="activityTable">

                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>


                    <tbody>

                        <tr data-date="2026-12-17"
                            data-user="admin panen"
                            data-action="ekspor"
                            data-module="akses">

                            <td>17 Des 2026 11.20</td>
                            <td>Admin Panen</td>
                            <td>
                                <span class="badge badge-export">
                                    Ekspor
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Ekspor riwayat log audit (CSV)</td>

                        </tr>


                        <tr data-date="2026-12-17"
                            data-user="admin panen"
                            data-action="login"
                            data-module="akses">

                            <td>17 Des 2026 09.02</td>
                            <td>Admin Panen</td>
                            <td>
                                <span class="badge badge-login">
                                    Login
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Login berhasil</td>

                        </tr>


                        <tr data-date="2026-12-17"
                            data-user="petugas a"
                            data-action="login"
                            data-module="akses">

                            <td>17 Des 2026 08.15</td>
                            <td>Petugas A</td>
                            <td>
                                <span class="badge badge-login">
                                    Login
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Login berhasil</td>

                        </tr>


                        <tr data-date="2026-12-16"
                            data-user="admin panen"
                            data-action="logout"
                            data-module="akses">

                            <td>16 Des 2026 17.00</td>
                            <td>Admin Panen</td>
                            <td>
                                <span class="badge badge-logout">
                                    Logout
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Logout dari sistem</td>

                        </tr>


                        <tr data-date="2026-12-16"
                            data-user="super admin"
                            data-action="reset-password"
                            data-module="akses">

                            <td>16 Des 2026 14.15</td>
                            <td>Super Admin</td>
                            <td>
                                <span class="badge badge-reset">
                                    Reset Pass
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Reset password Petugas B</td>

                        </tr>


                        <tr data-date="2026-12-16"
                            data-user="petugas a"
                            data-action="logout"
                            data-module="akses">

                            <td>16 Des 2026 08.10</td>
                            <td>Petugas A</td>
                            <td>
                                <span class="badge badge-logout">
                                    Logout
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Logout dari sistem</td>

                        </tr>


                        <tr data-date="2026-12-16"
                            data-user=""
                            data-action="gagal-login"
                            data-module="akses">

                            <td>16 Des 2026 07.58</td>
                            <td>—</td>
                            <td>
                                <span class="badge badge-failed">
                                    Gagal Login
                                </span>
                            </td>
                            <td>Akses</td>
                            <td>Login gagal (password salah)</td>

                        </tr>

                    </tbody>

                </table>


                <div class="empty-state" id="emptyState">
                    Tidak ada aktivitas yang sesuai dengan pencarian.
                </div>

            </div>


            <!-- TABLE FOOTER -->

            <div class="table-footer">

                <span id="recordInfo">
                    Menampilkan 1–7 dari 7 data contoh
                </span>

                <div class="pagination">

                    <button class="page-button" disabled>
                        ‹
                    </button>

                    <button class="page-button active">
                        1
                    </button>

                    <button class="page-button" disabled>
                        2
                    </button>

                    <button class="page-button" disabled>
                        3
                    </button>

                    <span>...</span>

                    <button class="page-button" disabled>
                        ›
                    </button>

                </div>

            </div>

        </section>

    </main>

</div>


<!-- =========================
     JAVASCRIPT
========================== -->

<script>

    // =========================
    // FILTER PENCARIAN
    // =========================

    const searchInput = document.getElementById('searchInput');
    const dateFilter = document.getElementById('dateFilter');
    const actionFilter = document.getElementById('actionFilter');
    const moduleFilter = document.getElementById('moduleFilter');

    const tableRows = Array.from(
        document.querySelectorAll('#activityTable tbody tr')
    );

    const emptyState = document.getElementById('emptyState');
    const recordInfo = document.getElementById('recordInfo');


    function filterActivity() {

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedDate = dateFilter.value;
        const selectedAction = actionFilter.value;
        const selectedModule = moduleFilter.value;

        let visibleCount = 0;

        tableRows.forEach(row => {

            const text = row.innerText.toLowerCase();

            const date = row.dataset.date;
            const action = row.dataset.action;
            const module = row.dataset.module;

            const matchKeyword = text.includes(keyword);

            const matchDate =
                !selectedDate || date === selectedDate;

            const matchAction =
                !selectedAction || action === selectedAction;

            const matchModule =
                !selectedModule || module === selectedModule;

            const show =
                matchKeyword &&
                matchDate &&
                matchAction &&
                matchModule;

            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }

        });

        emptyState.style.display =
            visibleCount === 0 ? 'block' : 'none';

        if (visibleCount === 0) {
            recordInfo.textContent = 'Tidak ada data yang ditemukan';
        } else {
            recordInfo.textContent =
                `Menampilkan ${visibleCount} dari ${tableRows.length} data contoh`;
        }

    }


    searchInput.addEventListener('input', filterActivity);
    dateFilter.addEventListener('change', filterActivity);
    actionFilter.addEventListener('change', filterActivity);
    moduleFilter.addEventListener('change', filterActivity);


    // =========================
    // DOWNLOAD CSV
    // =========================

    document.getElementById('downloadCsv')
        .addEventListener('click', function () {

            const headers = [
                'Waktu',
                'Pengguna',
                'Aksi',
                'Modul',
                'Keterangan'
            ];

            const csvRows = [headers];

            tableRows.forEach(row => {

                if (row.style.display === 'none') return;

                const cells = Array.from(row.querySelectorAll('td'));

                const values = cells.map(cell => {
                    return cell.innerText.trim();
                });

                csvRows.push(values);

            });

            const csvContent = csvRows.map(row => {

                return row.map(value => {
                    return '"' + value.replace(/"/g, '""') + '"';
                }).join(',');

            }).join('\r\n');

            const blob = new Blob(
                ['\uFEFF' + csvContent],
                { type: 'text/csv;charset=utf-8;' }
            );

            const url = URL.createObjectURL(blob);

            const link = document.createElement('a');

            link.href = url;
            link.download = 'log-aktivitas-walkot-farm.csv';

            document.body.appendChild(link);

            link.click();

            link.remove();

            URL.revokeObjectURL(url);

        });


    // =========================
    // RESPONSIVE SIDEBAR
    // =========================

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    menuToggle.addEventListener('click', function () {

        sidebar.classList.toggle('open');
        sidebarOverlay.classList.toggle('show');

    });

    sidebarOverlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });

</script>

</body>
</html>
