<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gudang</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>GudangKita</h3>
            </div>
            <ul class="sidebar-menu">
                @if(isset($menus))
                    @foreach ($menus as $menu)
                        <li class="{{ request()->is(strtolower(str_replace(' ', '', $menu->nama_menu)).'*') ? 'active' : '' }}">
                            @if(Route::has($menu->route))
                                <a href="{{ route($menu->route) }}">
                                    <i class="{{ $menu->icon }}"></i>
                                    {{ $menu->nama_menu }}
                                </a>
                            @else
                                <a href="mutasi-gudang" class="disabled">
                                    <i class="{{ $menu->icon }}"></i>
                                    {{ $menu->nama_menu }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
        </nav>
        <main class="main-content">
            <header class="header">
                 @auth
                    <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
                    <div class="user-info">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    </div>
                @endauth
            </header>

            @yield('content')

        </main>
    </div>
</body>
</html>