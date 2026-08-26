<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $course1 = Course::where('code', 'TMS101')->first();
        $course2 = Course::where('code', 'TMS202')->first();

        $dosen1 = User::where('email', 'dosen@lms.ac.id')->first();
        $dosen2 = User::where('email', 'ahmad@lms.ac.id')->first();

        if ($course1) {
            $meetings = CourseMeeting::where('course_id', $course1->id)->orderBy('meeting_number')->get();
            $m1 = $meetings->where('meeting_number', 1)->first();
            $m2 = $meetings->where('meeting_number', 2)->first();
            $m3 = $meetings->where('meeting_number', 3)->first();
            $m4 = $meetings->where('meeting_number', 4)->first();
            $m5 = $meetings->where('meeting_number', 5)->first();
            $m6 = $meetings->where('meeting_number', 6)->first();

            $questionsTMS101 = [
                // MODUL 1: Konsep Dasar & Gambar Teknik 3D AR
                [
                    'course_meeting_id' => $m1?->id,
                    'category' => 'Modul 1 - Konsep Dasar Elemen Mesin',
                    'difficulty' => 'mudah',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen mekanis yang dirancang khusus untuk mentransmisikan daya putar antar dua poros paralel yang berjarak relatif dekat tanpa slip adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Roda Gigi Lurus (Spur Gear)'],
                        ['id' => 'b', 'text' => 'Sabuk V (V-Belt)'],
                        ['id' => 'c', 'text' => 'Rantai dan Sproket'],
                        ['id' => 'd', 'text' => 'Bantalan Peluru (Ball Bearing)'],
                        ['id' => 'e', 'text' => 'Kopling Gesek (Friction Clutch)'],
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
                    'question' => 'Hukum Termodinamika yang menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan, tetapi hanya dapat diubah dari satu bentuk ke bentuk lain adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Hukum Termodinamika Ke-0'],
                        ['id' => 'b', 'text' => 'Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)'],
                        ['id' => 'c', 'text' => 'Hukum Termodinamika Ke-2'],
                        ['id' => 'd', 'text' => 'Hukum Termodinamika Ke-3'],
                        ['id' => 'e', 'text' => 'Hukum Pascal'],
                    ],
                    'correct_answers' => ['b'],
                    'explanation' => 'Hukum I Termodinamika merupakan spesifikasi dari Hukum Kekekalan Energi dalam sistem termal.',
                    'weight' => 5,
                ],

                // MODUL 2: Transmisi Roda Gigi (Spur, Helical, Bevel Gear)
                [
                    'course_meeting_id' => $m2?->id,
                    'category' => 'Modul 2 - Transmisi Roda Gigi',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Pada transmisi pasang roda gigi, rasio kecepatan sudut (velocity ratio) berbanding terbalik dengan...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Jumlah gigi roda gigi yang berpasangan (Z2/Z1)'],
                        ['id' => 'b', 'text' => 'Modulus elastisitas bahan roda gigi'],
                        ['id' => 'c', 'text' => 'Panjang total poros penggerak'],
                        ['id' => 'd', 'text' => 'Suhu oli pelumas dalam rumah roda gigi'],
                        ['id' => 'e', 'text' => 'Tekanan permukaan saat kontaknya gigi'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z pada masing-masing roda gigi).',
                    'weight' => 5,
                ],
                [
                    'course_meeting_id' => $m2?->id,
                    'category' => 'Modul 2 - Elemen Pengikat Poros',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Elemen mesin yang dipasang pada alur di antara poros dan hub roda gigi untuk mencegah rotasi relatif saat mentransmisikan torsi adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Pasak (Key)'],
                        ['id' => 'b', 'text' => 'Pegas Spiral'],
                        ['id' => 'c', 'text' => 'Gasket Silikon'],
                        ['id' => 'd', 'text' => 'O-Ring Rubber'],
                        ['id' => 'e', 'text' => 'Baut Tap'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Pasak (Key) adalah komponen standar pengikat mekanis yang mentransmisikan torsi dari poros ke hub puli/roda gigi.',
                    'weight' => 5,
                ],

                // MODUL 3: Bantalan (Bearing) & Pelumasan
                [
                    'course_meeting_id' => $m3?->id,
                    'category' => 'Modul 3 - Bantalan & Tribologi',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Fungsi utama penggunaan bantalan (bearing) pada tumpuan poros mesin berputar adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Meminimalkan gesekan dan menopang beban radial/aksial poros'],
                        ['id' => 'b', 'text' => 'Menaikkan suhu operasional oli mesin'],
                        ['id' => 'c', 'text' => 'Menghubungkan dua poros bersilangan secara fleksibel'],
                        ['id' => 'd', 'text' => 'Menghentikan putaran poros secara mendadak'],
                        ['id' => 'e', 'text' => 'Menambah tumpuan massa flywheel'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Bantalan menumpu poros agar dapat berputar halus tanpa gesekan langsung antar logam.',
                    'weight' => 5,
                ],
                [
                    'course_meeting_id' => $m3?->id,
                    'category' => 'Modul 3 - Pelumasan Mesin',
                    'difficulty' => 'mudah',
                    'type' => 'multiple_choice',
                    'question' => 'Sifat oli pelumas yang mengukur ketahanan atau kepekatan cairan pelumas terhadap aliran pada suhu tertentu disebut...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Viskositas (Viscosity)'],
                        ['id' => 'b', 'text' => 'Titik Nyala (Flash Point)'],
                        ['id' => 'c', 'text' => 'Densitas (Density)'],
                        ['id' => 'd', 'text' => 'Duktilitas (Ductility)'],
                        ['id' => 'e', 'text' => 'Keretakan (Brittle)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Viskositas adalah ukuran kekentalan fluida pelumas yang menentukan tebal lapisan film pelumas.',
                    'weight' => 5,
                ],

                // MODUL 4: Kinematika Piston & Poros Engkol
                [
                    'course_meeting_id' => $m4?->id,
                    'category' => 'Modul 4 - Kinematika Piston',
                    'difficulty' => 'sulit',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen utama mesin pembakaran dalam yang bertugas mengubah gerak translasi bolak-balik (reciprocating) piston menjadi gerak rotasi putar adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Poros Engkol (Crankshaft)'],
                        ['id' => 'b', 'text' => 'Poros Nok (Camshaft)'],
                        ['id' => 'c', 'text' => 'Batang Torak (Connecting Rod)'],
                        ['id' => 'd', 'text' => 'Katup Hisap (Intake Valve)'],
                        ['id' => 'e', 'text' => 'Roda Gila (Flywheel)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Crankshaft (Poros Engkol) mengonversi gaya dorong linear piston lewat batang torak menjadi energi putar pada flywheel.',
                    'weight' => 5,
                ],

                // MODUL 5: Analisis Tegangan & Kekuatan Bahan
                [
                    'course_meeting_id' => $m5?->id,
                    'category' => 'Modul 5 - Mekanika Bahan',
                    'difficulty' => 'sulit',
                    'type' => 'multiple_choice',
                    'question' => 'Perbandingan antara perubahan panjang (deformasi) akibat beban tarik terhadap panjang mula-mula benda kerja didefinisikan sebagai...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Regangan (Strain)'],
                        ['id' => 'b', 'text' => 'Tegangan Geser (Shear Stress)'],
                        ['id' => 'c', 'text' => 'Modulus Puntir (Torsional Modulus)'],
                        ['id' => 'd', 'text' => 'Momen Inersia (Moment of Inertia)'],
                        ['id' => 'e', 'text' => 'Batas Mulur (Yield Point)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Regangan (Strain, ε) adalah rasio pertambahan panjang (ΔL) dibagi panjang awal (L0).',
                    'weight' => 5,
                ],

                // MODUL 6: Sistem Kopling & Rem Mekanis
                [
                    'course_meeting_id' => $m6?->id,
                    'category' => 'Modul 6 - Kopling Gesek',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Komponen sistem pemindah tenaga yang berfungsi menghubungkan dan memutus putaran mesin ke transmisi secara halus saat perpindahan gigi adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Kopling (Clutch)'],
                        ['id' => 'b', 'text' => 'Rem Cakram (Disc Brake)'],
                        ['id' => 'c', 'text' => 'Differential Gear'],
                        ['id' => 'd', 'text' => 'Universal Joint'],
                        ['id' => 'e', 'text' => 'Flywheel Ring Gear'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Kopling memutus dan menyambungkan aliran torsi dari poros mesin ke poros input transmisi.',
                    'weight' => 5,
                ],
            ];

            $col1 = \App\Models\QuestionBankCollection::firstOrCreate([
                'course_id' => $course1->id,
            ], [
                'name' => "Koleksi Soal {$course1->code} - {$course1->name}",
                'description' => "Bank Soal resmi mata kuliah {$course1->name} ({$course1->code}).",
                'owner_id' => $dosen1?->id,
                'visibility' => 'shared',
            ]);

            foreach ($questionsTMS101 as $q) {
                QuestionBank::updateOrCreate(
                    [
                        'course_id' => $course1->id,
                        'question' => $q['question'],
                    ],
                    array_merge($q, [
                        'collection_id' => $col1->id,
                        'created_by' => $dosen1?->id,
                        'status' => 'approved',
                    ])
                );
            }
        }

        if ($course2) {
            $meetings2 = CourseMeeting::where('course_id', $course2->id)->orderBy('meeting_number')->get();
            $m1_2 = $meetings2->where('meeting_number', 1)->first();
            $m2_2 = $meetings2->where('meeting_number', 2)->first();

            $questionsTMS202 = [
                [
                    'course_meeting_id' => $m1_2?->id,
                    'category' => 'Desain 3D CAD & AR',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Format berkas standar 3D yang umum digunakan untuk pertukaran model CAD antar perangkat lunak tanpa kehilangan geometri permukaan adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'STEP (.stp / .step)'],
                        ['id' => 'b', 'text' => 'JPEG (.jpg)'],
                        ['id' => 'c', 'text' => 'MP4 (.mp4)'],
                        ['id' => 'd', 'text' => 'TXT (.txt)'],
                        ['id' => 'e', 'text' => 'HTML (.html)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'STEP (Standard for the Exchange of Product model data) adalah format netral standar industri 3D CAD.',
                    'weight' => 5,
                ],
                [
                    'course_meeting_id' => $m2_2?->id,
                    'category' => 'Augmented Reality System',
                    'difficulty' => 'mudah',
                    'type' => 'multiple_choice',
                    'question' => 'Fungsi utama dari marker (gambar pelacak) pada aplikasi Web Augmented Reality adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Sebagai acuan posisi dan orientasi koordinat 3D di dunia nyata'],
                        ['id' => 'b', 'text' => 'Menyimpan berkas audio penjelasan'],
                        ['id' => 'c', 'text' => 'Mengunci koneksi internet pengguna'],
                        ['id' => 'd', 'text' => 'Mengubah warna latar belakang kamera'],
                        ['id' => 'e', 'text' => 'Menghitung nilai akhir kuis'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Image Target / Marker berfungsi sebagai titik jangkar (anchor point) pose koordinat 3D kamera AR.',
                    'weight' => 5,
                ],
            ];

            $col2 = \App\Models\QuestionBankCollection::firstOrCreate([
                'course_id' => $course2->id,
            ], [
                'name' => "Koleksi Soal {$course2->code} - {$course2->name}",
                'description' => "Bank Soal resmi mata kuliah {$course2->name} ({$course2->code}).",
                'owner_id' => $dosen2?->id,
                'visibility' => 'shared',
            ]);

            foreach ($questionsTMS202 as $q) {
                QuestionBank::updateOrCreate(
                    [
                        'course_id' => $course2->id,
                        'question' => $q['question'],
                    ],
                    array_merge($q, [
                        'collection_id' => $col2->id,
                        'created_by' => $dosen2?->id,
                        'status' => 'approved',
                    ])
                );
            }
        }
    }
}
