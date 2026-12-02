<x-layouts::app title="Pengaturan Cetak">
    <div class="space-y-4">
        <x-ui.card title="Pengaturan Cetak Rapor & Leger" subtitle="Atur tempat cetak, tanggal titimangsa rapor, batas peringkat, dan watermark opsional">
            <div class="grid gap-3 md:grid-cols-2">
                <x-ui.input label="Tempat Cetak (Titimangsa)" name="print_place" :value="$print_settings['place']" required />
                <x-ui.input label="Tanggal Rapor" name="print_date" type="date" :value="$print_settings['date']" required />
                <x-ui.input label="Batas Peringkat Ditampilkan di Rapor" name="top_rank_limit" type="number" :value="$print_settings['top_rank_limit']" hint="Contoh: 5 berarti hanya peringkat 1-5 yang ditampilkan" />
                <x-ui.input label="Teks Watermark (Opsional)" name="watermark_text" :value="$print_settings['watermark_text']" />
            </div>

            <x-ui.checkbox name="show_watermark" label="Tampilkan watermark pada halaman cetak PDF rapor" :checked="$print_settings['show_watermark']" />

            <div class="flex justify-end border-t border-base-300 pt-3">
                <x-ui.button variant="primary" size="sm">Simpan Pengaturan Cetak (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
