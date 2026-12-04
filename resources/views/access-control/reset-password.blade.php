<x-layouts::guest title="Atur Ulang Kata Sandi">
    <x-ui.card title="Atur Ulang Kata Sandi" subtitle="Buat kata sandi baru minimal 8 karakter" icon="admin_panel_settings">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-3.5">
            @csrf

            <x-ui.input type="hidden" name="token" :value="$token" />

            <x-ui.input
                label="Alamat Email"
                name="email"
                type="email"
                size="md"
                :value="old('email', $email)"
                autocomplete="email"
                required
                autofocus
            />

            <x-ui.input
                label="Kata Sandi Baru"
                name="password"
                type="password"
                size="md"
                autocomplete="new-password"
                revealable
                required
            />

            <x-ui.input
                label="Konfirmasi Kata Sandi Baru"
                name="password_confirmation"
                type="password"
                size="md"
                autocomplete="new-password"
                revealable
                required
            />

            <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                Simpan Kata Sandi Baru
            </x-ui.button>
        </form>
    </x-ui.card>
</x-layouts::guest>
