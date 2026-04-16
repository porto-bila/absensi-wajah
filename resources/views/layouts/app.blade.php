<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SmartFace Attendance - Sistem Absensi Wajah Otomatis">
    <title>@yield('title', 'SmartFace Attendance')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen">
    <div class="bg-particles"></div>

    <div class="flex min-h-screen relative z-10">
        {{-- Sidebar --}}
        <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
        @include('components.sidebar')

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col md:ml-64">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 backdrop-blur-xl bg-[#0c0612]/80 border-b border-white/5">
                <div class="flex items-center justify-between px-4 md:px-8 py-4">
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-neon-pink transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="text-lg md:text-xl font-bold text-white">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="hidden md:flex items-center gap-2 text-sm text-gray-400">
                            <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                            <span>{{ now()->translatedFormat('l, d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-3 pl-4 border-l border-white/10">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-neon-pink to-fuchsia flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden md:block">
                                <p class="text-white text-sm font-medium">{{ Auth::user()->name }}</p>
                                <p class="text-gray-500 text-xs capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast Notifications --}}
    @if(session('success'))
        <div class="toast toast-success" id="toast">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="toast toast-error" id="toast">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebar-overlay').classList.toggle('open');
        }

        // Auto-dismiss toast
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>
