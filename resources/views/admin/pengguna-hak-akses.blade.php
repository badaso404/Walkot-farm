
@extends('admin.layouts.app')

@section('page-title', 'Pengguna & Hak Akses | Walkot Farm')

@section('header-title')
    Selamat datang, {{ auth()->user()->name ?? 'Admin Panen' }}
@endsection

@section('content')

<style>
/* =========================================
   HALAMAN PENGGUNA & HAK AKSES
   Header dan Sidebar menggunakan Layout Utama
========================================= */

.users-page {
    --green: #17634f;
    --green-dark: #174e3c;
    --background: #f2f4f3;
    --white: #ffffff;
    --text: #26332e;
    --muted: #7d8983;
    --border: #e8ece9;

    width: 100%;
    min-height: 100%;
    padding: clamp(16px, 1.8vw, 30px);

    font-family: 'Segoe UI', Arial, sans-serif;
    color: var(--text);
    background: #f5f7f5;
}

.users-page * {
    box-sizing: border-box;
}

.users-page button,
.users-page input,
.users-page select {
    font: inherit;
}

.users-page button {
    cursor: pointer;
}

.users-page a {
    text-decoration: none;
    color: inherit;
}


/* =========================================
   JUDUL HALAMAN
========================================= */

.users-page .page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.users-page .page-heading h1 {
    font-size: clamp(17px, 1.15vw, 21px);
    font-weight: 700;
    color: #26332e;
}

.users-page .primary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    background: var(--green);
    color: white;

    border: none;
    border-radius: 6px;

    padding: 10px 14px;

    font-size: 11px;
    font-weight: 600;

    transition: .2s;
    white-space: nowrap;
}

.users-page .primary-button:hover {
    background: var(--green-dark);
}

.users-page .primary-button:focus-visible,
.users-page .action-button:focus-visible {
    outline: 2px solid #398565;
    outline-offset: 3px;
}


/* =========================================
   CARD
========================================= */

.users-page .card {
    width: 100%;

    background: white;

    border: 1px solid #edf0ee;
    border-radius: 9px;

    padding: 14px;

    margin-bottom: 15px;

    box-shadow: 0 2px 9px rgba(0,0,0,.025);
}

.users-page .card h2 {
    font-size: 13px;
    font-weight: 700;
    color: #26332e;

    margin-bottom: 12px;
}


/* =========================================
   TABEL
========================================= */

.users-page .table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.users-page table {
    width: 100%;
    max-width: 1100px;
    border-collapse: collapse;
    text-align: left;
}

.users-page .users-table {
    min-width: 680px;
}

.users-page .access-table {
    min-width: 520px;
}

.users-page th {
    color: #69766f;
    font-size: 10px;
    font-weight: 600;

    padding: 10px 8px;

    border-bottom: 1px solid #dce3df;
    white-space: nowrap;
}

.users-page td {
    font-size: 11px;
    padding: 11px 8px;

    border-bottom: 1px solid #edf0ee;
    white-space: nowrap;
    color: #35443c;
}

.users-page tbody tr:hover {
    background: #f8faf9;
}

.users-page tbody tr:last-child td {
    border-bottom: none;
}

.users-page .user-name {
    font-weight: 600;
}


/* =========================================
   ROLE DAN STATUS
========================================= */

.users-page .badge {
    display: inline-block;
    padding: 4px 9px;

    border-radius: 12px;

    font-size: 9px;
    font-weight: 600;
}

.users-page .role-super {
    background: #dff3e8;
    color: #176d43;
}

.users-page .role-admin {
    background: #fff0c9;
    color: #806019;
}

.users-page .role-petugas {
    background: #e9eeeb;
    color: #66736c;
}

.users-page .status-active {
    background: #dff3e8;
    color: #176d43;
}

.users-page .status-inactive {
    background: #fbe4e3;
    color: #a43a3a;
}


/* =========================================
   TOMBOL AKSI
========================================= */

.users-page .actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.users-page .action-button {
    background: transparent;
    border: none;

    padding: 3px 0;

    color: var(--green);

    font-size: 10px;
    font-weight: 600;
}

.users-page .action-button.danger {
    color: #a43a3a;
}

.users-page .action-button:hover {
    text-decoration: underline;
}


/* =========================================
   HAK AKSES
========================================= */

.users-page .access-table th:first-child {
    width: 38%;
}

.users-page .access-table th:not(:first-child) {
    width: 20%;
}

.users-page .permission {
    width: 16px;
    height: 16px;

    accent-color: var(--green);
    vertical-align: middle;

    cursor: pointer;
}

.users-page .demo-note {
    font-size: 10px;
    color: var(--muted);

    margin-top: 11px;
    line-height: 1.5;
}


/* =========================================
   MODAL TAMBAH / UBAH
========================================= */

.users-page .modal {
    position: fixed;
    inset: 0;

    background: rgba(0,0,0,.4);

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 16px;

    z-index: 1200;
}

.users-page .modal[hidden] {
    display: none !important;
}

.users-page .modal-card {
    width: 100%;
    max-width: 420px;

    max-height: 90vh;
    overflow-y: auto;

    background: white;

    padding: 22px;

    border-radius: 10px;

    box-shadow: 0 8px 30px rgba(0,0,0,.12);
}

.users-page .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-bottom: 17px;
}

.users-page .modal-header h2 {
    font-size: 17px;
    margin: 0;
}

.users-page .close-button {
    background: transparent;
    border: none;

    font-size: 24px;
    color: #69766f;
}

.users-page .field {
    display: flex;
    flex-direction: column;
    gap: 6px;

    margin-bottom: 13px;

    font-size: 12px;
    font-weight: 500;
}

.users-page .field input,
.users-page .field select {
    width: 100%;
    padding: 10px;

    border: 1px solid #d9dfdb;
    border-radius: 6px;

    color: var(--text);
    background: white;

    outline: none;
}

.users-page .field input:focus,
.users-page .field select:focus {
    border-color: var(--green);
}

.users-page .modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;

    margin-top: 18px;
}

.users-page .secondary-button {
    background: white;

    border: 1px solid #d9dfdb;
    color: var(--text);

    border-radius: 6px;

    padding: 9px 13px;

    font-size: 11px;
}


/* =========================================
   RESPONSIVE TABLET
========================================= */

@media (max-width: 900px) {
    .users-page {
        padding: 18px 14px;
    }
}


/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media (max-width: 640px) {
    .users-page {
        padding: 15px 12px 24px;
    }

    .users-page .page-heading {
        align-items: flex-start;
    }

    .users-page .page-heading h1 {
        font-size: 16px;
    }

    .users-page .primary-button {
        padding: 8px 10px;
        font-size: 10px;
    }

    .users-page .card {
        padding: 11px;
    }

    .users-page .card h2 {
        font-size: 12px;
    }

    .users-page .table-wrapper {
        margin-right: -2px;
    }

    .users-page .modal-card {
        padding: 17px;
    }
}

@media (max-width: 380px) {
    .users-page .page-heading {
        flex-wrap: wrap;
    }

    .users-page .page-heading h1 {
        width: 100%;
    }
}
</style>


<div class="users-page">

    {{-- =====================================
         JUDUL HALAMAN
    ====================================== --}}

    <div class="page-heading">

        <h1>Pengguna & Hak Akses</h1>

        <button
            type="button"
            class="primary-button"
            id="addUser">

            + Tambah pengguna

        </button>

    </div>


    {{-- =====================================
         DAFTAR PENGGUNA
    ====================================== --}}

    <section class="card">

        <h2>Daftar pengguna</h2>

        <div class="table-wrapper">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Terakhir masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="userRows">
                    {{-- Data ditampilkan melalui JavaScript --}}
                </tbody>

            </table>

        </div>

    </section>


    {{-- =====================================
         HAK AKSES PER PERAN
    ====================================== --}}

    <section class="card">

        <h2>Hak akses per peran</h2>

        <div class="table-wrapper">

            <table class="access-table">

                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Super Admin</th>
                        <th>Admin</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Dashboard</td>
                        <td><input type="checkbox" class="permission" aria-label="Dashboard Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Dashboard Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Dashboard Petugas" checked></td>
                    </tr>

                    <tr>
                        <td>Siap Panen</td>
                        <td><input type="checkbox" class="permission" aria-label="Siap Panen Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Siap Panen Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Siap Panen Petugas" checked></td>
                    </tr>

                    <tr>
                        <td>Katalog</td>
                        <td><input type="checkbox" class="permission" aria-label="Katalog Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Katalog Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Katalog Petugas"></td>
                    </tr>

                    <tr>
                        <td>Stok Penjualan</td>
                        <td><input type="checkbox" class="permission" aria-label="Stok Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Stok Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Stok Petugas"></td>
                    </tr>

                    <tr>
                        <td>History & Audit</td>
                        <td><input type="checkbox" class="permission" aria-label="History Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="History Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="History Petugas"></td>
                    </tr>

                    <tr>
                        <td>Pengguna & Hak Akses</td>
                        <td><input type="checkbox" class="permission" aria-label="Pengguna Super Admin" checked></td>
                        <td><input type="checkbox" class="permission" aria-label="Pengguna Admin"></td>
                        <td><input type="checkbox" class="permission" aria-label="Pengguna Petugas"></td>
                    </tr>

                </tbody>

            </table>

        </div>


    </section>


    {{-- =====================================
         MODAL TAMBAH / UBAH PENGGUNA
    ====================================== --}}

    <div class="modal" id="userModal" hidden>

        <div
            class="modal-card"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalTitle">

            <div class="modal-header">

                <h2 id="modalTitle">
                    Tambah pengguna
                </h2>

                <button
                    type="button"
                    class="close-button"
                    id="closeModal"
                    aria-label="Tutup">

                    &times;

                </button>

            </div>


            <form id="userForm">

                <label class="field">

                    Nama pengguna

                    <input
                        type="text"
                        id="userName"
                        placeholder="Masukkan nama pengguna"
                        required>

                </label>


                <label class="field">

                    Email

                    <input
                        type="email"
                        id="userEmail"
                        placeholder="Masukkan email"
                        required>

                </label>


                <label class="field">

                    Peran

                    <select id="userRole">

                        <option value="super_admin">Super Admin</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>

                    </select>

                </label>


                <label class="field">

                    Status

                    <select id="userStatus">

                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>

                    </select>

                </label>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="secondary-button"
                        id="cancelModal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="primary-button">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =====================================
     JAVASCRIPT
====================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // DATA CONTOH PENGGUNA
    // =====================================

    const users = [

        {
            name: 'Nama Super Admin',
            email: 'superadmin@contoh.id',
            role: 'super_admin',
            status: 'active',
            last: 'Hari ini 09.02'
        },

        {
            name: 'Nama Admin Panen',
            email: 'admin.panen@contoh.id',
            role: 'admin',
            status: 'active',
            last: 'Hari ini 08.55'
        },

        {
            name: 'Nama Petugas A',
            email: 'petugas.a@contoh.id',
            role: 'petugas',
            status: 'active',
            last: 'Kemarin 16.30'
        },

        {
            name: 'Nama Petugas B',
            email: 'petugas.b@contoh.id',
            role: 'petugas',
            status: 'inactive',
            last: '12 Des 2026'
        }

    ];


    const roles = {
        super_admin: 'Super Admin',
        admin: 'Admin',
        petugas: 'Petugas'
    };


    const roleClasses = {
        super_admin: 'role-super',
        admin: 'role-admin',
        petugas: 'role-petugas'
    };


    const byId = id => document.getElementById(id);

    const modal = byId('userModal');
    const form = byId('userForm');

    let editIndex = null;


    // =====================================
    // MENAMPILKAN DAFTAR PENGGUNA
    // =====================================

    function renderUsers() {

        const tbody = byId('userRows');

        tbody.replaceChildren();

        users.forEach((user, index) => {

            const row = document.createElement('tr');


            function cell(text, className = '') {

                const td = document.createElement('td');

                if (className) {

                    const span = document.createElement('span');

                    span.className = className;
                    span.textContent = text;

                    td.appendChild(span);

                } else {

                    td.textContent = text;

                }

                row.appendChild(td);

            }


            // Nama pengguna

            cell(user.name, 'user-name');


            // Email

            cell(user.email);


            // Peran

            cell(
                roles[user.role],
                'badge ' + roleClasses[user.role]
            );


            // Status

            cell(
                user.status === 'active' ? 'Aktif' : 'Nonaktif',
                'badge status-' + user.status
            );


            // Terakhir masuk

            cell(user.last);


            // Kolom aksi

            const td = document.createElement('td');

            const actions = document.createElement('div');

            actions.className = 'actions';


            // Tombol ubah

            const edit = document.createElement('button');

            edit.type = 'button';
            edit.className = 'action-button';
            edit.textContent = 'Ubah';

            edit.onclick = () => openModal(index);


            // Tombol aktifkan / nonaktifkan

            const toggle = document.createElement('button');

            toggle.type = 'button';

            toggle.className =
                'action-button' +
                (user.status === 'active' ? ' danger' : '');

            toggle.textContent =
                user.status === 'active'
                    ? 'Nonaktifkan'
                    : 'Aktifkan';


            toggle.onclick = () => {

                const confirmed = confirm(
                    toggle.textContent +
                    ' ' +
                    user.name +
                    ' (simulasi)?'
                );

                if (confirmed) {

                    user.status =
                        user.status === 'active'
                            ? 'inactive'
                            : 'active';

                    renderUsers();

                }

            };


            actions.appendChild(edit);
            actions.appendChild(toggle);

            td.appendChild(actions);
            row.appendChild(td);

            tbody.appendChild(row);

        });

    }


    // =====================================
    // MODAL TAMBAH / UBAH
    // =====================================

    function openModal(index = null) {

        editIndex = index;

        form.reset();

        byId('modalTitle').textContent =
            index === null
                ? 'Tambah pengguna'
                : 'Ubah pengguna';


        if (index !== null) {

            const user = users[index];

            byId('userName').value = user.name;
            byId('userEmail').value = user.email;
            byId('userRole').value = user.role;
            byId('userStatus').value = user.status;

        } else {

            byId('userRole').value = 'admin';
            byId('userStatus').value = 'active';

        }


        modal.hidden = false;

        byId('userName').focus();

    }


    // =====================================
    // MENUTUP MODAL
    // =====================================

    function closeModal() {

        modal.hidden = true;

        editIndex = null;

        form.reset();

    }


    byId('addUser').addEventListener('click', () => {
        openModal();
    });


    byId('closeModal').addEventListener('click', closeModal);

    byId('cancelModal').addEventListener('click', closeModal);


    modal.addEventListener('click', event => {

        if (event.target === modal) {
            closeModal();
        }

    });


    document.addEventListener('keydown', event => {

        if (event.key === 'Escape' && !modal.hidden) {
            closeModal();
        }

    });


    // =====================================
    // MENYIMPAN DATA PENGGUNA (SIMULASI)
    // =====================================

    form.addEventListener('submit', event => {

        event.preventDefault();


        const name = byId('userName').value.trim();
        const email = byId('userEmail').value.trim();

        const role = byId('userRole').value;
        const status = byId('userStatus').value;


        if (!name || !email) {

            alert('Nama dan email wajib diisi.');

            return;

        }


        // Validasi email duplikat

        const duplicateEmail = users.some((user, index) => {

            return (
                index !== editIndex &&
                user.email.toLowerCase() === email.toLowerCase()
            );

        });


        if (duplicateEmail) {

            alert('Email sudah digunakan.');

            return;

        }


        const data = {

            name: name,
            email: email,
            role: role,
            status: status,

            last: editIndex === null
                ? 'Belum pernah'
                : users[editIndex].last

        };


        if (editIndex === null) {

            users.push(data);

        } else {

            users[editIndex] = data;

        }


        renderUsers();

        closeModal();

    });


    // =====================================
    // TAMPILKAN DATA SAAT HALAMAN DIBUKA
    // =====================================

    renderUsers();

});
</script>

@endsection
