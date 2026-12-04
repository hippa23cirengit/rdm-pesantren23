<x-layouts::app title="Ubah Data Guru & Akun">
    @php($isLockedSuperAdmin = $targetUser->isLockedSuperAdmin())

    <div class="mx-auto max-w-2xl space-y-4">
        <x-ui.card title="Ubah Data Guru & Akun" subtitle="Perbarui biodata dan status aktif pengguna tanpa mengubah penugasan peran aktif" icon="badge">
            <x-slot:actions>
                <x-ui.button :href="route('users.index')" variant="ghost" size="sm" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            @if ($errors->has('is_active') || $errors->has('login'))
                <x-ui.alert variant="error">{{ $errors->first('login') ?: $errors->first('is_active') }}</x-ui.alert>
            @endif

            @if ($isLockedSuperAdmin)
                <x-ui.alert variant="warning">
                    <strong>Akun Super Admin Tunggal (NPSN {{ $targetUser->nuptk }}):</strong> hanya <strong>Nama Lengkap</strong> akun yang dapat diubah. Alamat email, NUPTK, NIK, kata sandi, dan status aktif dikunci permanen agar akses utama sekolah tidak pernah terkunci.
                </x-ui.alert>
            @endif

            <form method="POST" action="{{ route('users.update', $targetUser) }}" class="space-y-3">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Lengkap" name="name" :value="old('name', $targetUser->name)" required />

                @if ($isLockedSuperAdmin)
                    <x-ui.input label="Alamat Email (Terkunci)" type="email" :value="$targetUser->email" disabled />

                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-ui.input label="NUPTK / NPSN Login (Terkunci)" :value="$targetUser->nuptk" disabled />
                        <x-ui.input label="NIK (Terkunci)" :value="$targetUser->nik ?? '—'" disabled />
                    </div>

                    <x-ui.checkbox
                        value="1"
                        label="Status akun aktif (Terkunci permanen untuk Super Admin Tunggal)"
                        checked
                        disabled
                    />
                @else
                    <x-ui.input label="Alamat Email" name="email" type="email" :value="old('email', $targetUser->email)" required />

                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-ui.input label="NUPTK (Opsional)" name="nuptk" :value="old('nuptk', $targetUser->nuptk)" placeholder="Kosongkan jika belum punya" />
                        <x-ui.input label="NIK (Opsional)" name="nik" :value="old('nik', $targetUser->nik)" placeholder="16 digit NIK" />
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-ui.input
                            label="Kata Sandi Baru (Opsional)"
                            name="password"
                            type="password"
                            hint="Kosongkan jika tidak ingin mengganti kata sandi"
                        />
                        <x-ui.input label="Konfirmasi Kata Sandi Baru" name="password_confirmation" type="password" />
                    </div>

                    <x-ui.checkbox
                        name="is_active"
                        value="1"
                        label="Status akun aktif"
                        :checked="(bool) old('is_active', $targetUser->is_active)"
                    />
                @endif

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('users.index')" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
