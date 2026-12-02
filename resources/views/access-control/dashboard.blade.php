<x-layouts::app title="Beranda">
    <div class="space-y-4">
        <x-ui.card title="Ringkasan Akun & Hak Akses" subtitle="Selamat datang di RDM Internal MTs Persis 23 Cirengit">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs text-base-content/60">Nama Pengguna</p>
                    <p class="text-sm font-semibold text-base-content">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Email</p>
                    <p class="text-sm font-medium text-base-content">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">NUPTK</p>
                    <p class="text-sm font-medium text-base-content">{{ $user->nuptk ?? 'Belum diisi' }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">NIK</p>
                    <p class="text-sm font-medium text-base-content">{{ $user->nik ?? 'Belum diisi' }}</p>
                </div>
            </div>

            <div class="border-t border-base-300 pt-3">
                <p class="mb-2 text-xs text-base-content/60">Peran Aktif</p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($roles as $role)
                        <x-ui.badge variant="primary">{{ $role->name }}</x-ui.badge>
                    @empty
                        <x-ui.badge variant="warning">Belum memiliki peran</x-ui.badge>
                    @endforelse
                </div>
            </div>
        </x-ui.card>

        <x-ui.alert variant="info">
            Pintu masuk dan hak akses granular sudah aktif. Menu modul akan dibuka bertahap sesuai izin peran Anda.
        </x-ui.alert>
    </div>
</x-layouts::app>
