<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table): void {
            $table->string('app_name', 100)->nullable()->after('phone');
            $table->string('app_tagline', 150)->nullable()->after('app_name');
            $table->string('app_logo_path', 255)->nullable()->after('app_tagline');
            $table->string('login_help_text', 255)->nullable()->after('app_logo_path');
            $table->string('school_type', 20)->default('mts')->after('login_help_text');
            $table->string('institution_label', 40)->default('Madrasah')->after('school_type');
            $table->string('student_label', 40)->default('Santri')->after('institution_label');
            $table->string('headmaster_title', 50)->default('Kepala Madrasah')->after('student_label');
            $table->string('default_user_password', 100)->nullable()->after('headmaster_title');
            $table->timestamp('setup_completed_at')->nullable()->after('print_show_attachment_watermark');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_system_superadmin')->default(false)->after('is_active')->index();
        });

        // Tandai instalasi existing yang sudah memiliki profil sekolah agar tidak memicu ulang setup awal.
        if (Schema::hasTable('school_profiles')) {
            DB::table('school_profiles')
                ->whereNull('setup_completed_at')
                ->update(['setup_completed_at' => now()]);
        }

        // Tandai Super Admin existing agar kompatibel mundur pasca upgrade.
        if (Schema::hasTable('roles') && Schema::hasTable('role_user')) {
            $superadminRoleId = DB::table('roles')->where('slug', 'superadmin')->value('id');
            if ($superadminRoleId !== null) {
                $userIds = DB::table('role_user')
                    ->where('role_id', $superadminRoleId)
                    ->pluck('user_id')
                    ->all();

                if ($userIds !== []) {
                    DB::table('users')
                        ->whereIn('id', $userIds)
                        ->update(['is_system_superadmin' => true]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['is_system_superadmin']);
            $table->dropColumn('is_system_superadmin');
        });

        Schema::table('school_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'app_name',
                'app_tagline',
                'app_logo_path',
                'login_help_text',
                'school_type',
                'institution_label',
                'student_label',
                'headmaster_title',
                'default_user_password',
                'setup_completed_at',
            ]);
        });
    }
};
