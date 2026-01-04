import { test, expect } from '@playwright/test';

test.describe('Login Page', () => {
  test('displays login form', async ({ page }) => {
    await page.goto('/login');

    await expect(page).toHaveTitle(/Login.*CycleBite/);
    await expect(page.getByRole('heading', { name: 'Sign in to your account' })).toBeVisible();

    // Check form fields exist
    await expect(page.getByLabel('Email address')).toBeVisible();
    await expect(page.getByLabel('Password')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Sign in' })).toBeVisible();
  });

  test('has link to register page', async ({ page }) => {
    await page.goto('/login');

    const registerLink = page.getByRole('link', { name: 'create a new account' });
    await expect(registerLink).toBeVisible();
    await registerLink.click();

    await expect(page).toHaveURL('/register');
  });

  test('has link to forgot password', async ({ page }) => {
    await page.goto('/login');

    const forgotLink = page.getByRole('link', { name: 'Forgot password?' });
    await expect(forgotLink).toBeVisible();
    await forgotLink.click();

    await expect(page).toHaveURL('/forgot-password');
  });

  test('has link back to home', async ({ page }) => {
    await page.goto('/login');

    const homeLink = page.getByRole('link', { name: 'Back to home' });
    await expect(homeLink).toBeVisible();
    await homeLink.click();

    await expect(page).toHaveURL('/');
  });

  test('shows validation for empty form submission', async ({ page }) => {
    await page.goto('/login');

    // Clear any default values and submit
    await page.getByLabel('Email address').fill('');
    await page.getByLabel('Password').fill('');

    // HTML5 validation should prevent submission
    await page.getByRole('button', { name: 'Sign in' }).click();

    // Email field should show validation (required)
    const emailInput = page.getByLabel('Email address');
    await expect(emailInput).toHaveAttribute('required', '');
  });

  test('validates email format', async ({ page }) => {
    await page.goto('/login');

    await page.getByLabel('Email address').fill('invalid-email');
    await page.getByLabel('Password').fill('password123');

    // Try to submit - HTML5 validation should catch invalid email
    await page.getByRole('button', { name: 'Sign in' }).click();

    // Should stay on login page due to HTML5 validation
    await expect(page).toHaveURL('/login');
  });
});

test.describe('Register Page', () => {
  test('displays registration form', async ({ page }) => {
    await page.goto('/register');

    await expect(page).toHaveTitle(/Create Account.*CycleBite/);
    await expect(page.getByRole('heading', { name: 'Create your account' })).toBeVisible();

    // Check form fields exist
    await expect(page.getByLabel('Full name')).toBeVisible();
    await expect(page.getByLabel('Email address')).toBeVisible();
    await expect(page.getByLabel('Password', { exact: true })).toBeVisible();
    await expect(page.getByLabel('Confirm password')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Create account' })).toBeVisible();
  });

  test('has link to login page', async ({ page }) => {
    await page.goto('/register');

    const loginLink = page.getByRole('link', { name: 'sign in' });
    await expect(loginLink).toBeVisible();
    await loginLink.click();

    await expect(page).toHaveURL('/login');
  });

  test('shows password requirements hint', async ({ page }) => {
    await page.goto('/register');

    await expect(page.getByText('Must contain uppercase, lowercase, and a number')).toBeVisible();
  });

  test('validates required fields', async ({ page }) => {
    await page.goto('/register');

    // All fields should be required
    await expect(page.getByLabel('Full name')).toHaveAttribute('required', '');
    await expect(page.getByLabel('Email address')).toHaveAttribute('required', '');
    await expect(page.getByLabel('Password', { exact: true })).toHaveAttribute('required', '');
    await expect(page.getByLabel('Confirm password')).toHaveAttribute('required', '');
  });
});

test.describe('Forgot Password Page', () => {
  test('displays forgot password form', async ({ page }) => {
    await page.goto('/forgot-password');

    await expect(page).toHaveTitle(/Reset Password.*CycleBite/);
    await expect(page.getByRole('heading', { name: 'Reset your password' })).toBeVisible();

    // Check form elements
    await expect(page.getByLabel('Email address')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Send reset link' })).toBeVisible();
  });

  test('has link back to login', async ({ page }) => {
    await page.goto('/forgot-password');

    const loginLink = page.getByRole('link', { name: 'Back to login' });
    await expect(loginLink).toBeVisible();
    await loginLink.click();

    await expect(page).toHaveURL('/login');
  });
});

test.describe('Auth Navigation', () => {
  test('can navigate through all auth pages', async ({ page }) => {
    // Start at login
    await page.goto('/login');
    await expect(page).toHaveURL('/login');

    // Go to register
    await page.getByRole('link', { name: 'create a new account' }).click();
    await expect(page).toHaveURL('/register');

    // Go back to login
    await page.getByRole('link', { name: 'sign in' }).click();
    await expect(page).toHaveURL('/login');

    // Go to forgot password
    await page.getByRole('link', { name: 'Forgot password?' }).click();
    await expect(page).toHaveURL('/forgot-password');

    // Go back to login
    await page.getByRole('link', { name: 'Back to login' }).click();
    await expect(page).toHaveURL('/login');
  });
});
