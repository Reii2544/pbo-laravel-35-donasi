@extends('layouts.app', ['title' => 'Dashboard - DonasiKita'])

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Dashboard</p><h1 class="mt-2 text-3xl font-bold">Selamat datang, {{ auth()->user()->name }}.</h1></div>
        <a href="{{ route('campaigns.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Lihat program</a>
    </div>

    @if ($isAdmin)
        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ([['Total Donatur', $stats['donors'], 'orang'], ['Program Aktif', $stats['active_campaigns'], 'program'], ['Dana Terkumpul', 'Rp '.number_format($stats['collected'], 0, ',', '.'), ''], ['Dana Tersalurkan', 'Rp '.number_format($stats['disbursed'], 0, ',', '.'), ''], ['Saldo Siap Salur', 'Rp '.number_format($stats['balance'], 0, ',', '.'), '']] as [$label, $value, $suffix])
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $value }}</p>@if($suffix)<p class="text-xs text-slate-400">{{ $suffix }}</p>@endif</div>
            @endforeach
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <section><h2 class="text-xl font-bold">Program aktif</h2><div class="mt-4 grid gap-4">@foreach($campaigns as $campaign)<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><div class="flex justify-between gap-3"><strong>{{ $campaign->title }}</strong><span class="text-sm text-slate-500">{{ number_format(min(($campaign->collected_amount / max($campaign->target_amount, 1)) * 100, 100), 1) }}%</span></div><div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ min(($campaign->collected_amount / max($campaign->target_amount, 1)) * 100, 100) }}%"></div></div><p class="mt-2 text-sm text-slate-500">Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }} dari Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</p></div>@endforeach</div></section>
            <section><h2 class="text-xl font-bold">5 transaksi terbaru</h2><div class="mt-4 divide-y rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">@forelse($recentDonations as $donation)<div class="flex justify-between gap-4 p-5"><div><p class="font-semibold">{{ $donation->user->name }}</p><p class="text-sm text-slate-500">{{ $donation->campaign->title }}</p></div><strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></div>@empty<p class="p-5 text-slate-500">Belum ada transaksi.</p>@endforelse</div></section>
        </div>
    @else
        <div class="mt-8 grid gap-4 sm:grid-cols-2"><div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Total donasi pribadi</p><p class="mt-2 text-3xl font-bold">Rp {{ number_format($personalTotal, 0, ',', '.') }}</p></div><div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Program yang pernah dibantu</p><p class="mt-2 text-3xl font-bold">{{ $supportedCampaigns }}</p></div></div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2"><section><h2 class="text-xl font-bold">Riwayat donasi terbaru</h2><div class="mt-4 divide-y rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">@forelse($recentDonations as $donation)<div class="flex justify-between gap-4 p-5"><div><p class="font-semibold">{{ $donation->campaign->title }}</p><p class="text-sm text-slate-500">{{ $donation->receipt_code }}</p></div><strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></div>@empty<p class="p-5 text-slate-500">Belum ada donasi.</p>@endforelse</div></section><section><h2 class="text-xl font-bold">Program aktif</h2><div class="mt-4 grid gap-4">@foreach($campaigns as $campaign)<a href="{{ route('campaigns.show', $campaign) }}" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:ring-indigo-300"><strong>{{ $campaign->title }}</strong><p class="mt-2 text-sm text-slate-500">Terkumpul Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</p></a>@endforeach</div></section></div>
    @endif
@endsection
