<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->user()->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Profesor') - {{ config('app.name', 'Taskly') }}</title>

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
                <h1 class="text-2xl font-bold text-blue-600 flex items-center dark:text-blue-400">
                    <i class="fas fa-chalkboard-teacher mr-2"></i> Panel Profesor
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Panel de Profesor</p>
            </div>
            
            <div class="flex-1 overflow-y-auto">
                <nav class="p-4">
                    <div class="mb-6">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700">
                            <i class="fas fa-home mr-3 text-gray-500 dark:text-gray-400"></i> Dashboard
                        </a>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 dark:text-gray-400">Enseñanza</h3>
                        <ul>
                            <li class="mb-1">
                                <a href="{{ route('teacher.dashboard') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.dashboard') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-tachometer-alt mr-3 {{ request()->routeIs('teacher.dashboard') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Dashboard Principal
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('teacher.students') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.students') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-users mr-3 {{ request()->routeIs('teacher.students') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Mis Estudiantes
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('teacher.tasks') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.tasks.*') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-tasks mr-3 {{ request()->routeIs('teacher.tasks.*') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Calificar Tareas
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('teacher.projects') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.projects.*') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-project-diagram mr-3 {{ request()->routeIs('teacher.projects.*') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Calificar Proyectos
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 dark:text-gray-400">Reportes</h3>
                        <ul>
                            <li class="mb-1">
                                <a href="{{ route('teacher.grades') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.grades.*') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-chart-line mr-3 {{ request()->routeIs('teacher.grades.*') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Calificaciones
                                </a>
                            </li>
                            <li class="mb-1">
                                <a href="{{ route('teacher.analytics') }}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('teacher.analytics.*') ? 'bg-blue-50 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                                    <i class="fas fa-chart-bar mr-3 {{ request()->routeIs('teacher.analytics.*') ? 'text-blue-500 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400' }}"></i> Análisis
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
            <header class="bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" 
                                 class="notifications-dropdown dark:bg-gray-800 dark:border-gray-700" 
                                 x-cloak>
                                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Notificaciones</h3>
                                </div>
                                <div class="max-h-64 overflow-y-auto">
                                    @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                    <div class="notification-item p-4 border-b border-gray-200 dark:border-gray-700">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 dark:bg-blue-900 dark:text-blue-400">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">{{ $notification->data['title'] ?? 'Notificación' }}</p>
                                                <p class="text-sm text-gray-500 truncate dark:text-gray-400">{{ $notification->data['message'] ?? '' }}</p>
                                                <p class="text-xs text-gray-400 mt-1 dark:text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-bell text-2xl mb-2 text-gray-300 dark:text-gray-600"></i>
                                        <p class="text-sm">No tienes notificaciones</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Dark Mode Toggle -->
                        <button onclick="toggleDarkMode()" class="p-2 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                            <i class="fas fa-moon dark:hidden"></i>
                            <i class="fas fa-sun hidden dark:block"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-gray-900">
                <div class="container mx-auto px-6 py-8">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded dark:bg-green-900 dark:border-green-700 dark:text-green-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded dark:bg-red-900 dark:border-red-700 dark:text-red-300">
                            {{ session('error') }}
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
