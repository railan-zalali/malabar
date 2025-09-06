<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Portal Kebun Model PTPN I - Informasi dan data tentang kebun model perkebunan">

        <title>Kebun Model PTPN I - @yield('title', 'Beranda')</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            .sidebar {
                width: 250px;
                background-color: #1b4332; /* Dark green */
                color: white;
                height: 100vh;
                position: fixed;
                left: 0;
                top: 0;
                overflow-y: auto;
                transition: all 0.3s;
                z-index: 50;
            }
            .sidebar-header {
                padding: 1.5rem 1rem;
                background-color: #081c15; /* Darker green */
                border-bottom: 1px solid #2d6a4f;
            }
            .sidebar-menu {
                padding: 1rem 0;
            }
            .sidebar-menu-item {
                padding: 0.75rem 1.5rem;
                display: flex;
                align-items: center;
                cursor: pointer;
                transition: all 0.2s;
                color: white;
                text-decoration: none;
            }
            .sidebar-menu-item:hover {
                background-color: #2d6a4f;
            }
            .sidebar-menu-item.active {
                background-color: #40916c;
                border-left: 4px solid #d8f3dc;
            }
            .sidebar-menu-item i {
                margin-right: 0.75rem;
                width: 20px;
                text-align: center;
            }
            .submenu {
                padding-left: 1rem;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease-in-out;
            }
            .submenu.open {
                max-height: 500px;
            }
            .main-content {
                margin-left: 250px;
                min-height: 100vh;
                background-color: #f8f9fa;
            }
            .breadcrumb {
                display: flex;
                padding: 0.75rem 0;
                margin-bottom: 1rem;
                list-style: none;
                background-color: transparent;
                border-radius: 0.25rem;
            }
            .breadcrumb-item + .breadcrumb-item::before {
                content: "/";
                padding: 0 0.5rem;
                color: #6c757d;
            }
            .card {
                background-color: white;
                border-radius: 0.5rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
            .btn-primary {
                background-color: #2d6a4f;
                color: white;
                padding: 0.5rem 1rem;
                border-radius: 0.25rem;
                display: inline-block;
                text-decoration: none;
                transition: background-color 0.2s;
            }
            .btn-primary:hover {
                background-color: #1b4332;
            }
            .footer {
                margin-left: 250px;
                padding: 1.5rem;
                background-color: #081c15;
                color: white;
                text-align: center;
            }
        </style>
        @yield('styles')
    </head>
    <body class="font-sans antialiased">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2 class="text-xl font-bold">Kebun Model PTPN I</h2>
            </div>
            <div class="sidebar-menu">
                <a href="{{ route('home') }}" class="sidebar-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="{{ route('tentang') }}" class="sidebar-menu-item {{ request()->routeIs('tentang') ? 'active' : '' }}">
                    <i class="fas fa-info-circle"></i> Tentang Kebun Model
                </a>
                <div class="sidebar-menu-item" onclick="toggleSubmenu('strategic')">
                    <i class="fas fa-leaf"></i> Strategic Action
                    <i class="fas fa-chevron-down ml-auto"></i>
                </div>
                <div id="strategic" class="submenu {{ request()->routeIs('strategic.*') ? 'open' : '' }}">
                    <a href="{{ route('strategic.malabar') }}" class="sidebar-menu-item {{ request()->routeIs('strategic.malabar') ? 'active' : '' }}">
                        <i class="fas fa-seedling"></i> Kebun Malabar
                    </a>
                    <a href="{{ route('strategic.kaligua') }}" class="sidebar-menu-item {{ request()->routeIs('strategic.kaligua') ? 'active' : '' }}">
                        <i class="fas fa-seedling"></i> Kebun Kaligua
                    </a>
                    <a href="{{ route('strategic.pagaralam') }}" class="sidebar-menu-item {{ request()->routeIs('strategic.pagaralam') ? 'active' : '' }}">
                        <i class="fas fa-seedling"></i> Kebun Pagaralam
                    </a>
                    <a href="{{ route('strategic.sedep') }}" class="sidebar-menu-item {{ request()->routeIs('strategic.sedep') ? 'active' : '' }}">
                        <i class="fas fa-seedling"></i> Kebun Sedep
                    </a>
                    <a href="{{ route('strategic.rancabali') }}" class="sidebar-menu-item {{ request()->routeIs('strategic.rancabali') ? 'active' : '' }}">
                        <i class="fas fa-seedling"></i> Kebun Rancabali
                    </a>
                </div>
                <a href="{{ route('juklak') }}" class="sidebar-menu-item {{ request()->routeIs('juklak') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Juklak Pendampingan
                </a>
                <a href="{{ route('kunjungan') }}" class="sidebar-menu-item {{ request()->routeIs('kunjungan') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Kunjungan Dinas
                </a>
                <a href="{{ route('dashboard.onfarm') }}" class="sidebar-menu-item {{ request()->routeIs('dashboard.onfarm') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Dashboard On Farm
                </a>
                <a href="{{ route('dashboard.offfarm') }}" class="sidebar-menu-item {{ request()->routeIs('dashboard.offfarm') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i> Dashboard Off Farm
                </a>
                <div class="mt-4 px-4">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left sidebar-menu-item">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="sidebar-menu-item">
                            <i class="fas fa-sign-in-alt"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="sidebar-menu-item">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Content -->
            <main class="p-4">
                @yield('content')
            </main>
            
            <!-- Footer -->
            <footer class="footer">
                <p>&copy; {{ date('Y') }} Kebun Model PTPN I. Hak Cipta Dilindungi.</p>
            </footer>
        </div>
        
        <!-- Scripts -->
        <script>
            function toggleSubmenu(id) {
                const submenu = document.getElementById(id);
                submenu.classList.toggle('open');
            }
        </script>
        @yield('scripts')
    </body>
</html>
