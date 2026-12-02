<x-layouts::app title="Kelola Admin & Peran">
    <div class="space-y-4">
        <x-ui.card title="Daftar Peran & Izin Granular" subtitle="Hak akses diukur berdasarkan izin per fitur sehingga satu guru dapat memegang multi-peran">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Peran</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Izin Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td class="font-semibold">{{ $role->name }}</td>
                            <td class="font-mono text-xs">{{ $role->slug }}</td>
                            <td class="text-xs text-base-content/70">{{ $role->description }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($role->permissions as $permission)
                                        <x-ui.badge variant="neutral" size="xs">{{ $permission->slug }}</x-ui.badge>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
