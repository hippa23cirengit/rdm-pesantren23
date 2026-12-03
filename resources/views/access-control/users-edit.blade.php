<x-layouts::app title="Ubah Data Guru & Akun">
    <div class="mx-auto max-w-2xl space-y-4">
        <x-ui.card title="Ubah Data Guru & Akun" subtitle="Perbarui identitas login dan status aktif pengguna tanpa mengubah penugasan peran aktif">
            <x-slot:actions>
                <x-ui.button :href="route('users.index')" variant="ghost" size="sm">Kembali</x-ui.button>
            </x-slot:actions>

            @if ($errors->has('is_active'))
                <x-ui.alert variant="error">{{ $errors->first('is_active') }}</x-ui.alert>
            @endif

            <form method="POST" action="{{ route('users.update', $targetUser) }}" class="space-y-3">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Lengkap" name="name" :value="old('name', $targetUser->name)" required />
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

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('users.index')" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
