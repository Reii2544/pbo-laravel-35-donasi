@extends('layouts.app', ['title' => 'Masuk - DonasiKita'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-[2rem] bg-white p-8 shadow-xl shadow-emerald-100/60 ring-1 ring-slate-200 sm:p-10">
        <div class="mb-8 grid size-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600"><i data-lucide="heart-handshake" class="size-7"></i></div>
        <p class="text-sm font-bold uppercase tracking-[0.18em] text-emerald-600">Selamat datang kembali</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Masuk ke ruang kebaikan</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">Lanjutkan perjalanan berbagi dan pantau dampak baikmu.</p>
        @include('partials.errors')
        <form method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div><label for="email" class="text-sm font-bold">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 transition focus:border-emerald-500 focus:ring-emerald-500"></div>
            <div><label for="password" class="text-sm font-bold">Password</label><input id="password" name="password" type="password" required placeholder="Masukkan password" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 transition focus:border-emerald-500 focus:ring-emerald-500"></div>
            <button class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-emerald-100 transition hover:bg-emerald-700"><i data-lucide="log-in" class="size-5"></i>Masuk</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-emerald-600 hover:text-emerald-700">Daftar sebagai donatur</a></p>
    </div>
</div>
@endsection
