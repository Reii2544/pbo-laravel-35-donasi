@extends('layouts.app', ['title' => 'Dashboard - DonasiKita'])

@section('content')
<section class="rounded-2xl bg-indigo-700 p-8 text-white shadow-lg">
    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-200">Dashboard</p>
    <h1 class="mt-3 text-3xl font-bold">Selamat datang, {{ auth()->user()->name }}.</h1>
    <p class="mt-3 max-w-2xl text-indigo-100">Anda masuk sebagai <span class="font-bold">{{ auth()->user()->role }}</span>. Pilih menu untuk melanjutkan aktivitas donasi.</p>
</section>
@endsection
