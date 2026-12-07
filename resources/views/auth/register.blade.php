@extends('layouts.app', ['title' => 'Daftar - DonasiKita'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <h1 class="text-2xl font-bold">Daftar donatur</h1>
        <p class="mt-2 text-sm text-slate-500">Buat akun untuk mulai berdonasi.</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div>
                <label for="name" class="text-sm font-semibold">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="text-sm font-semibold">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="text-sm font-semibold">Password</label>
                <input id="password" name="password" type="password" required class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="text-sm font-semibold">Konfirmasi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label for="phone" class="text-sm font-semibold">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 w-full rounded-lg border-slate-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white hover:bg-indigo-700">Daftar</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-600">Masuk</a></p>
    </div>
</div>
@endsection
