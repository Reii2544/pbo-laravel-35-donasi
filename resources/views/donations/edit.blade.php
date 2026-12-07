@extends('layouts.app', ['title' => 'Edit Donasi'])

@section('content')
    @include('partials.errors')
    <div class="mx-auto max-w-xl rounded-[2rem] bg-white p-6 shadow-xl shadow-emerald-100/50 ring-1 ring-slate-200 sm:p-8">
        <div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600"><i data-lucide="receipt-text" class="size-6"></i></span><div><p class="text-sm font-bold text-emerald-600">Kelola transaksi</p><h1 class="text-2xl font-extrabold">Edit status donasi</h1><p class="mt-1 font-mono text-xs text-slate-500">{{ $donation->receipt_code }}</p><p class="mt-1 text-sm text-slate-500">{{ $donation->campaign->title }}</p></div></div>
        <form method="POST" action="{{ route('donations.update', $donation) }}" class="mt-6 grid gap-4">
            @csrf @method('PUT')
            <label class="grid gap-2 text-sm font-bold">Status<select name="status" required class="rounded-xl border-slate-300 px-4 py-3 font-normal transition focus:border-emerald-500 focus:ring-emerald-500"><option value="confirmed" @selected(old('status', $donation->status) === 'confirmed')>Terkonfirmasi</option><option value="pending" @selected(old('status', $donation->status) === 'pending')>Menunggu</option></select></label>
            <label class="grid gap-2 text-sm font-bold">Catatan<textarea name="notes" class="rounded-xl border-slate-300 px-4 py-3 font-normal transition focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes', $donation->notes) }}</textarea></label>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-emerald-100 transition hover:bg-emerald-700"><i data-lucide="save" class="size-5"></i>Simpan perubahan</button>
        </form>
    </div>
@endsection
