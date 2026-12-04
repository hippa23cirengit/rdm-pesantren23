<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Models\ActivityLog;
use App\Modules\AccessControl\Models\Role;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentMutation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolDataSeeder extends Seeder
{
    /**
     * Isi data contoh fiktif lengkap untuk pengujian lokal seluruh modul RDM.
     */
    public function run(): void
    {
        $guruRole = Role::query()->where('slug', 'guru_mapel')->firstOrFail();
        $walasRole = Role::query()->where('slug', 'wali_kelas')->firstOrFail();
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();

        $guruSalman = User::query()->where('email', 'guru@contoh.test')->firstOrFail();
        $guruHasan = User::query()->where('email', 'guru.admin@contoh.test')->firstOrFail();

        $guruFatimah = User::query()->firstOrCreate(
            ['email' => 'fatimah@contoh.test'],
            [
                'name' => 'Ustadzah Fatimah Fulanah, S.Pd.I.',
                'nuptk' => '9000000000000004',
                'nik' => '3200000000000004',
                'password' => Hash::make(User::DEFAULT_PASSWORD),
                'is_active' => true,
            ],
        );
        $guruFatimah->roles()->sync([$guruRole->id, $walasRole->id]);

        $guruRidwan = User::query()->firstOrCreate(
            ['email' => 'ridwan@contoh.test'],
            [
                'name' => 'Ustadz Ridwan Fulan, S.Ag.',
                'nuptk' => '9000000000000005',
                'nik' => '3200000000000005',
                'password' => Hash::make(User::DEFAULT_PASSWORD),
                'is_active' => true,
            ],
        );
        $guruRidwan->roles()->sync([$guruRole->id, $walasRole->id]);

        $guruHasan->roles()->sync([$adminRole->id, $guruRole->id]);

        SchoolProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'name' => 'MTs Persis 23 Cirengit',
                'nsm' => '121232040000',
                'npsn' => '121232040168',
                'mudir' => 'Ustadz Ahmad Fulan, M.Pd.',
                'mudir_nip' => '198000000000000001',
                'curriculum_head' => 'Ustadz Hasan Fulan, S.Pd.I.',
                'address' => 'Kabupaten Bandung, Jawa Barat',
                'phone' => '(022) 0000-0000',
            ],
        );

        AcademicPeriod::query()->update(['is_active' => false]);
        $period = AcademicPeriod::query()->updateOrCreate(
            ['academic_year' => '2025/2026', 'semester' => 'ganjil'],
            [
                'is_active' => true,
                'report_place' => 'Kabupaten Bandung',
                'report_date' => '2025-12-20',
                'watermark_text' => 'MTs Persis 23 Cirengit',
                'show_watermark' => false,
                'top_rank_limit' => 5,
                'default_weight_nh' => 70,
                'default_weight_pts' => 0,
                'default_weight_pas' => 30,
                'min_attendance_percent' => 80,
                'max_unfinished_subjects' => 2,
                'min_attitude_score' => 70,
            ],
        );

        $kurikulumMerdeka = Curriculum::query()->updateOrCreate(
            ['code' => 'KURMED'],
            ['name' => 'Kurikulum Merdeka', 'is_default' => true],
        );

        $gSyariah = SubjectGroup::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'name' => "Al-Ulum Asy-Syar'iyyah"], ['sort_order' => 1]);
        $gInsaniyah = SubjectGroup::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'name' => 'Al-Ulum Al-Insaniyah'], ['sort_order' => 2]);
        $gKauniyah = SubjectGroup::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'name' => 'Al-Ulum Al-Kauniyah'], ['sort_order' => 3]);
        $gUnggulan = SubjectGroup::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'name' => 'Program Unggulan'], ['sort_order' => 4]);

        $fqh7 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'FQH-7'], ['subject_group_id' => $gSyariah->id, 'name' => 'Fiqih', 'grade_level' => 'VII', 'kkm' => 75]);
        $aqd7 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'AQD-7'], ['subject_group_id' => $gSyariah->id, 'name' => 'Aqidah Akhlaq', 'grade_level' => 'VII', 'kkm' => 75]);
        $arb7 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'ARB-7'], ['subject_group_id' => $gInsaniyah->id, 'name' => 'Bahasa Arab', 'grade_level' => 'VII', 'kkm' => 72]);
        $mtk7 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'MTK-7'], ['subject_group_id' => $gKauniyah->id, 'name' => 'Matematika', 'grade_level' => 'VII', 'kkm' => 70]);
        $thf7 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'THF-7'], ['subject_group_id' => $gUnggulan->id, 'name' => 'Tahfidz Al-Quran', 'grade_level' => 'VII', 'kkm' => 78]);

        $fqh8 = Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'FQH-8'], ['subject_group_id' => $gSyariah->id, 'name' => 'Fiqih', 'grade_level' => 'VIII', 'kkm' => 75]);
        Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'ARB-8'], ['subject_group_id' => $gInsaniyah->id, 'name' => 'Bahasa Arab', 'grade_level' => 'VIII', 'kkm' => 75]);
        Subject::query()->updateOrCreate(['curriculum_id' => $kurikulumMerdeka->id, 'code' => 'FQH-9'], ['subject_group_id' => $gSyariah->id, 'name' => 'Fiqih', 'grade_level' => 'IX', 'kkm' => 78]);

        $c7a = Classroom::query()->updateOrCreate(['academic_period_id' => $period->id, 'name' => 'VII A'], ['curriculum_id' => $kurikulumMerdeka->id, 'grade_level' => 'VII', 'homeroom_teacher_id' => $guruSalman->id]);
        $c8a = Classroom::query()->updateOrCreate(['academic_period_id' => $period->id, 'name' => 'VIII A'], ['curriculum_id' => $kurikulumMerdeka->id, 'grade_level' => 'VIII', 'homeroom_teacher_id' => $guruFatimah->id]);
        $c9a = Classroom::query()->updateOrCreate(['academic_period_id' => $period->id, 'name' => 'IX A'], ['curriculum_id' => $kurikulumMerdeka->id, 'grade_level' => 'IX', 'homeroom_teacher_id' => $guruRidwan->id]);

        $taFqh7 = TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c7a->id, 'subject_id' => $fqh7->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruSalman->id, 'weekly_hours' => 2, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'draft'],
        );
        $taAqd7 = TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c7a->id, 'subject_id' => $aqd7->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruHasan->id, 'weekly_hours' => 2, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'submitted', 'submitted_at' => now()],
        );
        $taArb7 = TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c7a->id, 'subject_id' => $arb7->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruFatimah->id, 'weekly_hours' => 3, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'submitted', 'submitted_at' => now()],
        );
        $taMtk7 = TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c7a->id, 'subject_id' => $mtk7->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruRidwan->id, 'weekly_hours' => 4, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'draft'],
        );
        TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c7a->id, 'subject_id' => $thf7->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruSalman->id, 'weekly_hours' => 4, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'submitted', 'submitted_at' => now()],
        );
        TeachingAssignment::query()->updateOrCreate(
            ['classroom_id' => $c8a->id, 'subject_id' => $fqh8->id],
            ['academic_period_id' => $period->id, 'teacher_id' => $guruSalman->id, 'weekly_hours' => 2, 'weight_nh' => 3, 'weight_pts' => 0, 'weight_pas' => 1, 'status' => 'submitted', 'submitted_at' => now()],
        );

        $s1 = Student::query()->updateOrCreate(['nis' => '2025001'], ['nisn' => '0120000001', 'name' => 'Ahmad Fulan', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '2012-05-10', 'origin_school' => 'SDN Contoh 01', 'father_name' => 'Bapak Ahmad', 'status' => 'active']);
        $s2 = Student::query()->updateOrCreate(['nis' => '2025002'], ['nisn' => '0120000002', 'name' => 'Siti Fulanah', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '2012-07-18', 'origin_school' => 'MI Contoh 02', 'father_name' => 'Bapak Siti', 'status' => 'active']);
        $s3 = Student::query()->updateOrCreate(['nis' => '2025003'], ['nisn' => '0120000003', 'name' => 'Zaid Fulan', 'gender' => 'L', 'birth_place' => 'Garut', 'birth_date' => '2012-03-03', 'origin_school' => 'SDN Contoh 03', 'father_name' => 'Bapak Zaid', 'status' => 'active']);
        $s4 = Student::query()->updateOrCreate(['nis' => '2024014'], ['nisn' => '0110000014', 'name' => 'Aisyah Fulanah', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '2011-08-21', 'origin_school' => 'MI Contoh 01', 'father_name' => 'Bapak Aisyah', 'status' => 'active']);
        $s5 = Student::query()->updateOrCreate(['nis' => '2023009'], ['nisn' => '0100000009', 'name' => 'Umar Fulan', 'gender' => 'L', 'birth_place' => 'Cimahi', 'birth_date' => '2010-01-12', 'origin_school' => 'SDN Contoh 04', 'father_name' => 'Bapak Umar', 'status' => 'transferred']);
        $s6 = Student::query()->updateOrCreate(['nis' => '2022001'], ['nisn' => '0090000001', 'name' => 'Hafidz Fulan', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '2009-04-11', 'origin_school' => 'MI Contoh 05', 'father_name' => 'Bapak Hafidz', 'status' => 'graduated']);

        StudentEnrollment::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s1->id], ['classroom_id' => $c7a->id, 'is_active' => true]);
        StudentEnrollment::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s2->id], ['classroom_id' => $c7a->id, 'is_active' => true]);
        StudentEnrollment::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s3->id], ['classroom_id' => $c7a->id, 'is_active' => true]);
        StudentEnrollment::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s4->id], ['classroom_id' => $c8a->id, 'is_active' => true]);
        StudentEnrollment::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s5->id], ['classroom_id' => $c9a->id, 'is_active' => false]);

        StudentMutation::query()->updateOrCreate(['student_id' => $s5->id, 'category' => 'transferred'], ['academic_period_id' => $period->id, 'last_classroom_name' => 'IX A', 'mutation_date' => '2025-10-15', 'reason' => 'Pindah domisili keluarga', 'destination_school' => 'MTs Contoh Kota', 'letter_number' => '012/MTs.23/X/2025']);
        StudentMutation::query()->updateOrCreate(['student_id' => $s6->id, 'category' => 'graduated'], ['academic_period_id' => $period->id, 'last_classroom_name' => 'IX A', 'mutation_date' => '2025-06-20', 'reason' => 'Lulus Tahun Pelajaran 2024/2025', 'destination_school' => 'MA Persis Contoh', 'letter_number' => '001/SKL/MTs.23/2025']);

        $nh1 = SumatifAssessment::query()->updateOrCreate(['teaching_assignment_id' => $taFqh7->id, 'sort_order' => 1], ['title' => 'Sumatif 1']);
        $nh2 = SumatifAssessment::query()->updateOrCreate(['teaching_assignment_id' => $taFqh7->id, 'sort_order' => 2], ['title' => 'Sumatif 2']);
        $nh3 = SumatifAssessment::query()->updateOrCreate(['teaching_assignment_id' => $taFqh7->id, 'sort_order' => 3], ['title' => 'Sumatif 3']);

        foreach ([[$s1, 84, 86, 88, 85, 86, 'B', true], [$s2, 92, 94, 90, 91, 92, 'A', true], [$s3, 70, 72, 74, 70, 72, 'C', false]] as [$st, $a, $b, $c, $pas, $hpa, $pred, $ok]) {
            SumatifScore::query()->updateOrCreate(['sumatif_assessment_id' => $nh1->id, 'student_id' => $st->id], ['score' => $a]);
            SumatifScore::query()->updateOrCreate(['sumatif_assessment_id' => $nh2->id, 'student_id' => $st->id], ['score' => $b]);
            SumatifScore::query()->updateOrCreate(['sumatif_assessment_id' => $nh3->id, 'student_id' => $st->id], ['score' => $c]);
            TermExamScore::query()->updateOrCreate(['teaching_assignment_id' => $taFqh7->id, 'student_id' => $st->id], ['pts_score' => null, 'pas_score' => $pas]);
            FinalGrade::query()->updateOrCreate(['teaching_assignment_id' => $taFqh7->id, 'student_id' => $st->id], ['rph' => (int) round(($a + $b + $c) / 3), 'pts' => null, 'pas' => $pas, 'hpa' => $hpa, 'predicate' => $pred, 'is_passed' => $ok]);
        }

        foreach ([$taAqd7, $taArb7, $taMtk7] as $ta) {
            FinalGrade::query()->updateOrCreate(['teaching_assignment_id' => $ta->id, 'student_id' => $s1->id], ['rph' => 85, 'pas' => 84, 'hpa' => 85, 'predicate' => 'B', 'is_passed' => true]);
            FinalGrade::query()->updateOrCreate(['teaching_assignment_id' => $ta->id, 'student_id' => $s2->id], ['rph' => 92, 'pas' => 90, 'hpa' => 92, 'predicate' => 'A', 'is_passed' => true]);
            FinalGrade::query()->updateOrCreate(['teaching_assignment_id' => $ta->id, 'student_id' => $s3->id], ['rph' => 74, 'pas' => 75, 'hpa' => 74, 'predicate' => 'C', 'is_passed' => $ta->id !== $taAqd7->id]);
        }

        $pramuka = Extracurricular::query()->updateOrCreate(['name' => 'Pramuka'], ['coordinator_id' => $guruSalman->id, 'schedule' => 'Sabtu, 13.30 WIB']);
        $tahfidzEkskul = Extracurricular::query()->updateOrCreate(['name' => 'Tahfidz Club'], ['coordinator_id' => $guruHasan->id, 'schedule' => 'Rabu, 14.00 WIB']);
        Extracurricular::query()->updateOrCreate(['name' => 'Pencak Silat'], ['coordinator_id' => $guruRidwan->id, 'schedule' => 'Jumat, 15.30 WIB']);

        StudentExtracurricular::query()->updateOrCreate(['academic_period_id' => $period->id, 'extracurricular_id' => $pramuka->id, 'student_id' => $s1->id], ['score' => 88, 'predicate' => 'Baik', 'note' => 'Aktif mengikuti latihan mingguan']);
        StudentExtracurricular::query()->updateOrCreate(['academic_period_id' => $period->id, 'extracurricular_id' => $tahfidzEkskul->id, 'student_id' => $s2->id], ['score' => 94, 'predicate' => 'Sangat Baik', 'note' => 'Hafalan lancar dan tertib']);

        StudentAttendance::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s1->id], ['classroom_id' => $c7a->id, 'sick' => 1, 'permission' => 1, 'absent' => 0]);
        StudentAttendance::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s2->id], ['classroom_id' => $c7a->id, 'sick' => 0, 'permission' => 0, 'absent' => 0]);
        StudentAttendance::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s3->id], ['classroom_id' => $c7a->id, 'sick' => 2, 'permission' => 1, 'absent' => 3]);

        StudentPersonality::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s1->id], ['classroom_id' => $c7a->id, 'ibadah' => 88, 'akhlaq' => 87, 'kerajinan' => 85, 'kedisiplinan' => 86, 'kerapihan' => 84, 'kebersihan' => 86]);
        StudentPersonality::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s2->id], ['classroom_id' => $c7a->id, 'ibadah' => 94, 'akhlaq' => 93, 'kerajinan' => 92, 'kedisiplinan' => 91, 'kerapihan' => 90, 'kebersihan' => 92]);
        StudentPersonality::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s3->id], ['classroom_id' => $c7a->id, 'ibadah' => 78, 'akhlaq' => 77, 'kerajinan' => 75, 'kedisiplinan' => 74, 'kerapihan' => 76, 'kebersihan' => 76]);

        StudentAchievement::query()->firstOrCreate(['academic_period_id' => $period->id, 'student_id' => $s2->id, 'title' => 'Juara 1 Musabaqah Hifdzil Quran Tingkat Kecamatan'], ['classroom_id' => $c7a->id, 'type' => 'Non-Akademik', 'year' => '2025']);
        StudentAchievement::query()->firstOrCreate(['academic_period_id' => $period->id, 'student_id' => $s1->id, 'title' => 'Peringkat 2 Lomba Cerdas Cermat PAI'], ['classroom_id' => $c7a->id, 'type' => 'Akademik', 'year' => '2025']);

        StudentHomeroomNote::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s1->id], ['classroom_id' => $c7a->id, 'note' => 'Ananda Ahmad Fulan menunjukkan kedisiplinan dan semangat belajar yang baik.', 'promotion_status' => 'auto']);
        StudentHomeroomNote::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s2->id], ['classroom_id' => $c7a->id, 'note' => 'Ananda Siti Fulanah sangat tekun dan menjadi teladan di kelas.', 'promotion_status' => 'auto']);
        StudentHomeroomNote::query()->updateOrCreate(['academic_period_id' => $period->id, 'student_id' => $s3->id], ['classroom_id' => $c7a->id, 'note' => 'Ananda Zaid Fulan perlu meningkatkan kehadiran dan mengulang materi yang belum tuntas.', 'promotion_status' => 'auto']);

        if (ActivityLog::query()->count() === 0) {
            ActivityLog::query()->create(['actor_label' => 'Proktor Contoh melakukan setup awal sistem', 'level' => 'Proktor', 'description' => 'Inisialisasi data awal periode 2025/2026 Ganjil', 'status' => 'Berhasil']);
        }
    }
}
