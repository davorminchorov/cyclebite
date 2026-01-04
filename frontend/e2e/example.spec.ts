import { test, expect } from '@playwright/test';

test('homepage loads', async ({ page }) => {
  await page.goto('/');

  // Check the page title contains CycleBite
  await expect(page).toHaveTitle(/CycleBite/);
});

test('header navigation is visible', async ({ page }) => {
  await page.goto('/');

  // Check that the header element is visible
  const header = page.locator('header');
  await expect(header).toBeVisible();

  // Check that navigation links exist in the header (use first() to handle duplicates)
  await expect(header.getByRole('link', { name: 'Features' }).first()).toBeVisible();
  await expect(header.getByRole('link', { name: 'Pricing' }).first()).toBeVisible();
});

test('hero section displays correctly', async ({ page }) => {
  await page.goto('/');

  // Check for the CTA button in the header
  const header = page.locator('header');
  await expect(header.getByRole('link', { name: 'Start Free Trial' })).toBeVisible();
});
