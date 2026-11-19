@props(['status'])

@php
    $kelas = [
        'Baru'       => 'bg-kopi-900 text-white',
        'Diproses'   => 'bg-kopi-200 text-kopi-900',
        'Selesai'    => 'bg-green-100 text-green-800',
        'Dibatalkan' => 'bg-red-100 text-red-800',
    ][$status] ?? 'bg-kopi-100 text-kopi-900';
@endphp

<span class="inline-block rounded-full px-3 py-0.5 text-xs font-semibold {{ $kelas }}">{{ $status }}</span>