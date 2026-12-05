<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom penyimpanan teks Capaian Kompetensi per nilai akhir santri.
     */
    public function up(): void
    {
        Schema::table('final_grades', function (Blueprint $table): void {
            $table->text('competency_description')->nullable()->after('is_passed');
            $table->boolean('is_competency_customized')->default(false)->after('competency_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('final_grades', function (Blueprint $table): void {
            $table->dropColumn(['competency_description', 'is_competency_customized']);
        });
    }
};
