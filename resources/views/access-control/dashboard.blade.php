@php
    $mode = $workspaceContext['mode'] ?? 'monitoring';
@endphp

<x-layouts::app :title="$mode === 'admin' ? 'Dashboard Admin' : 'Dashboard'">
    @if ($mode === 'admin' && $adminData !== null)
        <div class="space-y-4">
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($adminData['stats'] as $stat)
                    <a href="{{ route($stat['route']) }}" class="block transition hover:border-primary">
                        <x-ui.card class="h-full hover:border-primary">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-base-content/60">{{ $stat['label'] }}</p>
                                    <p class="mt-1 text-2xl font-bold text-primary">{{ $stat['count'] }}</p>
                                    <p class="mt-1 text-xs text-base-content/60">{{ $stat['hint'] }}</p>
                                </div>
                                <x-ui.badge variant="accent" size="xs">Master</x-ui.badge>
                            </div>
                        </x-ui.card>
                    </a>
                @endforeach
            </div>

            <x-ui.card :title="$adminData['info']['title']" :subtitle="'Periode Aktif: ' . $adminData['info']['period']">
                <x-slot:actions>
                    <x-ui.badge variant="primary" size="xs">{{ $adminData['info']['version'] }}</x-ui.badge>
                </x-slot:actions>

                <p class="text-sm leading-relaxed text-base-content/80">
                    {{ $adminData['info']['body'] }}
                </p>

                <div class="flex flex-wrap gap-2 border-t border-base-300 pt-3">
                    @can('academic.settings.manage')
                        <x-ui.button :href="route('academic.school')" variant="primary" size="xs">Profil Madrasah</x-ui.button>
                    @endcan
                    @can('academic.subjects.manage')
                        <x-ui.button :href="route('academic.assignments')" variant="secondary" size="xs" outline>Atur Pengampu</x-ui.button>
                    @endcan
                    <x-ui.button :href="route('grading.status')" variant="neutral" size="xs" outline>Pantau Status Nilai</x-ui.button>
                </div>
            </x-ui.card>

            <x-ui.card title="Aktivitas" subtitle="Catatan masuk sistem dan perubahan administrasi terbaru">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2">
                    <div class="w-full max-w-xs">
                        <x-ui.input label="Cari Aktivitas" name="q" :value="$adminData['search']" placeholder="Cari nama pengguna atau peran..." />
                    </div>
                    <x-ui.button type="submit" variant="neutral" size="sm">Cari</x-ui.button>
                    @if ($adminData['search'] !== '')
                        <x-ui.button :href="route('dashboard')" variant="ghost" size="sm">Reset</x-ui.button>
                    @endif
                </form>

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Pengguna &amp; Aktivitas</th>
                            <th>Level</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adminData['activities'] as $activity)
                            <tr>
                                <td class="text-sm">{{ $activity['actor'] }}</td>
                                <td><x-ui.badge variant="neutral" size="xs">{{ $activity['level'] }}</x-ui.badge></td>
                                <td>
                                    @if ($activity['status'] === 'Berhasil')
                                        <x-ui.badge variant="success" size="xs">Berhasil</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="error" size="xs">Gagal</x-ui.badge>
                                    @endif
                                </td>
                                <td class="text-xs text-base-content/70">{{ $activity['time'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-xs text-base-content/60">Tidak ada aktivitas yang cocok dengan pencarian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>
        </div>
    @else
        <div class="space-y-4">
            <x-ui.card title="Data Diri Guru & Hak Akses" subtitle="Selamat datang di RDM Internal MTs Persis 23 Cirengit">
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

            @can('grading.scores.input')
                <x-ui.card title="Input Nilai Mapel — Mata Pelajaran & Kelas yang Diampu" subtitle="Klik kelas untuk membuka tab Beranda Kelas, Bobot, dan Penilaian">
                    <div class="grid gap-3 md:grid-cols-2">
                        @foreach ($teacherData['subjects'] ?? [] as $subject)
                            <div class="space-y-2 rounded-box border border-base-300 bg-base-200/40 p-3">
                                <p class="text-sm font-semibold text-base-content">{{ $subject['name'] }}</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($subject['classes'] as $class)
                                        <x-ui.button
                                            :href="route('grading.index', ['mapel' => $subject['code'], 'kelas' => $class['name']])"
                                            :variant="$class['submitted'] ? 'success' : 'primary'"
                                            size="xs"
                                            outline
                                        >
                                            {{ $class['name'] }} ({{ $class['submitted'] ? 'Terkirim' : 'Belum' }})
                                        </x-ui.button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>
            @endcan

            @can('homeroom.notes.edit')
                <x-ui.card title="Tugas Tambahan — Wali Kelas ({{ $teacherData['homeroom_classroom'] ?? 'VII A' }})" subtitle="Kelola kelas binaan Anda">
                    <div class="flex flex-wrap gap-2">
                        <x-ui.button :href="route('homeroom.students')" variant="neutral" size="xs" outline>Data Santri Kelas</x-ui.button>
                        <x-ui.button :href="route('homeroom.index')" variant="primary" size="xs" outline>Status &amp; Nilai Kelas</x-ui.button>
                        <x-ui.button :href="route('homeroom.attendance')" variant="primary" size="xs" outline>Absensi &amp; Kepribadian</x-ui.button>
                        <x-ui.button :href="route('homeroom.achievements')" variant="accent" size="xs">Prestasi Santri</x-ui.button>
                        <x-ui.button :href="route('homeroom.notes')" variant="success" size="xs">Catatan &amp; Rapor Kelas</x-ui.button>
                    </div>
                </x-ui.card>
            @endcan
        </div>
    @endif
</x-layouts::app>
