<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jadikan kolom NIS santri bersifat opsional (nullable) agar input cukup mewajibkan NISN.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->string('nis', 30)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->string('nis', 30)->nullable(false)->change();
        });
    }
};
