<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Digital Library - Member</title>
    @vite('resources/css/app.css')
    <script>
        // Dark mode init
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) &&
                window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        // Toggle function
        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
                document.getElementById('dark-text').style.display = 'none';
                document.getElementById('light-text').style.display = 'inline';
            } else {
                localStorage.setItem('theme', 'light');
                document.getElementById('dark-text').style.display = 'inline';
                document.getElementById('light-text').style.display = 'none';
            }
        }

        // Optional: sync initial state of text on load
        window.addEventListener('DOMContentLoaded', () => {
            const isDark = document.documentElement.classList.contains('dark');
            document.getElementById('dark-text').style.display = isDark ? 'none' : 'inline';
            document.getElementById('light-text').style.display = isDark ? 'inline' : 'none';
        });
    </script>
</head>

<body class="bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-white transition-colors duration-300">
    <!-- Navbar -->
    <nav
        class="backdrop-blur-lg bg-white/30 dark:bg-gray-800/30 border-b border-white/20 dark:border-gray-700/20 px-6 py-3 flex justify-between items-center shadow">
        <a href="{{ route('member.home') }}" class="font-bold text-lg text-gray-900 dark:text-white">📚 Digital
            Library</a>
        <div class="flex items-center space-x-4">
            <a href="{{ route('member.books') }}" class="text-gray-700 dark:text-white hover:underline">Katalog Buku</a>
            <a href="{{ route('member.borrows') }}" class="text-gray-700 dark:text-white hover:underline">Riwayat</a>

            <!-- Dark Mode Toggle -->
            <button onclick="toggleDarkMode()" class="px-2 text-sm text-gray-700 dark:text-white">
                🌙
                <span id="dark-text">Dark</span>
                <span id="light-text" style="display: none;">Light</span>
            </button>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-red-500 hover:underline">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Content -->
    <main class="p-6">
        @yield('content')
    </main>
</body>

</html>