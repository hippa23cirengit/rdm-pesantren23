<x-layouts::app title="Kelola Admin & Peran">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Penugasan Admin & Pimpinan Madrasah" subtitle="Atur peran Admin RDM, Proktor / Kepala TU, dan Mudir di sini. Akun Super Admin Tunggal (NPSN 121232040168) dikunci otomatis dan tidak dapat dialihkan. Tugas Guru Mapel, Wali Kelas, dan Ekstrakurikuler mengikuti penugasan di menu masing-masing." icon="admin_panel_settings">
            <form method="POST" action="{{ route('access-control.roles.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Nama Pengguna</th>
                            <th>Identitas</th>
                            <th>Tugas Akademik Aktif</th>
                            @foreach ($adminRoles as $adminRole)
                                <th class="text-center">{{ $adminRole->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $account)
                            @php($assignedRoleIds = $account->roles->pluck('id')->map(fn ($id) => (int) $id)->all())
                            @php($academicRoles = $account->roles->whereNotIn('slug', ['superadmin', 'admin', 'proktor', 'mudir']))
                            <tr>
                                <td class="font-medium">
                                    <div>{{ $account->name }}</div>
                                    @if ($account->isLockedSuperAdmin())
                                        <div class="mt-1">
                                            <x-ui.badge variant="warning" size="xs">Super Admin Tunggal (Terkunci)</x-ui.badge>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-xs text-base-content/70">{{ $account->nuptk ?? $account->email }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($academicRoles as $role)
                                            <x-ui.badge variant="neutral" size="xs">{{ $role->name }}</x-ui.badge>
                                        @empty
                                            <span class="text-xs text-base-content/50">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                @foreach ($adminRoles as $adminRole)
                                    <td class="text-center">
                                        <div class="inline-flex justify-center">
                                            <x-ui.checkbox
                                                name="assignments[{{ $account->id }}][]"
                                                :value="$adminRole->id"
                                                :checked="in_array($adminRole->id, $assignedRoleIds, true)"
                                            />
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 3 + $adminRoles->count() }}" class="text-center text-sm text-base-content/60">Belum ada pengguna aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>

                @if ($users->isNotEmpty())
                    <div class="flex justify-end border-t border-base-300 pt-3">
                        <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Pengaturan Admin & Peran</x-ui.button>
                    </div>
                @endif
            </form>
        </x-ui.card>

        <x-ui.card title="Daftar Peran & Izin Granular" subtitle="Hak akses diukur berdasarkan izin per fitur sehingga satu guru dapat memegang multi-peran" icon="fact_check">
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
