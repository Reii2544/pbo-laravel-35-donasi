<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DonasiKita' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-700">DonasiKita</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-indigo-700">Dashboard</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-indigo-700">Admin</a>
                        <a href="{{ route('users.index') }}" class="text-slate-600 hover:text-indigo-700">Donatur</a>
                        <a href="{{ route('donations.index') }}" class="text-slate-600 hover:text-indigo-700">Donasi</a>
                        <a href="{{ route('disbursements.index') }}" class="text-slate-600 hover:text-indigo-700">Penyaluran</a>
                        <a href="{{ route('reports.index') }}" class="text-slate-600 hover:text-indigo-700">Laporan</a>
                    @else
                        <a href="{{ route('donatur.dashboard') }}" class="text-slate-600 hover:text-indigo-700">Donatur</a>
                        <a href="{{ route('campaigns.index') }}" class="text-slate-600 hover:text-indigo-700">Program</a>
                        <a href="{{ route('donations.index') }}" class="text-slate-600 hover:text-indigo-700">Riwayat donasi</a>
                    @endif
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-700">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-6 py-10">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-emerald-700">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
