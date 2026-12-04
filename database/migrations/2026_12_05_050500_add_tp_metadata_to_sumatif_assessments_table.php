<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah ringkasan TP/Lingkup Materi dan nilai batas ketercapaian pada penilaian sumatif.
     */
    public function up(): void
    {
        Schema::table('sumatif_assessments', function (Blueprint $table): void {
            $table->text('material_summary')->nullable()->after('title');
            $table->unsignedSmallInteger('threshold_score')->nullable()->after('material_summary');
        });
    }

    public function down(): void
    {
        Schema::table('sumatif_assessments', function (Blueprint $table): void {
            $table->dropColumn(['material_summary', 'threshold_score']);
        });
    }
};
