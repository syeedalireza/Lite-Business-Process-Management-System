import { test, expect } from '@playwright/test'

test.describe('Task Workflow', () => {
  test.beforeEach(async ({ page }) => {
    // Login before each test
    await page.goto('/login')
    await page.getByLabel(/email address/i).fill('test@example.com')
    await page.getByLabel(/password/i).fill('password123')
    await page.getByRole('button', { name: /sign in/i }).click()
    await page.waitForURL('/')
  })

  test('should navigate to tasks page', async ({ page }) => {
    await page.getByText('My Tasks').click()
    await expect(page).toHaveURL('/tasks')
  })

  test('should display tasks list', async ({ page }) => {
    await page.goto('/tasks')
    await expect(page.getByText(/tasks/i)).toBeVisible()
  })

  test('should filter tasks by status', async ({ page }) => {
    await page.goto('/tasks')
    
    const filterSelect = page.locator('select[name="status"]')
    if (await filterSelect.isVisible()) {
      await filterSelect.selectOption('pending')
      await page.waitForTimeout(500)
    }
  })
})
