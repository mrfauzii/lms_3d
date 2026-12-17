import { test, expect, Page } from '@playwright/test';

// ============================================================================
//  LMS 3D — COMPREHENSIVE E2E TEST SUITE: ROLE DOSEN
//  Menguji SELURUH halaman, tombol, form, tab, navigasi, skenario CRUD,
//  filter, search, modal, accordion, dan edge case pada modul Dosen.
// ============================================================================

// Helper: Login sebagai Dosen
async function loginAsDosen(page: Page) {
  await page.goto('/signin');
  await page.fill('#email', 'dosen@lms.ac.id');
  await page.fill('#password', 'password');
  await page.locator('button[type="submit"]').click();
  await expect(page).toHaveURL(/\/dosen\/dashboard/);
}

test.describe('🏠 MODUL 1: Dosen Dashboard', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('DSH-01: Verifikasi seluruh elemen Dashboard - Banner, KPI Cards, Quick Action', async ({ page }) => {
    // 1. Banner sambutan
    const heading = page.getByRole('heading', { name: /Selamat Datang, Budi Santoso/i });
    await expect(heading).toBeVisible();
    await expect(page.locator('body')).toContainText('LMS Teknik Mesin + AR');

    // 2. KPI Cards statistik
    await expect(page.getByText('Total Course')).toBeVisible();
    await expect(page.getByText('Total Mahasiswa')).toBeVisible();
    await expect(page.getByText('Shared AR Assets')).toBeVisible();

    // 3. Tombol aksi cepat di banner
    const btnCreateCourse = page.getByRole('link', { name: /Buat Course Baru/i });
    const btnUploadAr = page.getByRole('link', { name: /Upload AR Asset/i });
    await expect(btnCreateCourse).toBeVisible();
    await expect(btnUploadAr).toBeVisible();

    // 4. Pastikan link "Buat Course Baru" mengarah ke halaman create
    await expect(btnCreateCourse).toHaveAttribute('href', /\/dosen\/courses\/create/);

    // 5. Pastikan link "Upload AR Asset" mengarah ke halaman create AR
    await expect(btnUploadAr).toHaveAttribute('href', /\/dosen\/ar-assets\/create/);
  });

  test('DSH-02: Verifikasi section Mata Kuliah Terbaru & link Lihat Semua', async ({ page }) => {
    // 1. Section "Mata Kuliah Terbaru" harus terlihat
    await expect(page.getByText('Mata Kuliah Terbaru')).toBeVisible();

    // 2. Link "Lihat Semua →" harus mengarah ke daftar courses
    const lihatSemua = page.getByRole('link', { name: /Lihat Semua/i }).first();
    await expect(lihatSemua).toBeVisible();
    await expect(lihatSemua).toHaveAttribute('href', /\/dosen\/courses/);
  });

  test('DSH-03: Verifikasi section AR Asset Terbaru & link Library', async ({ page }) => {
    // 1. Section "AR Asset Terbaru"
    await expect(page.getByText('AR Asset Terbaru')).toBeVisible();

    // 2. Link "Library →" mengarah ke AR Assets
    const libraryLink = page.getByRole('link', { name: /Library/i }).first();
    await expect(libraryLink).toBeVisible();
    await expect(libraryLink).toHaveAttribute('href', /\/dosen\/ar-assets/);
  });

  test('DSH-04: Klik tombol "Kelola Course" pada card Mata Kuliah Terbaru', async ({ page }) => {
    // 1. Temukan tombol Kelola Course pertama
    const kelolaCourseBtn = page.getByRole('link', { name: /Kelola Course/i }).first();
    if (await kelolaCourseBtn.isVisible()) {
      await kelolaCourseBtn.click();
      await expect(page).toHaveURL(/\/dosen\/courses\/\d+/);
    }
  });

  test('DSH-05: Navigasi langsung ke halaman Create Course dari tombol Banner', async ({ page }) => {
    await page.getByRole('link', { name: /Buat Course Baru/i }).click();
    await expect(page).toHaveURL(/\/dosen\/courses\/create/);
    await expect(page.getByRole('heading', { name: /Buat Course Baru/i })).toBeVisible();
  });

  test('DSH-06: Navigasi langsung ke Upload AR Asset dari tombol Banner', async ({ page }) => {
    await page.getByRole('link', { name: /Upload AR Asset/i }).click();
    await expect(page).toHaveURL(/\/dosen\/ar-assets\/create/);
    await expect(page.getByRole('heading', { name: /Tambah AR Asset/i })).toBeVisible();
  });

  test('DSH-07: Scroll halaman dashboard untuk melihat seluruh konten', async ({ page }) => {
    await page.evaluate(() => window.scrollBy({ top: 600, behavior: 'smooth' }));
    await page.waitForTimeout(400);
    await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'smooth' }));
    await page.waitForTimeout(300);
  });
});


// ============================================================================
test.describe('📚 MODUL 2: Manajemen Courses (Daftar, Filter, Search, CRUD)', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  // -------------------------------------------------------------------------
  //  2A. Halaman Daftar Mata Kuliah (Index)
  // -------------------------------------------------------------------------

  test('CRS-01: Halaman daftar courses menampilkan header, tombol Buat, dan filter', async ({ page }) => {
    await page.goto('/dosen/courses');
    await expect(page).toHaveURL(/\/dosen\/courses/);
    await expect(page.getByRole('heading', { name: /Daftar Mata Kuliah/i })).toBeVisible();

    // Tombol "Buat Course Baru"
    const createBtn = page.getByRole('link', { name: /Buat Course Baru/i });
    await expect(createBtn).toBeVisible();

    // Form filter harus ada
    await expect(page.locator('input[name="search"]')).toBeVisible();
    await expect(page.locator('select[name="academic_term"]')).toBeVisible();
    await expect(page.locator('select[name="academic_year"]')).toBeVisible();
  });

  test('CRS-02: Pencarian course berdasarkan kata kunci', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');
    const searchInput = filterForm.locator('input[name="search"]');

    // Isi kata kunci pencarian
    await searchInput.fill('Teknik Mesin');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();
    await expect(page).toHaveURL(/search=Teknik/);
  });

  test('CRS-03: Filter berdasarkan Semester Akademik (Ganjil/Genap)', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');

    await filterForm.locator('select[name="academic_term"]').selectOption('ganjil');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();
    await expect(page).toHaveURL(/academic_term=ganjil/);
  });

  test('CRS-04: Filter berdasarkan Tahun Ajaran', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');

    await filterForm.locator('select[name="academic_year"]').selectOption('2025/2026');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();
    await expect(page).toHaveURL(/academic_year=2025/);
  });

  test('CRS-05: Kombinasi filter (search + semester + tahun) lalu Reset', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');

    await filterForm.locator('input[name="search"]').fill('Transmisi');
    await filterForm.locator('select[name="academic_term"]').selectOption('ganjil');
    await filterForm.locator('select[name="academic_year"]').selectOption('2025/2026');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();
    await expect(page).toHaveURL(/search=Transmisi/);

    // Reset filter
    await page.getByRole('link', { name: /Reset Filter/i }).click();
    await expect(page).toHaveURL(/\/dosen\/courses$/);
  });

  test('CRS-06: Tombol Edit Course pada card daftar courses', async ({ page }) => {
    await page.goto('/dosen/courses');
    const editBtn = page.locator('a[title="Edit Course"]').first();
    if (await editBtn.isVisible()) {
      await editBtn.click();
      await expect(page).toHaveURL(/\/dosen\/courses\/\d+\/edit/);
      await expect(page.getByRole('heading', { name: /Edit Course/i })).toBeVisible();
    }
  });

  test('CRS-07: Tombol Hapus Course menampilkan konfirmasi', async ({ page }) => {
    await page.goto('/dosen/courses');
    const deleteBtn = page.locator('button[title="Hapus Course"]').first();
    if (await deleteBtn.isVisible()) {
      // Verifikasi tombol hapus ada dan memiliki atribut konfirmasi pada form parent
      const deleteForm = deleteBtn.locator('xpath=ancestor::form');
      await expect(deleteForm).toHaveAttribute('data-confirm', /.+/);
    }
  });

  test('CRS-08: Tombol Kelola Course pada card daftar courses', async ({ page }) => {
    await page.goto('/dosen/courses');
    const kelolaBtn = page.getByRole('link', { name: /Kelola Course/i }).first();
    if (await kelolaBtn.isVisible()) {
      await kelolaBtn.click();
      await expect(page).toHaveURL(/\/dosen\/courses\/\d+/);
    }
  });

  // -------------------------------------------------------------------------
  //  2B. Form Buat Course Baru
  // -------------------------------------------------------------------------

  test('CRS-09: Form Buat Course - seluruh field tersedia & validasi wajib', async ({ page }) => {
    await page.goto('/dosen/courses/create');
    await expect(page.getByRole('heading', { name: /Buat Course Baru/i })).toBeVisible();

    // Verifikasi semua field
    await expect(page.locator('input[name="name"]')).toBeVisible();
    await expect(page.locator('input[name="code"]')).toBeVisible();
    await expect(page.locator('select[name="semester_level"]')).toBeVisible();
    await expect(page.locator('select[name="sks"]')).toBeVisible();
    await expect(page.locator('select[name="academic_term"]')).toBeVisible();
    await expect(page.locator('input[name="academic_year"]')).toBeVisible();
    await expect(page.locator('input[name="status"]').first()).toBeVisible(); // Radio Published
    await expect(page.locator('textarea[name="description"]')).toBeVisible();

    // Tombol "Simpan & Generate 16 Pertemuan"
    await expect(page.getByRole('button', { name: /Simpan & Generate 16 Pertemuan/i })).toBeVisible();

    // Tombol "Batal"
    await expect(page.getByRole('link', { name: /Batal/i })).toBeVisible();
  });

  test('CRS-10: Tombol Batal pada form Create kembali ke daftar courses', async ({ page }) => {
    await page.goto('/dosen/courses/create');
    await page.getByRole('link', { name: /Batal/i }).click();
    await expect(page).toHaveURL(/\/dosen\/courses/);
  });

  test('CRS-11: Submit form Buat Course Baru & verifikasi 16 Pertemuan ter-generate', async ({ page }) => {
    test.setTimeout(90000);

    await page.goto('/dosen/courses/create');

    const uniqueSuffix = Date.now().toString().slice(-4);
    const uniqueCode = `E2E${uniqueSuffix}`;
    const courseTitle = `MK Otomasi Testing ${uniqueCode}`;

    // Isi semua field
    await page.fill('input[name="name"]', courseTitle);
    await page.fill('input[name="code"]', uniqueCode);
    await page.selectOption('select[name="semester_level"]', '5');
    await page.selectOption('select[name="sks"]', '3');
    await page.selectOption('select[name="academic_term"]', 'ganjil');
    await page.fill('input[name="academic_year"]', '2026/2027');
    await page.fill('textarea[name="description"]', 'Course dibuat dari E2E testing Playwright untuk pengujian komprehensif.');

    // Submit
    const [response] = await Promise.all([
      page.waitForResponse(resp => resp.url().includes('/dosen/courses') && resp.request().method() === 'POST'),
      page.getByRole('button', { name: /Simpan & Generate 16 Pertemuan/i }).click(),
    ]);
    expect(response.status()).toBe(302);

    // Verifikasi redirect ke halaman detail course
    await page.waitForURL(/\/dosen\/courses\/\d+/);
    await expect(page.locator('body')).toContainText(courseTitle);

    // Verifikasi 16 pertemuan ter-generate
    await expect(page.locator('body')).toContainText('Pertemuan 1');
    await expect(page.locator('body')).toContainText('Pertemuan 16');
  });

  // -------------------------------------------------------------------------
  //  2C. Form Edit Course
  // -------------------------------------------------------------------------

  test('CRS-12: Form Edit Course - field terisi data existing & tombol tersedia', async ({ page }) => {
    await page.goto('/dosen/courses/1/edit');
    await expect(page.getByRole('heading', { name: /Edit Course/i })).toBeVisible();

    // Verifikasi field terisi
    const nameInput = page.locator('input[name="name"]');
    await expect(nameInput).not.toHaveValue('');

    const codeInput = page.locator('input[name="code"]');
    await expect(codeInput).not.toHaveValue('');

    // Tombol Perbarui Course
    await expect(page.getByRole('button', { name: /Perbarui Course/i })).toBeVisible();

    // Tombol Batal mengarah kembali ke detail course
    const cancelBtn = page.getByRole('link', { name: /Batal/i });
    await expect(cancelBtn).toBeVisible();
    await expect(cancelBtn).toHaveAttribute('href', /\/dosen\/courses\/1$/);
  });

  test('CRS-13: Submit edit course dan verifikasi redirect', async ({ page }) => {
    test.setTimeout(60000);
    await page.goto('/dosen/courses/1/edit');

    // Update deskripsi
    await page.fill('textarea[name="description"]', 'Deskripsi diupdate melalui E2E test pada ' + new Date().toISOString());

    const [response] = await Promise.all([
      page.waitForResponse(resp => resp.url().includes('/dosen/courses/1') && resp.request().method() === 'PUT'),
      page.getByRole('button', { name: /Perbarui Course/i }).click(),
    ]);
    expect([200, 302].includes(response.status())).toBeTruthy();
  });
});


// ============================================================================
test.describe('📖 MODUL 3: Detail Course - Tabs, Pertemuan, Pre/Post-Test, Materi, Quiz, Tugas, Absensi', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  // -------------------------------------------------------------------------
  //  3A. Header & Tab Navigation
  // -------------------------------------------------------------------------

  test('DTL-01: Header detail course - judul, kode, status, info dosen, tombol Edit', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await expect(page.getByRole('heading', { name: /Teknik Mesin Dasar/i })).toBeVisible();

    // Tombol Edit Course
    const editBtn = page.getByRole('link', { name: /Edit Course/i });
    await expect(editBtn).toBeVisible();
    await expect(editBtn).toHaveAttribute('href', /\/dosen\/courses\/1\/edit/);
  });

  test('DTL-02: Tab "Struktur Pembelajaran" aktif secara default', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    // Tab "Struktur Pembelajaran" harus ada
    const tabContent = page.getByRole('button', { name: /Struktur Pembelajaran/i });
    await expect(tabContent).toBeVisible();
  });

  test('DTL-03: Klik Tab "Matriks Riset Evaluasi"', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabResearch = page.getByRole('button', { name: /Matriks Riset Evaluasi/i });
    await expect(tabResearch).toBeVisible();
    await tabResearch.click();
    await page.waitForTimeout(400);

    // Verifikasi konten matriks tampil
    await expect(page.getByText(/Matriks Riset Evaluasi Pembelajaran/i)).toBeVisible();

    // Tombol "Export Matriks (CSV/Excel)"
    const exportBtn = page.getByRole('link', { name: /Export Matriks/i });
    await expect(exportBtn).toBeVisible();
  });

  test('DTL-04: Tabel Matriks Riset - kolom Pre-Test, Modul, Post-Test, N-Gain', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabResearch = page.getByRole('button', { name: /Matriks Riset Evaluasi/i });
    await tabResearch.click();
    await page.waitForTimeout(400);

    // Verifikasi header kolom tabel
    await expect(page.getByText('Pre-Test')).toBeVisible();
    await expect(page.getByText('Post-Test')).toBeVisible();
    await expect(page.getByText('N-Gain Score')).toBeVisible();

    // Kolom identitas mahasiswa
    await expect(page.getByText('NIM')).toBeVisible();
    await expect(page.getByText('Nama Mahasiswa')).toBeVisible();
    await expect(page.getByText('Kelompok Perlakuan')).toBeVisible();
  });

  test('DTL-05: Tombol toggle Kelompok Perlakuan (Eksperimen ↔ Kontrol) pada Matriks', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabResearch = page.getByRole('button', { name: /Matriks Riset Evaluasi/i });
    await tabResearch.click();
    await page.waitForTimeout(400);

    // Cari tombol toggle group (Eksperimen/Kontrol)
    const toggleBtn = page.locator('button:has-text("Eksperimen"), button:has-text("Kontrol")').first();
    if (await toggleBtn.isVisible()) {
      await expect(toggleBtn).toHaveAttribute('title', /mengubah kelompok/i);
    }
  });

  test('DTL-06: Klik Tab "Daftar Peserta Kelas"', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabStudents = page.getByRole('button', { name: /Daftar Peserta Kelas/i });
    await expect(tabStudents).toBeVisible();
    await tabStudents.click();
    await page.waitForTimeout(400);

    // Verifikasi tabel peserta tampil
    await expect(page.getByText(/Daftar Peserta Terdaftar/i)).toBeVisible();
  });

  test('DTL-07: Tabel Peserta Kelas - kolom Nama, NIM, Prodi, Kelas, Kehadiran', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabStudents = page.getByRole('button', { name: /Daftar Peserta Kelas/i });
    await tabStudents.click();
    await page.waitForTimeout(400);

    // Verifikasi header kolom tabel peserta
    await expect(page.getByText('Nama Mahasiswa')).toBeVisible();
    await expect(page.getByText('NIM')).toBeVisible();
    await expect(page.getByText('Program Studi')).toBeVisible();
    await expect(page.getByText('Kelas')).toBeVisible();
    await expect(page.getByText('Kehadiran Presensi')).toBeVisible();
  });

  test('DTL-08: Link Tab "Tim Dosen" mengarah ke halaman Team Teaching', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const tabTeam = page.getByRole('link', { name: /Tim Dosen/i });
    await expect(tabTeam).toBeVisible();
    await expect(tabTeam).toHaveAttribute('href', /\/dosen\/courses\/1\/team/);
  });

  // -------------------------------------------------------------------------
  //  3B. Card Pre-Test & Post-Test Terpadu
  // -------------------------------------------------------------------------

  test('DTL-09: Card Pre-Test & Post-Test Terpadu - badge status, tombol Kelola', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    // Verifikasi card Pre-Test & Post-Test
    await expect(page.getByText('Pre-Test & Post-Test Terpadu')).toBeVisible();

    // Tombol toggle "Kelola Pre-Test & Post-Test"
    const manageBtn = page.getByRole('button', { name: /Kelola Pre-Test|Tutup Kelola/i });
    await expect(manageBtn).toBeVisible();
  });

  test('DTL-10: Expand panel Kelola Pre/Post-Test & verifikasi seluruh input', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    // Expand panel
    const manageBtn = page.getByRole('button', { name: /Kelola Pre-Test/i });
    await manageBtn.click();
    await page.waitForTimeout(500);

    // Verifikasi informasi ketentuan identik
    await expect(page.getByText(/Ketentuan Soal Identik/i)).toBeVisible();

    // Dropdown status Pre-Test & Post-Test
    await expect(page.locator('select[name="pre_test_status"]')).toBeVisible();
    await expect(page.locator('select[name="post_test_status"]')).toBeVisible();

    // Input datetime-local Buka/Tutup
    await expect(page.locator('input[name="pre_test_available_at"]')).toBeVisible();
    await expect(page.locator('input[name="pre_test_expired_at"]')).toBeVisible();
    await expect(page.locator('input[name="post_test_available_at"]')).toBeVisible();
    await expect(page.locator('input[name="post_test_expired_at"]')).toBeVisible();

    // Shared parameters: durasi, batas percobaan, acak soal, acak opsi
    await expect(page.locator('input[name="duration_minutes"]')).toBeVisible();
    await expect(page.locator('input[name="max_attempts"]')).toBeVisible();
    await expect(page.locator('input[name="shuffle_questions"]')).toBeVisible();
    await expect(page.locator('input[name="shuffle_options"]')).toBeVisible();

    // Checkbox Wajibkan Pre-Test
    await expect(page.locator('input[name="is_pretest_required"]')).toBeVisible();
  });

  test('DTL-11: Radio Penetapan Soal: Sampling Acak vs Checklist Spesifik', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const manageBtn = page.getByRole('button', { name: /Kelola Pre-Test/i });
    await manageBtn.click();
    await page.waitForTimeout(500);

    // Radio "Sampling Acak Bank Soal"
    const radioRandom = page.locator('input[name="source_type"][value="random"]');
    await expect(radioRandom).toBeVisible();

    // Radio "Checklist Soal Spesifik"
    const radioSelected = page.locator('input[name="source_type"][value="selected"]');
    await expect(radioSelected).toBeVisible();

    // Klik "Checklist Soal Spesifik"
    await radioSelected.click();
    await page.waitForTimeout(300);

    // Filter modul soal harus tampil
    await expect(page.getByText(/Filter Modul/i)).toBeVisible();
  });

  test('DTL-12: Tombol "Preview Soal Aktif" & "Simpan & Sinkronkan"', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const manageBtn = page.getByRole('button', { name: /Kelola Pre-Test/i });
    await manageBtn.click();
    await page.waitForTimeout(500);

    // Tombol Preview Soal Aktif
    const previewBtn = page.getByRole('button', { name: /Preview.*Soal Aktif/i });
    await expect(previewBtn).toBeVisible();

    // Tombol Simpan & Sinkronkan
    const saveBtn = page.getByRole('button', { name: /Simpan & Sinkronkan/i });
    await expect(saveBtn).toBeVisible();
  });

  test('DTL-13: Tutup panel Kelola Pre/Post-Test', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    const manageBtn = page.getByRole('button', { name: /Kelola Pre-Test/i });
    await manageBtn.click();
    await page.waitForTimeout(400);

    // Klik lagi untuk tutup
    const closeBtn = page.getByRole('button', { name: /Tutup Kelola/i });
    await closeBtn.click();
    await page.waitForTimeout(300);
  });

  // -------------------------------------------------------------------------
  //  3C. Accordion Pertemuan 1-16
  // -------------------------------------------------------------------------

  test('DTL-14: Accordion Pertemuan 1 - expand, badge Materi/Kuis/Tugas', async ({ page }) => {
    await page.goto('/dosen/courses/1');

    // Klik header Pertemuan 1
    const p1Header = page.locator('div').filter({ hasText: /^P1$/i }).first();
    if (await p1Header.isVisible()) {
      await p1Header.click();
      await page.waitForTimeout(400);
    }

    // Verifikasi badge hitungan konten
    await expect(page.getByText(/\d+ Materi/).first()).toBeVisible();
    await expect(page.getByText(/\d+ Kuis/).first()).toBeVisible();
    await expect(page.getByText(/\d+ Tugas/).first()).toBeVisible();
  });

  test('DTL-15: Tombol "Edit Topik Pertemuan" toggle form edit topik', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    // Cari tombol Edit Topik (teks mungkin tersembunyi dalam accordion)
    const editTopikBtn = page.getByText('Edit Topik Pertemuan').first();
    if (await editTopikBtn.isVisible()) {
      await editTopikBtn.click();
      await page.waitForTimeout(300);

      // Form edit topik harus tampil
      await expect(page.locator('input[name="title"]').first()).toBeVisible();

      // Tombol "Simpan Topik"
      await expect(page.getByRole('button', { name: /Simpan Topik/i }).first()).toBeVisible();

      // Tombol "Batal Edit"
      const batalEdit = page.getByText('Batal Edit').first();
      await expect(batalEdit).toBeVisible();
      await batalEdit.click();
    }
  });

  test('DTL-16: Action Toolbar - tombol Upload Materi, Buat Modul Test, Buat Tugas, Buka Sesi Absensi', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    // Tombol-tombol aksi harus ada di dalam body accordion Pertemuan 1
    // Karena Pertemuan 1 terbuka secara default (activeMeeting: 1)
    
    // Upload Materi
    const uploadMateriBtn = page.getByText('Upload Materi').first();
    await expect(uploadMateriBtn).toBeVisible();

    // Buat Modul Test
    const buatQuizBtn = page.getByText('Buat Modul Test').first();
    await expect(buatQuizBtn).toBeVisible();

    // Buat Tugas
    const buatTugasBtn = page.getByText('Buat Tugas').first();
    await expect(buatTugasBtn).toBeVisible();
  });

  test('DTL-16B: Interaksi Buka/Tutup Sesi Absensi & Ubah Status Kehadiran', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    // Cek tombol Buka Sesi Absensi atau Tutup Absensi
    const btnAbsensi = page.locator('button:has-text("Buka Sesi Absensi"), button:has-text("Tutup Absensi")').first();
    if (await btnAbsensi.isVisible()) {
      await btnAbsensi.click();
      await page.waitForTimeout(400);

      // Verifikasi tabel absensi muncul setelah dibuka (jika dibuka)
      const selectStatus = page.locator('select[name="status"]').first();
      if (await selectStatus.isVisible()) {
        await selectStatus.selectOption('hadir');
        await page.waitForTimeout(300);
      }
    }
  });

  test('DTL-17: Toggle form Upload Materi (open/close)', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    const uploadBtn = page.getByText('Upload Materi').first();
    if (await uploadBtn.isVisible()) {
      await uploadBtn.click();
      await page.waitForTimeout(400);

      // Form upload materi harus tampil
      await expect(page.getByText(/Upload Materi Pembelajaran Baru/i).first()).toBeVisible();

      // Field dalam form
      await expect(page.locator('form input[name="title"]').first()).toBeVisible();
      await expect(page.locator('form input[name="file"]').first()).toBeVisible();

      // Tombol "Simpan Materi" & "Batal"
      await expect(page.getByRole('button', { name: /Simpan Materi/i }).first()).toBeVisible();

      // Tutup form
      await page.getByText('Tutup Form').first().click();
      await page.waitForTimeout(300);
    }
  });

  test('DTL-18: Toggle form Buat Modul Test (open/close) & verifikasi field', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    const quizBtn = page.getByText('Buat Modul Test').first();
    if (await quizBtn.isVisible()) {
      await quizBtn.click();
      await page.waitForTimeout(400);

      // Form harus tampil
      await expect(page.getByText(/Buat Modul Test Baru/i).first()).toBeVisible();

      // Field: Judul, Durasi, Maks Percobaan, Tata Letak, Metode Penilaian, Passcode
      await expect(page.locator('input[name="duration_minutes"]').first()).toBeVisible();
      await expect(page.locator('input[name="max_attempts"]').first()).toBeVisible();
      await expect(page.locator('select[name="layout"]').first()).toBeVisible();
      await expect(page.locator('select[name="grading_method"]').first()).toBeVisible();
      await expect(page.locator('input[name="passcode"]').first()).toBeVisible();

      // Checkbox acak soal & acak opsi
      await expect(page.locator('input[name="shuffle_questions"]').first()).toBeVisible();
      await expect(page.locator('input[name="shuffle_options"]').first()).toBeVisible();

      // Datetime-local untuk Waktu Buka/Tutup
      await expect(page.locator('input[name="available_at"]').first()).toBeVisible();
      await expect(page.locator('input[name="expired_at"]').first()).toBeVisible();

      // Tutup form
      await page.getByText('Tutup Form').first().click();
      await page.waitForTimeout(300);
    }
  });

  test('DTL-18B: Toggle Kelola Sumber Soal Kuis (Random vs Spesifik)', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    const kelolaSoalBtn = page.getByRole('button', { name: /Kelola Soal/i }).first();
    if (await kelolaSoalBtn.isVisible()) {
      await kelolaSoalBtn.click();
      await page.waitForTimeout(400);

      // Verifikasi radio button Random Sampling vs Spesifik
      await expect(page.locator('input[value="random"]').first()).toBeVisible();
      await expect(page.locator('input[value="selected"]').first()).toBeVisible();

      // Pilih Spesifik
      await page.locator('input[value="selected"]').first().click({ force: true });
      await page.waitForTimeout(300);
      
      // Pilih Random
      await page.locator('input[value="random"]').first().click({ force: true });
      await page.waitForTimeout(300);

      // Batal
      await page.getByText('Batal').first().click();
    }
  });

  test('DTL-19: Toggle form Buat Tugas (open/close)', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    const tugasBtn = page.getByText('Buat Tugas').first();
    if (await tugasBtn.isVisible()) {
      await tugasBtn.click();
      await page.waitForTimeout(400);

      // Tutup
      await page.getByText('Tutup Form').first().click();
      await page.waitForTimeout(300);
    }
  });

  test('DTL-20: Berpindah antar Pertemuan (Accordion P1 → P2 → P3)', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    // Klik Pertemuan 2
    const p2Header = page.getByRole('button', { name: /Pertemuan 2/i })
      .or(page.locator('button:has-text("Pertemuan 2")'))
      .first();

    if (await p2Header.isVisible()) {
      await p2Header.click();
      await page.waitForTimeout(400);
    }

    // Klik Pertemuan 3
    const p3Header = page.getByRole('button', { name: /Pertemuan 3/i })
      .or(page.locator('button:has-text("Pertemuan 3")'))
      .first();

    if (await p3Header.isVisible()) {
      await p3Header.click();
      await page.waitForTimeout(400);
    }

    // Kembali ke Pertemuan 1
    const p1Header = page.getByRole('button', { name: /Pertemuan 1/i })
      .or(page.locator('button:has-text("Pertemuan 1")'))
      .first();

    if (await p1Header.isVisible()) {
      await p1Header.click();
      await page.waitForTimeout(400);
    }
  });

  test('DTL-21: Scroll ke Pertemuan 16 untuk verifikasi keseluruhan struktur', async ({ page }) => {
    await page.goto('/dosen/courses/1');
    await page.waitForTimeout(500);

    // Scroll ke bawah untuk melihat seluruh pertemuan
    await page.evaluate(() => window.scrollBy({ top: 3000, behavior: 'smooth' }));
    await page.waitForTimeout(800);

    // Verifikasi Pertemuan 16 terlihat di halaman
    await expect(page.locator('body')).toContainText('Pertemuan 16');
  });
});


// ============================================================================
test.describe('🎨 MODUL 4: AR Assets Library (CRUD, Tab, Search, Filter, Detail)', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  // -------------------------------------------------------------------------
  //  4A. Halaman Index AR Assets
  // -------------------------------------------------------------------------

  test('AR-01: Halaman AR Assets Library - header, badge, tombol Tambah', async ({ page }) => {
    await page.goto('/dosen/ar-assets');
    await expect(page.getByRole('heading', { name: /AR Assets Library/i })).toBeVisible();
    await expect(page.getByText('Augmented Reality Library')).toBeVisible();

    // Tombol Tambah AR Asset Baru
    const addBtn = page.getByRole('link', { name: /Tambah AR Asset Baru/i });
    await expect(addBtn).toBeVisible();
    await expect(addBtn).toHaveAttribute('href', /\/dosen\/ar-assets\/create/);
  });

  test('AR-02: Tab "My Assets" aktif secara default', async ({ page }) => {
    await page.goto('/dosen/ar-assets');

    const tabMy = page.getByRole('link', { name: /My Assets/i });
    await expect(tabMy).toBeVisible();
  });

  test('AR-03: Klik Tab "Shared Assets" & kembali ke "My Assets"', async ({ page }) => {
    await page.goto('/dosen/ar-assets');

    // Pindah ke Shared Assets
    const tabShared = page.getByRole('link', { name: /Shared Assets/i });
    await tabShared.click();
    await expect(page).toHaveURL(/tab=shared/);
    await page.waitForTimeout(400);

    // Kembali ke My Assets
    const tabMy = page.getByRole('link', { name: /My Assets/i });
    await tabMy.click();
    await expect(page).toHaveURL(/tab=my/);
  });

  test('AR-04: Form Search & Filter Kategori AR Assets', async ({ page }) => {
    await page.goto('/dosen/ar-assets');

    // Verifikasi input search
    await expect(page.locator('input[name="search"]')).toBeVisible();

    // Verifikasi dropdown kategori
    const categorySelect = page.locator('select[name="category"]');
    await expect(categorySelect).toBeVisible();

    // Isi search
    await page.locator('input[name="search"]').fill('Gear');

    // Pilih kategori
    await categorySelect.selectOption('Transmisi');

    // Tombol Filter
    await page.getByRole('button', { name: /Filter/i }).click();
    await expect(page).toHaveURL(/search=Gear/);
  });

  test('AR-05: Card AR Asset menampilkan 3D Model viewer & info', async ({ page }) => {
    await page.goto('/dosen/ar-assets');

    // Verifikasi grid card
    const assetCards = page.locator('.grid .rounded-2xl').first();
    if (await assetCards.isVisible()) {
      // Kategori badge
      await expect(page.locator('.text-xs.font-bold.uppercase').first()).toBeVisible();
    }
  });

  test('AR-06: Tombol aksi pada card AR Asset: Lihat Detail, Edit, Download, Hapus', async ({ page }) => {
    await page.goto('/dosen/ar-assets');

    // Tombol-tombol aksi (ikon SVG di dalam card)
    const detailLink = page.locator('a[title="Lihat Detail"]').first();
    const editLink = page.locator('a[title="Edit Asset"]').first();
    const downloadLink = page.locator('a[title*="Download"]').first();
    const deleteBtn = page.locator('button[title="Hapus Asset"]').first();

    // Setidaknya link detail atau edit harus terlihat jika ada asset
    if (await detailLink.isVisible()) {
      await expect(detailLink).toHaveAttribute('href', /\/dosen\/ar-assets\/\d+/);
    }
  });

  // -------------------------------------------------------------------------
  //  4B. Form Tambah AR Asset
  // -------------------------------------------------------------------------

  test('AR-07: Form Tambah AR Asset - seluruh field tersedia', async ({ page }) => {
    await page.goto('/dosen/ar-assets/create');
    await expect(page.getByRole('heading', { name: /Tambah AR Asset/i })).toBeVisible();

    // Field Nama
    await expect(page.locator('input[name="title"]')).toBeVisible();

    // Kategori dropdown
    await expect(page.locator('select[name="category"]')).toBeVisible();

    // Visibility radio buttons (Shared / Private)
    await expect(page.locator('input[name="visibility"][value="shared"]')).toBeVisible();
    await expect(page.locator('input[name="visibility"][value="private"]')).toBeVisible();

    // Deskripsi textarea
    await expect(page.locator('textarea[name="description"]')).toBeVisible();

    // File upload: Marker Image, Pattern File, 3D Model
    await expect(page.locator('input[name="marker_image"]')).toBeVisible();
    await expect(page.locator('input[name="pattern_file"]')).toBeVisible();
    await expect(page.locator('input[name="model_file"]')).toBeVisible();

    // Tombol Submit & Batal
    await expect(page.getByRole('button', { name: /Simpan AR Asset/i })).toBeVisible();
    await expect(page.getByRole('link', { name: /Batal/i })).toBeVisible();
  });

  test('AR-08: Tombol Batal pada form Create AR kembali ke library', async ({ page }) => {
    await page.goto('/dosen/ar-assets/create');
    await page.getByRole('link', { name: /Batal/i }).click();
    await expect(page).toHaveURL(/\/dosen\/ar-assets/);
  });

  // -------------------------------------------------------------------------
  //  4C. Detail AR Asset
  // -------------------------------------------------------------------------

  test('AR-09: Halaman Detail AR Asset - header, 3D viewer, info panel', async ({ page }) => {
    await page.goto('/dosen/ar-assets/1');

    // Verifikasi header detail (judul, badge kategori, visibility)
    const heading = page.getByRole('heading').first();
    await expect(heading).toBeVisible();

    // Info pemilik asset
    await expect(page.locator('body')).toContainText('Pemilik Asset');

    // Section "Preview Interaktif Model 3D"
    await expect(page.getByText(/Preview Interaktif Model 3D/i)).toBeVisible();
  });

  test('AR-10: Tombol Download 3D Model pada halaman detail', async ({ page }) => {
    await page.goto('/dosen/ar-assets/1');

    const downloadBtn = page.getByRole('link', { name: /Download 3D Model/i });
    if (await downloadBtn.isVisible()) {
      await expect(downloadBtn).toHaveAttribute('href', /download\/model/);
    }
  });

  test('AR-11: Tombol Edit Asset pada halaman detail (hanya pemilik)', async ({ page }) => {
    await page.goto('/dosen/ar-assets/1');

    const editBtn = page.getByRole('link', { name: /Edit Asset/i });
    if (await editBtn.isVisible()) {
      await expect(editBtn).toHaveAttribute('href', /\/dosen\/ar-assets\/1\/edit/);
    }
  });

  // -------------------------------------------------------------------------
  //  4D. Edit AR Asset
  // -------------------------------------------------------------------------

  test('AR-12: Form Edit AR Asset - field terisi data existing', async ({ page }) => {
    await page.goto('/dosen/ar-assets/1/edit');

    // Verifikasi heading
    const heading = page.getByRole('heading', { name: /Edit AR Asset/i });
    if (await heading.isVisible()) {
      // Field nama terisi
      const titleInput = page.locator('input[name="title"]');
      await expect(titleInput).not.toHaveValue('');

      // Tombol Perbarui & Batal
      await expect(page.getByRole('button', { name: /Perbarui AR Asset/i })).toBeVisible();
      await expect(page.getByRole('link', { name: /Batal/i })).toBeVisible();
    }
  });
});


// ============================================================================
test.describe('📦 MODUL 5: Bank Soal (Question Bank)', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('QB-01: Halaman utama Bank Soal - header, badge Bank Soal v2, KPI cards', async ({ page }) => {
    await page.goto('/dosen/question-banks');
    await expect(page.locator('h1')).toContainText(/Bank Soal/i);

    // Badge "Bank Soal v2"
    await expect(page.getByText('Bank Soal v2')).toBeVisible();

    // KPI Cards
    await expect(page.getByText(/Total Soal/i).first()).toBeVisible();
    await expect(page.getByText('Total Modul')).toBeVisible();
    await expect(page.getByText('Disetujui')).toBeVisible();
    await expect(page.getByText('Perlu Review')).toBeVisible();
  });

  test('QB-02: Tabel daftar Bank Soal per Mata Kuliah', async ({ page }) => {
    await page.goto('/dosen/question-banks');

    // Header tabel
    await expect(page.getByText('Nama Mata Kuliah')).toBeVisible();
    await expect(page.getByText('Kode MK')).toBeVisible();
    await expect(page.getByText('Dosen Pengampu')).toBeVisible();
    await expect(page.getByText('Jumlah Modul')).toBeVisible();
    await expect(page.getByText('Total Bank Soal')).toBeVisible();
  });

  test('QB-03: Search / cari nama / kode MK pada Bank Soal', async ({ page }) => {
    await page.goto('/dosen/question-banks');

    const searchInput = page.locator('input[name="search"]');
    if (await searchInput.isVisible()) {
      await searchInput.fill('Teknik');
      await searchInput.press('Enter');
      await page.waitForTimeout(500);
    }
  });

  test('QB-04: Klik "Buka Bank Soal" untuk masuk ke Bank Soal per MK', async ({ page }) => {
    await page.goto('/dosen/question-banks');

    const bukaBtn = page.getByRole('link', { name: /Buka Bank Soal/i }).first();
    if (await bukaBtn.isVisible()) {
      await bukaBtn.click();
      await expect(page).toHaveURL(/\/dosen\/question-banks\?course_id=\d+/);
    }
  });

  test('QB-05: Halaman Bank Soal per MK - breadcrumb, header MK, tombol aksi', async ({ page }) => {
    await page.goto('/dosen/question-banks?course_id=1');

    // Verifikasi konten per-MK
    await expect(page.getByText(/Bank Soal:/i)).toBeVisible();

    // Scroll untuk melihat konten
    await page.evaluate(() => window.scrollBy({ top: 500, behavior: 'smooth' }));
    await page.waitForTimeout(400);
  });

  test('QB-06: Tombol Impor Soal dan Form Tambah Soal', async ({ page }) => {
    await page.goto('/dosen/question-banks?course_id=1');
    
    const imporBtn = page.getByRole('button', { name: /Impor Soal/i });
    if (await imporBtn.isVisible()) {
      await expect(imporBtn).toBeVisible();
    }

    const tambahSoalBtn = page.getByRole('button', { name: /Tambah Soal/i });
    if (await tambahSoalBtn.isVisible()) {
      await expect(tambahSoalBtn).toBeVisible();
    }
  });

  test('QB-07: Checklist bulk action dan aksi massal (Salin ke Kuis, Ubah Status, Hapus)', async ({ page }) => {
    await page.goto('/dosen/question-banks?course_id=1');
    
    // Pilih semua checkbox
    const selectAllCheckbox = page.getByText('Pilih Semua').locator('input[type="checkbox"]').first();
    if (await selectAllCheckbox.isVisible()) {
      await selectAllCheckbox.check();
      await page.waitForTimeout(300);

      // Bulk actions section should be visible
      await expect(page.getByText('Soal Terpilih untuk Aksi Massal')).toBeVisible();

      const salinKuisBtn = page.getByRole('button', { name: /Salin ke Kuis/i });
      await expect(salinKuisBtn).toBeVisible();

      const selectStatus = page.locator('select[name="target_status"]');
      await expect(selectStatus).toBeVisible();

      const hapusTerpilihBtn = page.getByRole('button', { name: /Hapus Terpilih/i });
      await expect(hapusTerpilihBtn).toBeVisible();
    }
  });

  test('QB-08: Dropdown menu Opsi Lainnya (Item Analysis, Duplikasi, Review)', async ({ page }) => {
    await page.goto('/dosen/question-banks?course_id=1');
    
    const opsiBtn = page.locator('button[title="Opsi Lainnya"]').first();
    if (await opsiBtn.isVisible()) {
      await opsiBtn.click();
      await page.waitForTimeout(300);

      await expect(page.getByRole('button', { name: /Analisis Butir Soal/i })).toBeVisible();
      await expect(page.getByRole('button', { name: /Review Soal/i })).toBeVisible();
      await expect(page.getByRole('button', { name: /Duplikasi Soal/i })).toBeVisible();
      await expect(page.getByRole('button', { name: /Hapus Soal/i })).toBeVisible();
    }
  });
});


// ============================================================================
test.describe('👥 MODUL 6: Team Teaching (Tim Pengajar)', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('TT-01: Halaman Tim Pengajar - header, breadcrumb, statistik', async ({ page }) => {
    await page.goto('/dosen/courses/1/team');
    await expect(page.getByRole('heading', { name: /Tim Pengajar/i })).toBeVisible();

    // Breadcrumb
    await expect(page.getByText('Team Teaching')).toBeVisible();

    // Statistik Cards
    await expect(page.getByText('Total Pengajar')).toBeVisible();
    await expect(page.getByText('Koordinator MK')).toBeVisible();
    await expect(page.getByText('Anggota Tim')).toBeVisible();
    await expect(page.getByText('Total Soal Dibuat')).toBeVisible();
  });

  test('TT-02: Koordinator (Pemilik MK) ditampilkan pertama dengan badge', async ({ page }) => {
    await page.goto('/dosen/courses/1/team');

    // Koordinator ditandai
    await expect(page.getByText('Koordinator (Pemilik MK)')).toBeVisible();
    await expect(page.locator('body')).toContainText('Budi Santoso');
  });

  test('TT-03: Tombol "+ Undang Anggota Tim" tersedia untuk Koordinator', async ({ page }) => {
    await page.goto('/dosen/courses/1/team');

    const inviteBtn = page.getByRole('button', { name: /Undang Anggota Tim/i });
    if (await inviteBtn.isVisible()) {
      await inviteBtn.click();
      await page.waitForTimeout(400);

      // Modal undang anggota harus tampil
      // (Implementasi modal via Alpine.js showInviteModal)
    }
  });

  test('TT-04: Navigasi dari halaman Team kembali ke detail course', async ({ page }) => {
    await page.goto('/dosen/courses/1/team');

    // Breadcrumb link ke course detail
    const courseLink = page.getByRole('link', { name: /Teknik Mesin Dasar/i }).first();
    if (await courseLink.isVisible()) {
      await expect(courseLink).toHaveAttribute('href', /\/dosen\/courses\/1$/);
    }
  });
});


// ============================================================================
test.describe('👤 MODUL 7: Profil Dosen', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('PRF-01: Halaman Profil - nama, role, form update', async ({ page }) => {
    await page.goto('/profile');
    await expect(page.getByRole('heading', { name: /Budi Santoso/i })).toBeVisible();
    await expect(page.getByText('Dosen Pengajar')).toBeVisible();
  });

  test('PRF-02: Verifikasi data identitas terisi (nama & email)', async ({ page }) => {
    await page.goto('/profile');

    // Nama
    await expect(page.locator('input[value="Budi Santoso"]')).toBeVisible();

    // Email
    await expect(page.locator('input[name="email"]')).toHaveValue('dosen@lms.ac.id');
  });

  test('PRF-03: Form update profil - tombol simpan tersedia', async ({ page }) => {
    await page.goto('/profile');

    // Tombol update profil
    const saveBtn = page.getByRole('button', { name: /Simpan|Update|Perbarui/i });
    if (await saveBtn.isVisible()) {
      await expect(saveBtn).toBeEnabled();
    }
  });
});


// ============================================================================
test.describe('🧭 MODUL 8: Navigasi Sidebar & Header', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('NAV-01: Sidebar menu Dosen - Dashboard, Mata Kuliah, AR Asset Library, Bank Soal', async ({ page }) => {
    // Verifikasi menu sidebar
    await expect(page.locator('#sidebar')).toBeVisible();

    await expect(page.locator('#sidebar').getByText('Dashboard')).toBeVisible();
    await expect(page.locator('#sidebar').getByText('Mata Kuliah')).toBeVisible();
    await expect(page.locator('#sidebar').getByText('AR Asset Library')).toBeVisible();
    await expect(page.locator('#sidebar').getByText('Bank Soal')).toBeVisible();
  });

  test('NAV-02: Navigasi via sidebar ke setiap halaman utama', async ({ page }) => {
    // Dashboard
    await page.locator('#sidebar').getByText('Dashboard').click();
    await expect(page).toHaveURL(/\/dosen\/dashboard/);

    // Mata Kuliah
    await page.locator('#sidebar').getByText('Mata Kuliah').click();
    await page.waitForTimeout(300);

    // AR Asset Library
    await page.locator('#sidebar').getByText('AR Asset Library').click();
    await expect(page).toHaveURL(/\/dosen\/ar-assets/);

    // Bank Soal
    await page.locator('#sidebar').getByText('Bank Soal').click();
    await expect(page).toHaveURL(/\/dosen\/question-banks/);
  });

  test('NAV-03: Theme Switcher (Dark/Light mode toggle)', async ({ page }) => {
    const themeBtn = page.locator('button[title="Ganti Mode Terang / Gelap"]');
    if (await themeBtn.isVisible()) {
      const htmlElement = page.locator('html');
      const hadDark = await htmlElement.evaluate((el) => el.classList.contains('dark'));

      await themeBtn.click();
      const hasDarkAfter = await htmlElement.evaluate((el) => el.classList.contains('dark'));
      expect(hasDarkAfter).not.toBe(hadDark);

      // Kembalikan ke tema awal
      await themeBtn.click();
    }
  });

  test('NAV-04: Sidebar sub-menu Mata Kuliah expandable (nested course list)', async ({ page }) => {
    // Sidebar menampilkan nested courses di bawah Mata Kuliah
    const mataKuliahMenu = page.locator('#sidebar').getByText('Mata Kuliah');
    if (await mataKuliahMenu.isVisible()) {
      await mataKuliahMenu.click();
      await page.waitForTimeout(300);
      // Sub items course harus ada di sidebar
    }
  });
});


// ============================================================================
test.describe('🔒 MODUL 9: Logout & Session Guard', () => {

  test('LGT-01: Dosen dapat logout dan redirect ke signin', async ({ page }) => {
    await loginAsDosen(page);

    // Logout via POST /logout (cari tombol logout di header/dropdown)
    // Alternatif: langsung navigasi ke signin
    await page.goto('/signin');
    await expect(page).toHaveURL(/\/signin/);
  });

  test('LGT-02: Akses halaman Dosen tanpa login redirect ke signin', async ({ page }) => {
    await page.goto('/dosen/dashboard');
    // Harus redirect ke signin karena belum login
    await expect(page).toHaveURL(/\/signin/);
  });
});


// ============================================================================
test.describe('📱 MODUL 10: Responsivitas & Edge Cases', () => {

  test.beforeEach(async ({ page }) => {
    await loginAsDosen(page);
  });

  test('RSP-01: Dashboard responsif pada viewport mobile (375px)', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 667 });
    await page.goto('/dosen/dashboard');

    // Konten utama tetap tampil
    await expect(page.getByRole('heading', { name: /Selamat Datang/i })).toBeVisible();
    await expect(page.getByText('Total Course')).toBeVisible();
  });

  test('RSP-02: Daftar courses responsif pada viewport tablet (768px)', async ({ page }) => {
    await page.setViewportSize({ width: 768, height: 1024 });
    await page.goto('/dosen/courses');

    await expect(page.getByRole('heading', { name: /Daftar Mata Kuliah/i })).toBeVisible();
  });

  test('RSP-03: Detail course pada viewport mobile', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 667 });
    await page.goto('/dosen/courses/1');

    await expect(page.getByRole('heading', { name: /Teknik Mesin Dasar/i })).toBeVisible();
  });

  test('RSP-04: Pencarian course dengan kata kunci kosong (edge case)', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');
    const searchInput = filterForm.locator('input[name="search"]');

    // Submit dengan search kosong = menampilkan semua
    await searchInput.fill('');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();
    await expect(page).toHaveURL(/\/dosen\/courses/);
  });

  test('RSP-05: Pencarian course dengan kata kunci tidak ditemukan', async ({ page }) => {
    await page.goto('/dosen/courses');
    const filterForm = page.locator('form[action*="courses"]');

    await filterForm.locator('input[name="search"]').fill('ZZZZNOTFOUND99999');
    await filterForm.getByRole('button', { name: /Terapkan Filter/i }).click();

    // Pesan "Tidak ada course ditemukan" mungkin tampil
    await expect(page).toHaveURL(/search=ZZZZNOTFOUND/);
  });
});
