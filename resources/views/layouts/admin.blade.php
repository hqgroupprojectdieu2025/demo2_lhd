<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HQ Admin')</title>

    @stack('styles')

    <style>
        :root {
            --admin-bg: #0f172a;         /* dark navy */
            --admin-surface: #111827;    /* panel */
            --admin-muted: #6b7280;      /* gray */
            --admin-primary: #7c3aed;    /* purple */
            --admin-accent: #22c55e;     /* green */
        }

        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial;
            background: #0b1020;
            color: #e5e7eb;
        }

        .admin-shell { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        @media (max-width: 1024px) { .admin-shell { grid-template-columns: 84px 1fr; } .brand-text, .nav-text { display: none; } }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, var(--admin-bg), #0b1220);
            border-right: 1px solid rgba(255,255,255,0.06);
            position: relative;
            padding: 18px 14px;
        }
        .brand { display: flex; align-items: center; gap: 10px; padding: 8px 10px; margin-bottom: 18px; }
        .brand-badge { width: 36px; height: 36px; border-radius: 8px; background: radial-gradient(circle at 30% 30%, #fff, #fef3c7 40%, #f59e0b 100%); box-shadow: 0 0 30px rgba(245, 158, 11, .35); }
        .brand-text { font-weight: 800; letter-spacing: .3px; }

        .nav { display: grid; gap: 6px; }
        .nav a { display: flex; align-items: center; gap: 12px; color: #cbd5e1; text-decoration: none; padding: 10px 12px; border-radius: 10px; }
        .nav a:hover, .nav a.active { background: rgba(124, 58, 237, .12); color: #ffffff; }
        .nav .dot { width: 8px; height: 8px; border-radius: 999px; background: var(--admin-primary); opacity: .8; }

        /* Header */
        .header { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #0e1528; border-bottom: 1px solid rgba(255,255,255,0.06); position: sticky; top: 0; z-index: 20; }
        .search { flex: 1; max-width: 520px; }
        .search input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.08); background: #0f1a34; color: #e5e7eb; }
        .user { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 34px; height: 34px; border-radius: 999px; background: linear-gradient(135deg, #7c3aed, #22c55e); }

        /* Content */
        .content { padding: 22px; background: linear-gradient(180deg, #0d1428, #0b1020); min-height: calc(100vh - 60px); }
        .content-inner { background: #0f172a; border: 1px solid rgba(255,255,255,0.06); border-radius: 14px; padding: 22px; }

        .btn-primary { background: var(--admin-primary); color: #fff; border: 0; border-radius: 10px; padding: 10px 14px; font-weight: 600; cursor: pointer; }
        .btn-outline { background: transparent; color: #cbd5e1; border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 10px 14px; }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-badge"></div>
                <div class="brand-text">HQ Admin</div>
            </div>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="dot"></span>
                    <span class="nav-text">Bảng điều khiển</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="dot"></span>
                    <span class="nav-text">Người dùng</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <span class="dot"></span>
                    <span class="nav-text">Cài đặt</span>
                </a>
            </nav>
        </aside>

        <div>
            <header class="header">
                <div class="search">
                    <input type="text" placeholder="Tìm kiếm...">
                </div>
                <div class="user">
                    <button class="btn-outline" onclick="document.getElementById('logout-form').submit()">Đăng xuất</button>
                    <div class="avatar"></div>
                </div>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
            </header>

            <main class="content">
                <div class="content-inner">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
<!-- Admin layout ends -->
</html>


