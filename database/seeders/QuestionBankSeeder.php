<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\QuestionBankCollection;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $course1 = Course::where('code', 'TMS101')->first();
        $course2 = Course::where('code', 'TMS202')->first();
        $course3 = Course::where('code', 'TMS303')->first();

        $dosen1 = User::where('email', 'dosen@lms.ac.id')->first();
        $dosen2 = User::where('email', 'ahmad@lms.ac.id')->first();

        // 1. Soal untuk TMS101 - Teknik Mesin Dasar (Diikat ke Modul / Pertemuan)
        if ($course1) {
            $meetings = CourseMeeting::where('course_id', $course1->id)->orderBy('meeting_number')->get();
            $m1 = $meetings->where('meeting_number', 1)->first();
            $m2 = $meetings->where('meeting_number', 2)->first();
            $m3 = $meetings->where('meeting_number', 3)->first();
            $m4 = $meetings->where('meeting_number', 4)->first();

            $questionsTMS101 = [
                // Modul 1
                [
                    'course_meeting_id' => $m1?->id,
                    'category' => 'Modul 1 - Konsep Dasar & Elemen Mesin',
                    'difficulty' => 'mudah',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen mekanis yang digunakan untuk mentransmisikan daya putar antar dua poros paralel yang berjarak relatif dekat adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Roda Gigi Lurus (Spur Gear)'],
                        ['id' => 'b', 'text' => 'Sabuk V (V-Belt)'],
                        ['id' => 'c', 'text' => 'Rantai dan Sproket'],
                        ['id' => 'd', 'text' => 'Bantalan Peluru (Ball Bearing)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Roda gigi lurus (Spur Gear) dirancang khusus untuk mentransmisikan daya dan putaran antar dua poros paralel dengan jarak sumbu yang dekat tanpa slip.',
                    'weight' => 5,
                ],
                [
                    'course_meeting_id' => $m1?->id,
                    'category' => 'Modul 1 - Termodinamika Dasar',
                    'difficulty' => 'mudah',
                    'type' => 'multiple_choice',
                    'question' => 'Hukum Termodinamika mana yang menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan (Hukum Kekekalan Energi)?',
                    'options' => [
                        ['id' => 'a', 'text' => 'Hukum Termodinamika Ke-0'],
                        ['id' => 'b', 'text' => 'Hukum Termodinamika Ke-1'],
                        ['id' => 'c', 'text' => 'Hukum Termodinamika Ke-2'],
                        ['id' => 'd', 'text' => 'Hukum Termodinamika Ke-3'],
                    ],
                    'correct_answers' => ['b'],
                    'explanation' => 'Hukum I Termodinamika adalah bentuk spesifik dari Hukum Kekekalan Energi.',
                    'weight' => 5,
                ],
                // Modul 2
                [
                    'course_meeting_id' => $m2?->id,
                    'category' => 'Modul 2 - Transmisi Roda Gigi',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Pada transmisi roda gigi, rasio kecepatan (velocity ratio) berbanding terbalik dengan...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Jumlah gigi roda gigi yang berpasangan'],
                        ['id' => 'b', 'text' => 'Bahan pembuatan roda gigi'],
                        ['id' => 'c', 'text' => 'Panjang poros transmisi'],
                        ['id' => 'd', 'text' => 'Suhu oli pelumas'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z).',
                    'weight' => 5,
                ],
                [
                    'course_meeting_id' => $m2?->id,
                    'category' => 'Modul 2 - Transmisi Daya',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen penunjang yang berfungsi menghubungkan roda gigi ke poros agar tidak terjadi slip saat diputar adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Pasak (Key)'],
                        ['id' => 'b', 'text' => 'Pegas (Spring)'],
                        ['id' => 'c', 'text' => 'Gasket'],
                        ['id' => 'd', 'text' => 'Seal Ring'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Pasak (Key) adalah elemen mesin pengikat poros dengan roda gigi atau puli.',
                    'weight' => 5,
                ],
                // Modul 3
                [
                    'course_meeting_id' => $m3?->id,
                    'category' => 'Modul 3 - Bantalan & Pelumasan',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Fungsi utama dari penggunaan bantalan (bearing) pada sistem poros berputar adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Mengurangi gesekan dan menopang beban poros'],
                        ['id' => 'b', 'text' => 'Meningkatkan suhu kerja oli pelumas'],
                        ['id' => 'c', 'text' => 'Menghubungkan dua poros yang tidak sejajar'],
                        ['id' => 'd', 'text' => 'Mencegah terjadinya pemuaian panas pada poros'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Bantalan (Bearing) menumpu poros agar dapat berputar tanpa gesekan berlebih.',
                    'weight' => 5,
                ],
                // Modul 4
                [
                    'course_meeting_id' => $m4?->id,
                    'category' => 'Modul 4 - Kinematika Piston',
                    'difficulty' => 'sulit',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen mesin 4-langkah yang mengonversi gerakan translasi naik-turun piston menjadi gerakan rotasi adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Poros Engkol (Crankshaft)'],
                        ['id' => 'b', 'text' => 'Poros Bungan (Camshaft)'],
                        ['id' => 'c', 'text' => 'Batang Torak (Connecting Rod)'],
                        ['id' => 'd', 'text' => 'Busi (Spark Plug)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Poros engkol (Crankshaft) mengonversi gerak bolak-balik torak menjadi gerak putar.',
                    'weight' => 5,
                ],
            ];

            foreach ($questionsTMS101 as $q) {
                QuestionBank::firstOrCreate(
                    [
                        'course_id' => $course1->id,
                        'question' => $q['question'],
                    ],
                    array_merge($q, [
                        'created_by' => $dosen1?->id,
                        'status' => 'approved',
                    ])
                );
            }
        }
    }
}
