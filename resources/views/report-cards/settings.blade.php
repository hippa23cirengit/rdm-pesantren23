<x-layouts::app title="Pengaturan Cetak">
    @php
        $leftMode = old('print_logo_left_mode', $school->print_logo_left_mode ?? 'none');
        $rightMode = old('print_logo_right_mode', $school->print_logo_right_mode ?? 'default');
        $kopMode = old('print_kop_mode', $school->print_kop_mode ?? 'sync');
        $kopLines = $school->resolvedKopLines();
        $syncContactParts = array_values(array_filter([
            $school->phone ? 'Telp. ' . $school->phone : null,
            $school->nsm ? 'NSM: ' . $school->nsm : null,
            $school->npsn ? 'NPSN: ' . $school->npsn : null,
        ]));
        $syncLine4 = implode(' • ', $syncContactParts);
        $defaultLogoUrl = file_exists(public_path('images/Logo PPI 23.png')) ? asset('images/Logo PPI 23.png') : '';
    @endphp

    <div
        class="space-y-4"
        x-data="{
            leftMode: @js($leftMode),
            rightMode: @js($rightMode),
            kopMode: @js($kopMode),
            line1: @js(old('print_kop_line1', $school->print_kop_line1 ?? 'KEMENTERIAN AGAMA REPUBLIK INDONESIA')),
            line2: @js(old('print_kop_line2', $school->print_kop_line2 ?? $school->name)),
            line3: @js(old('print_kop_line3', $school->print_kop_line3 ?? $school->address)),
            line4: @js(old('print_kop_line4', $school->print_kop_line4 ?? $syncLine4)),
            syncName: @js($school->name),
            syncAddress: @js($school->address ?? ''),
            syncContact: @js($syncLine4),
            copyFromProfile() {
                this.kopMode = 'custom';
                this.line2 = this.syncName;
                this.line3 = this.syncAddress;
                this.line4 = this.syncContact;
            }
        }"
    >
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($activePeriod === null)
            <x-ui.alert variant="warning">Periode akademik aktif belum dikonfigurasi. Silakan atur di menu Pengaturan Akademik terlebih dahulu.</x-ui.alert>
        @else
            <form method="POST" action="{{ route('report-cards.settings.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.card title="Kop Surat & Logo Global" subtitle="Pengaturan ini berlaku serempak untuk Sampul, Identitas, Nilai, Rapor, Rekap, dan Leger. Data Kepala Madrasah dan Wali Kelas otomatis diambil dari database.">
                    <div class="rounded-box border border-base-300 bg-base-200/40 p-4">
                        <p class="mb-2 text-xs font-medium text-base-content/60">Pratinjau Kop Surat</p>
                        <div class="flex items-center justify-between gap-4 border-b-2 border-base-content/70 bg-base-100 px-4 py-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center">
                                @if ($school->resolvedLogoUrl('left'))
                                    <img src="{{ $school->resolvedLogoUrl('left') }}" alt="Logo Kiri" class="h-12 w-12 object-contain" x-show="leftMode !== 'none'" />
                                @elseif ($defaultLogoUrl !== '')
                                    <img src="{{ $defaultLogoUrl }}" alt="Logo Kiri" class="h-12 w-12 object-contain" x-show="leftMode === 'default'" />
                                @endif
                            </div>
                            <div class="min-w-0 flex-1 text-center">
                                <p class="text-xs font-bold uppercase text-base-content" x-show="line1" x-text="line1"></p>
                                <p class="text-sm font-bold uppercase text-base-content" x-text="kopMode === 'sync' ? syncName : (line2 || syncName)"></p>
                                <p class="text-xs italic text-base-content/70" x-show="kopMode === 'sync' ? syncAddress : line3" x-text="kopMode === 'sync' ? syncAddress : line3"></p>
                                <p class="text-[11px] text-base-content/60" x-show="kopMode === 'sync' ? syncContact : line4" x-text="kopMode === 'sync' ? syncContact : line4"></p>
                            </div>
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center">
                                @if ($school->resolvedLogoUrl('right'))
                                    <img src="{{ $school->resolvedLogoUrl('right') }}" alt="Logo Kanan" class="h-12 w-12 object-contain" x-show="rightMode !== 'none'" />
                                @elseif ($defaultLogoUrl !== '')
                                    <img src="{{ $defaultLogoUrl }}" alt="Logo Kanan" class="h-12 w-12 object-contain" x-show="rightMode === 'default'" />
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2 rounded-box border border-base-300 p-3">
                            <x-ui.select label="Logo Kiri (Kop Surat)" name="print_logo_left_mode" x-model="leftMode">
                                <option value="none">Tidak Ditampilkan</option>
                                <option value="default">Gunakan Logo Madrasah Bawaan</option>
                                <option value="custom">Upload Logo Sendiri</option>
                            </x-ui.select>
                            <div x-show="leftMode === 'custom'" x-cloak>
                                <x-ui.input label="Upload File Logo Kiri (PNG/JPG/WEBP, maks 2 MB)" name="print_logo_left_file" type="file" accept="image/png,image/jpeg,image/webp" />
                            </div>
                        </div>

                        <div class="space-y-2 rounded-box border border-base-300 p-3">
                            <x-ui.select label="Logo Kanan (Kop & Sampul Utama)" name="print_logo_right_mode" x-model="rightMode">
                                <option value="default">Gunakan Logo Madrasah Bawaan</option>
                                <option value="custom">Upload Logo Sendiri</option>
                                <option value="none">Tidak Ditampilkan</option>
                            </x-ui.select>
                            <div x-show="rightMode === 'custom'" x-cloak>
                                <x-ui.input label="Upload File Logo Kanan (PNG/JPG/WEBP, maks 2 MB)" name="print_logo_right_file" type="file" accept="image/png,image/jpeg,image/webp" />
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-3 md:grid-cols-12 md:items-end">
                        <div class="md:col-span-5">
                            <x-ui.select label="Sumber Teks Kop Surat" name="print_kop_mode" x-model="kopMode">
                                <option value="sync">Sinkron Otomatis dari Profil Madrasah</option>
                                <option value="custom">Ketik Manual (Kustom)</option>
                            </x-ui.select>
                        </div>
                        <div class="md:col-span-7 flex flex-wrap gap-2">
                            <x-ui.button type="button" variant="secondary" size="sm" outline x-on:click="copyFromProfile()">
                                Salin Data dari Profil Madrasah ke Mode Manual
                            </x-ui.button>
                            <x-ui.button :href="route('academic.school')" variant="ghost" size="sm">
                                Buka Profil Madrasah
                            </x-ui.button>
                        </div>
                    </div>

                    <div class="grid gap-3 md:grid-cols-2">
                        <x-ui.input
                            label="Baris 1 Kop (Instansi / Naungan, Opsional)"
                            name="print_kop_line1"
                            x-model="line1"
                            placeholder="Kosongkan jika tidak perlu baris naungan di atas nama madrasah"
                        />
                        <div x-show="kopMode === 'sync'" class="rounded-box border border-base-300 bg-base-200/30 p-3 text-xs text-base-content/70">
                            Mode <strong>Sinkron</strong> aktif: Nama madrasah, alamat, dan kontak otomatis mengikuti menu <strong>Profil Madrasah</strong> ({{ $school->name }}).
                        </div>
                    </div>

                    <div x-show="kopMode === 'custom'" x-cloak class="grid gap-3 md:grid-cols-2">
                        <x-ui.input label="Baris 2 Kop (Nama Lembaga Kustom)" name="print_kop_line2" x-model="line2" />
                        <x-ui.input label="Baris 3 Kop (Alamat Kustom)" name="print_kop_line3" x-model="line3" />
                        <x-ui.input label="Baris 4 Kop (Kontak / NSM / NPSN, Opsional)" name="print_kop_line4" x-model="line4" />
                    </div>

                    <div class="grid gap-3 md:grid-cols-2">
                        <x-ui.input label="Kabupaten / Kota (Bawah Sampul)" name="print_cover_regency" :value="old('print_cover_regency', $school->print_cover_regency)" placeholder="Contoh: KABUPATEN BANDUNG" />
                        <x-ui.input label="Provinsi (Bawah Sampul)" name="print_cover_province" :value="old('print_cover_province', $school->print_cover_province)" placeholder="Contoh: PROVINSI JAWA BARAT" />
                    </div>
                </x-ui.card>

                <x-ui.card title="Titimangsa & Label Tanda Tangan" subtitle="Pilih tanggal pembagian rapor melalui kalender dan sesuaikan label jabatan pada seluruh lembar cetak">
                    <div class="grid gap-3 md:grid-cols-2">
                        <x-ui.input label="Tempat Cetak (Titimangsa)" name="report_place" :value="old('report_place', $activePeriod->report_place ?? 'Bandung')" required />
                        <x-ui.input label="Tanggal Pembagian Rapor" name="report_date" type="date" :value="old('report_date', $activePeriod->report_date?->format('Y-m-d'))" hint="Otomatis diformat tanggal Indonesia (contoh: 19 Desember 2026)" />
                        <x-ui.input label="Teks Pengantar TTD Pimpinan" name="print_sign_intro" :value="old('print_sign_intro', $school->printSetting('print_sign_intro'))" placeholder="Mengetahui" />
                        <x-ui.input label="Label Jabatan Pimpinan" name="print_headmaster_label" :value="old('print_headmaster_label', $school->printSetting('print_headmaster_label'))" placeholder="Kepala Madrasah" />
                        <x-ui.input label="Label Wali Kelas" name="print_homeroom_label" :value="old('print_homeroom_label', $school->printSetting('print_homeroom_label'))" placeholder="Wali Kelas" />
                        <x-ui.input label="Label Orang Tua / Wali" name="print_parent_label" :value="old('print_parent_label', $school->printSetting('print_parent_label'))" placeholder="Orang Tua/Wali" />
                        <x-ui.input label="Awalan Nomor Pegawai" name="print_id_prefix" :value="old('print_id_prefix', $school->printSetting('print_id_prefix'))" placeholder="NIP. / NUPTK. / NIY." />
                        <x-ui.input label="Batas Peringkat Ditampilkan di Rapor" name="top_rank_limit" type="number" min="1" max="50" :value="old('top_rank_limit', $activePeriod->top_rank_limit)" hint="Contoh: 5 berarti peringkat 1-5 ditampilkan" required />
                        <x-ui.input label="Teks Watermark Nilai/Rapor (Opsional)" name="watermark_text" :value="old('watermark_text', $activePeriod->watermark_text)" />
                    </div>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <x-ui.checkbox name="show_watermark" label="Tampilkan watermark teks pada halaman cetak rapor" :checked="(bool) old('show_watermark', $activePeriod->show_watermark)" />
                        <x-ui.checkbox name="print_show_attachment_watermark" label="Tampilkan logo watermark pada halaman Lampiran Rapor" :checked="(bool) old('print_show_attachment_watermark', $school->print_show_attachment_watermark ?? true)" />
                    </div>
                </x-ui.card>

                <details class="collapse collapse-arrow rounded-box border border-base-300 bg-base-100">
                    <summary class="collapse-title text-sm font-semibold">
                        Kustomisasi Judul & Label Dokumen (Opsional)
                    </summary>
                    <div class="collapse-content space-y-3 pt-1">
                        <p class="text-xs text-base-content/60">Biarkan standar jika tidak perlu mengubah judul masing-masing lembar cetak.</p>
                        <div class="grid gap-3 md:grid-cols-2">
                            <x-ui.input label="Judul Utama Sampul" name="print_cover_title" :value="old('print_cover_title', $school->printSetting('print_cover_title'))" />
                            <x-ui.input label="Subjudul Jenjang Sampul" name="print_cover_subtitle" :value="old('print_cover_subtitle', $school->printSetting('print_cover_subtitle'))" />
                            <x-ui.input label="Judul Halaman Identitas" name="print_biodata_title" :value="old('print_biodata_title', $school->printSetting('print_biodata_title'))" />
                            <x-ui.input label="Judul Halaman Nilai & Rapor" name="print_grades_title" :value="old('print_grades_title', $school->printSetting('print_grades_title'))" />
                            <x-ui.input label="Judul Halaman Rekap" name="print_recap_title" :value="old('print_recap_title', $school->printSetting('print_recap_title'))" />
                            <x-ui.input label="Label Fase Kurikulum" name="print_phase" :value="old('print_phase', $school->printSetting('print_phase'))" placeholder="D" />
                        </div>
                    </div>
                </details>

                <div class="flex flex-wrap items-center justify-between gap-2 rounded-box border border-base-300 bg-base-100 p-4">
                    <x-ui.button type="submit" name="reset_defaults" value="1" variant="ghost" size="sm">
                        Kembalikan ke Standar Default
                    </x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">
                        Simpan Pengaturan Cetak
                    </x-ui.button>
                </div>
            </form>
        @endif
    </div>
</x-layouts::app>
