<x-layouts::app title="Kelola Pengguna">
    <div class="space-y-4">
        <x-ui.card title="Daftar Akun Guru & Staf" subtitle="Pengguna dapat masuk dengan Email, NUPTK, atau NIK dan memegang multi-peran">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-pengguna').showModal()">
                    Tambah Pengguna
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NUPTK</th>
                        <th>NIK</th>
                        <th>Peran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $account)
                        <tr>
                            <td class="font-medium">{{ $account->name }}</td>
                            <td>{{ $account->email }}</td>
                            <td>{{ $account->nuptk ?? '—' }}</td>
                            <td>{{ $account->nik ?? '—' }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($account->roles as $role)
                                        <x-ui.badge variant="primary" size="xs">{{ $role->name }}</x-ui.badge>
                                    @empty
                                        <x-ui.badge variant="neutral" size="xs">Tanpa Peran</x-ui.badge>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                @if ($account->is_active)
                                    <x-ui.badge variant="success" size="xs">Aktif</x-ui.badge>
                                @else
                                    <x-ui.badge variant="error" size="xs">Nonaktif</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-pengguna" title="Tambah Akun Guru / Staf (Prototipe)">
            <div class="space-y-3">
                <x-ui.input label="Nama Lengkap" name="name" placeholder="Contoh: Ustadz Ahmad Fulan" required />
                <x-ui.input label="Alamat Email" name="email" type="email" placeholder="wajib diisi untuk reset sandi" required />
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="NUPTK (Opsional)" name="nuptk" placeholder="Kosongkan jika belum punya" />
                    <x-ui.input label="NIK (Opsional)" name="nik" placeholder="16 digit NIK" />
                </div>
                <div class="space-y-1">
                    <p class="text-xs font-medium text-base-content">Pilih Peran (Boleh Lebih dari Satu)</p>
                    @foreach ($roles as $role)
                        <x-ui.checkbox name="roles[]" :value="$role->slug" :label="$role->name" />
                    @endforeach
                </div>
                <x-ui.alert variant="warning">
                    Simpan pengguna baru belum disambungkan ke Action penyimpanan karena masih dalam tahap prototipe UI.
                </x-ui.alert>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-pengguna').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-pengguna').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
