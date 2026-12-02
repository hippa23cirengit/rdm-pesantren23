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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('nuptk', 30)->nullable()->unique()->after('name');
            $table->string('nik', 20)->nullable()->unique()->after('nuptk');
            $table->boolean('is_active')->default(true)->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['nuptk']);
            $table->dropUnique(['nik']);
            $table->dropColumn(['nuptk', 'nik', 'is_active']);
        });
    }
};
