
@props(['nama', 'label', 'tipe' => 'text', 'nilai' => null, 'galat' => true])

<div>
    <label for="{{ $nama }}" class="block text-sm font-semibold text-kopi-900">
        {{ $label }}
    </label>

    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}"
        value="{{ $tipe === 'password' ? '' : old($nama, $nilai) }}"
        {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
            . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200']) }}>

    @if ($galat)
        @error($nama)
            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    @endif
</div>
