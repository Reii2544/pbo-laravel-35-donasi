@extends('layouts.app', ['title' => 'Edit Penyaluran'])

@section('content')
    @include('partials.errors')
    <div class="mx-auto max-w-xl rounded-[2rem] bg-white p-6 shadow-xl shadow-emerald-100/50 ring-1 ring-slate-200 sm:p-8"><div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-teal-50 text-teal-600"><i data-lucide="pencil" class="size-6"></i></span><div><p class="text-sm font-bold text-emerald-600">Perbarui catatan dana</p><h1 class="text-2xl font-extrabold">Edit penyaluran</h1><p class="mt-1 text-sm text-slate-500">Jaga informasi penyaluran tetap akurat dan transparan.</p></div></div><form method="POST" action="{{ route('disbursements.update', $disbursement) }}" class="mt-8 grid gap-4">@csrf @method('PUT') @include('disbursements.form')<button class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-emerald-100 transition hover:bg-emerald-700"><i data-lucide="save" class="size-5"></i>Simpan perubahan</button></form></div>
@endsection
