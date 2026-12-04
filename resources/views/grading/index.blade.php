<x-layouts::app title="Input Nilai Mapel">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($activeAssignment === null)
            <x-ui.card title="Penilaian Mata Pelajaran">
                <x-ui.alert variant="warning">Belum ada penugasan mengajar pada periode aktif untuk akun Anda.</x-ui.alert>
            </x-ui.card>
        @else
            @php($weights = $activeAssignment->weightPercentages())
            @php($queryParams = ['mapel' => $activeAssignment->subject?->code, 'kelas' => $activeAssignment->classroom?->name])

            @include('grading.partials.context-tabs', ['section' => $activeTab])

            @if ($activeTab === 'beranda')
                <x-ui.card :title="'Ringkasan Kelas Mengajar — ' . $activeAssignment->subject?->name . ' (' . $activeAssignment->classroom?->name . ')'" subtitle="Informasi penugasan guru pada rombel terpilih" icon="menu_book">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <p class="text-xs text-base-content/60">Mata Pelajaran</p>
                            <p class="text-sm font-semibold">{{ $activeAssignment->subject?->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Rombel</p>
                            <p class="text-sm font-semibold">{{ $activeAssignment->classroom?->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Jumlah Jam per Minggu</p>
                            <p class="text-sm font-medium">{{ $activeAssignment->weekly_hours }} JP</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Status Nilai</p>
                            <p class="text-sm font-medium">{{ $activeAssignment->status === 'submitted' ? 'Terkirim' : 'Belum Dikirim' }}</p>
                        </div>
                    </div>

                    <div class="border-t border-base-300 pt-3">
                        <p class="mb-2 text-xs text-base-content/60">Konfigurasi Bobot Aktif</p>
                        <p class="text-sm">
                            Sumatif / Harian: <strong>{{ $weights['nh'] }}%</strong> •
                            PTS: <strong>{{ $weights['pts'] }}%</strong> •
                            PAS / SAS: <strong>{{ $weights['pas'] }}%</strong>
                        </p>
                    </div>
                </x-ui.card>
            @else
                <x-ui.card :title="'Penilaian ' . $activeAssignment->subject?->name . ' — ' . $activeAssignment->classroom?->name" :subtitle="'Bobot aktif: Sumatif ' . $weights['nh'] . '% • PTS ' . $weights['pts'] . '% • PAS/SAS ' . $weights['pas'] . '%'" icon="fact_check">
                    <x-slot:actions>
                        <x-ui.button :href="route('grading.sumatif', $queryParams)" variant="primary" size="sm" icon="edit">
                            Sumatif (Harian)
                        </x-ui.button>
                        <x-ui.button :href="route('grading.sas', $queryParams)" variant="secondary" size="sm" outline icon="assignment">
                            PAS / SAS
                        </x-ui.button>
                        @if ($canEdit)
                            <x-ui.button variant="success" size="sm" icon="check_circle" onclick="document.getElementById('modal-kirim-nilai').showModal()">
                                Kirim Nilai
                            </x-ui.button>
                        @endif
                    </x-slot:actions>

                    @if ($activeAssignment->status === 'submitted')
                        <x-ui.alert variant="info">
                            Nilai sudah dikirim dan dikunci. Untuk mengubah nilai, minta Wali Kelas atau Proktor membuka kunci pada menu Status Nilai.
                        </x-ui.alert>
                    @endif

                    <x-ui.table zebra pinRows>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS / NISN</th>
                                <th>Nama Santri</th>
                                <th>Rerata Sumatif</th>
                                @if ($activeAssignment->weight_pts > 0)
                                    <th>PTS</th>
                                @endif
                                <th>PAS / SAS</th>
                                <th>Nilai Rapor</th>
                                <th>Predikat</th>
                                <th>Ketuntasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr>
                                    <td>{{ $row['no'] }}</td>
                                    <td class="font-mono text-xs">{{ $row['student']->nis }} / {{ $row['student']->nisn ?? '—' }}</td>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td>{{ $row['rph'] ?? '—' }}</td>
                                    @if ($activeAssignment->weight_pts > 0)
                                        <td>{{ $row['pts'] ?? '—' }}</td>
                                    @endif
                                    <td>{{ $row['pas'] ?? '—' }}</td>
                                    <td class="font-bold text-primary">{{ $row['hpa'] ?? '—' }}</td>
                                    <td><x-ui.badge variant="neutral" size="xs">{{ $row['predicate'] }}</x-ui.badge></td>
                                    <td>
                                        @if ($row['hpa'] === null)
                                            <x-ui.badge variant="neutral" size="xs">Belum Diisi</x-ui.badge>
                                        @elseif ($row['is_passed'])
                                            <x-ui.badge variant="success" size="xs">Tuntas</x-ui.badge>
                                        @else
                                            <x-ui.badge variant="error" size="xs">Belum Tuntas</x-ui.badge>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada kelas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>
                </x-ui.card>

                <x-ui.modal id="modal-kirim-nilai" title="Konfirmasi Kirim & Kunci Nilai">
                    <form method="POST" action="{{ route('grading.submit', $activeAssignment) }}" class="space-y-4">
                        @csrf
                        <p class="text-sm text-base-content/80">
                            Setelah dikirim, nilai mata pelajaran <strong>{{ $activeAssignment->subject?->name }}</strong> untuk rombel <strong>{{ $activeAssignment->classroom?->name }}</strong> akan berstatus terkirim dan langsung terbaca oleh Wali Kelas.
                        </p>
                        <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                            <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-kirim-nilai').close()">Batal</x-ui.button>
                            <x-ui.button type="submit" variant="success">Ya, Kirim Nilai</x-ui.button>
                        </div>
                    </form>
                </x-ui.modal>
            @endif
        @endif
    </div>
</x-layouts::app>
