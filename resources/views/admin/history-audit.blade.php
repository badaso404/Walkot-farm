
@extends('admin.layouts.app')

@section('page-title', 'History & Audit | Walkot Farm')

@section('header-title')
    Selamat datang, {{ auth()->user()->name ?? 'Admin' }}
@endsection

@push('styles')
<style>

/* =========================================
   PENYESUAIAN LAYOUT SESUAI REFERENSI
========================================= */

@media (min-width: 641px) {

    .dashboard-wrapper {
        grid-template-columns: clamp(135px, 14vw, 248px) minmax(0, 1fr);
        grid-template-rows: clamp(46px, 4.8vw, 76px) minmax(0, 1fr);
    }

    .header {
        padding: 0 clamp(14px, 1.5vw, 32px);
    }

    .header-title {
        font-size: clamp(15px, 1.15vw, 22px);
    }

    .header-right {
        gap: clamp(8px, 1vw, 20px);
    }

    .admin-info {
        font-size: clamp(8px, .68vw, 13px);
    }

    .logout-button {
        height: clamp(30px, 2.1vw, 40px);
        min-width: clamp(60px, 5.5vw, 105px);
        font-size: clamp(9px, .68vw, 13px);
    }

    .sidebar {
        padding: clamp(12px, 1.25vw, 24px)
                 clamp(8px, .85vw, 16px);
    }

    .logo-container {
        min-height: clamp(70px, 7.4vw, 142px);
        margin-bottom: clamp(12px, 1.4vw, 27px);
    }

    .logo-image,
    .logo-placeholder {
        width: clamp(60px, 4.9vw, 94px);
        height: clamp(60px, 4.9vw, 94px);
    }

    .menu-link {
        min-height: clamp(28px, 2.4vw, 46px);
        padding: clamp(7px, .58vw, 11px)
                 clamp(7px, .73vw, 14px);
        font-size: clamp(9px, .68vw, 13px);
        gap: clamp(7px, .68vw, 13px);
    }
}


/* =========================================
   HALAMAN HISTORY & AUDIT
========================================= */

.audit-page {
    width: 100%;
    min-height: 100%;

    padding: clamp(14px, 1.55vw, 30px);

    background: #f4f6f5;
    color: #263b32;
}


/* =========================================
   JUDUL HALAMAN
========================================= */

.audit-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 15px;

    margin-bottom: 10px;
}

.audit-heading h2 {
    font-size: clamp(16px, 1.15vw, 22px);
    font-weight: 700;

    color: #263b32;
    letter-spacing: -.3px;
}


/* =========================================
   TOMBOL EXPORT
========================================= */

.btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    height: 34px;
    padding: 0 13px;

    border: 1px solid #8db3a0;
    border-radius: 7px;

    background: #ffffff;
    color: #17634e;

    font-size: 11px;
    font-weight: 600;

    white-space: nowrap;

    transition: .2s;
}

.btn-export:hover {
    background: #eaf3ed;
    color: #145d49;
}

.btn-export svg {
    width: 14px;
    height: 14px;
}


/* =========================================
   TAB NAVIGASI
========================================= */

.audit-tabs {
    display: flex;
    align-items: center;

    gap: 20px;

    height: 34px;

    border-bottom: 1px solid #e0e6e2;

    margin-bottom: 12px;
}

.audit-tab {
    display: inline-flex;
    align-items: center;

    gap: 7px;

    height: 34px;

    color: #69766f;

    font-size: 11px;
    font-weight: 500;

    border-bottom: 2px solid transparent;

    white-space: nowrap;

    transition: .2s;
}

.audit-tab:hover {
    color: #17634e;
}

.audit-tab.active {
    color: #17634e;
    font-weight: 650;

    border-bottom-color: #17634e;
}

.audit-tab svg {
    width: 13px;
    height: 13px;
}

.tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 22px;
    height: 17px;

    padding: 0 5px;

    border-radius: 10px;

    background: #e8eeea;
    color: #5e7065;

    font-size: 9px;
    font-weight: 600;
}

.audit-tab.active .tab-count {
    background: #17634e;
    color: #ffffff;
}


/* =========================================
   KARTU UTAMA
========================================= */

.audit-card {
    width: 100%;

    background: #ffffff;

    border: 1px solid #e7ece8;
    border-radius: 9px;

    overflow: visible;

    box-shadow: 0 1px 3px rgba(0,0,0,.025);
}


/* =========================================
   FILTER BAR
========================================= */

.filter-bar {
    display: grid;

    grid-template-columns:
        minmax(145px, 1.45fr)
        repeat(3, minmax(100px, 1fr))
        auto;

    align-items: center;

    gap: 7px;

    padding: 11px 10px 10px;
}

.search-control {
    display: flex;
    align-items: center;

    height: 27px;
    min-width: 0;

    padding: 0 9px;

    border: 1px solid #dce3df;
    border-radius: 6px;

    background: #ffffff;

    gap: 7px;
}

.search-control:focus-within {
    border-color: #398565;
    box-shadow: 0 0 0 2px rgba(56,139,96,.08);
}

.search-control svg {
    width: 12px;
    height: 12px;

    color: #728078;

    flex-shrink: 0;
}

.search-control input {
    width: 100%;
    min-width: 0;

    border: none;
    outline: none;

    background: transparent;

    color: #34463b;

    font-size: 10px;
}

.search-control input::placeholder {
    color: #929d96;
}


/* =========================================
   SELECT FILTER
========================================= */

.filter-select {
    width: 100%;
    height: 27px;

    padding: 0 9px;

    border: 1px solid #dce3df;
    border-radius: 6px;

    background: #ffffff;

    color: #69766f;

    font-size: 10px;

    outline: none;
    cursor: pointer;
}

.filter-select:focus {
    border-color: #398565;
}


/* =========================================
   FILTER TANGGAL DROPDOWN
========================================= */

.date-filter {
    position: relative;
    min-width: 0;
}

.date-filter summary {
    display: flex;
    align-items: center;
    justify-content: space-between;

    height: 27px;

    padding: 0 9px;

    border: 1px solid #dce3df;
    border-radius: 6px;

    background: #ffffff;

    color: #69766f;

    font-size: 10px;

    cursor: pointer;
    list-style: none;
}

.date-filter summary::-webkit-details-marker {
    display: none;
}

.date-filter summary::after {
    content: "⌄";
    font-size: 13px;
}

.date-filter[open] summary {
    border-color: #398565;
}

.date-popover {
    position: absolute;

    top: 34px;
    left: 0;

    z-index: 30;

    width: 220px;

    padding: 13px;

    background: #ffffff;

    border: 1px solid #e0e7e2;
    border-radius: 7px;

    box-shadow: 0 5px 20px rgba(0,0,0,.10);
}

.date-popover label {
    display: block;

    margin-bottom: 6px;

    color: #65746b;

    font-size: 10px;
    font-weight: 600;
}

.date-popover input {
    width: 100%;
    height: 30px;

    margin-bottom: 11px;

    padding: 0 8px;

    border: 1px solid #dce3df;
    border-radius: 5px;

    font-size: 10px;
    color: #34463b;
}

.date-apply {
    width: 100%;
    height: 29px;

    border: none;
    border-radius: 5px;

    background: #17634e;
    color: #ffffff;

    font-size: 10px;
    font-weight: 600;

    cursor: pointer;
}


/* =========================================
   RESET FILTER
========================================= */

.filter-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 0 5px;

    color: #849087;

    font-size: 10px;
    white-space: nowrap;
}

.filter-reset:hover {
    color: #17634e;
}


/* =========================================
   TABEL
========================================= */

.table-responsive {
    width: 100%;

    overflow-x: auto;

    padding: 0 10px;
}

.audit-table {
    width: 100%;
    min-width: 650px;

    border-collapse: collapse;

    text-align: left;
}

.audit-table thead th {
    padding: 8px 5px;

    border-bottom: 1px solid #e6ebe7;

    color: #718078;

    font-size: 9px;
    font-weight: 600;

    white-space: nowrap;
}

.audit-table tbody td {
    padding: 8px 5px;

    border-bottom: 1px solid #edf0ed;

    color: #37483e;

    font-size: 9px;

    vertical-align: middle;
}

.audit-table tbody tr:hover {
    background: #fafcfb;
}

.audit-table tbody tr:last-child td {
    border-bottom: none;
}


/* =========================================
   KOLOM TABEL
========================================= */

.col-time {
    width: 95px;
    white-space: nowrap;
}

.col-user {
    width: 95px;
    white-space: nowrap;
}

.col-action {
    width: 70px;
}

.col-module {
    width: 85px;
}

.col-description {
    min-width: 180px;
}


/* =========================================
   BADGE AKSI
========================================= */

.action-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-height: 17px;

    padding: 2px 8px;

    border-radius: 10px;

    font-size: 9px;
    font-weight: 600;

    white-space: nowrap;
}

.badge-create,
.badge-login {
    background: #e0f2e7;
    color: #27774b;
}

.badge-update {
    background: #fff1d5;
    color: #9a680c;
}

.badge-delete,
.badge-failed {
    background: #fbe4e3;
    color: #bd3c35;
}

.badge-logout {
    background: #e9eeeb;
    color: #66756c;
}

.badge-reset {
    background: #fff0ce;
    color: #93620b;
}

.badge-export {
    background: #e2edfb;
    color: #356aa8;
}

.badge-default {
    background: #edf1ed;
    color: #66756c;
}


/* =========================================
   PENGGUNA
========================================= */

.user-name {
    color: #35463c;
    font-weight: 500;
}


/* =========================================
   KETERANGAN DAN DETAIL
========================================= */

.description-button {
    display: block;

    width: 100%;

    padding: 0;

    border: none;
    background: transparent;

    color: #536158;

    font-size: 9px;
    text-align: left;

    line-height: 1.5;

    cursor: pointer;
}

.description-button:hover {
    color: #17634e;
    text-decoration: underline;
}

.empty-state {
    padding: 40px 15px !important;

    color: #87938b !important;

    text-align: center;
}

.empty-state strong {
    display: block;

    margin-bottom: 5px;

    color: #53645a;

    font-size: 12px;
}

.empty-state span {
    font-size: 10px;
}


/* =========================================
   MODAL DETAIL
========================================= */

.detail-dialog {
    width: min(620px, calc(100% - 30px));
    max-height: 85vh;

    margin: auto;
    padding: 0;

    border: none;
    border-radius: 9px;

    background: #ffffff;

    box-shadow: 0 12px 40px rgba(0,0,0,.20);
}

.detail-dialog::backdrop {
    background: rgba(20,35,27,.50);
}

.detail-inner {
    max-height: 85vh;
    padding: 22px;

    overflow-y: auto;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    padding-bottom: 13px;
    margin-bottom: 15px;

    border-bottom: 1px solid #e7ece8;
}

.detail-header h3 {
    color: #263b32;
    font-size: 16px;
}

.detail-close {
    width: 29px;
    height: 29px;

    border: none;
    border-radius: 5px;

    background: #edf1ed;

    color: #526258;
    font-size: 18px;

    cursor: pointer;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;

    gap: 10px;
}

.detail-item {
    padding: 11px;

    background: #f6f8f6;

    border: 1px solid #e8ede9;
    border-radius: 5px;
}

.detail-item label {
    display: block;

    margin-bottom: 5px;

    color: #829087;
    font-size: 9px;
}

.detail-item p {
    color: #34463b;
    font-size: 11px;

    overflow-wrap: anywhere;
}

.detail-section {
    margin-top: 16px;
}

.detail-section h4 {
    margin-bottom: 7px;

    color: #34463b;
    font-size: 11px;
}

.detail-section pre {
    padding: 12px;

    background: #f5f7f5;

    border: 1px solid #e5ebe6;
    border-radius: 5px;

    color: #435249;

    font-family: Consolas, monospace;
    font-size: 10px;

    line-height: 1.6;

    white-space: pre-wrap;
    overflow-wrap: anywhere;

    max-height: 200px;
    overflow-y: auto;
}


/* =========================================
   PAGINATION
========================================= */

.pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 10px;

    padding: 10px;

    border-top: 1px solid #edf0ed;
}

.pagination-info {
    color: #859189;
    font-size: 9px;
}

.pagination-actions {
    display: flex;
    align-items: center;
    gap: 4px;
}

.pagination-actions a,
.pagination-actions span {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 22px;
    height: 22px;

    padding: 0 6px;

    border-radius: 4px;

    color: #4f5f55;

    font-size: 10px;
}

.pagination-actions a:hover {
    background: #edf4ef;
}

.pagination-actions .current {
    background: #17634e;
    color: #ffffff;
}

.pagination-actions .disabled {
    color: #b0bab3;
}

.pagination-actions .ellipsis {
    color: #849087;
}


/* =========================================
   CATATAN FOOTER
========================================= */

.audit-note {
    margin-top: 10px;

    color: #859189;

    font-size: 9px;
}


/* =========================================
   RESPONSIVE TABLET
========================================= */

@media(max-width: 900px) {

    .filter-bar {
        grid-template-columns:
            minmax(130px, 1.4fr)
            repeat(2, minmax(100px, 1fr));
    }

}


/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media(max-width: 640px) {

    .audit-page {
        padding: 15px 12px 22px;
    }

    .audit-heading {
        align-items: flex-start;
    }

    .audit-heading h2 {
        font-size: 17px;
    }

    .btn-export {
        height: 31px;
        padding: 0 9px;
        font-size: 10px;
    }

    .audit-tabs {
        gap: 13px;
    }

    .audit-tab {
        font-size: 10px;
    }

    .filter-bar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .search-control {
        grid-column: 1 / -1;
    }

    .filter-reset {
        justify-content: flex-start;
    }

    .pagination-wrap {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }

}

@media(max-width: 380px) {

    .audit-heading {
        flex-wrap: wrap;
    }

    .filter-bar {
        grid-template-columns: 1fr;
    }

    .search-control {
        grid-column: auto;
    }

    .audit-tabs {
        gap: 8px;
    }

}

</style>
@endpush


@section('content')

@php

    $isAudit = $tab === 'audit_trail';

    $actionLabels = [
        'create' => 'Tambah',
        'update' => 'Ubah',
        'delete' => 'Hapus',

        'login' => 'Login',
        'logout' => 'Logout',

        'request_password_reset' => 'Reset Pass',
        'reset_password' => 'Reset Pass',

        'failed_login' => 'Gagal Login',
        'export' => 'Ekspor',
    ];

    $actionClasses = [
        'create' => 'badge-create',
        'update' => 'badge-update',
        'delete' => 'badge-delete',

        'login' => 'badge-login',
        'logout' => 'badge-logout',

        'request_password_reset' => 'badge-reset',
        'reset_password' => 'badge-reset',

        'failed_login' => 'badge-failed',
        'export' => 'badge-export',
    ];

    $specialActions = [
        'login',
        'logout',
        'request_password_reset',
        'reset_password',
        'failed_login',
        'export',
    ];

    $from = request('from');
    $to = request('to');

    $dateLabel = ($from || $to)
        ? 'Rentang tanggal'
        : 'Semua tanggal';

@endphp


<div class="audit-page">


    {{-- =====================================
         JUDUL DAN EXPORT
    ====================================== --}}

    <div class="audit-heading">

        <h2>History & Audit</h2>

        <a
            href="{{ route(
                'admin.history-audit.export',
                request()->except('page')
            ) }}"
            class="btn-export"
        >

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 3v12"/>
                <path d="m7 10 5 5 5-5"/>
                <path d="M4 17v3h16v-3"/>

            </svg>

            Unduh log

        </a>

    </div>


    {{-- =====================================
         TAB AUDIT TRAIL DAN LOG AKTIVITAS
    ====================================== --}}

    <div class="audit-tabs">

        <a
            href="{{ route(
                'admin.history-audit',
                array_merge(
                    request()->except(['page', 'tab', 'action']),
                    ['tab' => 'audit_trail']
                )
            ) }}"
            class="audit-tab {{ $isAudit ? 'active' : '' }}"
        >

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>

            </svg>

            Audit Trail

            <span class="tab-count">
                {{ number_format($counts['audit_trail'] ?? 0, 0, ',', '.') }}
            </span>

        </a>


        <a
            href="{{ route(
                'admin.history-audit',
                array_merge(
                    request()->except(['page', 'tab', 'action']),
                    ['tab' => 'activity_log']
                )
            ) }}"
            class="audit-tab {{ !$isAudit ? 'active' : '' }}"
        >

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M4 12h4l3-7 4 14 3-7h2"/>

            </svg>

            Log Aktivitas

            <span class="tab-count">
                {{ number_format($counts['activity_log'] ?? 0, 0, ',', '.') }}
            </span>

        </a>

    </div>


    {{-- =====================================
         KARTU UTAMA
    ====================================== --}}

    <div class="audit-card">


        {{-- FILTER BAR --}}

        <form
            method="GET"
            action="{{ route('admin.history-audit') }}"
            class="filter-bar"
        >

            <input
                type="hidden"
                name="tab"
                value="{{ $tab }}"
            >


            {{-- SEARCH --}}

            <label class="search-control">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">

                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>

                </svg>

                <input
                    type="search"
                    name="q"
                    placeholder="Cari pengguna..."
                    value="{{ request('q') }}"
                >

            </label>


            {{-- FILTER TANGGAL --}}

            <details class="date-filter">

                <summary>
                    {{ $dateLabel }}
                </summary>

                <div class="date-popover">

                    <label for="filter-from">
                        Dari tanggal
                    </label>

                    <input
                        type="date"
                        name="from"
                        id="filter-from"
                        value="{{ request('from') }}"
                    >


                    <label for="filter-to">
                        Sampai tanggal
                    </label>

                    <input
                        type="date"
                        name="to"
                        id="filter-to"
                        value="{{ request('to') }}"
                    >


                    <button
                        type="submit"
                        class="date-apply"
                    >
                        Terapkan tanggal
                    </button>

                </div>

            </details>


            {{-- FILTER AKSI --}}

            <select
                name="action"
                class="filter-select"
                onchange="this.form.submit()"
            >

                <option value="">
                    Semua aksi
                </option>


                @if ($isAudit)

                    <option value="create"
                        {{ request('action') === 'create' ? 'selected' : '' }}>
                        Tambah
                    </option>

                    <option value="update"
                        {{ request('action') === 'update' ? 'selected' : '' }}>
                        Ubah
                    </option>

                    <option value="delete"
                        {{ request('action') === 'delete' ? 'selected' : '' }}>
                        Hapus
                    </option>

                @else

                    <option value="login"
                        {{ request('action') === 'login' ? 'selected' : '' }}>
                        Login
                    </option>

                    <option value="logout"
                        {{ request('action') === 'logout' ? 'selected' : '' }}>
                        Logout
                    </option>

                    <option value="request_password_reset"
                        {{ request('action') === 'request_password_reset' ? 'selected' : '' }}>
                        Reset Password
                    </option>

                    <option value="reset_password"
                        {{ request('action') === 'reset_password' ? 'selected' : '' }}>
                        Reset Password Berhasil
                    </option>

                @endif

            </select>


            {{-- FILTER MODUL --}}

            <select
                name="module"
                class="filter-select"
                onchange="this.form.submit()"
            >

                <option value="">
                    Semua modul
                </option>

                @foreach ($modules as $key => $label)

                    <option
                        value="{{ $key }}"
                        {{ request('module') === $key ? 'selected' : '' }}
                    >
                        {{ $label }}
                    </option>

                @endforeach

            </select>


            {{-- RESET --}}

            <a
                href="{{ route(
                    'admin.history-audit',
                    ['tab' => $tab]
                ) }}"
                class="filter-reset"
            >
                Reset
            </a>

        </form>


        {{-- =====================================
             TABEL LOG
        ====================================== --}}

        <div class="table-responsive">

            <table class="audit-table">

                <thead>

                    <tr>

                        <th class="col-time">
                            Waktu
                        </th>

                        <th class="col-user">
                            Pengguna
                        </th>

                        <th class="col-action">
                            Aksi
                        </th>

                        <th class="col-module">
                            Modul
                        </th>

                        <th class="col-description">
                            Keterangan
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($logs as $log)

                        @php

                            $action = $log->action;

                            $actionKey = in_array(
                                $action,
                                $specialActions,
                                true
                            )
                                ? $action
                                : \Illuminate\Support\Str::before(
                                    $action,
                                    '_'
                                );

                            $actionLabel = $actionLabels[$actionKey]
                                ?? ucfirst(str_replace('_', ' ', $action));

                            $actionClass = $actionClasses[$actionKey]
                                ?? 'badge-default';

                            // Label Akses mengikuti desain referensi
                            $moduleLabel = $log->module === 'auth'
                                ? 'Akses'
                                : ($modules[$log->module] ?? $log->module);

                        @endphp


                        <tr>


                            {{-- WAKTU --}}

                            <td class="col-time">

                                @if ($log->created_at)

                                    {{ $log->created_at
                                        ->locale('id')
                                        ->translatedFormat('d M Y H.i') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- PENGGUNA --}}

                            <td class="col-user">

                                <span class="user-name">
                                    {{ $log->user_name ?? '—' }}
                                </span>

                            </td>


                            {{-- AKSI --}}

                            <td class="col-action">

                                <span class="action-badge {{ $actionClass }}">
                                    {{ $actionLabel }}
                                </span>

                            </td>


                            {{-- MODUL --}}

                            <td class="col-module">
                                {{ $moduleLabel }}
                            </td>


                            {{-- KETERANGAN + DETAIL --}}

                            <td class="col-description">

                                <button
                                    type="button"
                                    class="description-button"
                                    title="Klik untuk melihat detail"
                                    onclick="document.getElementById('audit-detail-{{ $log->id }}').showModal()"
                                >
                                    {{ $log->description ?: '-' }}
                                </button>


                                {{-- MODAL DETAIL --}}

                                <dialog
                                    id="audit-detail-{{ $log->id }}"
                                    class="detail-dialog"
                                >

                                    <div class="detail-inner">


                                        <div class="detail-header">

                                            <h3>
                                                Detail Log #{{ $log->id }}
                                            </h3>

                                            <form method="dialog">

                                                <button
                                                    class="detail-close"
                                                    aria-label="Tutup"
                                                >
                                                    &times;
                                                </button>

                                            </form>

                                        </div>


                                        {{-- INFORMASI UMUM --}}

                                        <div class="detail-grid">


                                            <div class="detail-item">

                                                <label>Pengguna</label>

                                                <p>
                                                    {{ $log->user_name ?? '-' }}
                                                </p>

                                            </div>


                                            <div class="detail-item">

                                                <label>Waktu</label>

                                                <p>
                                                    {{ optional($log->created_at)
                                                        ->locale('id')
                                                        ->translatedFormat('d M Y H.i.s') }}
                                                </p>

                                            </div>


                                            <div class="detail-item">

                                                <label>Modul</label>

                                                <p>
                                                    {{ $moduleLabel }}
                                                </p>

                                            </div>


                                            <div class="detail-item">

                                                <label>Aksi</label>

                                                <p>
                                                    {{ $actionLabel }}
                                                </p>

                                            </div>


                                            <div class="detail-item">

                                                <label>IP Address</label>

                                                <p>
                                                    {{ data_get($log->metadata, 'ip', '-') }}
                                                </p>

                                            </div>


                                            <div class="detail-item">

                                                <label>ID Data</label>

                                                <p>
                                                    {{ $log->model_id ?? '-' }}
                                                </p>

                                            </div>


                                        </div>


                                        {{-- BEFORE --}}

                                        @if (data_get($log->metadata, 'before') !== null)

                                            <div class="detail-section">

                                                <h4>
                                                    Data Sebelum Perubahan
                                                </h4>

                                                <pre>{{ json_encode(
                                                    data_get($log->metadata, 'before'),
                                                    JSON_PRETTY_PRINT |
                                                    JSON_UNESCAPED_UNICODE |
                                                    JSON_UNESCAPED_SLASHES
                                                ) }}</pre>

                                            </div>

                                        @endif


                                        {{-- AFTER --}}

                                        @if (data_get($log->metadata, 'after') !== null)

                                            <div class="detail-section">

                                                <h4>
                                                    Data Setelah Perubahan
                                                </h4>

                                                <pre>{{ json_encode(
                                                    data_get($log->metadata, 'after'),
                                                    JSON_PRETTY_PRINT |
                                                    JSON_UNESCAPED_UNICODE |
                                                    JSON_UNESCAPED_SLASHES
                                                ) }}</pre>

                                            </div>

                                        @endif


                                        {{-- USER AGENT --}}

                                        <div class="detail-section">

                                            <h4>
                                                Informasi Browser / Perangkat
                                            </h4>

                                            <pre>{{ data_get($log->metadata, 'user_agent', '-') }}</pre>

                                        </div>


                                        {{-- METADATA LENGKAP --}}

                                        <details class="detail-section">

                                            <summary>
                                                Lihat Metadata Lengkap
                                            </summary>

                                            <pre>{{ json_encode(
                                                $log->metadata ?? [],
                                                JSON_PRETTY_PRINT |
                                                JSON_UNESCAPED_UNICODE |
                                                JSON_UNESCAPED_SLASHES
                                            ) }}</pre>

                                        </details>


                                    </div>

                                </dialog>

                            </td>


                        </tr>


                    @empty

                        <tr>

                            <td colspan="5" class="empty-state">

                                <strong>
                                    Belum ada data log.
                                </strong>

                                <span>
                                    Data akan muncul setelah terdapat aktivitas
                                    yang tercatat di sistem.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================
             PAGINATION
        ====================================== --}}

        <div class="pagination-wrap">


            <div class="pagination-info">

                Menampilkan

                {{ $logs->firstItem() ?? 0 }}

                –

                {{ $logs->lastItem() ?? 0 }}

                dari

                {{ $logs->total() }}

                data

            </div>


            @if ($logs->lastPage() > 1)

                @php

                    $currentPage = $logs->currentPage();

                    $lastPage = $logs->lastPage();

                    if ($lastPage <= 5) {

                        $pageNumbers = range(1, $lastPage);

                    } elseif ($currentPage <= 3) {

                        $pageNumbers = [1, 2, 3, $lastPage];

                    } elseif ($currentPage >= $lastPage - 2) {

                        $pageNumbers = [
                            1,
                            $lastPage - 2,
                            $lastPage - 1,
                            $lastPage
                        ];

                    } else {

                        $pageNumbers = [
                            1,
                            $currentPage - 1,
                            $currentPage,
                            $currentPage + 1,
                            $lastPage
                        ];

                    }

                @endphp


                <div class="pagination-actions">


                    {{-- PREVIOUS --}}

                    @if ($logs->onFirstPage())

                        <span class="disabled">
                            ‹
                        </span>

                    @else

                        <a href="{{ $logs->previousPageUrl() }}">
                            ‹
                        </a>

                    @endif


                    {{-- NOMOR HALAMAN --}}

                    @foreach ($pageNumbers as $index => $page)

                        @if (
                            $index > 0 &&
                            $page > $pageNumbers[$index - 1] + 1
                        )

                            <span class="ellipsis">
                                ...
                            </span>

                        @endif


                        @if ($page == $currentPage)

                            <span class="current">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $logs->url($page) }}">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    {{-- NEXT --}}

                    @if ($logs->hasMorePages())

                        <a href="{{ $logs->nextPageUrl() }}">
                            ›
                        </a>

                    @else

                        <span class="disabled">
                            ›
                        </span>

                    @endif


                </div>

            @endif


        </div>


    </div>



</div>

@endsection
