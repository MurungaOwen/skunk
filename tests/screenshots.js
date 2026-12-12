import fs from 'fs';
import { chromium } from 'playwright-core';

const BASE_URL = process.env.BASE_URL || 'http://localhost:8000';
const CHROMIUM_PATH = '/opt/agents-in-the-cloud/bin/chromium';
fs.mkdirSync('screenshots', { recursive: true });

async function screenshot(page, url, file) {
  if (url) await page.goto(url, { waitUntil: 'networkidle' });
  await page.waitForTimeout(500);
  await page.setViewportSize({ width: 1400, height: 900 });
  await page.screenshot({ path: file, fullPage: true });
  console.log(`Captured ${file}`);
}

async function loginStudent(page) {
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
  await page.getByLabel(/Email/i).fill('test@example.com');
  await page.getByLabel(/Password/i).fill('password');
  await page.getByRole('button', { name: /Log in|Sign in/i }).click();
  await page.waitForURL(/dashboard/);
}

async function ensureEnrollment(page) {
  await page.goto(`${BASE_URL}/`);
  const firstCourseLink = page.getByRole('link', { name: /View Details|Explore Course|View Course/i }).first();
  await firstCourseLink.click();
  await page.waitForTimeout(500);
  const enrollNow = page.getByRole('button', { name: /Enroll Now/i }).first();
  if (await enrollNow.count()) {
    await enrollNow.click();
    await page.waitForTimeout(500);
  }
  const startLink = page.getByRole('link', { name: /Start|Continue/i }).first();
  if (await startLink.count()) {
    await startLink.click();
  }
}

async function studentFlow(browser) {
  const context = await browser.newContext({ ignoreHTTPSErrors: true });
  const page = await context.newPage();
  await page.setViewportSize({ width: 1400, height: 900 });

  await screenshot(page, `${BASE_URL}/`, 'screenshots/home-guest.png');

  await page.goto(`${BASE_URL}/`);
  const firstCourseLink = page.getByRole('link', { name: /View Details|Explore Course|View Course/i }).first();
  await firstCourseLink.click();
  await page.waitForTimeout(500);
  await screenshot(page, null, 'screenshots/course-guest.png');

  await screenshot(page, `${BASE_URL}/login`, 'screenshots/login.png');

  await loginStudent(page);
  await screenshot(page, null, 'screenshots/dashboard.png');

  await screenshot(page, `${BASE_URL}/`, 'screenshots/home-auth.png');

  await ensureEnrollment(page);
  await page.waitForTimeout(500);
  await screenshot(page, null, 'screenshots/course-auth.png');

  await page.waitForTimeout(500);
  await screenshot(page, null, 'screenshots/lesson.png');

  await context.close();
}

async function adminFlow(browser) {
  const context = await browser.newContext({ ignoreHTTPSErrors: true });
  const page = await context.newPage();
  await page.setViewportSize({ width: 1400, height: 900 });
  await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'networkidle' });
  await page.getByLabel(/Email/i).fill('admin@example.com');
  await page.getByLabel(/Password/i).fill('password');
  await page.getByRole('button', { name: /Log in|Sign in/i }).click();
  await page.waitForLoadState('networkidle');
  await screenshot(page, null, 'screenshots/admin-dashboard.png');

  const navItems = ['Courses', 'Modules', 'Lessons', 'Users', 'Enrollments', 'Progress'];
  for (const name of navItems) {
    const link = page.getByRole('link', { name });
    if (await link.count()) {
      await link.first().click();
      await page.waitForLoadState('networkidle');
      await page.waitForTimeout(500);
      const fileName = `screenshots/admin-${name.toLowerCase()}.png`;
      await page.screenshot({ path: fileName, fullPage: true });
      console.log(`Captured ${fileName}`);
    }
  }
  await context.close();
}

const browser = await chromium.launch({ headless: true, executablePath: CHROMIUM_PATH, args: ['--no-sandbox'] });
await studentFlow(browser);
await adminFlow(browser);
await browser.close();
console.log('All screenshots captured.');
