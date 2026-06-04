<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'Laravel') }}</title>

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @laravelPWA
    @endif

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>

<body>
    <div class="flex min-h-screen">
        <aside
            class="hidden md:block w-64 bg-slate-800 dark:bg-slate-950 text-white p-6"
            id="aside"
        >
            <div>
                <h1 class="text-xl font-bold mb-6">
                    Smart Notes AI
                </h1>

                <nav>
                    <a href="/" class="block mb-2">Dashboard</a>
                    <a href="/notes" class="block mb-2">Notes</a>
                    <a href="/quiz" class="block">Quiz</a>
                </nav>
            </div>
        </aside>

        <main class="flex-1 bg-slate-100 dark:bg-slate-900">
            <header
                class="bg-white dark:bg-slate-800 border-b dark:border-slate-700 px-6 py-4 flex justify-between text-slate-900 dark:text-white"
            >
                <div class="flex gap-2 items-center">
                    <button class="md:hidden" id="menu-button">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="size-6">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
                            />
                        </svg>
                    </button>

                    <h2 class="font-semibold">
                        Smart Notes AI
                    </h2>
                </div>

                <span>Hello, {{ session('username') }}</span>
            </header>

            <div class="p-4 text-slate-900 dark:text-slate-100">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Floating Dark Mode Button -->
    <button
        id="theme-toggle"
        class="fixed bottom-6 right-6 z-50 w-14 h-14 rounded-full shadow-lg
               bg-slate-800 text-white
               dark:bg-slate-200 dark:text-slate-900
               flex items-center justify-center
               text-xl hover:scale-110 transition duration-300"
    >
        🌙
    </button>

    <script>
        const toggleButton = document.getElementById('theme-toggle');

        function updateIcon() {
            if (document.documentElement.classList.contains('dark')) {
                toggleButton.innerHTML = '☀️';
            } else {
                toggleButton.innerHTML = '🌙';
            }
        }

        updateIcon();

        toggleButton.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');

            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }

            updateIcon();
        });
    </script>
</body>
</html>