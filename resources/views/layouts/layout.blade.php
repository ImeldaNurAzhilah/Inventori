<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Inventori App</title>
    
    <!-- Material Icons & Font -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body>

    <!-- Glowing Background Mesh -->
    <div class="bg-blobs">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-logo">I</div>
                <span class="brand-name">InventoriPro</span>
            </div>
            
            <nav class="sidebar-menu">
                <li class="menu-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <span class="material-icons-round">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('barang.index') ? 'active' : '' }}">
                    <a href="{{ route('barang.index') }}">
                        <span class="material-icons-round">inventory_2</span>
                        <span>Daftar Barang</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::routeIs('transaksi.index') || Request::routeIs('transaksi.create') ? 'active' : '' }}">
                    <a href="{{ route('transaksi.index') }}">
                        <span class="material-icons-round">receipt_long</span>
                        <span>Transaksi Log</span>
                    </a>
                </li>
                
                @if(auth()->user()->isSuperAdmin())
                <li class="menu-item {{ Request::routeIs('users.index') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}">
                        <span class="material-icons-round">people</span>
                        <span>Kelola Karyawan</span>
                    </a>
                </li>
                @endif
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->role }}</div>
                    </div>
                </div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                        <span class="material-icons-round" style="font-size: 16px;">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-wrapper">
            <header class="topbar">
                <div class="page-title">@yield('header_title')</div>
                <div class="flex-gap-2">
                    <span class="material-icons-round" style="color: var(--text-secondary);">schedule</span>
                    <span id="live-clock" style="font-size: 14px; font-weight: 500; color: var(--text-secondary);">00:00:00</span>
                </div>
            </header>

            <main class="main-content">
                <!-- Session Alerts -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <span class="material-icons-round">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <span class="material-icons-round">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Live clock script -->
    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('live-clock').textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    @yield('scripts')
</body>
</html>
