@props(['varian' => 'utama', 'ukuran' => 'normal'])

@php
    $warna = [
        'utama'  => 'bg-kopi-900 text-white hover:bg-kopi-800',
        'garis'  => 'border border-kopi-900 bg-white text-kopi-900 hover:bg-kopi-100',
        'bahaya' => 'border border-red-700 bg-white text-red-700 hover:bg-red-50',
    ][$varian] ?? '';

    $ukuranKelas = [
        'kecil'  => 'px-3 py-1 text-xs',
        'normal' => 'px-5 py-2 text-sm',
        'besar'  => 'px-6 py-3 text-sm',
    ][$ukuran] ?? 'px-5 py-2 text-sm';

    $dasar = "inline-block rounded-full text-center font-semibold transition $ukuranKelas "
           . 'disabled:cursor-not-allowed disabled:opacity-40';
@endphp

@if ($attributes->has('href'))
    <a {{ $attributes->merge(['class' => "$dasar $warna"]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => "$dasar $warna"]) }}>{{ $slot }}</button>
@endif