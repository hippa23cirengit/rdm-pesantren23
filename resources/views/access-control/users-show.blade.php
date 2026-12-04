<x-layouts::app title="Detail Akun Guru & Staf">
    <div class="mx-auto max-w-3xl space-y-4">
        <x-ui.card title="Detail Akun Guru & Staf" subtitle="Informasi lengkap identitas masuk, peran aktif, dan izin granular" icon="badge">
            <x-slot:actions>
                <x-ui.button :href="route('users.index')" variant="ghost" size="sm" icon="arrow_left">Kembali</x-ui.button>
                <x-ui.button :href="route('users.edit', $targetUser)" variant="primary" size="sm" icon="edit">Ubah Data</x-ui.button>
            </x-slot:actions>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-xs text-base-content/60">Nama Lengkap</p>
                    <p class="text-sm font-semibold text-base-content">{{ $targetUser->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Alamat Email</p>
                    <p class="text-sm font-medium text-base-content">{{ $targetUser->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Status Akun</p>
                    <div class="mt-0.5">
                        @if ($targetUser->is_active)
                            <x-ui.badge variant="success" size="sm">Aktif</x-ui.badge>
                        @else
                            <x-ui.badge variant="error" size="sm">Nonaktif</x-ui.badge>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">NUPTK</p>
                    <p class="font-mono text-sm font-medium text-base-content">{{ $targetUser->nuptk ?? 'Belum diisi' }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">NIK</p>
                    <p class="font-mono text-sm font-medium text-base-content">{{ $targetUser->nik ?? 'Belum diisi' }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Terdaftar Sejak</p>
                    <p class="text-sm text-base-content">{{ $targetUser->created_at?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
            </div>

            <div class="border-t border-base-300 pt-3">
                <p class="mb-2 text-xs font-medium text-base-content/70">Peran Aktif</p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($targetUser->roles as $role)
                        <x-ui.badge variant="primary">{{ $role->name }}</x-ui.badge>
                    @empty
                        <x-ui.badge variant="warning">Belum memiliki peran</x-ui.badge>
                    @endforelse
                </div>
            </div>

            <div class="border-t border-base-300 pt-3">
                <p class="mb-2 text-xs font-medium text-base-content/70">Izin Granular yang Dimiliki</p>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($permissionSlugs as $slug)
                        <x-ui.badge variant="neutral" size="xs">{{ $slug }}</x-ui.badge>
                    @empty
                        <p class="text-xs text-base-content/60">Tidak ada izin aktif (peran belum ditetapkan atau akun nonaktif).</p>
                    @endforelse
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Ringkasan Penugasan Aktif" :subtitle="'Periode: ' . ($activePeriod?->label() ?? 'Belum dikonfigurasi')">
            <div class="grid gap-4 md:grid-cols-3">
                <div>
                    <p class="mb-1 text-xs font-medium text-base-content/70">Wali Kelas</p>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($homeroomClassrooms as $room)
                            <x-ui.badge variant="accent" size="sm">{{ $room->name }}</x-ui.badge>
                        @empty
                            <span class="text-xs text-base-content/60">Tidak menjadi wali kelas</span>
                        @endforelse
                    </div>
                </div>
                <div>
                    <p class="mb-1 text-xs font-medium text-base-content/70">Pembina Ekstrakurikuler</p>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($coordinatedExtracurriculars as $ekskul)
                            <x-ui.badge variant="secondary" size="sm">{{ $ekskul->name }}</x-ui.badge>
                        @empty
                            <span class="text-xs text-base-content/60">Tidak membina ekstrakurikuler</span>
                        @endforelse
                    </div>
                </div>
                <div>
                    <p class="mb-1 text-xs font-medium text-base-content/70">Mata Pelajaran Diampu</p>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse ($teachingAssignments as $assignment)
                            <x-ui.badge variant="neutral" size="xs">
                                {{ $assignment->subject?->name }} ({{ $assignment->classroom?->name }})
                            </x-ui.badge>
                        @empty
                            <span class="text-xs text-base-content/60">Belum ada penugasan mengajar</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
