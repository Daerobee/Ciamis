<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Sistem Telur Ciamis')</title>
    <style>
        :root {
            --bg: #f8fafc;
            --panel: #ffffff;
            --sidebar: linear-gradient(180deg, #0f172a 0%, #111827 100%);
            --text: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
            --shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
            --radius: 20px;
            --sidebar-open: 270px;
            --sidebar-close: 78px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Inter, Arial, Helvetica, sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-open);
            background: var(--sidebar);
            color: white;
            padding: 14px 14px 18px;
            transition: width 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 52px;
            margin-bottom: 18px;
        }

        .toggle-btn {
            width: 50px;
            height: 50px;
            border: none;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-shrink: 0;
        }

        .toggle-btn span {
            width: 18px;
            height: 2px;
            background: #ffffff;
            border-radius: 99px;
            display: block;
        }

        .brand {
            overflow: hidden;
            transition: opacity 0.2s ease;
        }

        .brand small {
            display: inline-block;
            font-size: 11px;
            color: #cbd5e1;
            margin-bottom: 5px;
            background: rgba(255, 255, 255, 0.08);
            padding: 4px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .brand h2 {
            font-size: 22px;
            margin-bottom: 4px;
            white-space: nowrap;
        }

        .brand p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
            white-space: nowrap;
        }

        .menu-title {
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #94a3b8;
            margin: 10px 4px 12px;
            white-space: nowrap;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #e2e8f0;
            padding: 13px 14px;
            border-radius: 14px;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .menu a.active {
            background: #2563eb;
            color: #ffffff;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.35);
        }

        .menu-icon {
            width: 22px;
            min-width: 22px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.4px;
            opacity: 0.9;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .user-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.06);
            padding: 14px;
            border-radius: 16px;
            margin-bottom: 14px;
        }

        .user-box small {
            color: #94a3b8;
            display: block;
            margin-bottom: 6px;
        }

        .user-box strong {
            font-size: 14px;
            display: block;
            white-space: nowrap;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: var(--danger);
            color: white;
            padding: 13px;
            border-radius: 14px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .logout-btn:hover {
            background: var(--danger-dark);
        }

        .main-content {
            flex: 1;
            padding: 28px;
            transition: all 0.3s ease;
        }

        .topbar {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .topbar h1 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .topbar p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .topbar-tag {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .content-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }

        .section-title h2 {
            font-size: 20px;
        }

        .section-title p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        .btn-primary {
            display: inline-block;
            border: none;
            background: var(--primary);
            color: white;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .alert-success,
        .alert-error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            outline: none;
            font-size: 14px;
            background: #fff;
            transition: 0.2s ease;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: #f8fafc;
        }

        th,
        td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            color: #475569;
            font-weight: 700;
        }

        td {
            color: #0f172a;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 26px 12px;
        }

        .overlay {
            display: none;
        }

        .admin-wrapper.collapsed .sidebar {
            width: var(--sidebar-close);
            padding-left: 14px;
            padding-right: 14px;
        }

        .admin-wrapper.collapsed .brand,
        .admin-wrapper.collapsed .menu-title,
        .admin-wrapper.collapsed .menu-text,
        .admin-wrapper.collapsed .sidebar-bottom {
            display: none;
        }

        .admin-wrapper.collapsed .sidebar-header {
            justify-content: center;
            margin-bottom: 0;
        }

        .admin-wrapper.collapsed .menu a {
            justify-content: center;
        }

        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                height: 100vh;
                z-index: 1002;
                width: var(--sidebar-open);
            }

            .admin-wrapper.mobile-open .sidebar {
                left: 0;
            }

            .admin-wrapper.collapsed .sidebar {
                width: var(--sidebar-open);
            }

            .admin-wrapper.collapsed .brand,
            .admin-wrapper.collapsed .menu-title,
            .admin-wrapper.collapsed .menu-text,
            .admin-wrapper.collapsed .sidebar-bottom {
                display: block;
            }

            .admin-wrapper.collapsed .menu a {
                justify-content: flex-start;
            }

            .main-content {
                width: 100%;
                padding: 20px;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .overlay {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 1001;
            }

            .admin-wrapper.mobile-open .overlay {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper" id="adminWrapper">
        <div class="overlay" id="sidebarOverlay"></div>

        <aside class="sidebar">
            <div class="sidebar-header">
                <button class="toggle-btn" id="menuToggle" type="button" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <div class="brand">
                    <small>Admin Area</small>
                    <h2>Telur Ciamis</h2>
                    <p>Sistem pendataan dan penjualan telur ayam petelur berbasis web.</p>
                </div>
            </div>

            <div class="menu-title">Navigasi</div>

            <nav class="menu">
                <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">DB</span>
                    <span class="menu-text">Dashboard</span>
                </a>
                <a href="/admin/users" class="{{ request()->is('admin/users') ? 'active' : '' }}">
                    <span class="menu-icon">US</span>
                    <span class="menu-text">Data User</span>
                </a>
                <a href="/admin/productions" class="{{ request()->is('admin/productions') ? 'active' : '' }}">
                    <span class="menu-icon">PR</span>
                    <span class="menu-text">Produksi Telur</span>
                </a>
                <a href="/admin/stocks" class="{{ request()->is('admin/stocks') ? 'active' : '' }}">
                    <span class="menu-icon">ST</span>
                    <span class="menu-text">Stok Telur</span>
                </a>
                <a href="/admin/sales" class="{{ request()->is('admin/sales') ? 'active' : '' }}">
                    <span class="menu-icon">SL</span>
                    <span class="menu-text">Penjualan</span>
                </a>
                <a href="#">
                    <span class="menu-icon">RP</span>
                    <span class="menu-text">Laporan</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="user-box">
                    <small>Login sebagai</small>
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                </div>

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <script>
        const wrapper = document.getElementById('adminWrapper');
        const toggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        toggle.addEventListener('click', function () {
            if (window.innerWidth <= 992) {
                wrapper.classList.toggle('mobile-open');
            } else {
                wrapper.classList.toggle('collapsed');
            }
        });

        overlay.addEventListener('click', function () {
            wrapper.classList.remove('mobile-open');
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 992) {
                wrapper.classList.remove('mobile-open');
            }
        });
    </script>
</body>
</html>
