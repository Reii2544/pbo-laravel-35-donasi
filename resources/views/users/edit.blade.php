@extends('layouts.app', ['title' => 'Edit Donatur'])
@section('content')
@include('partials.errors')
<div class="mx-auto max-w-xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200"><h1 class="text-2xl font-bold">Edit donatur</h1><form method="POST" action="{{ route('users.update', $user) }}" class="mt-6 grid gap-4">@csrf @method('PUT') @include('users.form')<button class="rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white">Simpan</button></form></div>
@endsection
