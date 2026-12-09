<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%); padding: 0 6%; height: 66px; display: flex; justify-content: space-between; align-items: center; color: #ffffff; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid rgba(255, 255, 255, 0.14); box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12); }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #ffffff; font-weight: 800; font-size: 17px; }
        .nav-brand img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; background: #ffffff; padding: 2px; }
        .nav-menu { display: flex; align-items: center; gap: 26px; }
        .nav-link { color: rgba(255, 255, 255, 0.85); text-decoration: none; font-size: 14.5px; font-weight: 600; padding: 8px 4px; border-bottom: 2px solid transparent; transition: all 0.2s; }
        .nav-link:hover, .nav-link.active { color: #ffffff; border-bottom-color: #ffffff; }
        .btn-login-nav { background: #ffffff; color: #1d4ed8; padding: 8px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 700; text-decoration: none; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); transition: transform 0.2s; }
        .btn-login-nav:hover { transform: translateY(-1px); background: #f0f9ff; }
        .admin-pill-wrap { display: flex; align-items: center; gap: 10px; }
        .admin-badge { background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.3); padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; color: #e0f2fe; }
        .btn-logout-nav { background: #ef4444; color: #ffffff; border: none; padding: 7px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-logout-nav:hover { background: #dc2626; }
        .container { width: 100%; max-width: 100%; margin: 0; padding: 0; flex: 1; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <img src="{{ asset('images/logo-pplg.jpg') }}" alt="Logo">
            <span>PPLG SMKN 4 Tasikmalaya</span>
        </a>

        <div class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('guru') }}" class="nav-link {{ request()->routeIs('guru') ? 'active' : '' }}">Data Guru</a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>

            @guest
                <a href="{{ route('login') }}" class="btn-login-nav">Login Admin</a>
            @endguest

            @auth
                <div class="admin-pill-wrap">
                    <span class="admin-badge">Admin: {{ Auth::user()->name ?? 'Administrator' }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout-nav">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
