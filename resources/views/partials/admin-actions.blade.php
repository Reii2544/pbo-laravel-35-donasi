@if (auth()->user()->role === 'admin')
    <div class="flex gap-2">
        <a href="{{ $editUrl }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50">Edit</a>
        <form method="POST" action="{{ $deleteUrl }}">
            @csrf @method('DELETE')
            <button class="rounded-lg bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">Hapus</button>
        </form>
    </div>
@endif
