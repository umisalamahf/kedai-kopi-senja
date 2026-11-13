<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 flex items-center justify-center p-4">
    <form method="POST" action="{{ route('login') }}"
          class="w-full max-w-sm bg-white rounded-xl shadow p-6 space-y-4">
        @csrf

        <h1 class="text-xl font-semibold text-amber-900">Kedai Kopi Senja</h1>

        <div>
            <label for="nomor_hp" class="block text-sm font-medium">Nomor HP</label>
            <input id="nomor_hp" name="nomor_hp" type="text" value="{{ old('nomor_hp') }}"
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @error('nomor_hp')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password"
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
        </div>

        <button type="submit"
                class="w-full rounded bg-amber-700 px-4 py-2 text-white hover:bg-amber-800">
            Masuk
        </button>
    </form>
</body>
</html>