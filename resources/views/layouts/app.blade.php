<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title', 'Sistema')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        @media print {
            body * { display: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-blue-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <svg viewBox="0 0 220 70" xmlns="http://www.w3.org/2000/svg" class="h-9 w-auto">
                        <path d="M18 15 L18 55 M18 15 Q40 15 40 27 Q40 38 18 38 M30 38 L40 55"
                              stroke="#ffffff" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <ellipse cx="62" cy="35" rx="13" ry="20" stroke="#ffffff" stroke-width="2.2" fill="none"/>
                        <ellipse cx="100" cy="35" rx="13" ry="20" stroke="#ffffff" stroke-width="2.2" fill="none"/>
                        <path d="M122 15 L122 55 M122 15 L144 15 M122 34 L140 34"
                              stroke="#ffffff" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <text x="110" y="67" text-anchor="middle"
                              font-family="'Helvetica Neue', Helvetica, Arial, sans-serif"
                              font-weight="300" font-size="11" fill="#c7d7f0" letter-spacing="7">GARDEN</text>
                    </svg>
                </a>
                <div class="hidden md:flex gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded hover:bg-blue-700 text-sm {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('tables.index') }}"
                       class="px-3 py-2 rounded hover:bg-blue-700 text-sm {{ request()->routeIs('tables.*') ? 'bg-blue-700' : '' }}">
                        Mesas
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('products.index') }}"
                           class="px-3 py-2 rounded hover:bg-blue-700 text-sm {{ request()->routeIs('products.*') ? 'bg-blue-700' : '' }}">
                            Productos
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-2 rounded hover:bg-blue-700 text-sm {{ request()->routeIs('users.*') ? 'bg-blue-700' : '' }}">
                            Usuarios
                        </a>
                        <a href="{{ route('closing.index') }}"
                           class="px-3 py-2 rounded hover:bg-blue-700 text-sm {{ request()->routeIs('closing.*') ? 'bg-blue-700' : '' }}">
                            Cierre del Día
                        </a>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-blue-200">{{ auth()->user()->name }}</span>
                <span class="text-xs bg-blue-700 px-2 py-1 rounded-full">{{ ucfirst(auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded transition">
                        Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded"
                 x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    @stack('scripts')
    @livewireScripts
</body>
</html>
