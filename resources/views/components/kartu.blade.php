@props(['judul' => null, 'redup' => false])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-kopi-200 shadow-sm '
    . ($redup ? 'bg-kopi-100' : 'bg-white')]) }}>
    @if ($judul)
        <header class="flex items-center gap-2 border-b border-kopi-100 px-5 py-3 font-semibold text-kopi-900">
            <span class="h-2 w-2 rounded-full bg-kopi-400"></span>{{ $judul }}
        </header>
    @endif
    <div class="p-5">{{ $slot }}</div>
</section>