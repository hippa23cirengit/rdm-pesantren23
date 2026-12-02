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

        @can('grading.scores.input')
            <x-ui.card title="Mata Pelajaran & Kelas yang Diampu" subtitle="Klik kelas untuk membuka tab Beranda Kelas, Bobot, dan Penilaian">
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

        <x-ui.card title="Alur Kerja Rapor Semester" subtitle="Pintasan menu sesuai izin akun Anda">
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                @can('academic.settings.manage')
                    <div class="flex flex-col justify-between gap-3 rounded-box border border-base-300 bg-base-200/50 p-3">
                        <div>
                            <x-ui.badge variant="neutral" size="xs">Tahap 1 • Proktor/TU</x-ui.badge>
                            <p class="mt-2 text-sm font-semibold text-base-content">Setup Akademik &amp; Santri</p>
                            <p class="mt-1 text-xs text-base-content/70">Atur periode aktif, bobot nilai, rombel, mapel, pengampu, dan data santri.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <x-ui.button :href="route('academic.index')" variant="primary" size="xs">Buka Akademik</x-ui.button>
                            @can('students.records.manage')
                                <x-ui.button :href="route('students.index')" variant="secondary" size="xs" outline>Data Santri</x-ui.button>
                            @endcan
                        </div>
                    </div>
                @endcan

                @can('grading.scores.input')
                    <div class="flex flex-col justify-between gap-3 rounded-box border border-base-300 bg-base-200/50 p-3">
                        <div>
                            <x-ui.badge variant="primary" size="xs">Tahap 2 • Guru Mapel</x-ui.badge>
                            <p class="mt-2 text-sm font-semibold text-base-content">Input Nilai Mapel</p>
                            <p class="mt-1 text-xs text-base-content/70">Isi Sumatif (Harian), PTS, dan PAS lalu kirim nilai agar terbaca oleh Wali Kelas.</p>
                        </div>
                        <div>
                            <x-ui.button :href="route('grading.index')" variant="primary" size="xs">Mulai Input Nilai</x-ui.button>
                        </div>
                    </div>
                @endcan

                @can('homeroom.progress.view')
                    <div class="flex flex-col justify-between gap-3 rounded-box border border-base-300 bg-base-200/50 p-3">
                        <div>
                            <x-ui.badge variant="accent" size="xs">Tahap 3 • Wali Kelas</x-ui.badge>
                            <p class="mt-2 text-sm font-semibold text-base-content">Rekap Wali Kelas</p>
                            <p class="mt-1 text-xs text-base-content/70">Pantau setoran nilai guru, lengkapi absensi S/I/A, ekskul, kepribadian, dan catatan.</p>
                        </div>
                        <div>
                            <x-ui.button :href="route('homeroom.index')" variant="primary" size="xs">Buka Workspace</x-ui.button>
                        </div>
                    </div>
                @endcan

                @can('report_cards.ledger.view')
                    <div class="flex flex-col justify-between gap-3 rounded-box border border-base-300 bg-base-200/50 p-3">
                        <div>
                            <x-ui.badge variant="success" size="xs">Tahap 4 • Output</x-ui.badge>
                            <p class="mt-2 text-sm font-semibold text-base-content">Leger &amp; Cetak Rapor</p>
                            <p class="mt-1 text-xs text-base-content/70">Periksa leger satu kelas dan pratinjau cetak rapor santri sebelum dibagikan.</p>
                        </div>
                        <div>
                            <x-ui.button :href="route('report-cards.index')" variant="primary" size="xs">Lihat Leger &amp; Rapor</x-ui.button>
                        </div>
                    </div>
                @endcan
            </div>
        </x-ui.card>

        <x-ui.alert variant="info">
            Halaman-halaman modul saat ini menampilkan kerangka antarmuka dengan data contoh fiktif untuk audit alur kerja sebelum disambungkan ke tabel database masing-masing modul.
        </x-ui.alert>
    </div>
</x-layouts::app>
