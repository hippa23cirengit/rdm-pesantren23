<x-layouts::app title="Ubah Kata Sandi">
    <div class="mx-auto max-w-2xl space-y-4">
        <x-ui.card
            title="Ubah Kata Sandi Akun"
            subtitle="Perbarui kata sandi masuk secara mandiri untuk menjaga keamanan akun Anda"
            icon="admin_panel_settings"
        >
            <x-slot:actions>
                <x-ui.button :href="route('dashboard')" variant="ghost" size="sm" icon="arrow_left">
                    Kembali ke Beranda
                </x-ui.button>
            </x-slot:actions>

            @if ($usesDefaultPassword)
                <x-ui.alert variant="warning">
                    Anda masih menggunakan kata sandi bawaan sistem. Demi keamanan data santri dan nilai, segera ganti kata sandi Anda dengan kombinasi baru minimal 8 karakter.
                </x-ui.alert>
            @endif

            <div class="grid gap-3 rounded-field border border-base-300 bg-base-200/50 p-3 text-xs sm:grid-cols-2">
                <div>
                    <span class="block text-base-content/60">Nama Pengguna</span>
                    <span class="font-semibold text-base-content">{{ $account->name }}</span>
                </div>
                <div>
                    <span class="block text-base-content/60">Email Terdaftar</span>
                    <span class="font-mono text-base-content">{{ $account->email }}</span>
                </div>
                @if ($account->nuptk)
                    <div>
                        <span class="block text-base-content/60">{{ $account->isLockedSuperAdmin() ? 'NPSN Masuk' : 'NUPTK' }}</span>
                        <span class="font-mono text-base-content">{{ $account->nuptk }}</span>
                    </div>
                @endif
                @if ($account->nik)
                    <div>
                        <span class="block text-base-content/60">NIK</span>
                        <span class="font-mono text-base-content">{{ $account->nik }}</span>
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-3.5 pt-2">
                @csrf
                @method('PUT')

                <x-ui.input
                    label="Kata Sandi Saat Ini"
                    name="current_password"
                    type="password"
                    size="md"
                    autocomplete="current-password"
                    revealable
                    required
                />

                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input
                        label="Kata Sandi Baru"
                        name="password"
                        type="password"
                        size="md"
                        autocomplete="new-password"
                        hint="Minimal 8 karakter dan berbeda dari kata sandi lama"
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
                </div>

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('dashboard')" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Kata Sandi Baru</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
