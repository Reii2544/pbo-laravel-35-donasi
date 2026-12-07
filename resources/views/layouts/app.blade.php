<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DonasiKita' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>.font-mono{font-family:'JetBrains Mono',monospace}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7faf9] font-sans text-slate-800 antialiased" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <nav class="border-b border-emerald-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 sm:px-6">
            <a href="{{ url('/') }}" class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-teal-700"><span class="grid size-9 place-items-center rounded-xl bg-emerald-100 text-emerald-600"><i data-lucide="heart-handshake" class="size-5"></i></span>DonasiKita</a>
            <div class="flex items-center gap-2 text-sm font-semibold sm:gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden text-slate-600 transition hover:text-emerald-600 sm:inline">Dashboard</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden text-slate-600 transition hover:text-emerald-600 md:inline">Admin</a>
                        <a href="{{ route('users.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 lg:inline">Donatur</a>
                        <a href="{{ route('donations.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 lg:inline">Donasi</a>
                        <a href="{{ route('disbursements.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 xl:inline">Penyaluran</a>
                        <a href="{{ route('reports.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 xl:inline">Laporan</a>
                    @else
                        <a href="{{ route('donatur.dashboard') }}" class="hidden text-slate-600 transition hover:text-emerald-600 sm:inline">Donatur</a>
                        <a href="{{ route('campaigns.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 sm:inline">Program</a>
                        <a href="{{ route('donations.index') }}" class="hidden text-slate-600 transition hover:text-emerald-600 md:inline">Riwayat donasi</a>
                    @endif
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="flex items-center gap-2 rounded-xl bg-rose-50 px-3 py-2 font-semibold text-rose-600 transition hover:bg-rose-100"><i data-lucide="log-out" class="size-4"></i><span class="hidden sm:inline">Keluar</span></button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-emerald-600">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-emerald-600 px-4 py-2.5 font-bold text-white shadow-sm shadow-emerald-200 transition hover:bg-emerald-700">Mulai bergabung</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('status'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"><i data-lucide="circle-check" class="size-5"></i>{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
    <script>lucide.createIcons();</script>
</body>
</html>
