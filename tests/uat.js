import { chromium } from 'playwright-core';

const BASE_URL = process.env.BASE_URL || 'http://localhost:8000';
const executablePath = process.env.CHROMIUM_PATH || '/opt/agents-in-the-cloud/bin/chromium';

function logStep(message) {
  console.log(`\n=== ${message} ===`);
}

async function ensureEnrollment(page) {
  const startLocator = page.locator('a:has-text("Start")');
  let startCount = await startLocator.count();
  if (startCount > 0) return startLocator;

  const enrollBtn = page.getByRole('button', { name: /Enroll Now/i });
  if (await enrollBtn.count()) {
    await enrollBtn.first().click();
    await page.waitForSelector('text=Enrolled', { timeout: 15000 });
    startCount = await startLocator.count();
    if (startCount === 0) throw new Error('Enrollment succeeded but Start links not found');
    return startLocator;
  }

  throw new Error('No Start links or enrollment button found on course page');
}

async function runStudentJourney() {
  logStep('Starting student journey');
  const browser = await chromium.launch({ headless: true, executablePath });
  const context = await browser.newContext({ baseURL: BASE_URL, ignoreHTTPSErrors: true });
  const page = await context.newPage();

  // Public catalog
  await page.goto('/', { waitUntil: 'domcontentloaded' });
  await page.waitForSelector('text=Explore Courses', { timeout: 15000 });
  const cardLocator = page.locator('a:has-text("View course"), a:has-text("View Course"), a:has-text("View details")');
  const courseCount = await cardLocator.count();
  if (courseCount === 0) throw new Error('No course cards found on home page');
  await cardLocator.first().click();
  await page.waitForURL('**/courses/**', { timeout: 15000 });
  const courseUrl = page.url();
  await page.waitForSelector('text=Course content', { timeout: 15000 });

  // Login
  await page.goto('/login', { waitUntil: 'domcontentloaded' });
  await page.fill('input[name="email"]', 'test@example.com');
  await page.fill('input[name="password"]', 'password');
  await page.getByRole('button', { name: /Log in/i }).click();
  await page.waitForURL('**/dashboard', { timeout: 15000 });
  await page.waitForSelector('text=Welcome back', { timeout: 15000 });

  // Course access + lesson
  await page.goto(courseUrl, { waitUntil: 'domcontentloaded' });
  const startLocator = await ensureEnrollment(page);
  await startLocator.first().click();
  await page.waitForURL('**/lessons/**', { timeout: 15000 });
  await page.waitForSelector('text=Module:', { timeout: 15000 });

  const markBtn = page.locator('text=Mark Complete');
  if (await markBtn.count()) {
    await markBtn.first().click();
    await page.waitForSelector('text=Completed', { timeout: 15000 });
  }

  await browser.close();
  logStep('Student journey completed');
}

async function runAdminJourney() {
  logStep('Starting admin journey');
  const browser = await chromium.launch({ headless: true, executablePath });
  const context = await browser.newContext({ baseURL: BASE_URL, ignoreHTTPSErrors: true });
  const page = await context.newPage();

  await page.goto('/admin/login', { waitUntil: 'domcontentloaded' });
  await page.getByLabel(/Email/i).fill('admin@example.com');
  await page.getByLabel(/Password/i).fill('password');
  await page.getByRole('button', { name: /(Sign in|Log in)/i }).click();
  await page.waitForURL('**/admin', { timeout: 15000 });
  await page.waitForSelector('text=Dashboard', { timeout: 15000 });

  // Open user menu and logout
  const userMenuButton = page.locator('.fi-user-menu button').first();
  await userMenuButton.click();
  await page.locator('.fi-user-menu .fi-dropdown-panel .fi-dropdown-list-item:has-text("Sign out")').click();
  await page.waitForURL('**/admin/login', { timeout: 15000 });

  await browser.close();
  logStep('Admin journey completed');
}

(async () => {
  try {
    await runStudentJourney();
    await runAdminJourney();
    console.log('\nAll journeys completed successfully.');
  } catch (error) {
    console.error('\nUAT failed:', error);
    process.exit(1);
  }
})();
