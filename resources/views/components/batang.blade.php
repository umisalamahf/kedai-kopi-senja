
@props(['label', 'nilai', 'maks', 'teks' => null])

@php
    $lebar = ($maks > 0 && $nilai > 0) ? max(2, min(100, round($nilai / $maks * 100))) : 0;
@endphp

<div class="flex items-center gap-3 text-sm">
    <span class="w-32 shrink-0 truncate">{{ $label }}</span>

    <div class="h-3 flex-1 rounded-full bg-kopi-100">
        <div class="h-3 rounded-full bg-kopi-900" style="width: {{ $lebar }}%"></div>
    </div>

    <span class="w-16 shrink-0 text-right font-semibold">{{ $teks ?? $nilai }}</span>
</div>
