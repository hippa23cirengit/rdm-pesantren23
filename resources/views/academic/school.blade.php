<x-layouts::app title="Profil Madrasah">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Identitas Lembaga & Pimpinan" subtitle="Data ini tercetak pada sampul, kop leger, dan halaman biodata rapor">
            <div class="flex flex-wrap items-center gap-4 border-b border-base-300 pb-4">
                <img
                    src="{{ asset('images/Logo PPI 23.png') }}"
                    alt="Logo Pesantren Persis 23 Cirengit"
                    class="h-16 w-16 rounded-box border border-base-300 bg-base-100 p-1 object-contain"
                />
                <div>
                    <p class="text-base font-bold text-base-content">{{ $school->name }}</p>
                    <p class="text-xs text-base-content/70">{{ $school->address ?? '—' }} • {{ $school->phone ?? '—' }}</p>
                    <p class="mt-1 text-xs text-base-content/60">NSM: {{ $school->nsm ?? '—' }} • NPSN: {{ $school->npsn ?? '—' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('academic.school.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid gap-3 md:grid-cols-2">
                    <x-ui.input label="Nama Madrasah / Pesantren" name="name" :value="old('name', $school->name)" required />
                    <x-ui.input label="Alamat Lengkap" name="address" :value="old('address', $school->address)" />
                    <x-ui.input label="NSM" name="nsm" :value="old('nsm', $school->nsm)" />
                    <x-ui.input label="NPSN" name="npsn" :value="old('npsn', $school->npsn)" />
                    <x-ui.input label="Mudir / Kepala Madrasah" name="mudir" :value="old('mudir', $school->mudir)" />
                    <x-ui.input label="NIP Kepala Madrasah (Opsional)" name="mudir_nip" :value="old('mudir_nip', $school->mudir_nip)" placeholder="Kosongkan jika belum ada NIP" />
                    <x-ui.input label="Waka Kurikulum" name="curriculum_head" :value="old('curriculum_head', $school->curriculum_head)" />
                    <x-ui.input label="Nomor Telepon" name="phone" :value="old('phone', $school->phone)" />
                </div>

                <div class="flex justify-end border-t border-base-300 pt-3">
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Profil</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
