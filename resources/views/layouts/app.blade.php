<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Monitoring Target & Realisasi')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/chart.umd.min.js') }}"></script>

    <style>
        /* Transisi sidebar mobile */
        #sidebar { transition: transform .2s ease-in-out; }
        @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

{{-- ============ SIDEBAR ============ --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-white shadow-lg flex flex-col
              lg:translate-x-0">

    {{-- Logo / Brand --}}
    <div class="h-16 flex items-center px-5 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-indigo-700 flex items-center gap-2">
            <span>📊</span>
            <span>Monitoring T&R</span>
        </a>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('analisis.index') }}"
        class="flex items-center gap-3 px-3 py-2 rounded-lg
                {{ request()->routeIs('analisis.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">📊</span>
            <span>Analisis</span>
        </a>

        {{-- Section: Transaksi --}}
        <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
            Transaksi
        </div>

        <a href="{{ route('target-realisasi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('target-realisasi.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">📋</span>
            <span>Data Target & Realisasi</span>
        </a>

        <a href="{{ route('target.create') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('target.create') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">➕</span>
            <span>Input Target</span>
        </a>

        <a href="{{ route('realisasi.create') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('realisasi.create') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">✅</span>
            <span>Input Realisasi</span>
        </a>

        <a href="{{ route('realisasi.import.upload') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('realisasi.import.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">📥</span>
            <span>Import Realisasi</span>
        </a>

        {{-- Section: Akun Lain --}}
        <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
            Akun Lain
        </div>

        <a href="{{ route('target-realisasi-akun-lain.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('target-realisasi-akun-lain.index') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">📊</span>
            <span>Data T&R Akun Lain</span>
        </a>

        <a href="{{ route('target-akun-lain.create') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('target-akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">➕</span>
            <span>Input Target Akun Lain</span>
        </a>

        <a href="{{ route('realisasi-akun-lain.create') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('realisasi-akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">✅</span>
            <span>Input Realisasi Akun Lain</span>
        </a>

        <a href="{{ route('realisasi-akun-lain.import.upload') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg
                  {{ request()->routeIs('realisasi-akun-lain.import.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            <span class="w-5 text-center">📥</span>
            <span>Import Realisasi Akun Lain</span>
        </a>

        {{-- Section: Master Data (hanya admin) --}}
        @auth
            @if(auth()->user()->isAdmin())
                <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
                    Master Data
                </div>

                <a href="{{ route('entitas.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('entitas.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">🏢</span>
                    <span>Entitas</span>
                </a>

                <a href="{{ route('akun.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('akun.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">📒</span>
                    <span>Akun</span>
                </a>

                <a href="{{ route('akun-lain.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('akun-lain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">📂</span>
                    <span>Akun Lainnya</span>
                </a>

                <a href="{{ route('produk.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('produk.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">📦</span>
                    <span>Produk</span>
                </a>

                <a href="{{ route('penjualan.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('penjualan.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">💰</span>
                    <span>Penjualan</span>
                </a>

                <a href="{{ route('issue.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('issue.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">🐞</span>
                    <span>Issue</span>
                </a>

                <a href="{{ route('tugas.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('tugas.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">📝</span>
                    <span>Tugas</span>
                </a>

                <a href="{{ route('komplain.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('komplain.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">⚠️</span>
                    <span>Komplain</span>
                </a>

                {{-- 🔽 TAMBAHAN: Konversi Tanggal Hijriah --}}
                <a href="{{ route('konversi-tanggal.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('konversi-tanggal.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">🗓️</span>
                    <span>Konversi Tanggal</span>
                </a>

                {{-- Section: Pengaturan --}}
                <div class="pt-3 pb-1 px-3 text-xs uppercase tracking-wider text-gray-400 font-semibold">
                    Pengaturan
                </div>

                <a href="{{ route('setting-grafik.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('setting-grafik.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">📈</span>
                    <span>Setting Grafik</span>
                </a>

                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg
                          {{ request()->routeIs('users.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="w-5 text-center">👥</span>
                    <span>Users</span>
                </a>
            @endif
        @endauth
    </nav>

    {{-- User info di bawah --}}
    @auth
        <div class="border-t border-gray-200 p-3">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ auth()->user()->level }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-1.5 rounded text-sm text-red-600 hover:bg-red-50">
                    🚪 Logout
                </button>
            </form>
        </div>
    @endauth
</aside>

{{-- ============ OVERLAY MOBILE ============ --}}
<div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

{{-- ============ KONTEN UTAMA ============ --}}
<div class="lg:pl-64 min-h-screen flex flex-col">

    {{-- Topbar (untuk mobile: tombol toggle) --}}
    <header class="h-14 bg-white shadow-sm flex items-center px-4 lg:hidden sticky top-0 z-20">
        <button onclick="toggleSidebar()" class="text-gray-700 text-2xl">☰</button>
        <span class="ml-3 font-semibold text-gray-800">Monitoring T&R</span>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 pb-12 pt-4">
        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-800 px-4 py-3">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded bg-red-100 border border-red-400 text-red-800 px-4 py-3">
                {{ session('error') }}
            </div>
        @endif

        {{-- 🔽 TAMBAHAN: Flash untuk baris yang dilewati saat import --}}
        @if(session('import_errors') && count(session('import_errors')))
            <div class="mb-4 rounded bg-yellow-50 border border-yellow-400 text-yellow-800 px-4 py-3 text-sm">
                <strong>Baris yang dilewati:</strong>
                <ul class="list-disc pl-5 mt-1">
                    @foreach(array_slice(session('import_errors'), 0, 10) as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                    @if(count(session('import_errors')) > 10)
                        <li>... dan {{ count(session('import_errors')) - 10 }} lainnya</li>
                    @endif
                </ul>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded bg-red-100 border border-red-400 text-red-800 px-4 py-3">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

{{-- Slot untuk script per-halaman (Chart.js, dsb) --}}
@stack('scripts')

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('hidden');
    }
</script>
</body>
</html>