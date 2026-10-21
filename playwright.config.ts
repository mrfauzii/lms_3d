import { defineConfig, devices } from '@playwright/test';

/**
 * Playwright E2E Configuration for LMS 3D
 */
export default defineConfig({
  testDir: './tests/e2e',
  /* Run tests sequentially to avoid database session / state race conditions */
  fullyParallel: false,
  workers: 1,
  retries: 0,
  timeout: 45000,
  expect: {
    timeout: 10000,
  },
  /* Reporter */
  reporter: [
    ['list'],
    ['html', { outputFolder: 'playwright-report', open: 'never' }],
  ],
  /* Shared settings for all projects */
  use: {
    baseURL: process.env.APP_URL || 'http://127.0.0.1:8000',
    trace: 'on-first-retry',
    screenshot: 'only-on-failure',
    video: 'retain-on-failure',
    viewport: { width: 1280, height: 720 },
    launchOptions: {
      slowMo: process.env.SLOWMO !== undefined ? parseInt(process.env.SLOWMO, 10) : 300,
    },
  },

  /* Test in desktop Chromium */
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],

  /* Automatically manage local Laravel server for E2E testing */
  webServer: {
    command: 'php artisan serve --port=8000',
    port: 8000,
    reuseExistingServer: true,
    timeout: 30000,
  },
});
