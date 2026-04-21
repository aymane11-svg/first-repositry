<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Colaimo Management Dashboard</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            scrollbar-width: thin;
            scrollbar-color: #22c55e #f5f5f5;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #f9fdf7 0%, #f5faf8 50%, #eff8f5 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        /* Dairy-themed background elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(34, 197, 94, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(34, 197, 94, 0.02) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.01) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Floating milk drops */
        .milk-drop {
            position: absolute;
            width: 20px;
            height: 28px;
            background: radial-gradient(ellipse at top, rgba(255, 255, 255, 0.8) 0%, rgba(34, 197, 94, 0.1) 100%);
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            animation: float 6s ease-in-out infinite;
            opacity: 0.6;
        }

        .milk-drop:nth-child(1) {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .milk-drop:nth-child(2) {
            top: 20%;
            right: 15%;
            animation-delay: 2s;
            width: 15px;
            height: 21px;
        }

        .milk-drop:nth-child(3) {
            top: 60%;
            left: 5%;
            animation-delay: 4s;
            width: 25px;
            height: 35px;
        }

        .milk-drop:nth-child(4) {
            top: 70%;
            right: 10%;
            animation-delay: 1s;
            width: 18px;
            height: 25px;
        }

        .milk-drop:nth-child(5) {
            top: 40%;
            left: 80%;
            animation-delay: 3s;
            width: 22px;
            height: 31px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* Cow silhouette decorations */
        .cow-silhouette {
            position: absolute;
            opacity: 0.05;
            pointer-events: none;
            z-index: -1;
        }

        .cow-silhouette.cow-1 {
            top: 15%;
            right: 5%;
            width: 80px;
            height: 60px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 75'%3E%3Cpath d='M20 50 Q15 45 15 35 Q15 25 25 20 Q35 15 45 20 Q55 25 55 35 Q55 45 50 50 L55 55 Q60 60 65 55 L70 50 Q75 45 75 40 Q75 35 70 30 L65 25 Q60 20 55 25 L50 30 Q45 35 40 30 L35 25 Q30 20 25 25 L20 30 Q15 35 15 40 Q15 45 20 50 Z' fill='%23374151'/%3E%3Ccircle cx='25' cy='35' r='3' fill='%23374151'/%3E%3Ccircle cx='45' cy='35' r='3' fill='%23374151'/%3E%3Cpath d='M15 45 Q10 50 15 55 Q20 60 25 55' stroke='%23374151' stroke-width='2' fill='none'/%3E%3Cpath d='M55 45 Q60 50 55 55 Q50 60 45 55' stroke='%23374151' stroke-width='2' fill='none'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
        }

        .cow-silhouette.cow-2 {
            bottom: 20%;
            left: 8%;
            width: 60px;
            height: 45px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 75'%3E%3Cpath d='M20 50 Q15 45 15 35 Q15 25 25 20 Q35 15 45 20 Q55 25 55 35 Q55 45 50 50 L55 55 Q60 60 65 55 L70 50 Q75 45 75 40 Q75 35 70 30 L65 25 Q60 20 55 25 L50 30 Q45 35 40 30 L35 25 Q30 20 25 25 L20 30 Q15 35 15 40 Q15 45 20 50 Z' fill='%23374151'/%3E%3Ccircle cx='25' cy='35' r='3' fill='%23374151'/%3E%3Ccircle cx='45' cy='35' r='3' fill='%23374151'/%3E%3Cpath d='M15 45 Q10 50 15 55 Q20 60 25 55' stroke='%23374151' stroke-width='2' fill='none'/%3E%3Cpath d='M55 45 Q60 50 55 55 Q50 60 45 55' stroke='%23374151' stroke-width='2' fill='none'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
            transform: scaleX(-1);
        }

        /* Milk bottle pattern overlay */
        .milk-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 25% 25%, rgba(34, 197, 94, 0.02) 2px, transparent 2px),
                              radial-gradient(circle at 75% 75%, rgba(34, 197, 94, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.3;
            pointer-events: none;
            z-index: -1;
        }

        /* Dairy-themed decorative elements */
        .dairy-decoration {
            position: absolute;
            pointer-events: none;
            z-index: -1;
            opacity: 0.08;
        }

        .dairy-decoration.milk-bottle {
            top: 30%;
            right: 3%;
            width: 40px;
            height: 60px;
            background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 20%, #e9ecef 80%, #dee2e6 100%);
            border-radius: 4px 4px 8px 8px;
            border: 1px solid rgba(34, 197, 94, 0.2);
            position: relative;
        }

        .dairy-decoration.milk-bottle::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 70%;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0.9) 0%, rgba(34, 197, 94, 0.1) 100%);
            border-radius: 2px;
        }

        .dairy-decoration.cheese-wheel {
            bottom: 15%;
            right: 20%;
            width: 50px;
            height: 25px;
            background: radial-gradient(ellipse, #f59e0b 0%, #d97706 100%);
            border-radius: 50%;
            border: 2px solid #92400e;
            position: relative;
        }

        .dairy-decoration.cheese-wheel::before {
            content: '';
            position: absolute;
            top: 20%;
            left: 20%;
            width: 60%;
            height: 60%;
            background: repeating-conic-gradient(from 0deg, #fbbf24 0deg 10deg, #f59e0b 10deg 20deg);
            border-radius: 50%;
        }

        .sidebar-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(240, 253, 250, 0.95) 100%);
            backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(34, 197, 94, 0.06);
        }

        .header-glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 253, 250, 0.92) 100%);
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(34, 197, 94, 0.04);
        }

        .nav-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #22c55e;
            border-radius: 0 4px 4px 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .nav-item:hover {
            background-color: rgba(34, 197, 94, 0.08);
            transform: translateX(4px);
        }

        .nav-item.active {
            background-color: rgba(34, 197, 94, 0.12);
        }

        .nav-item.active::before {
            opacity: 1;
        }

        .card-modern {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(34, 197, 94, 0.1);
        }

        .card-modern:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(34, 197, 94, 0.12);
            background: rgba(255, 255, 255, 0.8);
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slide-in-down {
            animation: slideInDown 0.5s ease-out;
        }

        .animate-slide-in-up {
            animation: slideInUp 0.5s ease-out;
        }

        .btn-modern {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(34, 197, 94, 0.25);
        }

        .btn-modern:active {
            transform: translateY(0);
        }

        .badge-role {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
        }
    </style>
</head>
<body class="min-h-screen font-sans leading-normal tracking-normal flex text-gray-900">

    <!-- Sidebar -->
    <div class="sidebar-glass text-gray-900 h-screen w-64 fixed top-0 left-0 flex flex-col z-20 transition-transform duration-300 transform -translate-x-full md:translate-x-0 border-r border-green-100" id="sidebar">
        <!-- Logo Section -->
        <div class="px-6 py-6 flex items-center justify-between border-b border-green-100">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Colaimo.webp') }}" alt="Colaimo" class="h-12 w-auto block object-contain transition-transform duration-300 hover:scale-105" />
            </div>
            <button id="closeSidebar" class="md:hidden text-gray-900 flex h-10 w-10 items-center justify-center rounded-lg hover:bg-gray-100 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-grow flex flex-col mt-6 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }} block px-4 py-3 rounded-lg flex items-center text-gray-700 font-medium">
                <span class="inline-flex h-9 w-9 min-w-[36px] items-center justify-center rounded-full bg-slate-100 text-green-500 shadow-sm flex-shrink-0">
                    <i class="fas fa-chart-line text-sm"></i>
                </span>
                <span class="ml-3">Dashboard</span>
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('fournisseurs.index') }}" class="nav-item {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }} block px-4 py-3 rounded-lg flex items-center text-gray-700 font-medium">
                    <span class="inline-flex h-9 w-9 min-w-[36px] items-center justify-center rounded-full bg-emerald-100 text-emerald-600 shadow-sm flex-shrink-0">
                        <i class="fas fa-handshake text-sm"></i>
                    </span>
                    <span class="ml-3">Suppliers</span>
                </a>
                <a href="{{ route('collectes.index') }}" class="nav-item {{ request()->routeIs('collectes.*') ? 'active' : '' }} block px-4 py-3 rounded-lg flex items-center text-gray-700 font-medium">
                    <span class="inline-flex h-9 w-9 min-w-[36px] items-center justify-center rounded-full bg-slate-100 text-green-500 shadow-sm flex-shrink-0">
                        <i class="fas fa-droplet text-sm"></i>
                    </span>
                    <span class="ml-3">Collections</span>
                </a>
            @endif
        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-green-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-modern w-full px-4 py-3 text-left text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition-colors duration-200 flex items-center font-medium">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3">Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 min-h-screen md:ml-64 flex flex-col transition-all duration-300">
        <!-- Top Header -->
        <header class="header-glass sticky top-0 z-10 border-b border-green-100 flex items-center h-20 px-6">
            <button id="openSidebar" class="mr-4 md:hidden text-gray-700 hover:text-gray-900 focus:outline-none flex h-10 w-10 items-center justify-center rounded-lg hover:bg-gray-100 transition-colors">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="hidden sm:flex items-center justify-center w-16 h-16 overflow-hidden">
                    <img src="{{ asset('images/Colaimo.webp') }}" alt="Colaimo" class="h-14 w-auto object-contain" />
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-green-600 uppercase tracking-wider">Colaimo</p>
                    <h1 class="text-lg font-bold text-gray-900 truncate">Welcome, {{ Auth::user()->name }}</h1>
                </div>
            </div>

            <div class="badge-role flex items-center space-x-2 px-3.5 py-2 rounded-lg font-medium text-sm">
                <i class="fas fa-shield-alt"></i>
                <span>{{ ucfirst(Auth::user()->role) }}</span>
            </div>
        </header>

        <!-- Dairy-themed decorative elements -->
        <div class="milk-pattern"></div>
        <div class="milk-drop"></div>
        <div class="milk-drop"></div>
        <div class="milk-drop"></div>
        <div class="milk-drop"></div>
        <div class="milk-drop"></div>
        <div class="cow-silhouette cow-1"></div>
        <div class="cow-silhouette cow-2"></div>
        <div class="dairy-decoration milk-bottle"></div>
        <div class="dairy-decoration cheese-wheel"></div>

        <!-- Page Content -->
        <main class="flex-1 p-6 space-y-6 animate-slide-in-up relative z-10">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-lg shadow-sm flex justify-between items-center animate-slide-in-down" role="alert">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        openBtn?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
        });

        closeBtn?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
        });

        // Close sidebar when a link is clicked
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        });

        function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
            return confirm(message);
        }
    </script>
    @stack('scripts')
</body>
</html>
