import { test, expect } from '@playwright/test';

test('login and open dashboards', async ({ page }) => {
  // Adjust baseURL in playwright.config.ts if serving on different port
  await page.goto('/#/login');
  await expect(page).toHaveURL(/#\/login/);

  // Fill login form (selectors may need adjustment per app)
  await page.fill('input[name="email"]', 'admin@example.com');
  await page.fill('input[name="password"]', 'admin123');
  await page.click('button[type="submit"]');

  // Wait for dashboard to load
  await page.waitForURL(/#\/admin/);
  await expect(page.locator('text=Overview')).toBeVisible();

  // Open manager dashboard
  await page.goto('/#/manager');
  await expect(page.locator('text=Total customers')).toBeVisible();
});
