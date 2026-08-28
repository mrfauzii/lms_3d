<?php

use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\QuestionBank;
use App\Models\User;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$course = Course::where('code', 'TMS101')->orWhere('name', 'like', '%Teknik Mesin Dasar%')->first();
if (!$course) {
    echo "Mata kuliah Teknik Mesin Dasar tidak ditemukan!\n";
    exit(1);
}

echo "Mata Kuliah Found: [{$course->code}] {$course->name} (ID: {$course->id})\n";

$dosen = User::where('role', 'dosen')->first();
$dosenId = $dosen ? $dosen->id : 1;

$meetings = CourseMeeting::where('course_id', $course->id)->orderBy('meeting_number')->get();
echo "Total Modul/Pertemuan: " . $meetings->count() . "\n";

$questionsData = [
    // Module 1: Pengenalan Sifat Material & Tegangan-Regangan
    1 => [
        [
            'q' => 'Kemampuan suatu material mesin untuk kembali ke bentuk asalnya setelah beban tarik dilepaskan dinamakan sbb:',
            'opts' => ['a' => 'Elastisitas', 'b' => 'Plastisitas', 'c' => 'Kekerasan (Hardness)', 'd' => 'Kerapuhan (Brittleness)'],
            'ans' => ['a'],
            'exp' => 'Sifat elastisitas (Elasticity) adalah kemampuan material kembali ke dimensi semula setelah beban luar dihilangkan.'
        ],
        [
            'q' => 'Hukum Hooke menyatakan bahwa tegangan (stress) berbanding lurus dengan regangan (strain) pada daerah:',
            'opts' => ['a' => 'Proporsional/Elastis', 'b' => 'Plastisitas Maksimum', 'c' => 'Titik Patah (Fracture Point)', 'd' => 'Deformasi Permanen'],
            'ans' => ['a'],
            'exp' => 'Hukum Hooke (σ = E · ε) hanya berlaku pada batas proporsionalitas dalam elastisitas linier.'
        ],
        [
            'q' => 'Satuan SI internasional untuk pengukuran Tegangan (Stress) mekanik adalah:',
            'opts' => ['a' => 'Pascal (Pa) / N/m²', 'b' => 'Joule (J)', 'c' => 'Watt (W)', 'd' => 'Newton (N)'],
            'ans' => ['a'],
            'exp' => 'Tegangan didefinisikan sebagai Gaya dibagi Luas Penampang (F/A), dengan satuan N/m² atau Pascal.'
        ],
        [
            'q' => 'Pengujian kekerasan material menggunakan metode penekanan bola baja yang dikeras kan disebut uji:',
            'opts' => ['a' => 'Uji Brinell (BHN)', 'b' => 'Uji Impak Charpy', 'c' => 'Uji Tarik Universal', 'd' => 'Uji Lelah (Fatigue)'],
            'ans' => ['a'],
            'exp' => 'Uji Brinell menggunakan indentor berupa bola baja karbida yang ditekan dengan beban konstan.'
        ],
    ],
    // Module 2: Sistem Transmisi & Roda Gigi (Spur Gear & Helical Gear)
    2 => [
        [
            'q' => 'Komponen mekanis yang digunakan untuk mentransmisikan daya putar antar dua poros sejajar dengan jarak dekat tanpa slip adalah:',
            'opts' => ['a' => 'Roda Gigi Lurus (Spur Gear)', 'b' => 'Sabuk V (V-Belt)', 'c' => 'Rantai Penggerak (Drive Chain)', 'd' => 'Kopling Gesek (Friction Clutch)'],
            'ans' => ['a'],
            'exp' => 'Spur Gear sangat tepat untuk transmisi daya poros sejajar pada jarak sumbu pendek tanpa kemungkinan terjadi slip.'
        ],
        [
            'q' => 'Bentuk profil gigi roda gigi standar yang paling umum digunakan pada teknik mesin untuk menjaga rasio kecepatan sudut konstan adalah:',
            'opts' => ['a' => 'Profil Involute', 'b' => 'Profil Sikloidal', 'c' => 'Profil Elliptical', 'd' => 'Profil Parabolik'],
            'ans' => ['a'],
            'exp' => 'Profil involut memberikan aksi kontak bergelinding yang mulus dan mempertahankan rasio roda gigi tetap konstan.'
        ],
        [
            'q' => 'Keunggulan utama penggunaan Roda Gigi Miring (Helical Gear) dibandingkan Roda Gigi Lurus (Spur Gear) adalah:',
            'opts' => ['a' => 'Operasi lebih halus dan tidak berisik pada kecepatan tinggi', 'b' => 'Biaya manufaktur jauh lebih murah', 'c' => 'Tidak menghasilkan gaya aksial sama sekali', 'd' => 'Pemasangan yang tidak memerlukan pelumas'],
            'ans' => ['a'],
            'exp' => 'Gigi miring bertahap pada Helical Gear mengurangi kejutan dan kebisingan, cocok untuk kecepatan tinggi.'
        ],
        [
            'q' => 'Jika roda gigi penggerak (pinion) memiliki 20 gigi dan roda gigi driven memiliki 60 gigi, maka rasio reduksi kecepatannya adalah:',
            'opts' => ['a' => '3 : 1', 'b' => '1 : 3', 'c' => '2 : 1', 'd' => '4 : 1'],
            'ans' => ['a'],
            'exp' => 'Rasio Gear = N_driven / N_pinion = 60 / 20 = 3 : 1.'
        ],
    ],
    // Module 3: Kinematika & Dinamika Mekanisme Poros & Bantalan (Bearing)
    3 => [
        [
            'q' => 'Bantalan (Bearing) yang dirancang khusus untuk menahan beban yang sejajar dengan sumbu rotasi poros adalah:',
            'opts' => ['a' => 'Thrust Bearing (Bantalan Aksial)', 'b' => 'Radial Ball Bearing', 'c' => 'Journal Bearing', 'd' => 'Needle Bearing'],
            'ans' => ['a'],
            'exp' => 'Thrust bearing dirancang khusus untuk menopang beban aksial (dorongan searah aksial poros).'
        ],
        [
            'q' => 'Fenomena kegagalan komponen elemen mesin akibat pembebanan berulang/dinamis berfluktuasi dinamakan:',
            'opts' => ['a' => 'Kegagalan Lelah (Fatigue Failure)', 'b' => 'Deformasi Plastis', 'c' => 'Buckling (Tekuk)', 'd' => 'Creep (Melar)'],
            'ans' => ['a'],
            'exp' => 'Fatigue terjadi pada beban siklis/dinamis berulang di bawah tegangan luluh material.'
        ],
        [
            'q' => 'Jenis pelumasan di mana permukaan poros dan bantalan terpisah sepenuhnya oleh lapisan tipis oli film hidrodinamis dinamakan:',
            'opts' => ['a' => 'Full-Fluid Film Lubrication', 'b' => 'Boundary Lubrication', 'c' => 'Dry Friction', 'd' => 'Mixed Lubrication'],
            'ans' => ['a'],
            'exp' => 'Fluid film lubrication mencegah kontak langsung antar logam dengan tekanan baji cairan pelumas.'
        ],
    ],
    // Module 4: Perancangan Pasak, Poros (Shaft), dan Kopling
    4 => [
        [
            'q' => 'Elemen mesin yang dipasang di antara poros dan hub roda gigi untuk mencegah terjadinya slip relatif putaran dinamakan:',
            'opts' => ['a' => 'Pasak (Key)', 'b' => 'Baut Tanam (Set Screw)', 'c' => 'Spie / Pin Dowel', 'd' => 'Rivet'],
            'ans' => ['a'],
            'exp' => 'Pasak (Key) merupakan elemen penyambung removable untuk meneruskan momen puntir dari poros ke hub.'
        ],
        [
            'q' => 'Tegangan utama yang bekerja pada poros transmisi saat meneruskan daya putar adalah:',
            'opts' => ['a' => 'Tegangan Geser Puntir (Torsional Shear Stress)', 'b' => 'Tegangan Tarik Aksial', 'c' => 'Tegangan Tekan', 'd' => 'Tegangan Thermal'],
            'ans' => ['a'],
            'exp' => 'Momen puntir (torsi) menghasilkan tegangan geser puntir τ = (T · r) / J pada permukaan poros.'
        ],
        [
            'q' => 'Kopling tetap yang paling umum digunakan untuk menyambung dua poros sejajar yang sesumbu secara kaku tanpa fleksibilitas adalah:',
            'opts' => ['a' => 'Kopling Flens Kaku (Rigid Flange Coupling)', 'b' => 'Kopling Universal (Universal Joint)', 'c' => 'Kopling Oldham', 'd' => 'Kopling Ban Fleksibel'],
            'ans' => ['a'],
            'exp' => 'Kopling flens kaku mensyaratkan kedua poros berada dalam aliniasi sempurna (sesumbu).'
        ],
    ],
    // Module 5: Pengenalan Thermofluid & Mekanika Fluida Dasar
    5 => [
        [
            'q' => 'Persamaan Bernoulli pada aliran fluida ideal mengekspresikan prinsip kekekalan:',
            'opts' => ['a' => 'Energi Total Fluida', 'b' => 'Massa Fluida', 'c' => 'Momentum Fluida', 'd' => 'Temperatur Fluida'],
            'ans' => ['a'],
            'exp' => 'Persamaan Bernoulli menyatakan bahwa jumlah energi tekanan, energi kinetik, dan energi potensial fluida konstan.'
        ],
        [
            'q' => 'Aliran fluida di dalam pipa yang ditandai dengan garis alur halus dan tidak bergolak (Laminar Flow) terjadi pada Angka Reynolds (Re):',
            'opts' => ['a' => 'Re < 2300', 'b' => 'Re > 4000', 'c' => '2300 < Re < 4000', 'd' => 'Re > 10000'],
            'ans' => ['a'],
            'exp' => 'Aliran dalam pipa disebut laminar jika Reynolds Number Re < 2300.'
        ],
        [
            'q' => 'Alat ukur tekanan fluida yang memanfaatkan selisih tinggi kolom cairan di dalam tabung berbentuk U dinamakan:',
            'opts' => ['a' => 'Manometer U', 'b' => 'Barometer Anaroid', 'c' => 'Pitot Tube', 'd' => 'Venturimeter'],
            'ans' => ['a'],
            'exp' => 'Manometer tabung U mengukur beda tekanan berdasarkan tinggi Δh kolom cairan manometrik.'
        ],
    ],
    // Module 6: Elemen Mesin Pemindah Bahan (V-Belt, Pulley, Chain)
    6 => [
        [
            'q' => 'Keuntungan utama penggunaan sabuk V (V-Belt) dibandingkan sabuk datar (Flat Belt) adalah:',
            'opts' => ['a' => 'Efek baji (wedging action) menghasilkan gaya gesek lebih besar', 'b' => 'Dapat digunakan pada jarak poros yang sangat jauh (>20 meter)', 'c' => 'Tahan terhadap minyak dan suhu panas ekstrem', 'd' => 'Tidak memerlukan gaya penyetelan ketegangan (tensioning)'],
            'ans' => ['a'],
            'exp' => 'Bentuk V pada alur puli menciptakan efek baji yang meningkatkan cengkeraman gesek tanpa slip berlebih.'
        ],
        [
            'q' => 'Pada transmisi rantai dan sproket, slip tidak dapat terjadi karena transmisi bersifat:',
            'opts' => ['a' => 'Positif (Positive Engagement)', 'b' => 'Gesekan Fleksibel', 'c' => 'Hidrolik Konstan', 'd' => 'Pneumatik'],
            'ans' => ['a'],
            'exp' => 'Rantai dan sproket saling mengunci (positive drive) sehingga tidak ada slip seperti pada sabuk gesek.'
        ],
    ],
];

$totalInserted = 0;

foreach ($meetings as $m) {
    $mNum = $m->meeting_number;
    $list = $questionsData[$mNum] ?? [
        [
            'q' => "Pertanyaan Dasar Evaluasi Modul {$mNum}: {$m->title} - Manakah konsep utama yang dipelajari pada bab ini?",
            'opts' => ['a' => 'Prinsip Dasar & Aplikasi Teknik Mesin', 'b' => 'Hukum Kimia Organik', 'c' => 'Pemrograman Akuntansi', 'd' => 'Biologi Seluler'],
            'ans' => ['a'],
            'exp' => "Pembahasan materi Modul {$mNum} menekankan pada penerapan konsep rekayasa mekanik."
        ],
        [
            'q' => "Fungsi analisis teknis pada elemen mesin di Modul {$mNum} adalah untuk meminimalkan:",
            'opts' => ['a' => 'Risiko kegagalan struktur dan keausan dini', 'b' => 'Jumlah karyawan produksi', 'c' => 'Penggunaan tegangan listrik AC', 'd' => 'Kapasitas penyimpan memori RAM'],
            'ans' => ['a'],
            'exp' => "Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen."
        ]
    ];

    foreach ($list as $item) {
        $optsArray = [];
        foreach ($item['opts'] as $k => $v) {
            $optsArray[] = ['id' => $k, 'text' => $v];
        }

        QuestionBank::create([
            'course_id' => $course->id,
            'course_meeting_id' => $m->id,
            'type' => 'multiple_choice',
            'question' => $item['q'],
            'options' => $optsArray,
            'correct_answers' => $item['ans'],
            'explanation' => $item['exp'],
            'status' => 'approved',
            'created_by' => $dosenId,
            'version' => 1,
        ]);
        $totalInserted++;
    }
    echo "Modul #{$mNum} ({$m->title}): Sukses menambahkan " . count($list) . " soal ke Bank Soal!\n";
}

echo "TOTAL BERSAMA: {$totalInserted} soal baru berhasil dimasukkan ke Bank Soal Teknik Mesin Dasar!\n";

