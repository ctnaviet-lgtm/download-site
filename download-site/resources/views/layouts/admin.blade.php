<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - FreeDownload')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sidebar: #1B2838; --sidebar-hover: #2D4A5F; --accent: #6C5CE7; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
        
        /* Sidebar */
        .sidebar { position: fixed; top: 0; left: 0; width: 240px; height: 100vh; background: var(--sidebar); color: #fff; z-index: 100; padding-top: 0; overflow-y: auto; }
        .sidebar .logo { padding: 20px; font-size: 1.2rem; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .logo i { color: var(--accent); margin-right: 8px; }
        .sidebar a { display: block; padding: 12px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.95rem; transition: all 0.2s; }
        .sidebar a:hover, .sidebar a.active { background: var(--sidebar-hover); color: #fff; }
        .sidebar a i { width: 20px; margin-right: 10px; text-align: center; }
        
        /* Main */
        .main { margin-left: 240px; padding: 20px 30px; }
        
        /* Stat cards */
        .stat-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .stat-card h3 { font-size: 1.8rem; font-weight: 800; }
        .stat-card p { color: #888; margin: 0; font-size: 0.85rem; }
        .stat-card .icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        
        .table-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-download"></i>FreeDownload</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="fas fa-folder"></i> Danh mục
        </a>
        <a href="{{ route('admin.downloads') }}" class="{{ request()->routeIs('admin.downloads*') ? 'active' : '' }}">
            <i class="fas fa-box"></i> Downloads
        </a>
        <a href="{{ route('admin.articles') }}" class="{{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i> Bài viết
        </a>
        <a href="{{ route('home') }}" target="_blank">
            <i class="fas fa-external-link-alt"></i> Xem site
        </a>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 10px 20px;">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-decoration-none w-100 text-start" style="padding: 12px 20px; color: rgba(255,255,255,0.7);">
                <i class="fas fa-sign-out-alt"></i> Đăng xuất
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" style="border-radius:10px;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
