<x-layouts::app title="Wali Kelas — Data Santri Kelas">
    <div class="space-y-4">
        <x-ui.card title="Data Santri Kelas Binaan — {{ $classroom }}" subtitle="Wali Kelas: {{ $homeroom_teacher }} • Khusus santri rombel {{ $classroom }}">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Nama Santri</th>
                        <th>L/P</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="font-mono text-xs">{{ $student['nis'] }}</td>
                            <td class="font-mono text-xs">{{ $student['nisn'] }}</td>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['gender'] }}</td>
                            <td class="text-xs text-base-content/70">{{ $student['birth'] }}</td>
                            <td>
                                <x-ui.button variant="ghost" size="xs">Lengkapi Biodata</x-ui.button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
