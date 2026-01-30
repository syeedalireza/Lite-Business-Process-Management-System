# Testing Strategy - Lite BPMS

Comprehensive testing documentation for the Lite Business Process Management System.

## Table of Contents

- [Overview](#overview)
- [Test Types](#test-types)
- [Running Tests](#running-tests)
- [Writing Tests](#writing-tests)
- [CI/CD Integration](#cicd-integration)
- [Code Coverage](#code-coverage)
- [Best Practices](#best-practices)

## Overview

This project implements a comprehensive testing strategy covering:

- **Backend**: Unit, Integration, and API tests using PHPUnit
- **Frontend**: Unit, Component, and Integration tests using Vitest
- **E2E**: End-to-end tests using Playwright
- **Performance**: Load and stress tests using K6
- **Security**: Static analysis, dependency scanning, and penetration testing

### Test Coverage Goals

- Backend: 85%+ coverage
- Frontend: 80%+ coverage
- Critical paths: 100% coverage

## Test Types

### 1. Backend Tests (PHPUnit)

#### Unit Tests

Located in `backend/tests/Unit/`

```bash
# Run all unit tests
cd backend
vendor/bin/phpunit --testsuite=unit

# Run specific test file
vendor/bin/phpunit tests/Unit/Entity/UserTest.php

# Run with coverage
vendor/bin/phpunit --coverage-html var/coverage
```

**Test Structure:**
- `tests/Unit/Entity/` - Entity behavior tests
- `tests/Unit/Repository/` - Repository method tests

#### Integration Tests

Located in `backend/tests/Integration/`

```bash
# Run integration tests
vendor/bin/phpunit --testsuite=integration

# Run API tests
vendor/bin/phpunit tests/Integration/API/
```

**Test Structure:**
- `tests/Integration/Controller/` - Controller endpoint tests
- `tests/Integration/API/` - API Platform tests
- `tests/Integration/AuthenticationFlowTest.php` - Full auth flow tests

### 2. Frontend Tests (Vitest)

#### Unit Tests

```bash
cd frontend

# Run tests in watch mode
npm test

# Run tests once
npm run test:run

# Run with UI
npm run test:ui

# Generate coverage
npm run test:coverage
```

**Test Structure:**
- `src/__tests__/components/` - Component unit tests
- `src/__tests__/pages/` - Page component tests
- `src/__tests__/stores/` - State management tests
- `src/__tests__/api/` - API layer tests

#### Component Tests

Tests use React Testing Library for component testing:

```typescript
import { render, screen, fireEvent } from '@/test/utils'
import LoginPage from '@/pages/LoginPage'

test('submits login form', async () => {
  render(<LoginPage />)
  
  fireEvent.change(screen.getByLabelText(/email/i), {
    target: { value: 'test@example.com' }
  })
  
  fireEvent.click(screen.getByRole('button', { name: /sign in/i }))
  
  await waitFor(() => {
    expect(mockNavigate).toHaveBeenCalledWith('/')
  })
})
```

### 3. End-to-End Tests (Playwright)

```bash
# Run E2E tests
npx playwright test

# Run in headed mode
npx playwright test --headed

# Run specific test file
npx playwright test e2e/tests/auth.spec.ts

# Open test report
npx playwright show-report
```

**Test Structure:**
- `e2e/tests/auth.spec.ts` - Authentication flows
- `e2e/tests/process-management.spec.ts` - Process CRUD
- `e2e/tests/task-workflow.spec.ts` - Task management

### 4. Performance Tests (K6)

```bash
# Run load test
k6 run performance/backend/load-test.js

# Run spike test
k6 run performance/backend/spike-test.js

# Run stress test
k6 run performance/backend/stress-test.js

# Run with custom environment
k6 run --env BASE_URL=https://production.example.com performance/backend/load-test.js
```

### 5. Security Tests

#### Static Analysis

```bash
# PHPStan (Backend)
cd backend
vendor/bin/phpstan analyse

# ESLint with security plugin (Frontend)
cd frontend
npm run lint
```

#### Dependency Scanning

```bash
# Audit all dependencies
npm run security:audit

# Fix frontend vulnerabilities
cd frontend
npm audit fix
```

#### Container Security

```bash
# Scan Docker images
bash security/scan-images.sh
```

#### OWASP ZAP

```bash
# Run ZAP scan
bash security/zap-scan.sh http://localhost
```

## Running Tests

### Quick Start

```bash
# Backend tests
cd backend
vendor/bin/phpunit

# Frontend tests
cd frontend
npm test

# E2E tests
npx playwright test

# All tests (from root)
npm run test:backend
npm run test:frontend
npm run test:e2e
```

### Docker Environment

```bash
# Start services
docker-compose up -d

# Run tests inside containers
docker-compose exec backend vendor/bin/phpunit
docker-compose exec frontend npm test
```

## Writing Tests

### Backend Test Example

```php
<?php

namespace App\Tests\Unit\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testUserCreation(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setName('Test User');
        
        $this->assertEquals('test@example.com', $user->getEmail());
        $this->assertContains('ROLE_USER', $user->getRoles());
    }
}
```

### Frontend Test Example

```typescript
import { describe, it, expect } from 'vitest'
import { render, screen } from '@/test/utils'
import DashboardPage from '@/pages/DashboardPage'

describe('DashboardPage', () => {
  it('renders dashboard title', () => {
    render(<DashboardPage />)
    expect(screen.getByText('Dashboard')).toBeInTheDocument()
  })
})
```

### E2E Test Example

```typescript
import { test, expect } from '@playwright/test'

test('user can login', async ({ page }) => {
  await page.goto('/login')
  
  await page.fill('[name="email"]', 'test@example.com')
  await page.fill('[name="password"]', 'password123')
  await page.click('button[type="submit"]')
  
  await expect(page).toHaveURL('/')
})
```

## CI/CD Integration

### GitHub Actions

Tests run automatically on:
- Push to `main` or `develop` branches
- Pull requests

Workflow includes:
1. Backend tests with PostgreSQL and Redis
2. Frontend tests with coverage
3. E2E tests with Playwright
4. Security audits

### Pre-commit Hooks

Configured with Husky:

```bash
# Install hooks
npm install

# Hooks will run automatically on:
# - pre-commit: Unit tests + linting
# - pre-push: All tests + static analysis
```

## Code Coverage

### Viewing Coverage Reports

**Backend:**
```bash
cd backend
vendor/bin/phpunit --coverage-html var/coverage/html
# Open var/coverage/html/index.html in browser
```

**Frontend:**
```bash
cd frontend
npm run test:coverage
# Open coverage/index.html in browser
```

### Coverage Thresholds

Configured in:
- `backend/phpunit.xml.dist` - Backend thresholds
- `frontend/vitest.config.ts` - Frontend thresholds

Current targets:
- Lines: 80%
- Functions: 80%
- Branches: 80%
- Statements: 80%

## Best Practices

### General

1. **Write tests first** (TDD when possible)
2. **One assertion per test** (or cohesive group)
3. **Clear test names** describing what is being tested
4. **Arrange-Act-Assert** pattern
5. **Independent tests** (no dependencies between tests)

### Backend

1. Use `setUp()` and `tearDown()` for test isolation
2. Use data providers for testing multiple scenarios
3. Mock external dependencies
4. Clean database between tests
5. Test both happy path and error cases

### Frontend

1. Use Testing Library queries in order of priority
2. Avoid testing implementation details
3. Use MSW for API mocking
4. Test user behavior, not component internals
5. Prefer integration tests over isolated unit tests

### E2E

1. Test critical user journeys
2. Use data-testid sparingly (prefer accessible queries)
3. Wait for elements properly (avoid arbitrary timeouts)
4. Clean up test data after tests
5. Run E2E tests in CI only for critical paths

### Performance

1. Establish baseline metrics first
2. Test realistic scenarios
3. Monitor resource usage
4. Test under different load patterns
5. Document performance requirements

### Security

1. Run security scans regularly
2. Keep dependencies updated
3. Review security reports
4. Fix critical vulnerabilities immediately
5. Document security exceptions

## Troubleshooting

### Common Issues

**Tests fail in CI but pass locally:**
- Check database state
- Verify environment variables
- Review test isolation

**Slow test execution:**
- Use test parallelization
- Mock external services
- Optimize database queries

**Flaky E2E tests:**
- Add proper waits
- Improve selectors
- Check race conditions

### Getting Help

- Review test logs in CI
- Check coverage reports for gaps
- Consult team documentation
- Ask in team chat

## Continuous Improvement

### Monitoring Test Health

1. Track test execution time
2. Monitor flaky tests
3. Review coverage trends
4. Update tests with code changes

### Regular Reviews

- Weekly: Review failed tests
- Monthly: Update test strategy
- Quarterly: Performance benchmarks
- Yearly: Security audit

## Resources

- [PHPUnit Documentation](https://phpunit.de/)
- [Vitest Documentation](https://vitest.dev/)
- [Playwright Documentation](https://playwright.dev/)
- [Testing Library](https://testing-library.com/)
- [K6 Documentation](https://k6.io/docs/)
- [OWASP Testing Guide](https://owasp.org/www-project-web-security-testing-guide/)

---

**Last Updated:** January 2026  
**Maintained by:** Development Team
