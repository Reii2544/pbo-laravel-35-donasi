@extends('layouts.app', ['title' => 'Masuk - DonasiKita'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-bold">Masuk ke akun</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola donasi Anda dengan aman.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div>
                <label for="email" class="text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="text-sm font-semibold">Password</label>
                <input id="password" name="password" type="password" required class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700">Masuk</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-indigo-600">Daftar sebagai donatur</a></p>
    </div>
</div>
@endsection
