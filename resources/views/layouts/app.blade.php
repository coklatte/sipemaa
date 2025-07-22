<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }"
      x-init="$watch('sidebarOpen', value => value ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden'))">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPEMA')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-white transition-all duration-300">

    <div class="flex h-screen overflow-hidden">

<!-- Sidebar -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    class="fixed z-40 md:relative w-64 bg-purple-800 text-white p-6 space-y-6 text-sm md:text-base h-full overflow-y-auto transform transition-transform duration-300 ease-in-out"
>
   <!-- Logo -->

<div class="flex flex-col items-start space-y-2">
    <img src="{{ asset('images/logo_polmed.png') }}" alt="Logo" class="w-24 h-24"> <!-- Ukuran diperbesar -->
    <h1 class="text-xl font-bold ml-2">SIPEMA</h1>
</div>


    <!-- Role-based Navigation -->
    @php
        $role = request()->segment(1); // ambil 'admin', 'kajur', atau 'mahasiswa'
    @endphp

    <nav class="flex flex-col space-y-4 mt-6">
        @if ($role === 'admin')
            <a @click="sidebarOpen = false" href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Dashboard</a>
            <a @click="sidebarOpen = false" href="/admin/laporan-masuk" class="{{ request()->is('admin/laporan-masuk') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Laporan Masuk</a>
            <a @click="sidebarOpen = false" href="/admin/users" class="{{ request()->is('admin/users*') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Kelola Pengguna</a>
            <a @click="sidebarOpen = false" href="/admin/profil" class="{{ request()->is('admin/profil') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Profil</a>

        @elseif ($role === 'kajur')
            <a @click="sidebarOpen = false" href="/kajur/dashboard" class="{{ request()->is('kajur/dashboard') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Dashboard</a>
            <a @click="sidebarOpen = false" href="/kajur/semua-laporan" class="{{ request()->is('kajur/semua-laporan') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Laporan Jurusan</a>
            <a @click="sidebarOpen = false" href="/kajur/profil" class="{{ request()->is('kajur/profil') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Profil</a>

        @else
            <!-- Mahasiswa -->
            <a @click="sidebarOpen = false" href="/mahasiswa/dashboard" class="{{ request()->is('mahasiswa/dashboard') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Dashboard</a>
            <a @click="sidebarOpen = false" href="/mahasiswa/pengaduan" class="{{ request()->is('mahasiswa/pengaduan') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Pengaduan</a>
            <a @click="sidebarOpen = false" href="/mahasiswa/profil" class="{{ request()->is('mahasiswa/profil') ? 'text-purple-300 font-bold' : 'hover:text-purple-300' }}">Profil</a>
        @endif
    </nav>
</aside>


        <!-- Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-40 z-30 md:hidden"></div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-y-auto md:ml-4">
            <!-- Header -->
            <header class="w-full px-4 py-4 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                <!-- Sidebar toggle -->
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-purple-700 dark:text-purple-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Page title -->
                <h1 class="text-xl font-semibold text-purple-800 dark:text-purple-300">@yield('title', 'Halaman')</h1>

                <!-- Right side -->
                <div class="flex items-center gap-3">
                    <!-- Dark mode toggle -->
                    <button id="toggleDark" class="text-purple-700 dark:text-purple-300">
                        <svg id="icon-sun" class="w-5 h-5 dark:hidden" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 3v1m0 16v1m8.485-8.485l-.707.707M4.222 4.222l-.707.707M21 12h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707" />
                        </svg>
                        <svg id="icon-moon" class="w-5 h-5 hidden dark:block" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    @php
                        $role = request()->segment(1);
                        $label = ucfirst($role);
                    @endphp
                    <div class="relative">
                        <button id="userButton" class="bg-purple-700 px-3 py-1 rounded text-white text-sm md:text-base">{{ $label }}</button>
                        <div id="userDropdown" class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 text-black dark:text-white shadow-lg rounded hidden z-50">
                            <a href="/{{ $role }}/profil" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
<main class="flex-1 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 w-full max-w-5xl mx-auto">
        @yield('content')
    </div>
</main>

        </div>
    </div>

    <!-- Dark Mode Script -->
    <script>
        const html = document.documentElement;
        const toggleDark = document.getElementById('toggleDark');
        toggleDark.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        });
    </script>

    <!-- Dropdown Script -->
    <script>
        const userBtn = document.getElementById('userButton');
        const dropdown = document.getElementById('userDropdown');
        userBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });
        window.addEventListener('click', () => dropdown?.classList.add('hidden'));
    </script>

    @stack('scripts')
</body>
</html>
