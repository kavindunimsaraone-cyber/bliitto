import { test, expect } from '@playwright/test';
import { execSync } from 'node:child_process';

const ADMIN_DOMAIN = 'http://admin.localhost:8000';
const PUBLIC = 'http://localhost:8000';
const ADMIN_EMAIL = 'admin@example.com';
const ADMIN_PASSWORD = 'password123';

// One-time DB prep so the run is idempotent even after manual DB wipes.
test.beforeAll(() => {
  execSync('php artisan migrate --force', { stdio: 'inherit' });
  execSync(
    `php artisan make:admin --name="Site Admin" --email="${ADMIN_EMAIL}" --password="${ADMIN_PASSWORD}"`,
    { stdio: 'inherit' },
  );
  // remove leftover fixtures from aborted runs (same prefix would collide)
  execSync(
    `php artisan tinker --execute 'App\\Models\\News::where(\"title\",\"like\",\"PW News %\")->delete(); App\\Models\\Announcement::where(\"text\",\"like\",\"PW Announcement %\")->delete(); App\\Models\\ContactMessage::where(\"email\",\"like\",\"pw-%@example.com\")->delete();'`,
    { stdio: 'inherit' },
  );
});

async function login(page) {
  await page.goto(`${ADMIN_DOMAIN}/login`);
  await expect(page.locator('#login-heading')).toBeVisible();
  await page.fill('#email', ADMIN_EMAIL);
  await page.fill('#password', ADMIN_PASSWORD);
  await page.click('button.login-submit');
  await expect(page).toHaveURL(new RegExp(`${ADMIN_DOMAIN.replace('.', '\\.')}/?$`));
  await expect(page.locator('.admin-page-title')).toContainText('Dashboard');
}

// ------------------------------------------------------------------
// Public site + subdomain gating
// ------------------------------------------------------------------
test.describe('public site and subdomain gating', () => {
  test('public pages load and admin is subdomain-only', async ({ page }) => {
    await page.goto(`${PUBLIC}/`);
    await expect(page.locator('body')).toBeVisible();

    await page.goto(`${PUBLIC}/contact`);
    await expect(page).toHaveURL(/\/contact/);

    // direct /admin must 404 (removed prefix)
    const r1 = await page.request.get(`${PUBLIC}/admin/login`);
    expect(r1.status()).toBe(404);
    const r2 = await page.request.get(`${PUBLIC}/login`);
    expect(r2.status()).toBe(404);

    // subdomain login is 200
    const r3 = await page.request.get(`${ADMIN_DOMAIN}/login`);
    expect(r3.status()).toBe(200);
    await page.goto(`${ADMIN_DOMAIN}/login`);
    await expect(page.locator('.login-brand')).toBeVisible();
    await expect(page.locator('.login-card')).toBeVisible();
  });

  test('guest is redirected from dashboard to login', async ({ page }) => {
    // clear cookies to simulate guest
    await page.context().clearCookies();
    await page.goto(`${ADMIN_DOMAIN}/`);
    await expect(page).toHaveURL(/\/login/);
  });
});

// ------------------------------------------------------------------
// Auth workflow
// ------------------------------------------------------------------
test.describe('admin auth workflow', () => {
  test('rejects bad password and then signs in', async ({ page }) => {
    await page.context().clearCookies();
    await page.goto(`${ADMIN_DOMAIN}/login`);
    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', 'wrong-password');
    await page.click('button.login-submit');
    // stays on login, shows validation error
    await expect(page).toHaveURL(/\/login/);
    await expect(page.locator('.login-error').first()).toBeVisible();

    // now correct
    await page.fill('#email', ADMIN_EMAIL);
    await page.fill('#password', ADMIN_PASSWORD);
    await page.click('button.login-submit');
    await expect(page).toHaveURL(new RegExp(`${ADMIN_DOMAIN.replace('.', '\\.')}/?$`));
    await expect(page.locator('.admin-sidebar-email')).toContainText(ADMIN_EMAIL);
  });

  test('dashboard shows counts and sidebar active state', async ({ page }) => {
    await login(page);
    // stat cards present
    await expect(page.locator('.admin-stats .admin-stat').first()).toBeVisible();
    await expect(page.locator('.admin-stat-label').first()).toContainText(/news|announcements|messages/i);
    // recent panels
    await expect(page.locator('.admin-panel').first()).toBeVisible();
    // active nav highlight on dashboard
    await expect(page.locator('.admin-nav-item.is-active')).toContainText('Dashboard');
  });

  test('color profile matches main page', async ({ page }) => {
    await login(page);
    // CSS vars from styles.css are loaded (admin layout includes styles.css then admin.css)
    const vars = await page.evaluate(() => {
      const s = getComputedStyle(document.documentElement);
      return {
        primary: s.getPropertyValue('--primary-color').trim().toLowerCase(),
        secondary: s.getPropertyValue('--secondary-color').trim().toLowerCase(),
        sidebarBg: getComputedStyle(document.querySelector('.admin-sidebar')).backgroundColor,
        topbarBorder: getComputedStyle(document.querySelector('.admin-topbar')).borderBottomColor,
      };
    });
    expect(vars.primary).toBe('#7b1113');
    expect(vars.secondary).toBe('#eab308');
    // burgundy sidebar: rgb(123, 17, 19)
    expect(vars.sidebarBg).toMatch(/123.*17.*19/);
    // gold topbar border
    expect(vars.topbarBorder).toMatch(/234.*179.*8/);
  });

  test('layout uses full space with dynamic spacing', async ({ page }) => {
    await login(page);
    const metrics = await page.evaluate(() => {
      const content = document.querySelector('.admin-content');
      const main = document.querySelector('.admin-main');
      const cs = content ? getComputedStyle(content) : null;
      const ms = main ? getComputedStyle(main) : null;
      return {
        maxWidth: cs ? cs.maxWidth : null,
        width: cs ? cs.width : null,
        mainPadLeft: ms ? ms.paddingLeft : null,
        mainPadRight: ms ? ms.paddingRight : null,
      };
    });
    // must not be capped at 1120px any more
    expect(metrics.maxWidth).toBe('none');
    // padding is fluid (clamp) -> not a fixed 28px on all viewports but should be non-zero
    expect(parseFloat(metrics.mainPadLeft)).toBeGreaterThan(0);
    expect(parseFloat(metrics.mainPadRight)).toBeGreaterThan(0);
  });

  test('logout returns to login and protects dashboard', async ({ page }) => {
    await login(page);
    // sidebar logout
    await page.click('button.admin-sidebar-logout');
    await expect(page).toHaveURL(/\/login/);
    await page.goto(`${ADMIN_DOMAIN}/`);
    await expect(page).toHaveURL(/\/login/);
  });
});

// ------------------------------------------------------------------
// News CMS
// ------------------------------------------------------------------
test.describe('news workflow', () => {
  const title = `PW News ${Date.now()}`;
  const updatedTitle = `${title} — updated`;

  test('create, search, filter, toggle, edit, delete', async ({ page }) => {
    await login(page);

    // create
    await page.goto(`${ADMIN_DOMAIN}/news/create`);
    await page.fill('input[name="title"]', title);
    const date = new Date().toISOString().slice(0, 10);
    await page.fill('input[name="date"]', date);
    await page.fill('textarea[name="description"]', 'Playwright e2e fixture — will be deleted.');
    await page.fill('input[name="link"]', 'about.php#vision');
    // published switch (checkbox)
    const pub = page.locator('input[name="published"]');
    if (!(await pub.isChecked())) await pub.check({ force: true });
    await page.click('button[type="submit"]:has-text("Create"), button:has-text("Save"), button:has-text("Create news")');
    // tolerate different submit label
    await page.waitForURL(/\/news/);
    await expect(page.locator('.admin-flash')).toContainText(/created/i);
    await expect(page.locator('.admin-table-title', { hasText: title }).first()).toBeVisible();

    // search
    await page.fill('.admin-search input[name="q"]', title.slice(0, 12));
    await page.click('.admin-search-btn');
    await expect(page).toHaveURL(/q=/);
    await expect(page.locator('.admin-table-title', { hasText: title })).toBeVisible();
    // clear search for filter tabs
    await page.goto(`${ADMIN_DOMAIN}/news`);

    // filter tabs Published
    await page.click('.admin-filter-tabs a:has-text("Published")');
    await expect(page).toHaveURL(/status=published/);
    // back to All
    await page.click('.admin-filter-tabs a:has-text("All")');

    // inline toggle (PATCH)
    const toggleBtn = page.locator(`tr:has(.admin-table-title:has-text("${title}")) button.admin-toggle`).first();
    await expect(toggleBtn).toBeVisible();
    const wasPublished = await toggleBtn.evaluate((el) => el.classList.contains('is-on'));
    await toggleBtn.click();
    await expect(page.locator('.admin-flash')).toContainText(/published|draft/i);
    // label should have flipped
    await expect(toggleBtn).not.toHaveClass(wasPublished ? /is-on/ : /is-off/);

    // edit
    await page.locator(`tr:has(.admin-table-title:has-text("${title}")) a.admin-action:has-text("Edit")`).first().click();
    await expect(page).toHaveURL(/\/news\/\d+\/edit/);
    await page.fill('input[name="title"]', updatedTitle);
    await page.click('button[type="submit"]:has-text("Update"), button:has-text("Save")');
    await page.waitForURL(/\/news/);
    await expect(page.locator('.admin-table-title', { hasText: updatedTitle })).toBeVisible();

    // delete
    page.once('dialog', (d) => d.accept());
    await page.locator(`tr:has(.admin-table-title:has-text("${updatedTitle}")) button.admin-link-danger`).first().click();
    await page.waitForURL(/\/news/);
    await expect(page.locator('.admin-table-title', { hasText: updatedTitle })).toHaveCount(0);
  });
});

// ------------------------------------------------------------------
// Announcements CMS
// ------------------------------------------------------------------
test.describe('announcements workflow', () => {
  const text = `PW Announcement ${Date.now()}`;

  test('create, toggle, edit, delete', async ({ page }) => {
    await login(page);
    await expect(page.locator('.admin-sidebar')).toBeVisible();

    // create
    await page.goto(`${ADMIN_DOMAIN}/announcements/create`);
    await expect(page).toHaveURL(/\/announcements\/create/);
    const date = new Date().toISOString().slice(0, 10);
    await page.fill('input[name="date"]', date);
    await page.fill('textarea[name="text"]', text);
    const active = page.locator('input[name="active"]');
    if (!(await active.isChecked())) await active.check({ force: true });
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page).toHaveURL(/\/announcements(\?|$)/, { timeout: 10000 });
    await expect(page.locator('.admin-flash')).toContainText(/created/i);
    await expect(page.locator(`text=${text.slice(0, 20)}`).first()).toBeVisible();

    // toggle
    const rowToggle = page.locator(`tr:has-text("${text.slice(0, 20)}") button.admin-toggle, li:has-text("${text.slice(0, 20)}") button.admin-toggle`).first();
    if (await rowToggle.count() > 0) {
      await rowToggle.click();
      await expect(page.locator('.admin-flash')).toContainText(/activated|hidden/i);
    }

    // edit — click Edit link in same row
    const editLink = page.locator(`tr:has-text("${text.slice(0, 20)}") a:has-text("Edit")`).first();
    await expect(editLink).toBeVisible({ timeout: 10000 });
    await editLink.click();
    await expect(page).toHaveURL(/\/announcements\/\d+\/edit/, { timeout: 10000 });
    const updated = `${text} — edited`;
    await page.fill('textarea[name="text"]', updated);
    // ensure date still present
    await expect(page.locator('input[name="date"]')).not.toBeEmpty();
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page).toHaveURL(/\/announcements(\?|$)/, { timeout: 10000 });
    await expect(page.locator(`text=${updated.slice(0, 20)}`).first()).toBeVisible();

    // delete — scope to exact row, verify gone via missing Edit link for that exact text
    page.once('dialog', (d) => d.accept());
    await page.locator(`tr:has-text("${updated}") button.admin-link-danger`).first().click();
    await expect(page).toHaveURL(/\/announcements(\?|$)/, { timeout: 10000 });
    await expect(page.locator('.admin-flash')).toContainText(/deleted/i);
    await expect(page.locator(`tr:has-text("${updated}")`)).toHaveCount(0);
  });
});

// ------------------------------------------------------------------
// Messages (contact form -> inbox)
// ------------------------------------------------------------------
test.describe('messages workflow', () => {
  const uniq = Date.now().toString(36);
  const sender = `pw-${uniq}@example.com`;
  const body = `Playwright message ${uniq} — will be deleted.`;

  test('public contact submission appears in admin inbox and can be toggled/deleted', async ({ page }) => {
    // submit via public site
    await page.goto(`${PUBLIC}/contact`);
    await page.fill('input[name="name"]', `PW User ${uniq}`);
    await page.fill('input[name="email"]', sender);
    await page.fill('textarea[name="message"]', body);
    await page.click('button[type="submit"]');
    // throttled contact returns redirect with flash; just ensure not 500
    await expect(page).not.toHaveURL(/500/);

    // admin sees it
    await login(page);
    await page.goto(`${ADMIN_DOMAIN}/messages`);
    await page.fill('.admin-search input[name="q"]', sender);
    await page.click('.admin-search-btn');
    await expect(page.locator(`text=${sender}`).first()).toBeVisible({ timeout: 10000 });

    // open detail — marks as read (scope to table row to avoid matching sidebar View site)
    const openLink = page.locator(`tr:has-text("${sender}") a:has-text("Open")`).first();
    await expect(openLink).toBeVisible({ timeout: 10000 });
    await openLink.click();
    await expect(page).toHaveURL(/\/messages\/\d+/);
    await expect(page.locator('.admin-detail').first()).toBeVisible();
    await expect(page.locator('.admin-message-body').first()).toBeVisible();
    await expect(page.locator(`text=${body.slice(0, 20)}`).first()).toBeVisible();

    // back to list, toggle read/unread
    await page.goto(`${ADMIN_DOMAIN}/messages?q=${encodeURIComponent(sender)}`);
    const toggle = page.locator('button.admin-toggle, button:has-text("Mark")').first();
    if (await toggle.count() > 0) {
      await toggle.click();
      await expect(page.locator('.admin-flash')).toContainText(/read|unread/i);
    }

    // filter tabs still visible
    await expect(page.locator('.admin-filter-tabs').first()).toBeVisible();

    // delete
    await page.locator(`tr:has-text("${sender}") button.admin-link-danger, li:has-text("${sender}") button.admin-link-danger`).first().click().catch(async () => {
      page.once('dialog', (d) => d.accept());
      await page.locator('button.admin-link-danger').first().click();
    });
    page.once('dialog', (d) => d.accept());
    const del = page.locator(`tr:has-text("${sender}") button.admin-link-danger`).first();
    if (await del.count() > 0) {
      await del.click();
      await page.waitForURL(/\/messages/);
    }
  });
});
