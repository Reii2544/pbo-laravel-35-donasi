@extends('layouts.app', ['title' => 'Daftar - DonasiKita'])

@section('content')
<div class="mx-auto max-w-md">
    <div class="rounded-[2rem] bg-white p-8 shadow-xl shadow-emerald-100/60 ring-1 ring-slate-200 sm:p-10">
        <div class="mb-8 grid size-14 place-items-center rounded-2xl bg-amber-50 text-amber-600"><i data-lucide="hand-heart" class="size-7"></i></div>
        <p class="text-sm font-bold uppercase tracking-[0.18em] text-emerald-600">Bergabung dalam kebaikan</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Daftar sebagai donatur</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">Satu akun untuk menemukan program yang berarti bagimu.</p>
        @include('partials.errors')
        <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div><label for="name" class="text-sm font-bold">Nama lengkap</label><input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus placeholder="Nama kamu" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"></div>
            <div><label for="email" class="text-sm font-bold">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"></div>
            <div><label for="password" class="text-sm font-bold">Password</label><input id="password" name="password" type="password" required placeholder="Minimal 8 karakter" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"></div>
            <div><label for="password_confirmation" class="text-sm font-bold">Konfirmasi password</label><input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi password" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"></div>
            <div><label for="phone" class="text-sm font-bold">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label><input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="08xx xxxx xxxx" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3 focus:border-emerald-500 focus:ring-emerald-500"></div>
            <button class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-emerald-100 transition hover:bg-emerald-700"><i data-lucide="user-plus" class="size-5"></i>Buat akun donatur</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700">Masuk di sini</a></p>
    </div>
</div>
@endsection
