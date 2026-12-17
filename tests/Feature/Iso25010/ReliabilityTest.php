<?php

/**
 * Pengujian ISO/IEC 25010 — Karakteristik RELIABILITY
 * (sub-karakteristik: Fault Tolerance & Recoverability)
 *
 * Setiap test menyatakan PERILAKU YANG DIHARAPKAN (fail gracefully).
 * Test yang GAGAL = temuan (sistem tidak fail gracefully).
 *
 * Jalankan dengan database MySQL terpisah (RefreshDatabase akan mengosongkan DB):
 *   DB_CONNECTION=mysql DB_DATABASE=lms_testing php artisan test tests/Feature/Iso25010
 */

use App\Models\ArAsset;
use App\Models\Course;
use App\Models\CourseMeeting;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/* ----------------------------------------------------------------------
 | Helper fixture
 * -------------------------------------------------------------------- */

function rel_user(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

/** Buat file upload NYATA (bukan fake) agar deteksi MIME berbasis isi file ikut diuji. */
function rel_real_upload(string $clientName, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'iso');
    file_put_contents($path, $content);

    return new UploadedFile($path, $clientName, null, null, true);
}

/** Header GLB minimal yang valid secara struktur (magic "glTF", versi 2). */
function rel_valid_glb(): string
{
    $json = '{"asset":{"version":"2.0"}}';
    $json .= str_repeat(' ', (4 - strlen($json) % 4) % 4);
    $total = 12 + 8 + strlen($json);

    return 'glTF' . pack('V', 2) . pack('V', $total)
        . pack('V', strlen($json)) . 'JSON' . $json;
}

function rel_valid_png(): UploadedFile
{
    return UploadedFile::fake()->image('marker.png', 64, 64);
}

function rel_ar_payload(array $override = []): array
{
    return array_merge([
        'title' => 'Roda Gigi Lurus',
        'description' => 'Model uji',
        'category' => 'Elemen Mesin',
        'visibility' => 'private',
        'marker_image' => rel_valid_png(),
        'pattern_file' => rel_real_upload('marker.patt', str_repeat("255 255 255\n", 48)),
        'model_file' => rel_real_upload('gear.glb', rel_valid_glb()),
    ], $override);
}

function rel_course_for(User $dosen): array
{
    $course = Course::create([
        'teacher_id' => $dosen->id,
        'code' => 'TM-' . uniqid(),
        'name' => 'Elemen Mesin',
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

beforeEach(function () {
    Storage::fake('public');
});

/* ======================================================================
 | A. UPLOAD MODEL 3D / AR
 * ==================================================================== */

it('R-00 [baseline] upload GLB valid diterima dan tersimpan', function () {
    $dosen = rel_user('dosen');

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload());

    $res->assertSessionHasNoErrors();
    expect(ArAsset::count())->toBe(1);
    Storage::disk('public')->assertExists(ArAsset::first()->model_file_path);
});

it('R-01 menolak file model CORRUPT (berekstensi .glb tetapi isi bukan glTF)', function () {
    $dosen = rel_user('dosen');
    $corrupt = rel_real_upload('gear.glb', random_bytes(2048)); // tidak diawali magic "glTF"

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload([
        'model_file' => $corrupt,
    ]));

    // Harapan: ditolak dengan pesan validasi, tidak ada data/file tersimpan
    $res->assertSessionHasErrors('model_file');
    expect(ArAsset::count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('R-02 menolak file model dengan FORMAT SALAH (.obj) secara graceful', function () {
    $dosen = rel_user('dosen');

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload([
        'model_file' => rel_real_upload('gear.obj', "v 0 0 0\nv 1 0 0\nf 1 2 1\n"),
    ]));

    $res->assertStatus(302)->assertSessionHasErrors('model_file');
    expect(ArAsset::count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('R-03 menolak file model yang MELEBIHI batas ukuran 50 MB secara graceful', function () {
    $dosen = rel_user('dosen');
    $big = UploadedFile::fake()->create('besar.glb', 51201); // 51.201 KB > max:51200

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload([
        'model_file' => $big,
    ]));

    $res->assertStatus(302)->assertSessionHasErrors('model_file');
    expect(ArAsset::count())->toBe(0);
});

it('R-04 tidak meninggalkan FILE YATIM bila penyimpanan ke database gagal (fault injection)', function () {
    $dosen = rel_user('dosen');

    // Simulasi kegagalan DB tepat saat INSERT ar_assets
    ArAsset::creating(function () {
        throw new \RuntimeException('Simulasi kegagalan database');
    });

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload());

    // Harapan 1: user mendapat respon yang layak (redirect + pesan), bukan 500
    expect($res->status())->not->toBe(500);
    // Harapan 2: tidak ada file sisa di storage (rollback file)
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('R-05 update AR asset tidak menghapus file lama sebelum data baru berhasil disimpan (fault injection)', function () {
    $dosen = rel_user('dosen');
    $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), rel_ar_payload());
    $asset = ArAsset::first();
    $oldModel = $asset->model_file_path;

    ArAsset::updating(function () {
        throw new \RuntimeException('Simulasi kegagalan database');
    });

    $this->actingAs($dosen)->put(route('dosen.ar-assets.update', $asset), [
        'title' => 'Judul baru',
        'category' => 'Elemen Mesin',
        'visibility' => 'private',
        'model_file' => rel_real_upload('baru.glb', rel_valid_glb()),
    ]);

    // Harapan: record DB masih menunjuk file lama dan file lama MASIH ADA
    $asset->refresh();
    expect($asset->model_file_path)->toBe($oldModel);
    Storage::disk('public')->assertExists($oldModel);
});

/* ======================================================================
 | B. FORM TANPA FIELD WAJIB / DATA TIDAK VALID
 * ==================================================================== */

it('R-06 submit form AR asset tanpa field wajib menghasilkan pesan validasi per field', function () {
    $dosen = rel_user('dosen');

    $res = $this->actingAs($dosen)->post(route('dosen.ar-assets.store'), []);

    $res->assertStatus(302)->assertSessionHasErrors([
        'title', 'category', 'marker_image', 'pattern_file', 'model_file', 'visibility',
    ]);
    expect(ArAsset::count())->toBe(0);
});

it('R-07 submit form course dengan data tidak valid ditolak dengan pesan validasi', function () {
    $dosen = rel_user('dosen');

    $res = $this->actingAs($dosen)->post(route('dosen.courses.store'), [
        'name' => '',
        'code' => str_repeat('X', 80),
        'semester_level' => 99,
        'sks' => 'abc',
        'academic_year' => '',
    ]);

    $res->assertStatus(302)->assertSessionHasErrors(['name', 'code', 'semester_level', 'sks', 'academic_year']);
    expect(Course::count())->toBe(0);
});

it('R-08 submit kuis dengan tipe data "answers" tidak valid (string) tidak menyebabkan 500', function () {
    $dosen = rel_user('dosen');
    $mhs = rel_user('mahasiswa');
    [$course, $meeting] = rel_course_for($dosen);
    $course->students()->attach($mhs->id);
    $quiz = Quiz::create([
        'course_id' => $course->id,
        'course_meeting_id' => $meeting->id,
        'title' => 'Kuis Modul',
        'type' => 'modul_test',
        'status' => 'published',
        'duration_minutes' => 30,
        'max_attempts' => 1,
    ]);

    $res = $this->actingAs($mhs)->post(route('student.quizzes.submit', $quiz), [
        'answers' => 'bukan-array',
    ]);

    expect($res->status())->not->toBe(500);
});

/* ======================================================================
 | C. RELASI DATA (FOREIGN KEY) TIDAK LENGKAP
 * ==================================================================== */

it('R-09 menambah materi dengan ar_asset_id yang tidak ada ditolak dengan pesan (bukan 500)', function () {
    $dosen = rel_user('dosen');
    [, $meeting] = rel_course_for($dosen);

    $res = $this->actingAs($dosen)->post(route('dosen.meetings.materials.store', $meeting), [
        'title' => 'Materi Roda Gigi',
        'status' => 'published',
        'ar_asset_id' => 999999, // FK tidak ada
    ]);

    expect($res->status())->not->toBe(500);
    $res->assertSessionHasErrors('ar_asset_id');
});

it('R-10 menghubungkan AR asset yang tidak ada ke materi ditolak lewat validasi exists', function () {
    $dosen = rel_user('dosen');
    [, $meeting] = rel_course_for($dosen);
    $this->actingAs($dosen)->post(route('dosen.meetings.materials.store', $meeting), [
        'title' => 'Materi', 'status' => 'published',
    ]);
    $material = \App\Models\Material::first();

    $res = $this->actingAs($dosen)->post(route('dosen.materials.attach-ar', $material), [
        'ar_asset_id' => 999999,
    ]);

    $res->assertStatus(302)->assertSessionHasErrors('ar_asset_id');
});

it('R-11 enrollment admin dengan student_id yang tidak ada ditolak lewat validasi', function () {
    $admin = rel_user('admin');
    [$course] = rel_course_for(rel_user('dosen'));

    $res = $this->actingAs($admin)->post(route('admin.courses.enrollment.store', $course), [
        'student_ids' => [999999],
    ]);

    $res->assertStatus(302)->assertSessionHasErrors('student_ids.0');
});

it('R-12 mengakses resource dengan ID yang tidak ada menghasilkan 404, bukan 500', function () {
    $dosen = rel_user('dosen');

    $this->actingAs($dosen)->get('/dosen/ar-assets/999999')->assertStatus(404);
    $this->actingAs($dosen)->get('/dosen/courses/999999')->assertStatus(404);
});

it('R-13 halaman AR mahasiswa tetap aman bila AR asset tidak terhubung ke materi mana pun', function () {
    $dosen = rel_user('dosen');
    $mhs = rel_user('mahasiswa');
    $asset = ArAsset::create([
        'user_id' => $dosen->id, 'title' => 'Yatim', 'category' => 'x',
        'marker_image_path' => 'a.png', 'pattern_file_path' => 'a.patt',
        'model_file_path' => 'a.glb', 'visibility' => 'private',
    ]);

    $this->actingAs($mhs)->get(route('student.ar.show', $asset))->assertStatus(403);
});
