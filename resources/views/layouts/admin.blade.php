<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administración') - {{ config('app.name', 'Taskly') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="sidebar bg-white w-64 border-r border-gray-200 flex flex-col dark:bg-gray-800 dark:border-gray-700">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h1 class="text-2xl font-bold text-red-600 flex items-center dark:text-red-400">
                    <i class="fas fa-shield-alt mr-2"></i> Admin Panel
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Panel de Administración</p>
            </div>
            
            <div class="flex-1 overflow-y-auto">
                <nav class="p-4">
                    <div class="mb-6">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                            <i class="fas fa-home mr-3 text-gray-500 dark:text-gray-400"></i> Dashboard
                        </a>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 dark:text-gray-400">Administración</h3>
                        <ul>
                            <li class="mb-1">
                                <a href="{{ route('admin.users') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-users mr-3 {{ request()->routeIs('admin.users') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Gestión de Usuarios
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('admin.teachers') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.teachers.*') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-chalkboard-teacher mr-3 {{ request()->routeIs('admin.teachers.*') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Gestión de Profesores
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('admin.teachers.create') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.teachers.create') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-user-plus mr-3 {{ request()->routeIs('admin.teachers.create') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Crear Profesor
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('admin.assignments') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.assignments.*') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-users-cog mr-3 {{ request()->routeIs('admin.assignments.*') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Asignar Estudiantes
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 dark:text-gray-400">Sistema</h3>
                        <ul>
                            <li class="mb-1">
                                <a href="{{ route('admin.reports') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.reports.*') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-chart-bar mr-3 {{ request()->routeIs('admin.reports.*') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Reportes
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('admin.settings') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.settings.*') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-cog mr-3 {{ request()->routeIs('admin.settings.*') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Configuración
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('admin.logs') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.logs.*') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-file-alt mr-3 {{ request()->routeIs('admin.logs.*') ? 'text-red-500 dark:text-red-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Logs del Sistema
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
            
            <!-- Perfil del Usuario -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center mb-4">
                    <img src="{{ Auth::user()->profile_photo_url }}" 
                         alt="{{ Auth::user()->name }}" 
                         class="w-10 h-10 rounded-full mr-3 object-cover"
                         id="sidebarProfileImage">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <!-- Acciones Rápidas -->
                <div class="space-y-2 mb-4">
                    <a href="{{ route('profile.edit') }}" 
                       class="block w-full text-left px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition-colors dark:text-gray-400 dark:hover:bg-gray-600">
                        <i class="fas fa-user-cog mr-2"></i> Configuración General
                    </a>
                    <a href="{{ route('notifications.settings') }}" 
                       class="block w-full text-left px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition-colors dark:text-gray-400 dark:hover:bg-gray-600">
                        <i class="fas fa-bell mr-2"></i> Notificaciones
                    </a>
                    <a href="{{ route('profile.edit') }}" 
                       class="block w-full text-left px-3 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md transition-colors dark:text-gray-400 dark:hover:bg-gray-600">
                        <i class="fas fa-shield-alt mr-2"></i> Seguridad
                    </a>
                </div>

                <!-- Cerrar Sesión -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md text-red-600 hover:bg-red-50 transition-colors dark:text-red-400 dark:hover:bg-red-900">
                        <i class="fas fa-sign-out-alt mr-3"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">@yield('page-title', 'Administración')</h2>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- Search -->
                        <div class="relative">
                            <input type="text" placeholder="Buscar..." class="w-64 px-4 py-2 pl-10 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- Theme Toggle -->
                        <button onclick="toggleDarkMode()" class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="fas fa-sun hidden dark:block"></i>
                        </button>
                        
                        <!-- Settings -->
                        <button class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <i class="fas fa-cog text-lg"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded dark:bg-green-900 dark:border-green-700 dark:text-green-300" role="alert">
                            <div class="flex">
                                <div class="py-1"><i class="fas fa-check-circle mr-2"></i></div>
                                <div>{{ session('success') }}</div>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded dark:bg-red-900 dark:border-red-700 dark:text-red-300" role="alert">
                            <div class="flex">
                                <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                                <div>{{ session('error') }}</div>
                            </div>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded dark:bg-yellow-900 dark:border-yellow-700 dark:text-yellow-300" role="alert">
                            <div class="flex">
                                <div class="py-1"><i class="fas fa-exclamation-triangle mr-2"></i></div>
                                <div>{{ session('warning') }}</div>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            
            if (isDark) {
                html.classList.remove('dark');
                localStorage.setItem('darkMode', 'false');
            } else {
                html.classList.add('dark');
                localStorage.setItem('darkMode', 'true');
            }
        }

        // Load dark mode preference
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode');
            if (darkMode === 'true') {
                document.documentElement.classList.add('dark');
            }
        });
    </script>
</body>
</html>
