<x-layouts::app title="Status Nilai">
    <div class="space-y-4">
        <x-ui.card title="Monitoring Status Pengisian & Pengiriman Nilai" subtitle="Pantau progres input nilai guru mapel per tingkat dan rombel">
            <x-slot:actions>
                @if ($is_homeroom_locked)
                    <x-ui.badge variant="success">Dikunci Wali Kelas</x-ui.badge>
                @else
                    <x-ui.badge variant="warning">Belum Dikunci Wali Kelas</x-ui.badge>
                @endif
            </x-slot:actions>

            <div class="grid gap-4 md:grid-cols-3">
                <x-ui.select label="Tingkat" name="grade">
                    <option value="VII" selected>Kelas VII</option>
                    <option value="VIII">Kelas VIII</option>
                    <option value="IX">Kelas IX</option>
                </x-ui.select>
                <x-ui.select label="Rombel" name="classroom">
                    <option value="VII A" selected>VII A</option>
                    <option value="VIII A">VIII A</option>
                    <option value="IX A">IX A</option>
                </x-ui.select>
                <div class="rounded-box border border-base-300 bg-base-200/60 p-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-base-content/70">Progres Kirim Nilai</span>
                        <span class="font-bold text-primary">{{ $progress_percent }}%</span>
                    </div>
                    <progress class="progress progress-primary mt-2 w-full" value="{{ $progress_percent }}" max="100"></progress>
                </div>
            </div>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Santri Terisi</th>
                        <th>Status Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subject_progress as $item)
                        <tr>
                            <td class="font-medium">{{ $item['subject'] }}</td>
                            <td>{{ $item['teacher'] }}</td>
                            <td>{{ $item['filled'] }}</td>
                            <td>
                                @if ($item['status'] === 'Terkirim')
                                    <x-ui.badge variant="success" size="xs">Terkirim</x-ui.badge>
                                @else
                                    <x-ui.badge variant="error" size="xs">Belum Dikirim</x-ui.badge>
                                @endif
                            </td>
                            <td>
                                @if ($item['status'] === 'Terkirim')
                                    <x-ui.button variant="ghost" size="xs">Buka Kunci</x-ui.button>
                                @else
                                    <span class="text-xs text-base-content/60">Menunggu guru mapel</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
