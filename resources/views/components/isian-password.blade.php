
@props(['nama', 'label', 'placeholder' => ''])

<div>
    <label for="{{ $nama }}" class="block text-sm font-semibold text-kopi-900">
        {{ $label }}
    </label>

    <div class="relative mt-1">
        <input id="{{ $nama }}" name="{{ $nama }}" type="password" placeholder="{{ $placeholder }}"
            class="w-full rounded-xl border border-kopi-300 bg-white py-2.5 pl-4 pr-16 focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200">

        <button type="button" class="absolute inset-y-0 right-3 text-xs font-semibold text-kopi-900"
            onclick="const i = this.previousElementSibling; const t = i.type === 'password';
                     i.type = t ? 'text' : 'password'; this.textContent = t ? 'Sembunyi' : 'Lihat';">Lihat</button>
    </div>

    @error($nama)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
