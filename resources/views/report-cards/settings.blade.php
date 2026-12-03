<x-layouts::app title="Pengaturan Cetak">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Pengaturan Cetak Rapor & Leger" subtitle="Atur tempat cetak, tanggal titimangsa rapor, batas peringkat, dan watermark opsional">
            @if ($activePeriod !== null)
                <form method="POST" action="{{ route('report-cards.settings.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-3 md:grid-cols-2">
                        <x-ui.input label="Tempat Cetak (Titimangsa)" name="report_place" :value="old('report_place', $activePeriod->report_place ?? 'Cirengit')" required />
                        <x-ui.input label="Tanggal Rapor" name="report_date" type="date" :value="old('report_date', $activePeriod->report_date?->format('Y-m-d'))" />
                        <x-ui.input label="Batas Peringkat Ditampilkan di Rapor" name="top_rank_limit" type="number" min="1" max="50" :value="old('top_rank_limit', $activePeriod->top_rank_limit)" hint="Contoh: 5 berarti hanya peringkat 1-5 yang ditampilkan" required />
                        <x-ui.input label="Teks Watermark (Opsional)" name="watermark_text" :value="old('watermark_text', $activePeriod->watermark_text)" />
                    </div>

                    <x-ui.checkbox name="show_watermark" label="Tampilkan watermark pada halaman cetak PDF rapor" :checked="(bool) old('show_watermark', $activePeriod->show_watermark)" />

                    <div class="flex justify-end border-t border-base-300 pt-3">
                        <x-ui.button type="submit" variant="primary" size="sm">Simpan Pengaturan Cetak</x-ui.button>
                    </div>
                </form>
            @else
                <x-ui.alert variant="warning">Periode akademik aktif belum dikonfigurasi.</x-ui.alert>
            @endif
        </x-ui.card>
    </div>
</x-layouts::app>
