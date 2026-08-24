<?php

namespace Database\Seeders;

use App\Models\ArAsset;
use App\Models\Assignment;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LmsSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Create Administrator
        $admin = User::firstOrCreate(
            ['email' => 'admin@lms.ac.id'],
            [
                'name' => 'Administrator LMS',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 1. Create Dosen
        $dosen = User::firstOrCreate(
            ['email' => 'dosen@lms.ac.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );

        $dosen2 = User::firstOrCreate(
            ['email' => 'ahmad@lms.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );

        // 2. Create Students for Attendance & LMS demo
        $students = [];
        for ($i = 1; $i <= 5; $i++) {
            $students[] = User::firstOrCreate(
                ['email' => "student{$i}@lms.ac.id"],
                [
                    'name' => "Mahasiswa {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'mahasiswa',
                    'nim' => '2026010' . $i,
                    'study_program' => 'Teknik Mesin',
                    'class_name' => 'TM-3A',
                ]
            );
        }

        // 3. Create AR Assets (Using valid existing storage files)
        $gearBoxAr = ArAsset::firstOrCreate(
            ['title' => 'Gear Box System'],
            [
                'user_id' => $dosen->id,
                'description' => 'Model 3D transmisi roda gigi otomatis untuk simulasi perbandingan rasio kecepatan.',
                'category' => 'Transmisi',
                'marker_image_path' => 'ar_assets/markers/oR8nES2ikZ21PjLc9ZDAPYsM2dADu8b3TadKZQGk.png',
                'pattern_file_path' => 'ar_assets/patterns/PdfHtkTPY6PrnZIpNr86gGqi7JGKi560nyMTBGUV.txt',
                'model_file_path' => 'ar_assets/models/8mIFmNzeeDVzFvaK7fncJgnnD4DXa2XsksPYFV6E.glb',
                'visibility' => 'shared',
            ]
        );

        $bearingAr = ArAsset::firstOrCreate(
            ['title' => 'Bearing Assembly'],
            [
                'user_id' => $dosen2->id,
                'description' => 'Model 3D bantalan peluru (ball bearing) untuk mengurangi gesekan poros transmisi.',
                'category' => 'Komponen',
                'marker_image_path' => 'ar_assets/markers/9rrmPLhlFCaKhWKjZpjwBZNRf4qF4pTbzvHFgv2e.png',
                'pattern_file_path' => 'ar_assets/patterns/1L6wvQoT92S50MKSZXiAcg7WUn4VZ1fHxMSWsZYP.txt',
                'model_file_path' => 'ar_assets/models/Ws3ZTUBxCg3hNXh65aqckeniakgFHDuU8IJ9cPHj.glb',
                'visibility' => 'shared',
            ]
        );

        $pistonAr = ArAsset::firstOrCreate(
            ['title' => 'Piston Engine 4-Stroke'],
            [
                'user_id' => $dosen->id,
                'description' => 'Model 3D piston mesin 4 langkah dengan animasi pergerakan silinder.',
                'category' => 'Mesin',
                'marker_image_path' => 'ar_assets/markers/oR8nES2ikZ21PjLc9ZDAPYsM2dADu8b3TadKZQGk.png',
                'pattern_file_path' => 'ar_assets/patterns/PdfHtkTPY6PrnZIpNr86gGqi7JGKi560nyMTBGUV.txt',
                'model_file_path' => 'ar_assets/models/8mIFmNzeeDVzFvaK7fncJgnnD4DXa2XsksPYFV6E.glb',
                'visibility' => 'shared',
            ]
        );

        // 4. Create Courses & Enroll Students
        $coursesData = [
            [
                'code' => 'TMS101',
                'name' => 'Teknik Mesin Dasar',
                'semester_level' => 1,
                'sks' => 3,
                'academic_year' => '2026/2027',
                'academic_term' => 'ganjil',
                'description' => 'Pengenalan prinsip dasar ilmu teknik mesin, hukum termodinamika, mekanika fluida, serta analisis elemen mesin.',
                'status' => 'published',
            ],
            [
                'code' => 'TMS202',
                'name' => 'Sistem Transmisi',
                'semester_level' => 3,
                'sks' => 3,
                'academic_year' => '2026/2027',
                'academic_term' => 'ganjil',
                'description' => 'Studi mendalam mengenai mekanisme transmisi daya, roda gigi, poros, pasak, dan kopling mekanis.',
                'status' => 'published',
            ],
            [
                'code' => 'TMS303',
                'name' => 'Termodinamika Teknik',
                'semester_level' => 5,
                'sks' => 4,
                'academic_year' => '2026/2027',
                'academic_term' => 'genap',
                'description' => 'Analisis siklus energi, hukum termodinamika I dan II, serta perpindahan panas pada sistem mesin.',
                'status' => 'published',
            ],
        ];

        foreach ($coursesData as $idx => $cData) {
            $cData['teacher_id'] = ($idx === 1) ? $dosen2->id : $dosen->id;
            $course = Course::firstOrCreate(['code' => $cData['code']], $cData);

            // Team Teaching setup: assign co-teacher
            $coTeacherId = ($idx === 1) ? $dosen->id : $dosen2->id;
            \App\Models\CourseTeacher::firstOrCreate([
                'course_id' => $course->id,
                'user_id' => $coTeacherId,
            ], [
                'role' => 'co_teacher',
                'permissions' => \App\Models\CourseTeacher::getDefaultPermissions('co_teacher'),
            ]);

            // Question Bank Collections setup
            if ($course->code === 'TMS101') {
                \App\Models\QuestionBankCollection::firstOrCreate([
                    'course_id' => $course->id,
                    'name' => 'Bank Soal UTS 2026/2027',
                ], [
                    'description' => 'Koleksi butir soal Ujian Tengah Semester mata kuliah Teknik Mesin Dasar.',
                    'owner_id' => $dosen->id,
                    'visibility' => 'shared',
                ]);
                \App\Models\QuestionBankCollection::firstOrCreate([
                    'course_id' => $course->id,
                    'name' => 'Bank Soal Post-Test & Latihan',
                ], [
                    'description' => 'Koleksi soal latihan mandiri dan evaluasi pertemuan mingguan.',
                    'owner_id' => $dosen2->id,
                    'visibility' => 'shared',
                ]);
            } elseif ($course->code === 'TMS202') {
                \App\Models\QuestionBankCollection::firstOrCreate([
                    'course_id' => $course->id,
                    'name' => 'Bank Soal Elemen Transmisi',
                ], [
                    'description' => 'Koleksi soal seputar poros, pasak, bantalan, dan roda gigi.',
                    'owner_id' => $dosen2->id,
                    'visibility' => 'shared',
                ]);
            } elseif ($course->code === 'TMS303') {
                \App\Models\QuestionBankCollection::firstOrCreate([
                    'course_id' => $course->id,
                    'name' => 'Bank Soal Termodinamika & Kalor',
                ], [
                    'description' => 'Koleksi soal siklus energi, hukum termodinamika, dan perpindahan panas.',
                    'owner_id' => $dosen->id,
                    'visibility' => 'shared',
                ]);
            }

            // Enroll all demo students to published courses with research group pivot
            foreach ($students as $stIndex => $st) {
                $group = ($stIndex % 2 === 0) ? 'eksperimen' : 'kontrol';
                $course->students()->syncWithoutDetaching([
                    $st->id => ['group' => $group]
                ]);
            }

            // Generate 16 Meetings if not exists
            if ($course->meetings()->count() === 0) {
                for ($m = 1; $m <= 16; $m++) {
                    $titleMap = [
                        1 => 'Pengenalan Sistem & Konsep Dasar Teknik Mesin',
                        2 => 'Sistem Transmisi Roda Gigi & Shaft',
                        3 => 'Mekanika Elemen Mesin & Bearing',
                        4 => 'Prinsip Piston & Kinematika Engkol',
                    ];

                    $meetingTitle = $titleMap[$m] ?? "Pertemuan {$m}: Topik & Pembahasan Ke-{$m}";

                    $meeting = CourseMeeting::create([
                        'course_id' => $course->id,
                        'meeting_number' => $m,
                        'title' => $meetingTitle,
                        'description' => "Modul dan aktivitas pembelajaran interaktif untuk Pertemuan {$m}.",
                        'is_pretest_required' => ($m === 1), // Pertemuan 1 requires Pre-Test
                    ]);

                    // Add activities & tests per meeting
                    if ($m === 1) {
                        $material = Material::create([
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Slide Modul 1: Pengenalan Komponen Mesin',
                            'description' => 'Materi pendukung pengenalan transmisi mekanis dan elemen dasar.',
                            'file_name' => 'modul1_pengenalan.pdf',
                            'file_type' => 'pdf',
                            'file_size' => 1024500,
                            'status' => 'published',
                        ]);
                        $material->arAssets()->attach($gearBoxAr->id);

                        // Modul 1 Test
                        $modulQuiz = Quiz::create([
                            'course_id' => $course->id,
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Modul 1 Test: Konsep Dasar Transmisi',
                            'description' => 'Evaluasi pemahaman materi modul 1.',
                            'type' => 'modul_test',
                            'duration_minutes' => 15,
                            'max_attempts' => 1,
                            'status' => 'published',
                        ]);
                        QuizQuestion::create([
                            'quiz_id' => $modulQuiz->id,
                            'type' => 'multiple_choice',
                            'question' => 'Komponen mesin yang berfungsi mentransmisikan daya antar dua poros adalah...',
                            'options' => [
                                ['id' => 'a', 'text' => 'Roda Gigi (Gear)'],
                                ['id' => 'b', 'text' => 'Pegas'],
                                ['id' => 'c', 'text' => 'Tangki'],
                                ['id' => 'd', 'text' => 'Filter'],
                            ],
                            'correct_answers' => ['a'],
                            'weight' => 5,
                        ]);

                        // Assignment
                        Assignment::create([
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Tugas 1: Identifikasi Komponen Mesin',
                            'instructions' => 'Buat ringkasan mengenai jenis-jenis roda gigi dan fungsinya. Unggah file jawaban berupa PDF.',
                            'deadline' => now()->addDays(7),
                            'max_score' => 100,
                            'status' => 'published',
                        ]);

                        // Attendance
                        $session = AttendanceSession::create([
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Presensi Pertemuan 1',
                            'is_open' => true,
                            'opened_at' => now(),
                        ]);
                        foreach ($students as $st) {
                            AttendanceRecord::create([
                                'attendance_session_id' => $session->id,
                                'student_id' => $st->id,
                                'status' => 'hadir',
                            ]);
                        }
                    } elseif ($m === 2) {
                        $material2 = Material::create([
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Panduan Simulasi AR Gear Box',
                            'description' => 'Petunjuk pemindaian marker dan inspeksi model 3D Gearbox.',
                            'file_name' => 'panduan_ar_gearbox.pdf',
                            'file_type' => 'pdf',
                            'file_size' => 2048000,
                            'status' => 'published',
                        ]);
                        $material2->arAssets()->attach($gearBoxAr->id);
                        $material2->arAssets()->attach($bearingAr->id);

                        // Modul 2 Test
                        $modulQuiz2 = Quiz::create([
                            'course_id' => $course->id,
                            'course_meeting_id' => $meeting->id,
                            'title' => 'Modul 2 Test: Transmisi Roda Gigi & Shaft',
                            'description' => 'Evaluasi pemahaman materi modul 2.',
                            'type' => 'modul_test',
                            'duration_minutes' => 15,
                            'max_attempts' => 1,
                            'status' => 'published',
                        ]);
                        QuizQuestion::create([
                            'quiz_id' => $modulQuiz2->id,
                            'type' => 'multiple_choice',
                            'question' => 'Komponen penunjang yang menghubungkan roda gigi ke poros agar tidak terjadi slip adalah...',
                            'options' => [
                                ['id' => 'a', 'text' => 'Pasak (Key)'],
                                ['id' => 'b', 'text' => 'Pegas'],
                                ['id' => 'c', 'text' => 'Gasket'],
                                ['id' => 'd', 'text' => 'Seal Ring'],
                            ],
                            'correct_answers' => ['a'],
                            'weight' => 5,
                        ]);
                    }
                }

                // Create paired Pre-Test and Post-Test for course (TMS101)
                if ($course->code === 'TMS101') {
                    $preTest = Quiz::create([
                        'course_id' => $course->id,
                        'title' => 'Pre-Test Matakuliah Teknik Mesin Dasar',
                        'description' => 'Evaluasi awal pemahaman mahasiswa di awal semester.',
                        'type' => 'pre_test',
                        'duration_minutes' => 30,
                        'max_attempts' => 1,
                        'status' => 'published',
                    ]);

                    QuizQuestion::create([
                        'quiz_id' => $preTest->id,
                        'type' => 'multiple_choice',
                        'question' => 'Komponen mekanis yang mentransmisikan daya antar dua poros paralel adalah...',
                        'options' => [
                            ['id' => 'a', 'text' => 'Roda Gigi Lurus (Spur Gear)'],
                            ['id' => 'b', 'text' => 'Sabuk V'],
                            ['id' => 'c', 'text' => 'Rantai'],
                            ['id' => 'd', 'text' => 'Bantalan Peluru'],
                        ],
                        'correct_answers' => ['a'],
                        'weight' => 5,
                    ]);

                    QuizQuestion::create([
                        'quiz_id' => $preTest->id,
                        'type' => 'multiple_choice',
                        'question' => 'Fungsi utama bearing (bantalan) pada poros mesin adalah...',
                        'options' => [
                            ['id' => 'a', 'text' => 'Mengurangi gesekan dan menopang poros'],
                            ['id' => 'b', 'text' => 'Meningkatkan suhu pelumas'],
                            ['id' => 'c', 'text' => 'Menghubungkan dua poros tidak sejajar'],
                            ['id' => 'd', 'text' => 'Mencegah pemuaian'],
                        ],
                        'correct_answers' => ['a'],
                        'weight' => 5,
                    ]);

                    $postTest = Quiz::create([
                        'course_id' => $course->id,
                        'parent_quiz_id' => $preTest->id,
                        'title' => 'Post-Test Matakuliah Teknik Mesin Dasar',
                        'description' => 'Evaluasi akhir pencapaian mahasiswa di akhir semester.',
                        'type' => 'post_test',
                        'duration_minutes' => 30,
                        'max_attempts' => 1,
                        'status' => 'published',
                    ]);
                    $postTest->syncQuestionsFromParent();

                    // Seed dummy attempt scores for students to demonstrate research matrix
                    $demoScores = [
                        // student 1 (eksperimen): pre=35, post=90
                        1 => ['pre' => 35, 'm1' => 80, 'm2' => 85, 'post' => 90],
                        // student 2 (kontrol): pre=40, post=65
                        2 => ['pre' => 40, 'm1' => 60, 'm2' => 60, 'post' => 65],
                        // student 3 (eksperimen): pre=30, post=95
                        3 => ['pre' => 30, 'm1' => 85, 'm2' => 90, 'post' => 95],
                        // student 4 (kontrol): pre=45, post=60
                        4 => ['pre' => 45, 'm1' => 55, 'm2' => 60, 'post' => 60],
                        // student 5 (eksperimen): pre=40, post=85
                        5 => ['pre' => 40, 'm1' => 75, 'm2' => 80, 'post' => 85],
                    ];

                    $m1Quiz = Quiz::where('course_id', $course->id)->where('type', 'modul_test')->first();
                    $m2Quiz = Quiz::where('course_id', $course->id)->where('type', 'modul_test')->skip(1)->first();

                    foreach ($students as $stIdx => $st) {
                        $sData = $demoScores[$stIdx + 1] ?? ['pre' => 40, 'm1' => 70, 'm2' => 75, 'post' => 80];

                        \App\Models\QuizAttempt::create([
                            'quiz_id' => $preTest->id,
                            'user_id' => $st->id,
                            'started_at' => now()->subDays(30),
                            'completed_at' => now()->subDays(30)->addMinutes(15),
                            'score' => $sData['pre'],
                            'status' => 'completed',
                        ]);

                        \App\Models\QuizAttempt::create([
                            'quiz_id' => $postTest->id,
                            'user_id' => $st->id,
                            'started_at' => now()->subDays(1),
                            'completed_at' => now()->subDays(1)->addMinutes(20),
                            'score' => $sData['post'],
                            'status' => 'completed',
                        ]);

                        if ($m1Quiz) {
                            \App\Models\QuizAttempt::create([
                                'quiz_id' => $m1Quiz->id,
                                'user_id' => $st->id,
                                'started_at' => now()->subDays(20),
                                'completed_at' => now()->subDays(20)->addMinutes(10),
                                'score' => $sData['m1'],
                                'status' => 'completed',
                            ]);
                        }

                        if ($m2Quiz) {
                            \App\Models\QuizAttempt::create([
                                'quiz_id' => $m2Quiz->id,
                                'user_id' => $st->id,
                                'started_at' => now()->subDays(10),
                                'completed_at' => now()->subDays(10)->addMinutes(10),
                                'score' => $sData['m2'],
                                'status' => 'completed',
                            ]);
                        }
                    }
                }
            }
        }
    }
}
