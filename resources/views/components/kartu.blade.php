@props(['judul' => null, 'redup' => false])

<section {{ $attributes->merge(['class' => 'rounded-xl border border-kopi-200 shadow-sm '
    . ($redup ? 'bg-kopi-50' : 'bg-white')]) }}>
    @if ($judul)
        <header class="border-b border-kopi-100 px-5 py-3 font-semibold text-kopi-900">{{ $judul }}</header>
    @endif
    <div class="p-5">{{ $slot }}</div>
</section>
