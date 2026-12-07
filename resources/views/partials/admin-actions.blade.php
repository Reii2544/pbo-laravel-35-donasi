@if (auth()->user()->role === 'admin')
    <div class="flex gap-2">
        <a href="{{ $editUrl }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"><i data-lucide="pencil" class="size-4"></i>Edit</a>
        <form method="POST" action="{{ $deleteUrl }}">
            @csrf @method('DELETE')
            <button class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100"><i data-lucide="trash-2" class="size-4"></i>Hapus</button>
        </form>
    </div>
@endif
