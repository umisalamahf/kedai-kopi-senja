@props(['penuh' => false])

<span {{ $attributes->merge(['class' => 'inline-block rounded-full px-3 py-0.5 text-xs font-semibold '
    . ($penuh ? 'bg-kopi-900 text-white' :'border border-kopi-300 bg-kopi-100 text-kopi-900')]) }}>
    {{ $slot }}
</span>
