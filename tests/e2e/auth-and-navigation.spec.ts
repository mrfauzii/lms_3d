import { test, expect } from '@playwright/test';

test.describe('LMS 3D - Authentication & Navigation E2E Tests', () => {

  test('TC-01: Signin page loads with LMS branding and theme switcher works', async ({ page }) => {
    // 1. Kunjungi halaman login
    await page.goto('/signin');

    // 2. Verifikasi elemen branding dan judul login
    await expect(page).toHaveTitle(/Masuk|Login|LMS/i);
    await expect(page.getByText('Selamat Datang', { exact: true })).toBeVisible();
    await expect(page.getByText('LMS Teknik Mesin')).toBeVisible({ timeout: 5000 });

    // 3. Verifikasi ketersediaan form input login
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Masuk ke Akun Saya' })).toBeVisible();

    // 4. Uji Theme Switcher (Toggle Dark / Light Mode)
    const themeBtn = page.locator('button[title="Ganti Mode Terang / Gelap"]');
    await expect(themeBtn).toBeVisible();
    
    const htmlElement = page.locator('html');
    const hadDarkInitially = await htmlElement.evaluate((el) => el.classList.contains('dark'));

    // Klik tombol switch tema
    await themeBtn.click();
    
    // Verifikasi perubahan kelas dark pada <html>
    const hasDarkAfter = await htmlElement.evaluate((el) => el.classList.contains('dark'));
    expect(hasDarkAfter).not.toBe(hadDarkInitially);

    // Kembalikan ke tema awal
    await themeBtn.click();
  });

  test('TC-02: Form validasi menampilkan pesan kesalahan jika password/email salah', async ({ page }) => {
    await page.goto('/signin');

    // Isi kredensial salah pada form login utama
    await page.fill('#email', 'wrong-user@lms.ac.id');
    const mainForm = page.locator('form').filter({ has: page.locator('#email') });
    await mainForm.locator('input[name="password"]').fill('invalidsandi123');

    // Submit form login
    await mainForm.locator('button[type="submit"]').click();

    // Verifikasi pesan kesalahan muncul
    const errorAlert = page.getByText('Gagal Masuk');
    await expect(errorAlert).toBeVisible({ timeout: 7000 });
  });

  test('TC-03: Login Dosen, navigasi ke Kelola Course, dan Verifikasi Menu', async ({ page }) => {
    await page.goto('/signin');

    // Login Dosen via form
    await page.fill('#email', 'dosen@lms.ac.id');
    await page.fill('#password', 'password');
    await page.getByRole('button', { name: 'Masuk ke Akun Saya' }).click();

    // Verifikasi redirect ke dashboard dosen
    await expect(page).toHaveURL(/\/dosen\/dashboard/);
    await expect(page.locator('h1')).toContainText(/Selamat Datang/i);
    await expect(page.getByRole('heading', { name: /Selamat Datang, Budi Santoso/i })).toBeVisible();

    // Verifikasi metrics card statistik di dashboard dosen
    await expect(page.getByText('Total Course')).toBeVisible();
    await expect(page.getByText('Total Mahasiswa')).toBeVisible();

    // Navigasi ke halaman Course Dosen
    await page.goto('/dosen/courses');
    await expect(page).toHaveURL(/\/dosen\/courses/);
    await expect(page.locator('body')).toContainText(/Mata Kuliah|Course/i);

    // Logout
    await page.goto('/signin');
  });

  test('TC-04: Login Mahasiswa, verifikasi Student Dashboard & Course List', async ({ page }) => {
    await page.goto('/signin');

    // Login Mahasiswa via form
    await page.fill('#email', 'student1@lms.ac.id');
    await page.fill('#password', 'password');
    await page.getByRole('button', { name: 'Masuk ke Akun Saya' }).click();

    // Verifikasi redirect ke student dashboard
    await expect(page).toHaveURL(/\/student\/dashboard/);
    await expect(page.locator('body')).toContainText(/Mahasiswa|Dashboard/i);

    // Navigasi ke daftar course mahasiswa
    await page.goto('/student/courses');
    await expect(page).toHaveURL(/\/student\/courses/);
    await expect(page.locator('body')).toContainText(/Course|Mata Kuliah/i);
  });

  test('TC-05: Login Administrator, verifikasi Admin Dashboard & Kelola Pengguna', async ({ page }) => {
    await page.goto('/signin');

    // Login Admin via form
    await page.fill('#email', 'admin@lms.ac.id');
    await page.fill('#password', 'password');
    await page.getByRole('button', { name: 'Masuk ke Akun Saya' }).click();

    // Verifikasi redirect ke admin dashboard
    await expect(page).toHaveURL(/\/admin\/dashboard/);
    await expect(page.locator('body')).toContainText(/Administrator|Admin/i);

    // Navigasi ke Manajemen Pengguna Admin
    await page.goto('/admin/users');
    await expect(page).toHaveURL(/\/admin\/users/);
    await expect(page.locator('body')).toContainText(/Pengguna|Users|Daftar Pengguna/i);
  });

});
