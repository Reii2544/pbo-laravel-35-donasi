@extends('layouts.app', ['title' => 'Tambah Donasi'])

@section('content')
    @include('partials.errors')
    <div class="mx-auto max-w-xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-bold">Tambah donasi</h1>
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
            <label class="grid gap-1 text-sm font-semibold">Nominal<input name="amount" type="number" min="1" step="0.01" value="{{ old('amount') }}" required class="rounded-lg border-slate-300 px-4 py-3 font-normal"></label>
            <label class="grid gap-1 text-sm font-semibold">Metode pembayaran<select name="payment_method" required class="rounded-lg border-slate-300 px-4 py-3 font-normal"><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="virtual_account">Virtual Account</option></select></label>
            <label class="grid gap-1 text-sm font-semibold">Catatan<textarea name="notes" class="rounded-lg border-slate-300 px-4 py-3 font-normal">{{ old('notes') }}</textarea></label>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white">Simpan donasi</button>
        </form>
    </div>
@endsection
