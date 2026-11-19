@props(['id', 'judul'])

<dialog id="{{ $id }}" class="m-auto w-full max-w-md rounded-2xl p-0 shadow-xl backdrop:bg-black/50">
    <div class="border-b border-kopi-100 px-5 py-3 font-semibold text-kopi-900">{{ $judul }}</div>
    <div class="p-5">{{ $slot }}</div>
</dialog>
