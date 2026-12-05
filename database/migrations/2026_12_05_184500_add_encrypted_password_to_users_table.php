<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom kata sandi terenkripsi untuk fitur pratinjau kata sandi guru oleh admin berizin.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->text('encrypted_password')->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('encrypted_password');
        });
    }
};
