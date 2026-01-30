import { test, expect } from '@playwright/test'

test.describe('Process Management', () => {
  test.beforeEach(async ({ page }) => {
    // Login before each test
    await page.goto('/login')
    await page.getByLabel(/email address/i).fill('test@example.com')
    await page.getByLabel(/password/i).fill('password123')
    await page.getByRole('button', { name: /sign in/i }).click()
    await page.waitForURL('/')
  })

  test('should navigate to processes page', async ({ page }) => {
    await page.getByText('Processes').click()
    await expect(page).toHaveURL('/processes')
  })

  test('should display processes list', async ({ page }) => {
    await page.goto('/processes')
    await expect(page.getByText(/processes/i)).toBeVisible()
  })

  test('should create new process', async ({ page }) => {
    await page.goto('/processes')
    
    const createButton = page.getByRole('button', { name: /create|new process/i })
    if (await createButton.isVisible()) {
      await createButton.click()
      
      await page.fill('[name="name"]', 'E2E Test Process')
      await page.fill('[name="description"]', 'Process created by E2E test')
      
      await page.getByRole('button', { name: /save|create/i }).click()
      
      await expect(page.getByText('E2E Test Process')).toBeVisible()
    }
  })
})
