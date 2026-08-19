<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\QuestionBank;
use Illuminate\Database\Seeder;

class QuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $course1 = Course::where('code', 'TMS101')->first();
        $course2 = Course::where('code', 'TMS202')->first();
        $course3 = Course::where('code', 'TMS303')->first();

        // 1. Soal untuk TMS101 - Teknik Mesin Dasar
        if ($course1) {
            $questionsTMS101 = [
                [
                    'category' => 'Konsep Dasar & Elemen Mesin',
                    'difficulty' => 'mudah',
                    'type' => 'single_choice',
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
                    'category' => 'Konsep Dasar & Elemen Mesin',
                    'difficulty' => 'mudah',
                    'type' => 'true_false',
                    'question' => 'Hukum Termodinamika Pertama menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan, hanya dapat diubah dari satu bentuk ke bentuk lainnya (Hukum Kekekalan Energi).',
                    'options' => [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)'],
                    ],
                    'correct_answers' => ['true'],
                    'explanation' => 'Benar. Hukum I Termodinamika adalah bentuk spesifik dari Hukum Kekekalan Energi untuk sistem termodinamika.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Mekanika & Statika',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Manakah di antara pernyataan berikut yang merupakan komponen utama dalam transmisi mekanis daya? (Pilih semua yang benar)',
                    'options' => [
                        ['id' => 'a', 'text' => 'Poros (Shaft)'],
                        ['id' => 'b', 'text' => 'Roda Gigi (Gear)'],
                        ['id' => 'c', 'text' => 'Pasak (Key)'],
                        ['id' => 'd', 'text' => 'Filter Udara (Air Filter)'],
                    ],
                    'correct_answers' => ['a', 'b', 'c'],
                    'explanation' => 'Poros, Roda Gigi, dan Pasak adalah elemen dasar penyalur daya pada transmisi mesin. Filter udara adalah komponen sistem pembersih udara.',
                    'weight' => 10,
                ],
                [
                    'category' => 'Bahan Teknik',
                    'difficulty' => 'sedang',
                    'type' => 'short_answer',
                    'question' => 'Sebutkan istilah material logam gabungan antara Besi (Fe) dan Karbon (C) dengan kadar karbon di bawah 2% yang paling sering digunakan dalam bidang teknik mesin!',
                    'options' => null,
                    'correct_answers' => ['baja', 'steel', 'baja karbon', 'carbon steel'],
                    'explanation' => 'Baja (Steel) adalah paduan besi dan karbon dengan kandungan karbon kurang dari 2.14%.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Konsep Dasar & Elemen Mesin',
                    'difficulty' => 'sulit',
                    'type' => 'essay',
                    'question' => 'Jelaskan perbedaan mendasar antara tegangan tarik (tensile stress) dan tegangan geser (shear stress) pada komponen poros mesin yang menerima beban puntir (torsion)!',
                    'options' => null,
                    'correct_answers' => [],
                    'explanation' => 'Tegangan tarik bekerja tegak lurus terhadap bidang penampang akibat gaya aksial, sedangkan tegangan geser bekerja sejajar/sejajar bidang penampang akibat momen puntir (torsi) atau gaya geser.',
                    'weight' => 15,
                ],
                [
                    'category' => 'Bantalan & Pelumasan',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Fungsi utama dari penggunaan bantalan (bearing) pada sistem poros berputar adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Mengurangi gesekan dan menopang beban poros'],
                        ['id' => 'b', 'text' => 'Meningkatkan suhu kerja oli pelumas'],
                        ['id' => 'c', 'text' => 'Mengubah rasio kecepatan putar secara otomatis'],
                        ['id' => 'd', 'text' => 'Menahan fluida cair agar tidak bocor'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Bearing mengurangi gesekan antara bagian bergerak (poros) dan bagian diam (housing) serta menopang beban aksial/radial.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Mekanika Fluida',
                    'difficulty' => 'mudah',
                    'type' => 'single_choice',
                    'question' => 'Satuan SI untuk tekanan fluida adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Pascal (Pa) atau N/m²'],
                        ['id' => 'b', 'text' => 'Joule (J)'],
                        ['id' => 'c', 'text' => 'Watt (W)'],
                        ['id' => 'd', 'text' => 'Newton (N)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Pascal (Pa) sama dengan Newton per meter persegi (N/m²).',
                    'weight' => 5,
                ],
                [
                    'category' => 'Kinematika',
                    'difficulty' => 'sedang',
                    'type' => 'true_false',
                    'question' => 'Mekanisme engkol peluncur (crank-slider mechanism) digunakan pada mesin pembakaran dalam untuk mengubah gerakan translasi piston menjadi gerakan rotasi pada poros engkol (crankshaft).',
                    'options' => [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)'],
                    ],
                    'correct_answers' => ['true'],
                    'explanation' => 'Benar. Gerak bolak-balik (translasi) piston diubah menjadi gerak putar (rotasi) crankshaft oleh batang penghubung (connecting rod).',
                    'weight' => 5,
                ],
            ];

            foreach ($questionsTMS101 as $q) {
                QuestionBank::create(array_merge(['course_id' => $course1->id], $q));
            }
        }

        // 2. Soal untuk TMS202 - Sistem Transmisi
        if ($course2) {
            $questionsTMS202 = [
                [
                    'category' => 'Roda Gigi & Rasio Transmisi',
                    'difficulty' => 'mudah',
                    'type' => 'single_choice',
                    'question' => 'Jika roda gigi penggerak (driver) memiliki 20 gigi dan roda gigi tergerak (driven) memiliki 60 gigi, berapakah rasio transmisi (gear ratio) sistem tersebut?',
                    'options' => [
                        ['id' => 'a', 'text' => '1 : 3'],
                        ['id' => 'b', 'text' => '3 : 1'],
                        ['id' => 'c', 'text' => '1 : 2'],
                        ['id' => 'd', 'text' => '6 : 1'],
                    ],
                    'correct_answers' => ['b'],
                    'explanation' => 'Gear Ratio = N_driven / N_driver = 60 / 20 = 3:1 (Pengurangan kecepatan putar sebesar 3 kali dan peningkatan torsi 3 kali).',
                    'weight' => 10,
                ],
                [
                    'category' => 'Roda Gigi & Rasio Transmisi',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Jenis roda gigi mana saja yang mampu mentransmisikan daya antar dua poros yang bersilangan (bersudut 90 derajat)? (Pilih semua yang benar)',
                    'options' => [
                        ['id' => 'a', 'text' => 'Roda Gigi Payung (Bevel Gear)'],
                        ['id' => 'b', 'text' => 'Roda Gigi Cacing (Worm Gear)'],
                        ['id' => 'c', 'text' => 'Roda Gigi Lurus (Spur Gear)'],
                        ['id' => 'd', 'text' => 'Roda Gigi Miring (Helical Gear) Paralel'],
                    ],
                    'correct_answers' => ['a', 'b'],
                    'explanation' => 'Bevel gear dan Worm gear digunakan untuk poros yang saling bersilangan (perpendicular/90 derajat).',
                    'weight' => 10,
                ],
                [
                    'category' => 'Bantalan & Pelumasan',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Bantalan rol (roller bearing) lebih disukai daripada bantalan peluru (ball bearing) pada aplikasi transmisi daya berat karena...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Memiliki kontak garis sehingga mampu menahan beban radial yang jauh lebih besar'],
                        ['id' => 'b', 'text' => 'Memiliki harga yang lebih murah dan tanpa pelumasan'],
                        ['id' => 'c', 'text' => 'Dapat berputar pada kecepatan tak terbatas'],
                        ['id' => 'd', 'text' => 'Hanya menerima beban aksial tunggal'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Roller bearing memiliki kontak garis (line contact) dengan raceway, memberikan kapasitas beban radial yang jauh lebih tinggi daripada ball bearing (point contact).',
                    'weight' => 10,
                ],
                [
                    'category' => 'Transmisi Sabuk & Rantai',
                    'difficulty' => 'mudah',
                    'type' => 'true_false',
                    'question' => 'Sistem transmisi sabuk (belt drive) mengalami fenomena slip, sedangkan transmisi rantai (chain drive) adalah sistem transmisi positif tanpa slip.',
                    'options' => [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)'],
                    ],
                    'correct_answers' => ['true'],
                    'explanation' => 'Benar. Rantai mengunci pada gigi sproket sehingga tergolong transmisi positif (positively driven) tanpa slip.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Poros & Pasak',
                    'difficulty' => 'sedang',
                    'type' => 'short_answer',
                    'question' => 'Sebutkan elemen mesin pengunci berbentuk batang persegi atau setengah lingkaran yang dipasang di antara poros dan hub roda gigi untuk mencegah pergeseran relatif putaran!',
                    'options' => null,
                    'correct_answers' => ['pasak', 'key', 'spline'],
                    'explanation' => 'Pasak (Key) dipasang pada alur poros dan alur hub untuk mentransmisikan torsi tanpa slip relatif.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Analisis Transmisi',
                    'difficulty' => 'sulit',
                    'type' => 'essay',
                    'question' => 'Jelaskan fenomena "Backlash" pada pasangan roda gigi lurus, mengapa backlash diperlukan dalam batas toleransi tertentu, dan apa dampaknya jika backlash terlalu kecil atau terlalu besar!',
                    'options' => null,
                    'correct_answers' => [],
                    'explanation' => 'Backlash adalah celah antara permukaan gigi yang tidak bersentuhan. Backlash diperlukan untuk pemuaian termal dan ruang oli pelumas. Jika terlalu kecil terjadi kemacetan gigi, jika terlalu besar menimbulkan getaran dan suara bising (noise).',
                    'weight' => 15,
                ],
                [
                    'category' => 'Kopling Mekanis',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Jenis kopling yang memungkinkan penyambungan dan pemutusan hubungan putaran poros secara terhubung-lepas saat mesin sedang beroperasi adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Kopling Gesek / Kopling Geser (Friction Clutch)'],
                        ['id' => 'b', 'text' => 'Kopling Tetap (Flange Coupling)'],
                        ['id' => 'c', 'text' => 'Kopling Jurnal (Journal Bushing)'],
                        ['id' => 'd', 'text' => 'Kopling Rigid'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Kopling tidak tetap (seperti kopling gesek plat tunggal/banyak) dapat dihubungkan dan dilepas saat poros berputar.',
                    'weight' => 10,
                ],
                [
                    'category' => 'Transmisi Planetarium',
                    'difficulty' => 'sulit',
                    'type' => 'multiple_choice',
                    'question' => 'Apa saja komponen utama yang membentuk sistem roda gigi planetarium (Planetary / Epicyclic Gearbox)? (Pilih semua yang benar)',
                    'options' => [
                        ['id' => 'a', 'text' => 'Sun Gear (Roda Gigi Matahari)'],
                        ['id' => 'b', 'text' => 'Planet Gears (Roda Gigi Planet)'],
                        ['id' => 'c', 'text' => 'Ring Gear / Annulus (Roda Gigi Cincin)'],
                        ['id' => 'd', 'text' => 'Carrier (Pembawa Roda Gigi Planet)'],
                    ],
                    'correct_answers' => ['a', 'b', 'c', 'd'],
                    'explanation' => 'Planetary gearset terdiri dari 4 elemen utama: Sun Gear di pusat, Planet Gears, Carrier, dan Ring Gear paling luar.',
                    'weight' => 10,
                ],
            ];

            foreach ($questionsTMS202 as $q) {
                QuestionBank::create(array_merge(['course_id' => $course2->id], $q));
            }
        }

        // 3. Soal untuk TMS303 - Termodinamika Teknik
        if ($course3) {
            $questionsTMS303 = [
                [
                    'category' => 'Siklus Mesin Pembakaran',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Siklus termodinamika standar udara yang menjadi dasar kerja dari mesin bensin (Spark Ignition Engine) adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Siklus Otto'],
                        ['id' => 'b', 'text' => 'Siklus Diesel'],
                        ['id' => 'c', 'text' => 'Siklus Brayton'],
                        ['id' => 'd', 'text' => 'Siklus Rankine'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Siklus Otto ideal terdiri dari 2 proses isentropik dan 2 proses isokhorik (volume konstan) yang merupakan model mesin bensin.',
                    'weight' => 10,
                ],
                [
                    'category' => 'Siklus Daya Gas',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Perbedaan utama proses pemasukan kalor pada Siklus Diesel dibandingkan Siklus Otto adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Pemasukan kalor Siklus Diesel terjadi pada tekanan konstan (Isobarik)'],
                        ['id' => 'b', 'text' => 'Pemasukan kalor Siklus Diesel terjadi pada volume konstan (Isokhorik)'],
                        ['id' => 'c', 'text' => 'Siklus Diesel tidak memerlukan kompresi udara'],
                        ['id' => 'd', 'text' => 'Siklus Diesel menggunakan busi untuk pengapian'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Pada Siklus Diesel ideal, penyuntikan bahan bakar dan penyalaan terjadi saat piston bergerak sehingga kalor masuk pada tekanan konstan (isobarik).',
                    'weight' => 10,
                ],
                [
                    'category' => 'Hukum II Termodinamika',
                    'difficulty' => 'mudah',
                    'type' => 'true_false',
                    'question' => 'Menurut Pernyataan Kelvin-Planck, tidak mungkin ada mesin kalor yang bekerja dalam satu siklus menghasilkan kerja net secara terus-menerus dengan hanya bertukar kalor dari satu reservoir tunggal.',
                    'options' => [
                        ['id' => 'true', 'text' => 'Benar (True)'],
                        ['id' => 'false', 'text' => 'Salah (False)'],
                    ],
                    'correct_answers' => ['true'],
                    'explanation' => 'Benar. Mesin kalor selalu membutuhkan reservoir dingin (sink) untuk membuang sebagian kalor sisa (efisiensi termal tidak pernah 100%).',
                    'weight' => 5,
                ],
                [
                    'category' => 'Proses Termodinamika',
                    'difficulty' => 'sedang',
                    'type' => 'multiple_choice',
                    'question' => 'Manakah dari proses termodinamika berikut yang berlangsung tanpa adanya perpindahan panas keluar atau masuk sistem? (Pilih semua yang sesuai)',
                    'options' => [
                        ['id' => 'a', 'text' => 'Proses Adiabatik'],
                        ['id' => 'b', 'text' => 'Proses Isentropik (Adiabatik Reversibel)'],
                        ['id' => 'c', 'text' => 'Proses Isotermal'],
                        ['id' => 'd', 'text' => 'Proses Isobarik'],
                    ],
                    'correct_answers' => ['a', 'b'],
                    'explanation' => 'Proses adiabatik didefinisikan sebagai proses di mana Q = 0 (tanpa perpindahan panas). Isentropik adalah proses adiabatik yang bersifat reversibel.',
                    'weight' => 10,
                ],
                [
                    'category' => 'Properti Termodinamika',
                    'difficulty' => 'sedang',
                    'type' => 'short_answer',
                    'question' => 'Sebutkan besaran variabel termodinamika (simbol S) yang mengukur tingkat ketidakberaturan atau acaknya molekul suatu sistem!',
                    'options' => null,
                    'correct_answers' => ['entropi', 'entropy'],
                    'explanation' => 'Entropi (S) menggambarkan derajat ketidakberaturan molekuler sistem.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Penukar Panas & Siklus Uap',
                    'difficulty' => 'sulit',
                    'type' => 'essay',
                    'question' => 'Bandingkan efisiensi termal Siklus Carnot dengan Siklus Rankine nyata pada Pembangkit Listrik Tenaga Uap (PLTU). Mengapa Siklus Carnot sulit diimplementasikan secara praktis pada turbin uap?',
                    'options' => null,
                    'correct_answers' => [],
                    'explanation' => 'Siklus Carnot memiliki efisiensi maksimum teoritis, namun pada praktiknya mengompresi campuran uap-air (dua fase) pada kompresor sangat sulit dan merusak sudu-sudu turbin akibat erosi tetesan air.',
                    'weight' => 15,
                ],
                [
                    'category' => 'Perpindahan Panas',
                    'difficulty' => 'mudah',
                    'type' => 'single_choice',
                    'question' => 'Modus perpindahan panas yang terjadi melalui pergerakan fluida (cair atau gas) akibat perbedaan massa jenis atau perpindahan fluida dipaksa adalah...',
                    'options' => [
                        ['id' => 'a', 'text' => 'Konveksi'],
                        ['id' => 'b', 'text' => 'Konduksi'],
                        ['id' => 'c', 'text' => 'Radiasi'],
                        ['id' => 'd', 'text' => 'Evaporasi'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'Konveksi terjadi saat panas berpindah akibat gerakan makroskopis massa fluida.',
                    'weight' => 5,
                ],
                [
                    'category' => 'Mesin Refrigrasi',
                    'difficulty' => 'sedang',
                    'type' => 'single_choice',
                    'question' => 'Indikator kinerja utama pada mesin pendingin (Refrigerasi) atau Pompa Kalor disebut sebagai...',
                    'options' => [
                        ['id' => 'a', 'text' => 'COP (Coefficient of Performance)'],
                        ['id' => 'b', 'text' => 'BHP (Brake Horsepower)'],
                        ['id' => 'c', 'text' => 'BSFC (Brake Specific Fuel Consumption)'],
                        ['id' => 'd', 'text' => 'AFR (Air Fuel Ratio)'],
                    ],
                    'correct_answers' => ['a'],
                    'explanation' => 'COP (Coefficient of Performance) adalah rasio antara efek pendinginan/pemanasan yang berguna terhadap kerja listrik yang masuk.',
                    'weight' => 10,
                ],
            ];

            foreach ($questionsTMS303 as $q) {
                QuestionBank::create(array_merge(['course_id' => $course3->id], $q));
            }
        }
    }
}
