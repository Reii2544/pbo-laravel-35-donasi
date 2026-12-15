@extends('layouts.app', ['title' => 'Tambah Donasi'])

@section('content')
    @include('partials.errors')
    <div class="mx-auto max-w-xl">
        <a href="{{ auth()->user()->role === 'admin' ? route('donations.index') : route('campaigns.index') }}" class="mb-4 inline-flex items-center gap-2 rounded-xl px-2 py-2 text-sm font-bold text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700"><i data-lucide="arrow-left" class="size-4"></i>{{ auth()->user()->role === 'admin' ? 'Kembali ke daftar donasi' : 'Kembali ke program' }}</a>
        <div class="rounded-[2rem] bg-white p-6 shadow-xl shadow-emerald-100/50 ring-1 ring-slate-200 sm:p-8">
        <div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600"><i data-lucide="heart-handshake" class="size-6"></i></span><div><p class="text-sm font-bold text-emerald-600">Satu langkah penuh arti</p><h1 class="text-2xl font-extrabold">Mulai berdonasi</h1><p class="mt-1 text-sm text-slate-500">Pilih program, tentukan nominal, lalu titipkan kebaikanmu.</p></div></div>
        <form method="POST" action="{{ route('donations.store') }}" class="mt-6 grid gap-4">
            @csrf
            @if (auth()->user()->role === 'admin')
                <label class="grid gap-1 text-sm font-semibold">Donatur
                    <select name="user_id" required class="rounded-lg border-slate-300 px-4 py-3 font-normal">
                        @foreach ($users as $user)<option value="{{ $user->id }}">{{ $user->name }} — {{ $user->email }}</option>@endforeach
                    </select>
                </label>
            @endif
            <label class="grid gap-1 text-sm font-semibold">Program
                <select name="campaign_id" required class="rounded-lg border-slate-300 px-4 py-3 font-normal">
                    @foreach ($campaigns as $campaign)<option value="{{ $campaign->id }}" @selected(old('campaign_id', request('campaign_id')) == $campaign->id)>{{ $campaign->title }}</option>@endforeach
                </select>
            </label>
            <label class="grid gap-1 text-sm font-semibold">Nominal donasi<input id="donation-amount" name="amount" type="number" min="1" step="0.01" value="{{ old('amount') }}" required class="rounded-xl border-slate-300 px-4 py-3 font-normal focus:border-emerald-500 focus:ring-emerald-500"></label>
            <div class="flex flex-wrap gap-2"><span class="self-center text-xs font-semibold text-slate-400">Pilih cepat:</span>@foreach([25000, 50000, 100000, 500000] as $quickAmount)<button type="button" data-quick-amount="{{ $quickAmount }}" class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold tabular-nums text-amber-700 transition hover:bg-amber-100">Rp {{ number_format($quickAmount, 0, ',', '.') }}</button>@endforeach</div>
            <label class="grid gap-1 text-sm font-semibold">Metode pembayaran<select name="payment_method" required class="rounded-lg border-slate-300 px-4 py-3 font-normal"><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="virtual_account">Virtual Account</option></select></label>
            <label class="grid gap-1 text-sm font-semibold">Catatan<textarea name="notes" class="rounded-lg border-slate-300 px-4 py-3 font-normal">{{ old('notes') }}</textarea></label>
            <button class="flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-4 py-3.5 font-bold text-amber-950 shadow-lg shadow-amber-100 transition hover:bg-amber-400"><i data-lucide="heart" class="size-5"></i>Titipkan donasi</button>
        </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>document.querySelectorAll('[data-quick-amount]').forEach(button=>button.addEventListener('click',()=>{const input=document.getElementById('donation-amount');input.value=button.dataset.quickAmount;input.dispatchEvent(new Event('input',{bubbles:true}));input.focus();}));</script>
@endpush
