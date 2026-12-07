@if ($errors->any())
    <div class="mb-6 flex gap-3 rounded-2xl border border-rose-100 bg-rose-50 p-4 text-sm text-rose-700">
        <i data-lucide="circle-alert" class="mt-0.5 size-5 shrink-0"></i>
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
