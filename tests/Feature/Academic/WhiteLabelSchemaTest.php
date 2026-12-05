<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('memiliki kolom white-label pada tabel school_profiles dan is_system_superadmin pada tabel users', function () {
    expect(Schema::hasColumns('school_profiles', [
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
    ]))->toBeTrue();

    expect(Schema::hasColumns('users', [
        'is_system_superadmin',
    ]))->toBeTrue();
});
