@extends('layouts.app', ['title' => 'Transaksi Donasi'])

@section('content')
    @include('partials.errors')
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-indigo-600">TRANSAKSI</p>
            <h1 class="text-3xl font-bold">{{ auth()->user()->role === 'admin' ? 'Semua donasi' : 'Riwayat donasi' }}</h1>
        </div>
        <a href="{{ route('donations.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Tambah donasi</a>
    </div>

    <div class="mt-8 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="p-4">Kode</th>
                    @if (auth()->user()->role === 'admin')<th class="p-4">Donatur</th>@endif
                    <th class="p-4">Program</th><th class="p-4">Nominal</th><th class="p-4">Status</th><th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($donations as $donation)
                    <tr>
                        <td class="p-4 font-mono text-xs">{{ $donation->receipt_code }}</td>
                        @if (auth()->user()->role === 'admin')<td class="p-4">{{ $donation->user->name }}</td>@endif
                        <td class="p-4">{{ $donation->campaign->title }}</td>
                        <td class="p-4 font-semibold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                        <td class="p-4">{{ $donation->status }}</td>
                        <td class="p-4">
                            @if (auth()->user()->role === 'admin')
                                @include('partials.admin-actions', ['editUrl' => route('donations.edit', $donation), 'deleteUrl' => route('donations.destroy', $donation)])
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-8 text-center text-slate-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $donations->links() }}</div>
@endsection
