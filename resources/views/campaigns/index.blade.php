@extends('layouts.app', ['title' => 'Program Donasi'])

@section('content')
    <section class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-950 via-teal-900 to-emerald-800 px-6 py-10 text-white shadow-xl shadow-emerald-900/10 sm:px-10 sm:py-14">
        <div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-emerald-100"><i data-lucide="heart-handshake" class="size-4"></i>Berbagi kebaikan</p>
                <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-5xl">Satu kebaikan,<br class="hidden sm:block"> harapan untuk banyak orang.</h1>
                <p class="mt-4 max-w-xl leading-7 text-emerald-50/80">Pilih program yang berarti untukmu. Setiap kontribusi membantu menghadirkan perubahan nyata.</p>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('campaigns.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50"><i data-lucide="plus" class="size-5"></i>Tambah program</a>
            @endif
        </div>
    </section>

    <form method="GET" class="mt-8 grid gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-6 lg:p-5">
        <label class="relative sm:col-span-2 lg:col-span-2"><span class="sr-only">Cari program</span><i data-lucide="search" class="absolute left-3 top-3.5 size-5 text-slate-400"></i><input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul program" class="w-full rounded-xl border-slate-300 py-3 pl-10 pr-4 focus:border-emerald-500 focus:ring-emerald-500"></label>
        <select name="type" aria-label="Filter jenis" class="rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"><option value="">Semua jenis</option><option value="zakat" @selected(($filters['type'] ?? '') === 'zakat')>Zakat</option><option value="social" @selected(($filters['type'] ?? '') === 'social')>Sosial</option></select>
        <select name="campaign_category_id" aria-label="Filter kategori" class="rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['campaign_category_id'] ?? '') == $category->id)>{{ $category->name }}</option>@endforeach</select>
        <select name="status" aria-label="Filter status" class="rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"><option value="">Semua status</option><option value="active" @selected(($filters['status'] ?? '') === 'active')>Aktif</option><option value="closed" @selected(($filters['status'] ?? '') === 'closed')>Selesai</option></select>
        <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 font-bold text-white transition hover:bg-emerald-800"><i data-lucide="sliders-horizontal" class="size-4"></i>Filter</button>
    </form>

    <div class="mt-9 flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-bold text-emerald-700">Temukan program</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight">Kebaikan yang membutuhkanmu</h2></div><p class="text-sm text-slate-500">{{ $campaigns->total() }} program</p></div>

    <div class="mt-5 grid auto-rows-fr gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($campaigns as $campaign)
            @php($progress = $campaign->progress_percentage)
            <article class="group flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-900/10 hover:ring-emerald-200">
                <a href="{{ route('campaigns.show', $campaign) }}" class="relative block aspect-video overflow-hidden bg-gradient-to-br from-emerald-100 via-teal-50 to-slate-100" aria-label="Lihat {{ $campaign->title }}">
                    @if($campaign->image_path)
                        <img src="{{ Storage::disk('public')->url($campaign->image_path) }}" alt="Foto dokumentasi terkait {{ $campaign->title }}" class="size-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                        <div class="absolute inset-0 hidden place-items-center bg-gradient-to-br from-emerald-100 to-teal-50 text-emerald-700"><i data-lucide="hand-heart" class="size-14 stroke-[1.25]"></i></div>
                    @else
                        <div class="grid size-full place-items-center bg-[radial-gradient(circle_at_25%_25%,rgba(16,185,129,.22),transparent_38%),linear-gradient(135deg,#ecfdf5,#ccfbf1)] text-emerald-700"><i data-lucide="hand-heart" class="size-14 stroke-[1.25]"></i></div>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/35 to-transparent"></div>
                    <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-emerald-800 shadow-sm">{{ $campaign->campaignCategory->name }}</span>
                    <span class="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold shadow-sm {{ $campaign->status === 'active' ? 'bg-emerald-600 text-white' : 'bg-slate-800/80 text-white' }}"><i data-lucide="{{ $campaign->status === 'active' ? 'radio' : 'circle-check' }}" class="size-3.5"></i>{{ $campaign->status === 'active' ? 'Aktif' : 'Selesai' }}</span>
                </a>
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-400"><span>{{ $campaign->type === 'zakat' ? 'Zakat' : 'Sosial' }}</span><span class="size-1 rounded-full bg-slate-300"></span><span>{{ $campaign->deadline?->format('d M Y') ?? 'Tanpa batas waktu' }}</span></div>
                    <h3 class="mt-2 line-clamp-2 min-h-14 text-lg font-extrabold leading-7 text-slate-900 transition group-hover:text-emerald-800">{{ $campaign->title }}</h3>
                    <p class="mt-2 line-clamp-2 min-h-10 text-sm leading-5 text-slate-500">{{ $campaign->description }}</p>
                    <div class="mt-5">
                        <div class="flex items-baseline justify-between gap-2"><span class="text-xs font-semibold text-slate-500">Terkumpul</span><span class="text-xs font-bold tabular-nums text-emerald-700">{{ number_format($progress, 0) }}%</span></div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400" style="width: {{ $progress }}%"></div></div>
                        <div class="mt-2 flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1"><strong class="text-sm font-extrabold tabular-nums text-slate-900">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</strong><span class="text-xs tabular-nums text-slate-500">dari Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span></div>
                    </div>
                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                        <a href="{{ route('campaigns.show', $campaign) }}" class="inline-flex items-center gap-1.5 text-sm font-extrabold text-emerald-700 transition hover:text-emerald-900">Lihat detail <i data-lucide="arrow-up-right" class="size-4 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i></a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('campaigns.edit', $campaign) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-800"><i data-lucide="pencil" class="size-3.5"></i>Edit program</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl bg-white p-10 text-center text-slate-500 ring-1 ring-slate-200 sm:col-span-2 lg:col-span-3">Program yang kamu cari belum tersedia.</p>
        @endforelse
    </div>
    <div class="mt-7">{{ $campaigns->links() }}</div>
@endsection
