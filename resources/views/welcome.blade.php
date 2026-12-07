<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DonasiKita - Berbagi Hari Ini</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7faf9] font-sans text-slate-800" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <nav class="border-b border-emerald-100 bg-white"><div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6"><a href="{{ url('/') }}" class="flex items-center gap-2 text-xl font-extrabold text-teal-700"><span class="grid size-9 place-items-center rounded-xl bg-emerald-100 text-emerald-600"><i data-lucide="heart-handshake" class="size-5"></i></span>DonasiKita</a><div class="flex items-center gap-4 text-sm font-bold"><a href="{{ route('login') }}" class="text-slate-600 hover:text-emerald-600">Masuk</a><a href="{{ route('register') }}" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-white hover:bg-emerald-700">Mulai bergabung</a></div></div></nav>
    <main class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24"><section><span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700"><i data-lucide="sparkles" class="size-4"></i>Kebaikan yang transparan</span><h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-slate-800 sm:text-6xl">Satu kebaikan kecil, <span class="text-emerald-600">dampak yang berarti.</span></h1><p class="mt-6 max-w-xl text-base leading-8 text-slate-500">Temukan program donasi terpercaya, lihat perjalanan dananya, lalu ikut menyalakan harapan bersama.</p><div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3.5 font-extrabold text-amber-950 hover:bg-amber-400"><i data-lucide="heart-handshake" class="size-5"></i>Mulai Berdonasi</a><a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-5 py-3.5 font-bold text-emerald-700 hover:bg-emerald-50">Masuk ke akun<i data-lucide="arrow-up-right" class="size-5"></i></a></div></section><section class="relative"><div class="absolute -inset-4 rounded-[3rem] bg-emerald-100/60 blur-2xl"></div><div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-teal-700 to-emerald-500 p-8 text-white shadow-2xl shadow-emerald-200"><i data-lucide="hand-heart" class="size-32 text-white/20"></i><div class="mt-16 rounded-2xl bg-white/15 p-5 backdrop-blur"><p class="text-sm text-emerald-50">Karena setiap titipan kebaikan</p><p class="mt-1 text-2xl font-extrabold">layak sampai dengan jelas.</p></div></div></section></main>
    <script>lucide.createIcons();</script>
</body>
</html>
