<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Portfolio & Project Archive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-300 flex flex-col min-h-screen">

    {{-- NAVBAR STICKY MODERN --}}
    <nav class="sticky top-0 z-40 backdrop-blur-md bg-white/85 dark:bg-gray-900/85 border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="font-bold text-xl tracking-tight text-blue-600 dark:text-blue-400">
                RupaKala<span class="text-gray-800 dark:text-white">.dev</span>
            </a>

            <div class="flex flex-wrap items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'hover:text-blue-600' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'hover:text-blue-600' }}">About</a>
                <a href="{{ route('skills') }}" class="{{ request()->routeIs('skills') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'hover:text-blue-600' }}">Skills</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'hover:text-blue-600' }}">Projects</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'hover:text-blue-600' }}">Contact</a>

                @auth
                    <span class="px-2.5 py-1 text-xs rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 font-semibold">
                        {{ auth()->user()->name }} • {{ strtoupper(auth()->user()->role) }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-red-600 border border-red-600 rounded-lg hover:bg-red-600 hover:text-white transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="max-w-5xl w-full mx-auto px-4 py-10 flex-grow">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-200 dark:border-gray-800 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
        © {{ date('Y') }} Pinkan Dea Sastri Yuliana — Built with Laravel & Tailwind CSS
    </footer>

    {{-- TOMBOL DARK MODE PERMANEN --}}
    <button id="themeBtn"
        class="fixed bottom-5 right-5 z-40 px-4 py-2.5 rounded-full bg-gray-900 text-white dark:bg-white dark:text-gray-900 text-sm font-medium shadow-lg hover:scale-105 transition">
        Dark Mode
    </button>

    <script>
        const btn = document.getElementById('themeBtn');
        const html = document.documentElement;

        // Cek tema terakhir yang tersimpan di browser
        if (localStorage.getItem('theme') === 'dark') {
            html.classList.add('dark');
            btn.textContent = 'Light Mode';
        }

        btn.addEventListener('click', function () {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            btn.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        });
    </script>
    <script>
    (function() {
        const mode = localStorage.getItem('pref_theme_mode') || 'light';
        const isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        if (isDark) document.documentElement.classList.add('dark');
        const accent = localStorage.getItem('pref_accent_color');
        if (accent) document.documentElement.style.setProperty('--accent-color', accent);
    })();
    </script>

    @stack('scripts')
</body>
@include('partials.appearance-drawer')
@stack('scripts')
</body>
</html>