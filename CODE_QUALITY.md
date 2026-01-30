# Code Quality Guidelines

## Overview

This project maintains high code quality standards through automated tools and consistent coding conventions.

## Tools

### Backend (PHP)

**PHP CS Fixer** - Automatic code formatting
```bash
# Fix all files
cd backend
vendor/bin/php-cs-fixer fix

# Dry run (check only)
vendor/bin/php-cs-fixer fix --dry-run

# Check specific file
vendor/bin/php-cs-fixer fix src/Entity/User.php
```

**Rector** - Automated refactoring and upgrades
```bash
cd backend
vendor/bin/rector process

# Dry run
vendor/bin/rector process --dry-run
```

**PHPStan** - Static analysis (Level 8)
```bash
cd backend
vendor/bin/phpstan analyse

# Check specific path
vendor/bin/phpstan analyse src/Entity
```

### Frontend (TypeScript/React)

**Prettier** - Code formatting
```bash
cd frontend

# Format all files
npm run format

# Check formatting
npm run format:check
```

**ESLint** - Linting and code quality
```bash
cd frontend

# Check for issues
npm run lint

# Auto-fix issues
npm run lint:fix
```

## Coding Standards

### PHP (PSR-12 + Symfony)

- Use strict types: `declare(strict_types=1);`
- Type hints for all parameters and return types
- Short array syntax: `[]` instead of `array()`
- Ordered imports alphabetically
- No unused imports
- Trailing commas in multiline arrays

### TypeScript/React

- Single quotes for strings
- No semicolons
- 2-space indentation
- Max line length: 100 characters
- Trailing commas in ES5
- Arrow parens: avoid when possible

## Pre-commit Integration

Husky runs quality checks before commits:
- Unit tests
- Linting
- Type checking

## CI/CD Integration

GitHub Actions runs:
- PHPStan analysis
- ESLint checks
- All tests with coverage

## Running All Quality Checks

```bash
# From project root
npm run quality:check
```

## EditorConfig

The `.editorconfig` file ensures consistent settings across editors:
- UTF-8 encoding
- LF line endings
- Trailing newline
- Trim trailing whitespace

## Best Practices

1. Run formatters before committing
2. Fix all linter warnings
3. Maintain type safety (no `any` in TypeScript)
4. Write descriptive commit messages
5. Keep code DRY and SOLID

---

**Last Updated:** January 2026
