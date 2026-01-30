import { test, expect } from '@playwright/test'

test.describe('Authentication Flow', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should display login page', async ({ page }) => {
    await expect(page.getByText('Lite BPMS')).toBeVisible()
    await expect(page.getByRole('button', { name: /sign in/i })).toBeVisible()
  })

  test('should navigate to registration page', async ({ page }) => {
    await page.getByText(/don't have an account/i).click()
    await expect(page.getByText('Create Account')).toBeVisible()
  })

  test('should register new user', async ({ page }) => {
    await page.getByText(/don't have an account/i).click()
    
    await page.getByLabel(/full name/i).fill('E2E Test User')
    await page.getByLabel(/email address/i).fill(`test${Date.now()}@example.com`)
    await page.getByLabel(/password/i).fill('password123')
    
    await page.getByRole('button', { name: /register/i }).click()
    
    await expect(page).toHaveURL('/login')
  })

  test('should login with valid credentials', async ({ page }) => {
    // Assume a test user exists in the database
    await page.getByLabel(/email address/i).fill('test@example.com')
    await page.getByLabel(/password/i).fill('password123')
    
    await page.getByRole('button', { name: /sign in/i }).click()
    
    // Should redirect to dashboard on successful login
    await expect(page).toHaveURL('/', { timeout: 10000 })
  })

  test('should show error with invalid credentials', async ({ page }) => {
    await page.getByLabel(/email address/i).fill('wrong@example.com')
    await page.getByLabel(/password/i).fill('wrongpassword')
    
    await page.getByRole('button', { name: /sign in/i }).click()
    
    await expect(page.getByText(/login failed/i)).toBeVisible()
  })

  test('should logout successfully', async ({ page }) => {
    // Login first
    await page.getByLabel(/email address/i).fill('test@example.com')
    await page.getByLabel(/password/i).fill('password123')
    await page.getByRole('button', { name: /sign in/i }).click()
    
    await page.waitForURL('/')
    
    // Then logout
    await page.getByRole('button', { name: /logout/i }).click()
    
    await expect(page).toHaveURL('/login')
  })
})
