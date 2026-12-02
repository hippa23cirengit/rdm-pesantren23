<?php

use App\Modules\Academic\Http\Controllers\ShowAcademicController;
use App\Modules\Academic\Http\Controllers\ShowClassroomsController;
use App\Modules\Academic\Http\Controllers\ShowSchoolProfileController;
use App\Modules\Academic\Http\Controllers\ShowSubjectsController;
use App\Modules\Academic\Http\Controllers\ShowTeachingAssignmentsController;
use App\Modules\AccessControl\Http\Controllers\LoginController;
use App\Modules\AccessControl\Http\Controllers\LogoutController;
use App\Modules\AccessControl\Http\Controllers\ResetPasswordController;
use App\Modules\AccessControl\Http\Controllers\SendPasswordResetLinkController;
use App\Modules\AccessControl\Http\Controllers\ShowBackupRestoreController;
use App\Modules\AccessControl\Http\Controllers\ShowDashboardController;
use App\Modules\AccessControl\Http\Controllers\ShowForgotPasswordController;
use App\Modules\AccessControl\Http\Controllers\ShowLoginController;
use App\Modules\AccessControl\Http\Controllers\ShowResetPasswordController;
use App\Modules\AccessControl\Http\Controllers\ShowRolesController;
use App\Modules\AccessControl\Http\Controllers\ShowUsersController;
use App\Modules\Grading\Http\Controllers\ShowGradingController;
use App\Modules\Grading\Http\Controllers\ShowGradingSasController;
use App\Modules\Grading\Http\Controllers\ShowGradingStatusController;
use App\Modules\Grading\Http\Controllers\ShowGradingSumatifController;
use App\Modules\Grading\Http\Controllers\ShowGradingWeightsController;
use App\Modules\Homeroom\Http\Controllers\ShowExtracurricularDutyController;
use App\Modules\Homeroom\Http\Controllers\ShowExtracurricularsController;
use App\Modules\Homeroom\Http\Controllers\ShowHomeroomAchievementsController;
use App\Modules\Homeroom\Http\Controllers\ShowHomeroomAttendanceController;
use App\Modules\Homeroom\Http\Controllers\ShowHomeroomController;
use App\Modules\Homeroom\Http\Controllers\ShowHomeroomNotesController;
use App\Modules\Homeroom\Http\Controllers\ShowHomeroomStudentsController;
use App\Modules\ReportCards\Http\Controllers\ShowReportCardsController;
use App\Modules\ReportCards\Http\Controllers\ShowReportSettingsController;
use App\Modules\Students\Http\Controllers\ShowAlumniMutationsController;
use App\Modules\Students\Http\Controllers\ShowStudentPromotionsController;
use App\Modules\Students\Http\Controllers\ShowStudentsController;
use App\Modules\Students\Http\Controllers\ShowStudentTransfersController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', ShowLoginController::class)->name('login');
    Route::post('/masuk', LoginController::class)->name('login.store');

    Route::get('/lupa-password', ShowForgotPasswordController::class)->name('password.request');
    Route::post('/lupa-password', SendPasswordResetLinkController::class)->name('password.email');

    Route::get('/reset-password/{token}', ShowResetPasswordController::class)->name('password.reset');
    Route::post('/reset-password', ResetPasswordController::class)->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', static fn () => redirect()->route('dashboard'));
    Route::get('/beranda', ShowDashboardController::class)->name('dashboard');
    Route::post('/keluar', LogoutController::class)->name('logout');

    // Lembaga & Guru
    Route::get('/lembaga/profil', ShowSchoolProfileController::class)
        ->middleware('can:academic.settings.manage')
        ->name('academic.school');
    Route::get('/akademik', ShowAcademicController::class)
        ->middleware('can:academic.settings.manage')
        ->name('academic.index');
    Route::get('/lembaga/mapel', ShowSubjectsController::class)
        ->middleware('can:academic.subjects.manage')
        ->name('academic.subjects');
    Route::get('/lembaga/kelas', ShowClassroomsController::class)
        ->middleware('can:academic.subjects.manage')
        ->name('academic.classrooms');
    Route::get('/guru/mengajar', ShowTeachingAssignmentsController::class)
        ->middleware('can:academic.subjects.manage')
        ->name('academic.assignments');

    // Santri
    Route::get('/santri', ShowStudentsController::class)
        ->middleware('can:students.records.manage')
        ->name('students.index');
    Route::get('/santri/pindah-kelas', ShowStudentTransfersController::class)
        ->middleware('can:students.records.manage')
        ->name('students.transfers');
    Route::get('/santri/naik-kelas', ShowStudentPromotionsController::class)
        ->middleware('can:students.records.manage')
        ->name('students.promotions');
    Route::get('/santri/alumni-mutasi', ShowAlumniMutationsController::class)
        ->middleware('can:students.records.manage')
        ->name('students.alumni');

    // Penilaian Guru Pengampu (Beranda, Bobot, Penilaian, Sumatif, PAS/SAS)
    Route::get('/penilaian', ShowGradingController::class)
        ->middleware('can:grading.scores.input')
        ->name('grading.index');
    Route::get('/penilaian/bobot', ShowGradingWeightsController::class)
        ->middleware('can:grading.scores.input')
        ->name('grading.weights');
    Route::get('/penilaian/sumatif', ShowGradingSumatifController::class)
        ->middleware('can:grading.scores.input')
        ->name('grading.sumatif');
    Route::get('/penilaian/sas', ShowGradingSasController::class)
        ->middleware('can:grading.scores.input')
        ->name('grading.sas');

    // Tugas Tambahan: Ekstrakurikuler & Wali Kelas
    Route::get('/tugas-tambahan/ekstrakurikuler', ShowExtracurricularDutyController::class)
        ->middleware('can:homeroom.extracurricular.manage')
        ->name('homeroom.extracurricular-duty');
    Route::get('/wali-kelas', ShowHomeroomController::class)
        ->middleware('can:homeroom.progress.view')
        ->name('homeroom.index');
    Route::get('/wali-kelas/santri', ShowHomeroomStudentsController::class)
        ->middleware('can:homeroom.progress.view')
        ->name('homeroom.students');
    Route::get('/wali-kelas/absensi-kepribadian', ShowHomeroomAttendanceController::class)
        ->middleware('can:homeroom.attendance.manage')
        ->name('homeroom.attendance');
    Route::get('/wali-kelas/prestasi', ShowHomeroomAchievementsController::class)
        ->middleware('can:homeroom.progress.view')
        ->name('homeroom.achievements');
    Route::get('/wali-kelas/catatan', ShowHomeroomNotesController::class)
        ->middleware('can:homeroom.notes.edit')
        ->name('homeroom.notes');

    // Rapor
    Route::get('/rapor/ekstrakurikuler', ShowExtracurricularsController::class)
        ->middleware('can:homeroom.extracurricular.manage')
        ->name('homeroom.extracurriculars');
    Route::get('/rapor/pengaturan-cetak', ShowReportSettingsController::class)
        ->middleware('can:academic.settings.manage')
        ->name('report-cards.settings');
    Route::get('/rapor/status-nilai', ShowGradingStatusController::class)
        ->middleware('can:homeroom.progress.view')
        ->name('grading.status');
    Route::get('/rapor', ShowReportCardsController::class)
        ->middleware('can:report_cards.ledger.view')
        ->name('report-cards.index');

    // Pengguna & Administrasi
    Route::get('/pengguna', ShowUsersController::class)
        ->middleware('can:access_control.users.manage')
        ->name('users.index');
    Route::get('/administrasi/peran', ShowRolesController::class)
        ->middleware('can:access_control.users.manage')
        ->name('access-control.roles');
    Route::get('/administrasi/backup-restore', ShowBackupRestoreController::class)
        ->middleware('can:access_control.users.manage')
        ->name('access-control.backup');
});
