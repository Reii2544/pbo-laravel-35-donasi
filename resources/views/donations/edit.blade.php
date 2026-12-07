@extends('layouts.app', ['title' => 'Edit Donasi'])

@section('content')
    @include('partials.errors')
    <div class="mx-auto max-w-xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-bold">Edit status donasi</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $donation->receipt_code }} · {{ $donation->campaign->title }}</p>
        <form method="POST" action="{{ route('donations.update', $donation) }}" class="mt-6 grid gap-4">
            @csrf @method('PUT')
            <label class="grid gap-1 text-sm font-semibold">Status<select name="status" required class="rounded-lg border-slate-300 px-4 py-3 font-normal"><option value="confirmed" @selected(old('status', $donation->status) === 'confirmed')>Confirmed</option><option value="pending" @selected(old('status', $donation->status) === 'pending')>Pending</option></select></label>
            <label class="grid gap-1 text-sm font-semibold">Catatan<textarea name="notes" class="rounded-lg border-slate-300 px-4 py-3 font-normal">{{ old('notes', $donation->notes) }}</textarea></label>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white">Simpan perubahan</button>
        </form>
    </div>
@endsection
