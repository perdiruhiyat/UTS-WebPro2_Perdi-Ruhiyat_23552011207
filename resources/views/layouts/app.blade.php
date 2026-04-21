<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiAkad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-light: #e8f0fe;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-hover: #1e293b;
            --sidebar-active: #1a56db;
            --sidebar-width: 240px;
            --topbar-height: 60px;
            --surface: #ffffff;
            --page-bg: #f1f5f9;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --radius: 10px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--page-bg);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            padding: 0 0 1rem;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 1.25rem;
            height: var(--topbar-height);
            border-bottom: 1px solid #1e293b;
            text-decoration: none;
        }

        .sidebar-brand .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand span {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #475569;
            padding: 0.75rem 0.5rem 0.4rem;
            margin-top: 0.5rem;
        }

        .nav-label:first-child {
            margin-top: 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.55rem 0.75rem;
            border-radius: 7px;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .sidebar-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #e2e8f0;
        }

        .sidebar-link.active {
            background: #1e3a5f;
            color: #60a5fa;
        }

        .sidebar-link.active i {
            color: #60a5fa;
        }

        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid #1e293b;
        }

        .user-block {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.6rem 0.75rem;
            border-radius: 7px;
            cursor: pointer;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            background: #1a56db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
            overflow: hidden;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            color: #e2e8f0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: #64748b;
        }

        /* ─── MAIN ─── */
        .main-wrap {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--topbar-height);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0.4rem 0.9rem;
            font-size: 13px;
            font-weight: 500;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #fff1f1;
            border-color: #fca5a5;
            color: #dc2626;
        }

        .page-content {
            flex: 1;
            padding: 1.75rem;
        }

        /* ─── BUTTONS ─── */
        .btn {
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 7px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: #1647c5;
            border-color: #1647c5;
        }

        /* ─── CARDS ─── */
        .card {
            border: 1px solid var(--border) !important;
            border-radius: var(--radius) !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
        }

        /* ─── TABLES ─── */
        .table th {
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom-width: 1px;
        }

        .table td {
            font-size: 13.5px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover td {
            background: #f8fafc;
        }

        /* ─── FORM ─── */
        .form-control,
        .form-select {
            font-size: 13.5px;
            border-radius: 7px;
            border-color: var(--border);
            font-family: inherit;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.12);
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 0.35rem;
        }

        /* ─── BADGE ─── */
        .badge {
            font-weight: 500;
            font-size: 11.5px;
        }

        /* ─── INPUT GROUP ─── */
        .input-group .btn-outline-primary {
            border-color: var(--border);
            color: var(--text-muted);
        }

        .input-group .btn-outline-primary:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* ─── MODALS ─── */
        .modal-content {
            border: 1px solid var(--border) !important;
            border-radius: var(--radius) !important;
        }

        /* ─── ALERTS ─── */
        .alert {
            font-size: 13.5px;
            border-radius: 8px;
        }

        /* ─── FOOTER ─── */
        .main-footer {
            padding: 1rem 1.75rem;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid var(--border);
            background: var(--surface);
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-wrap {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a class="sidebar-brand" href="/dashboard">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span>SiAkad</span>
        </a>

        <nav class="sidebar-nav">
            <span class="nav-label">Menu Utama</span>

            <a href="/dashboard" class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="/jurusan" class="sidebar-link {{ request()->is('jurusan*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> Jurusan
            </a>
            <a href="/mahasiswa" class="sidebar-link {{ request()->is('mahasiswa*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Mahasiswa
            </a>
            <a href="/matakuliah" class="sidebar-link {{ request()->is('matakuliah*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Matakuliah
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-block">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-wrap">
        <header class="topbar">
            <span class="page-title">
                @yield('page-title', 'Dashboard')
            </span>
            <div class="topbar-right">
                <button type="button" class="btn-logout" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </header>

        <main class="page-content">
            @yield('content')
        </main>

        <footer class="main-footer">
            &copy; {{ date('Y') }} SiAkad &mdash; Sistem Akademik. All rights reserved.
        </footer>
    </div>

    <!-- LOGOUT MODAL -->
    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div
                        style="width:48px;height:48px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="bi bi-box-arrow-right" style="font-size:20px;color:#dc2626;"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Konfirmasi Logout</h6>
                    <p class="text-muted mb-3" style="font-size:13px;">Yakin ingin keluar dari sistem?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <form action="/logout" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-danger">Ya, Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <div
                        style="width:48px;height:48px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="bi bi-trash" style="font-size:20px;color:#dc2626;"></i>
                    </div>
                    <h6 class="fw-semibold mb-1">Hapus Data</h6>
                    <p class="text-muted mb-3" style="font-size:13px;">Data yang dihapus tidak bisa dikembalikan.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
            document.getElementById('deleteForm').action = e.relatedTarget.getAttribute('data-url');
        });
    </script>
</body>

</html>