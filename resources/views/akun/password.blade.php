<x-layout.app judul="Ganti Password">
    <x-kartu judul="Ganti Password" class="max-w-md">
        <form method="POST" action="{{ route('akun.password.simpan') }}" class="space-y-4">
            @csrf

            <x-isian-password nama="password_lama" label="Password Lama" placeholder="Password yang dipakai sekarang" />
            <x-isian-password nama="password" label="Password Baru" placeholder="Minimal 8 karakter" />
            <x-isian-password nama="password_confirmation" label="Konfirmasi Password Baru" placeholder="Ulangi password baru" />

            <x-tombol type="submit" class="w-full">Simpan Password</x-tombol>
        </form>
    </x-kartu>
</x-layout.app>
