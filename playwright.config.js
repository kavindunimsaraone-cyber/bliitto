// @ts-check
import { defineConfig, devices } from '@playwright/test';

/**
 * E2E runs against the real Laravel app with the file sqlite DB
 * (database/database.sqlite). ADMIN_DOMAIN=admin.localhost must resolve to
 * 127.0.0.1 (it does via systemd-resolved fallback). The webServer below
 * reuses an already-running `php artisan serve` if present so local dev is
 * not interrupted.
 */
export default defineConfig({
  testDir: './tests/e2e',
  fullyParallel: false,
  forbidOnly: !!process.env.CI,
  retries: process.env.CI ? 1 : 0,
  workers: 1,
  reporter: [['list'], ['html', { open: 'never' }]],
  use: {
    baseURL: 'http://localhost:8000',
    trace: 'on-first-retry',
    screenshot: 'only-on-failure',
  },
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],
  webServer: {
    command: 'php artisan serve --host=127.0.0.1 --port=8000',
    url: 'http://127.0.0.1:8000/',
    reuseExistingServer: true,
    timeout: 30_000,
    env: {
      APP_ENV: 'local',
      ADMIN_DOMAIN: 'admin.localhost',
      APP_URL: 'http://localhost:8000',
    },
  },
});
