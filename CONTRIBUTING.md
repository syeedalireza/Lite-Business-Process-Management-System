# Contributing to Lite BPMS

Thank you for your interest in contributing to Lite BPMS! This document provides guidelines for contributing to the project.

## Code of Conduct

- Be respectful and inclusive
- Provide constructive feedback
- Focus on what is best for the community
- Show empathy towards other contributors

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone <your-fork-url>`
3. Follow the [SETUP.md](SETUP.md) to get the development environment running
4. Create a new branch: `git checkout -b feature/your-feature-name`

## Development Guidelines

### Backend (Symfony/PHP)

- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standards
- Use type hints for all method parameters and return types
- Write DocBlocks for classes and public methods
- Use Symfony best practices
- Write unit tests for business logic

Example:
```php
<?php

namespace App\Service;

/**
 * Service for managing business processes
 */
class ProcessService
{
    public function __construct(
        private ProcessRepository $repository
    ) {}

    /**
     * Create a new process
     */
    public function create(CreateProcessDTO $dto): Process
    {
        // Implementation
    }
}
```

### Frontend (React/TypeScript)

- Use TypeScript for all new code
- Follow React best practices and hooks patterns
- Use functional components (no class components)
- Proper TypeScript interfaces for all data structures
- Use Tailwind CSS for styling (no custom CSS unless necessary)

Example:
```typescript
interface ProcessListProps {
  processes: Process[]
  onSelect: (process: Process) => void
}

export function ProcessList({ processes, onSelect }: ProcessListProps) {
  return (
    <div className="space-y-2">
      {processes.map(process => (
        <ProcessCard 
          key={process.id} 
          process={process}
          onClick={() => onSelect(process)}
        />
      ))}
    </div>
  )
}
```

### Commit Messages

Use conventional commit format:

```
type(scope): subject

body (optional)

footer (optional)
```

Types:
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `test`: Adding or updating tests
- `chore`: Maintenance tasks

Examples:
```
feat(backend): add workflow execution service
fix(frontend): correct task assignment dropdown
docs(readme): update installation instructions
```

## Pull Request Process

1. **Update Documentation**: If your PR adds/changes features, update relevant docs
2. **Write Tests**: Add tests for new functionality
3. **Check Code Quality**:
   ```bash
   # Backend
   docker exec -it bpms_backend vendor/bin/phpcs
   
   # Frontend
   docker exec -it bpms_frontend npm run lint
   ```
4. **Ensure Tests Pass**:
   ```bash
   # Backend
   docker exec -it bpms_backend php bin/phpunit
   
   # Frontend
   docker exec -it bpms_frontend npm test
   ```
5. **Update Changelog**: Add entry to CHANGELOG.md
6. **Create Pull Request**: 
   - Provide clear description
   - Reference related issues
   - Add screenshots for UI changes
7. **Wait for Review**: Maintainer will review and provide feedback

## Pull Request Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
How was this tested?

## Checklist
- [ ] Code follows project style guidelines
- [ ] Self-review completed
- [ ] Comments added for complex code
- [ ] Documentation updated
- [ ] No new warnings generated
- [ ] Tests added/updated
- [ ] All tests passing
```

## Project Structure

### Backend Structure
```
backend/
├── config/           # Configuration files
├── src/
│   ├── Controller/  # API endpoints
│   ├── Entity/      # Database entities
│   ├── Repository/  # Data access
│   ├── Service/     # Business logic
│   ├── DTO/         # Data transfer objects
│   └── EventListener/ # Event listeners
├── migrations/      # Database migrations
└── tests/          # Tests
```

### Frontend Structure
```
frontend/
├── src/
│   ├── components/ # Reusable components
│   │   ├── ui/    # Base UI components
│   │   └── layout/ # Layout components
│   ├── pages/     # Page components
│   ├── api/       # API client
│   ├── stores/    # State management
│   ├── types/     # TypeScript types
│   └── hooks/     # Custom React hooks
```

## Feature Development Workflow

### Backend Feature

1. **Create Entity** (if needed):
   ```bash
   docker exec -it bpms_backend php bin/console make:entity
   ```

2. **Create Migration**:
   ```bash
   docker exec -it bpms_backend php bin/console make:migration
   docker exec -it bpms_backend php bin/console doctrine:migrations:migrate
   ```

3. **Create Service** (business logic):
   ```php
   namespace App\Service;
   
   class YourService {
       // Implementation
   }
   ```

4. **Create Controller** (API endpoint):
   ```php
   #[Route('/api/your-endpoint')]
   class YourController extends AbstractController
   ```

5. **Write Tests**:
   ```bash
   docker exec -it bpms_backend php bin/phpunit
   ```

### Frontend Feature

1. **Create Types**:
   ```typescript
   // src/types/your-feature.ts
   export interface YourType { }
   ```

2. **Create API Client**:
   ```typescript
   // src/api/your-feature.ts
   export const yourApi = { }
   ```

3. **Create Components**:
   ```typescript
   // src/components/YourComponent.tsx
   export function YourComponent() { }
   ```

4. **Create Page** (if needed):
   ```typescript
   // src/pages/YourPage.tsx
   export default function YourPage() { }
   ```

5. **Add Route**:
   ```typescript
   // src/App.tsx
   <Route path="/your-path" element={<YourPage />} />
   ```

## Testing Guidelines

### Backend Tests

```php
namespace App\Tests\Service;

use PHPUnit\Framework\TestCase;

class ProcessServiceTest extends TestCase
{
    public function testCreateProcess(): void
    {
        // Arrange
        $service = new ProcessService();
        
        // Act
        $result = $service->create($dto);
        
        // Assert
        $this->assertInstanceOf(Process::class, $result);
    }
}
```

### Frontend Tests

```typescript
import { render, screen } from '@testing-library/react'
import { ProcessList } from './ProcessList'

describe('ProcessList', () => {
  it('renders processes', () => {
    const processes = [/* test data */]
    render(<ProcessList processes={processes} />)
    expect(screen.getByText('Process 1')).toBeInTheDocument()
  })
})
```

## Documentation

- Update README.md for user-facing changes
- Update SETUP.md for installation changes
- Add JSDoc/PHPDoc for public APIs
- Include inline comments for complex logic
- Update API documentation (Swagger)

## Questions or Issues?

- Check existing issues on GitHub
- Open new issue with:
  - Clear title
  - Detailed description
  - Steps to reproduce (for bugs)
  - Expected vs actual behavior
  - Environment details

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

Thank you for contributing to Lite BPMS! 🎉
