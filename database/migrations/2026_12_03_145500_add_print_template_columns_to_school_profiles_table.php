<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table): void {
            $table->string('print_logo_left_mode', 20)->default('none')->after('phone');
            $table->string('print_logo_left_path', 255)->nullable()->after('print_logo_left_mode');
            $table->string('print_logo_right_mode', 20)->default('default')->after('print_logo_left_path');
            $table->string('print_logo_right_path', 255)->nullable()->after('print_logo_right_mode');
            $table->string('print_kop_mode', 20)->default('sync')->after('print_logo_right_path');
            $table->string('print_kop_line1', 180)->nullable()->default('KEMENTERIAN AGAMA REPUBLIK INDONESIA')->after('print_kop_mode');
            $table->string('print_kop_line2', 180)->nullable()->after('print_kop_line1');
            $table->string('print_kop_line3', 255)->nullable()->after('print_kop_line2');
            $table->string('print_kop_line4', 255)->nullable()->after('print_kop_line3');
            $table->string('print_cover_title', 120)->default('LAPORAN HASIL BELAJAR')->after('print_kop_line4');
            $table->string('print_cover_subtitle', 120)->default('MADRASAH TSANAWIYAH (MTs)')->after('print_cover_title');
            $table->string('print_cover_regency', 100)->nullable()->default('KABUPATEN BANDUNG')->after('print_cover_subtitle');
            $table->string('print_cover_province', 100)->nullable()->default('PROVINSI JAWA BARAT')->after('print_cover_regency');
            $table->string('print_biodata_title', 120)->default('IDENTITAS PESERTA DIDIK')->after('print_cover_province');
            $table->string('print_grades_title', 120)->default('CAPAIAN HASIL BELAJAR')->after('print_biodata_title');
            $table->string('print_recap_title', 120)->default('REKAP HASIL BELAJAR')->after('print_grades_title');
            $table->string('print_phase', 20)->default('D')->after('print_recap_title');
            $table->string('print_sign_intro', 80)->default('Mengetahui')->after('print_phase');
            $table->string('print_headmaster_label', 80)->default('Kepala Madrasah')->after('print_sign_intro');
            $table->string('print_homeroom_label', 80)->default('Wali Kelas')->after('print_headmaster_label');
            $table->string('print_parent_label', 80)->default('Orang Tua/Wali')->after('print_homeroom_label');
            $table->string('print_id_prefix', 20)->default('NIP.')->after('print_parent_label');
            $table->boolean('print_show_attachment_watermark')->default(true)->after('print_id_prefix');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'print_logo_left_mode',
                'print_logo_left_path',
                'print_logo_right_mode',
                'print_logo_right_path',
                'print_kop_mode',
                'print_kop_line1',
                'print_kop_line2',
                'print_kop_line3',
                'print_kop_line4',
                'print_cover_title',
                'print_cover_subtitle',
                'print_cover_regency',
                'print_cover_province',
                'print_biodata_title',
                'print_grades_title',
                'print_recap_title',
                'print_phase',
                'print_sign_intro',
                'print_headmaster_label',
                'print_homeroom_label',
                'print_parent_label',
                'print_id_prefix',
                'print_show_attachment_watermark',
            ]);
        });
    }
};
