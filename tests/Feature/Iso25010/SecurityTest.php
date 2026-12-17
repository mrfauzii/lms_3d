<?php

/**
 * Pengujian ISO/IEC 25010 — Karakteristik SECURITY
 * (sub-karakteristik: Confidentiality, Integrity, Authenticity, Accountability)
 *
 * Setiap test menyatakan PERILAKU AMAN YANG DIHARAPKAN.
 * Test yang GAGAL = temuan celah keamanan.
 *
 * Catatan: CSRF tidak bisa diuji di sini karena Laravel otomatis menonaktifkan
 * verifikasi CSRF saat unit test. CSRF diuji lewat HTTP nyata (curl).
 *
 *   DB_CONNECTION=mysql DB_DATABASE=lms_testing php artisan test tests/Feature/Iso25010
 */

use App\Models\ArAsset;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function sec_user(string $role, array $attr = []): User
{
    return User::factory()->create(array_merge(['role' => $role], $attr));
}

function sec_course(User $dosen): array
{
    $course = Course::create([
        'teacher_id' => $dosen->id,
        'code' => 'TM-' . uniqid(),
        'name' => 'Mekanika Teknik',
        'semester_level' => 3,
        'sks' => 3,
        'academic_year' => '2026/2027',
    ]);
    $meeting = CourseMeeting::firstOrCreate(
        ['course_id' => $course->id, 'meeting_number' => 2],
        ['title' => 'Pertemuan 2']
    );

    return [$course, $meeting];
}

function sec_quiz(Course $course, CourseMeeting $meeting): Quiz
{
    $quiz = Quiz::create([
        'course_id' => $course->id,
        'course_meeting_id' => $meeting->id,
        'title' => 'Kuis Modul 2',
        'type' => 'modul_test',
        'status' => 'published',
        'duration_minutes' => 30,
        'max_attempts' => 1,
    ]);
    QuizQuestion::create([
        'quiz_id' => $quiz->id,
        'type' => 'single_choice',
        'question' => 'Satuan gaya dalam SI?',
        'options' => [['id' => 'a', 'text' => 'Newton'], ['id' => 'b', 'text' => 'Joule']],
        'correct_answers' => ['a'],
        'weight' => 1,
        'option_a' => 'Newton',
        'option_b' => 'Joule',
        'correct_answer' => 'a',
    ]);

    return $quiz;
}

function sec_real_upload(string $clientName, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'iso');
    file_put_contents($path, $content);

    return new UploadedFile($path, $clientName, null, null, true);
}

/* ======================================================================
 | S1. AUTHENTICATION & AUTHORIZATION
 * ==================================================================== */

it('S1-01 semua route aplikasi (selain publik) dilindungi autentikasi', function () {
    $publicAllowList = ['/', 'signin', 'logout', 'up', 'storage/{path}'];
    $unprotected = [];

    foreach (Route::getRoutes() as $route) {
        $uri = $route->uri();
        if (in_array($uri, $publicAllowList, true) || str_starts_with($uri, '_debugbar')) {
            continue;
        }
        $mw = $route->gatherMiddleware();
        $hasAuth = collect($mw)->contains(fn ($m) => is_string($m) && (str_starts_with($m, 'auth') || str_starts_with($m, 'role:')));
        if (! $hasAuth) {
            $unprotected[] = implode('|', $route->methods()) . ' /' . $uri;
        }
    }

    expect($unprotected)->toBe([]);
});

it('S1-02 route /import-sql tidak boleh dapat diakses tanpa login', function () {
    // Hanya memeriksa status; route TIDAK benar-benar dipanggil agar DB uji tidak tertimpa.
    $route = collect(Route::getRoutes())->first(fn ($r) => $r->uri() === 'import-sql');

    expect($route)->toBeNull('Route /import-sql masih terdaftar dan publik (tanpa middleware)');
});

it('S1-03 tamu (guest) diarahkan ke halaman login untuk area admin/dosen/mahasiswa', function () {
    $this->get('/admin/dashboard')->assertRedirect(route('signin'));
    $this->get('/dosen/dashboard')->assertRedirect(route('signin'));
    $this->get('/student/dashboard')->assertRedirect(route('signin'));
});

it('S1-04 mahasiswa dan dosen tidak dapat mengakses route admin (403)', function () {
    $this->actingAs(sec_user('mahasiswa'))->get('/admin/dashboard')->assertStatus(403);
    $this->actingAs(sec_user('dosen'))->get('/admin/users')->assertStatus(403);
    $this->actingAs(sec_user('mahasiswa'))->post('/admin/users', [
        'name' => 'x', 'email' => 'x@x.id', 'password' => 'rahasia1', 'role' => 'admin',
    ])->assertStatus(403);
    expect(User::where('email', 'x@x.id')->exists())->toBeFalse();
});

it('S1-05 mahasiswa tidak dapat mengakses route dosen (403)', function () {
    $this->actingAs(sec_user('mahasiswa'))->get('/dosen/courses')->assertStatus(403);
    $this->actingAs(sec_user('mahasiswa'))->get('/dosen/ar-assets/create')->assertStatus(403);
});

it('S1-06 dosen tidak dapat melihat course milik dosen lain (403)', function () {
    [$course] = sec_course(sec_user('dosen'));
    $this->actingAs(sec_user('dosen'))->get(route('dosen.courses.show', $course))->assertStatus(403);
});

it('S1-07 [IDOR] dosen lain tidak boleh MENGHAPUS soal kuis milik course orang lain', function () {
    [$course, $meeting] = sec_course(sec_user('dosen'));
    $quiz = sec_quiz($course, $meeting);
    $question = $quiz->questions()->first();

    $this->actingAs(sec_user('dosen'))->delete(route('dosen.questions.destroy', $question));

    expect(QuizQuestion::find($question->id))->not->toBeNull();
});

it('S1-08 [IDOR] dosen lain tidak boleh MENGUBAH nilai attempt mahasiswa di course orang lain', function () {
    $owner = sec_user('dosen');
    $mhs = sec_user('mahasiswa');
    [$course, $meeting] = sec_course($owner);
    $quiz = sec_quiz($course, $meeting);
    $attempt = \App\Models\QuizAttempt::create([
        'user_id' => $mhs->id, 'quiz_id' => $quiz->id, 'status' => 'completed',
        'score' => 0, 'user_answers' => [], 'started_at' => now(), 'completed_at' => now(),
    ]);
    // Jawaban mahasiswa salah -> skor 0. Penyerang mengubah kunci jawaban lalu me-regrade.
    $q = $quiz->questions()->first();
    $this->actingAs(sec_user('dosen'))->put(route('dosen.questions.update', $q), [
        'type' => 'single_choice', 'question' => $q->question, 'weight' => 1,
        'option_a' => 'Newton', 'option_b' => 'Joule', 'correct_answer' => 'b',
    ]);

    $q->refresh();
    expect($q->correct_answer)->toBe('a');
});

it('S1-09 [IDOR] dosen lain tidak boleh mengekspor data nilai mahasiswa course orang lain', function () {
    [$course, $meeting] = sec_course(sec_user('dosen'));
    $quiz = sec_quiz($course, $meeting);

    $this->actingAs(sec_user('dosen'))->get(route('dosen.quizzes.export', $quiz))->assertStatus(403);
    $this->actingAs(sec_user('dosen'))->get(route('dosen.courses.research-matrix.export', $course))->assertStatus(403);
});

it('S1-10 [IDOR] dosen lain tidak boleh menghapus massal bank soal course orang lain', function () {
    [$course, $meeting] = sec_course(sec_user('dosen'));
    $qb = \App\Models\QuestionBank::create([
        'course_id' => $course->id, 'course_meeting_id' => $meeting->id,
        'type' => 'single_choice', 'question' => 'Soal rahasia',
        'options' => [['id' => 'a', 'text' => 'A']], 'correct_answers' => ['a'], 'status' => 'approved',
    ]);

    $this->actingAs(sec_user('dosen'))->post(route('dosen.question-banks.bulk-action'), [
        'action' => 'delete', 'question_bank_ids' => [$qb->id],
    ]);

    expect(\App\Models\QuestionBank::find($qb->id))->not->toBeNull();
});

it('S1-11 mahasiswa yang TIDAK terdaftar tidak boleh submit kuis course lain', function () {
    [$course, $meeting] = sec_course(sec_user('dosen'));
    $quiz = sec_quiz($course, $meeting);
    $outsider = sec_user('mahasiswa');

    $this->actingAs($outsider)->post(route('student.quizzes.submit', $quiz), ['answers' => []]);

    expect(\App\Models\QuizAttempt::where('user_id', $outsider->id)->count())->toBe(0);
});

it('S1-12 mahasiswa tidak dapat mengakses AR asset private yang tidak terhubung ke course-nya', function () {
    $asset = ArAsset::create([
        'user_id' => sec_user('dosen')->id, 'title' => 'Private', 'category' => 'x',
        'marker_image_path' => 'a.png', 'pattern_file_path' => 'a.patt',
        'model_file_path' => 'a.glb', 'visibility' => 'private',
    ]);

    $this->actingAs(sec_user('mahasiswa'))->get(route('student.ar.show', $asset))->assertStatus(403);
    $this->actingAs(sec_user('mahasiswa'))->get(route('student.ar.download', [$asset, 'model']))->assertStatus(403);
});

/* ======================================================================
 | S2. INPUT VALIDATION & INJECTION
 * ==================================================================== */

it('S2-01 input pencarian berisi payload SQL injection diperlakukan sebagai teks biasa', function () {
    $admin = sec_user('admin');
    sec_user('mahasiswa', ['name' => 'Budi']);
    $payload = "' OR 1=1 -- ";

    $res = $this->actingAs($admin)->get('/admin/users?search=' . urlencode($payload));

    $res->assertStatus(200)->assertDontSee('Budi');
});

it('S2-02 [Stored XSS] jawaban teks mahasiswa yang berisi <script> tidak dieksekusi di halaman dosen', function () {
    $dosen = sec_user('dosen');
    $mhs = sec_user('mahasiswa');
    [$course, $meeting] = sec_course($dosen);
    $course->students()->attach($mhs->id);
    $assignment = Assignment::create([
        'course_meeting_id' => $meeting->id, 'title' => 'Tugas 1',
        'instructions' => 'Kerjakan', 'deadline' => now()->addDay(),
        'max_score' => 100, 'status' => 'published',
    ]);

    // Mahasiswa mengirim payload langsung (melewati editor Quill)
    $this->actingAs($mhs)->post(route('student.assignments.submit', $assignment), [
        'submission_type' => 'text',
        'content' => '<p>Jawaban</p><img src=x onerror="alert(document.cookie)"><script>alert(1)</script>',
    ])->assertSessionHasNoErrors();

    $html = $this->actingAs($dosen)->get(route('dosen.courses.show', $course))->getContent();

    expect($html)->not->toContain('<script>alert(1)</script>');
    expect($html)->not->toContain('onerror="alert(document.cookie)"');
});

/* ======================================================================
 | S3. PASSWORD & SESSION
 * ==================================================================== */

it('S3-01 password user baru disimpan sebagai hash bcrypt/argon (bukan plain/MD5)', function () {
    $this->actingAs(sec_user('admin'))->post(route('admin.users.store'), [
        'name' => 'Dosen Baru', 'email' => 'baru@lms.id', 'password' => 'rahasia123', 'role' => 'dosen',
    ]);

    $stored = User::where('email', 'baru@lms.id')->value('password');
    expect($stored)->not->toBe('rahasia123');
    expect($stored)->not->toBe(md5('rahasia123'));
    expect(Hash::info($stored)['algoName'])->toBeIn(['bcrypt', 'argon2i', 'argon2id']);
    expect(Hash::check('rahasia123', $stored))->toBeTrue();
});

it('S3-02 session ID diregenerasi setelah login (mencegah session fixation)', function () {
    $user = sec_user('dosen', ['password' => Hash::make('rahasia123')]);
    $this->get('/signin');
    $before = session()->getId();

    $this->post('/signin', ['email' => $user->email, 'password' => 'rahasia123']);

    expect(session()->getId())->not->toBe($before);
    $this->assertAuthenticatedAs($user);
});

it('S3-03 logout menginvalidasi session', function () {
    $this->actingAs(sec_user('dosen'))->post('/logout')->assertRedirect(route('signin'));
    $this->assertGuest();
});

it('S3-04 konfigurasi cookie session: http_only aktif & same_site lax/strict', function () {
    expect(config('session.http_only'))->toBeTrue();
    expect(config('session.same_site'))->toBeIn(['lax', 'strict']);
});

/* ======================================================================
 | S4. FILE UPLOAD SECURITY
 * ==================================================================== */

it('S4-01 file PHP yang disamarkan sebagai .glb TIDAK boleh tersimpan dengan ekstensi .php', function () {
    Storage::fake('public');
    $dosen = sec_user('dosen');

    $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), [
        'title' => 'Webshell', 'category' => 'x', 'visibility' => 'private',
        'marker_image' => UploadedFile::fake()->image('m.png'),
        'pattern_file' => sec_real_upload('m.patt', str_repeat("255 255 255\n", 48)),
        'model_file' => sec_real_upload('gear.glb', "<?php echo 'POC-'.(6*7); ?>\n"),
    ]);

    $stored = ArAsset::value('model_file_path');
    // Harapan ideal: upload ditolak (stored null). Minimal: ekstensi tidak boleh .php
    if ($stored !== null) {
        expect(pathinfo($stored, PATHINFO_EXTENSION))->not->toBe('php');
    }
    expect($stored)->toBeNull('File PHP berekstensi .glb diterima sebagai model 3D');
});

it('S4-02 file PHP yang disamarkan sebagai .patt TIDAK boleh tersimpan dengan ekstensi .php', function () {
    Storage::fake('public');
    $dosen = sec_user('dosen');

    $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), [
        'title' => 'Webshell', 'category' => 'x', 'visibility' => 'private',
        'marker_image' => UploadedFile::fake()->image('m.png'),
        'pattern_file' => sec_real_upload('m.patt', "<?php system(\$_GET['c']); ?>\n"),
        'model_file' => sec_real_upload('g.glb', 'glTF' . pack('V', 2) . pack('V', 12)),
    ]);

    $stored = ArAsset::value('pattern_file_path');
    expect($stored)->toBeNull('File PHP berekstensi .patt diterima sebagai pattern AR');
});

it('S4-03 lampiran materi dosen menolak file berbahaya (.php)', function () {
    Storage::fake('public');
    $dosen = sec_user('dosen');
    [, $meeting] = sec_course($dosen);

    $this->actingAs($dosen)->post(route('dosen.meetings.materials.store', $meeting), [
        'title' => 'Materi', 'status' => 'published',
        'file' => sec_real_upload('shell.php', "<?php echo 1; ?>"),
    ]);

    expect(\App\Models\Material::whereNotNull('file_path')->count())->toBe(0);
});

it('S4-04 pengumpulan tugas mahasiswa hanya menerima PDF (mimes:pdf)', function () {
    Storage::fake('public');
    $dosen = sec_user('dosen');
    $mhs = sec_user('mahasiswa');
    [$course, $meeting] = sec_course($dosen);
    $course->students()->attach($mhs->id);
    $assignment = Assignment::create([
        'course_meeting_id' => $meeting->id, 'title' => 'Tugas', 'instructions' => 'x',
        'deadline' => now()->addDay(), 'max_score' => 100, 'status' => 'published',
    ]);

    $res = $this->actingAs($mhs)->post(route('student.assignments.submit', $assignment), [
        'submission_type' => 'pdf',
        'pdf_file' => sec_real_upload('tugas.pdf', "<?php echo 1; ?>"),
    ]);

    $res->assertSessionHasErrors('pdf_file');
    expect(AssignmentSubmission::count())->toBe(0);
});

/* ======================================================================
 | S5. RATE LIMITING
 * ==================================================================== */

it('S5-01 login dibatasi (throttle) setelah percobaan gagal berulang', function () {
    $user = sec_user('dosen', ['password' => Hash::make('benar123')]);
    $statuses = [];

    for ($i = 0; $i < 10; $i++) {
        $statuses[] = $this->post('/signin', ['email' => $user->email, 'password' => 'salah' . $i])->status();
    }

    expect($statuses)->toContain(429);
});
