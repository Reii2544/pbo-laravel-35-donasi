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
    <nav class="sticky top-0 z-40 border-b border-emerald-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2 text-lg font-extrabold tracking-tight text-teal-800 sm:text-xl"><span class="grid size-10 place-items-center rounded-xl bg-emerald-100 text-emerald-700"><i data-lucide="heart-handshake" class="size-5"></i></span><span>DonasiKita</span></a>

            @auth
                @php($navigationItems = auth()->user()->role === 'admin'
                    ? [['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'], ['route' => 'campaigns.index', 'label' => 'Program', 'icon' => 'megaphone'], ['route' => 'donations.index', 'label' => 'Donasi', 'icon' => 'heart-handshake'], ['route' => 'disbursements.index', 'label' => 'Penyaluran', 'icon' => 'hand-heart'], ['route' => 'users.index', 'label' => 'Pengguna', 'icon' => 'users-round'], ['route' => 'reports.index', 'label' => 'Laporan', 'icon' => 'chart-no-axes-combined']]
                    : [['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'], ['route' => 'campaigns.index', 'label' => 'Program Donasi', 'icon' => 'megaphone'], ['route' => 'donations.index', 'label' => 'Riwayat Donasi', 'icon' => 'receipt-text']])
                <div class="hidden items-center gap-1 lg:flex">
                    @foreach($navigationItems as $item)
                        <a href="{{ route($item['route']) }}" @class(['inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition', 'bg-emerald-50 text-emerald-800' => request()->routeIs($item['route'].'*'), 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' => !request()->routeIs($item['route'].'*')])><i data-lucide="{{ $item['icon'] }}" class="size-4"></i>{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <div class="relative ml-auto hidden lg:block">
                    <button id="account-menu-toggle" type="button" class="flex max-w-56 items-center gap-2 rounded-xl px-2 py-1.5 text-left transition hover:bg-slate-50" aria-haspopup="true" aria-expanded="false" aria-controls="account-menu">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm font-extrabold uppercase text-emerald-800">{{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 1) }}</span>
                        <span class="min-w-0"><span class="block truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span><span class="block text-xs capitalize text-slate-500">{{ auth()->user()->role }}</span></span><i data-lucide="chevron-down" class="size-4 text-slate-400"></i>
                    </button>
                    <div id="account-menu" class="absolute right-0 top-full z-50 mt-2 hidden w-64 rounded-2xl border border-slate-100 bg-white p-2 shadow-xl shadow-slate-900/10">
                        <div class="border-b border-slate-100 px-3 py-3"><p class="truncate text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p><p class="mt-1 text-xs capitalize text-slate-500">{{ auth()->user()->role }}</p></div>
                        <form method="POST" action="{{ route('logout') }}" class="pt-2">@csrf<button class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50"><i data-lucide="log-out" class="size-4"></i>Keluar</button></form>
                    </div>
                </div>
                <button id="mobile-menu-toggle" type="button" class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-800 transition hover:bg-emerald-100 lg:hidden" aria-label="Buka navigasi" aria-controls="mobile-menu" aria-expanded="false"><i data-mobile-menu-icon data-lucide="menu" class="size-5"></i></button>
            @else
                <div class="flex items-center gap-2 text-sm font-semibold"><a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800">Masuk</a><a href="{{ route('register') }}" class="rounded-xl bg-emerald-700 px-4 py-2.5 font-bold text-white transition hover:bg-emerald-800">Daftar</a></div>
            @endauth
        </div>
        @auth
            <div id="mobile-menu" class="hidden border-t border-emerald-100 bg-white lg:hidden">
                <div class="mx-auto grid max-w-7xl gap-1 px-4 py-3 sm:px-6">
                    @foreach($navigationItems as $item)
                        <a href="{{ route($item['route']) }}" @class(['flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition', 'bg-emerald-50 text-emerald-800' => request()->routeIs($item['route'].'*'), 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-800' => !request()->routeIs($item['route'].'*')])><i data-lucide="{{ $item['icon'] }}" class="size-5"></i>{{ $item['label'] }}</a>
                    @endforeach
                    <div class="mt-2 flex items-center justify-between border-t border-slate-100 px-3 pt-4"><div class="min-w-0"><p class="truncate text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p><p class="mt-0.5 text-xs capitalize text-slate-500">{{ auth()->user()->role }}</p></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="flex items-center gap-2 rounded-xl bg-rose-50 px-3 py-2 font-semibold text-rose-600 transition hover:bg-rose-100"><i data-lucide="log-out" class="size-4"></i>Keluar</button></form></div>
                </div>
            </div>
        @endauth
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('status'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"><i data-lucide="circle-check" class="size-5"></i>{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
    <script>
        lucide.createIcons();

        const mobileToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileToggle?.addEventListener('click', () => {
            const expanded = mobileMenu.classList.toggle('hidden') === false;
            mobileToggle.setAttribute('aria-expanded', String(expanded));
            mobileToggle.setAttribute('aria-label', expanded ? 'Tutup navigasi' : 'Buka navigasi');
            mobileToggle.querySelector('[data-mobile-menu-icon]')?.setAttribute('data-lucide', expanded ? 'x' : 'menu');
            lucide.createIcons();
        });

        const accountToggle = document.getElementById('account-menu-toggle');
        const accountMenu = document.getElementById('account-menu');
        accountToggle?.addEventListener('click', () => {
            const expanded = accountMenu.classList.toggle('hidden') === false;
            accountToggle.setAttribute('aria-expanded', String(expanded));
        });
        document.addEventListener('click', (event) => {
            if (accountMenu && !accountMenu.contains(event.target) && !accountToggle.contains(event.target)) {
                accountMenu.classList.add('hidden');
                accountToggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                accountMenu?.classList.add('hidden');
                accountToggle?.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>
