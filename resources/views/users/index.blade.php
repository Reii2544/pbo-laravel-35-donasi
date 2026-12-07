@extends('layouts.app', ['title' => 'Donatur'])
@section('content')
@include('partials.errors')
<div class="flex items-center justify-between"><div><p class="text-sm font-semibold text-emerald-600">ADMIN</p><h1 class="text-3xl font-bold">Donatur</h1></div><a href="{{ route('users.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 font-semibold text-white">Tambah donatur</a></div>
<div class="mt-8 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200"><table class="w-full text-left text-sm"><thead class="bg-slate-50"><tr><th class="p-4">Nama</th><th class="p-4">Email</th><th class="p-4">Telepon</th><th class="p-4">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@foreach ($users as $user)<tr><td class="p-4 font-semibold">{{ $user->name }}</td><td class="p-4">{{ $user->email }}</td><td class="p-4">{{ $user->phone ?? '-' }}</td><td class="p-4">@include('partials.admin-actions', ['editUrl' => route('users.edit', $user), 'deleteUrl' => route('users.destroy', $user)])</td></tr>@endforeach</tbody></table></div>
<div class="mt-6">{{ $users->links() }}</div>
@endsection
