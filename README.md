# Lite BPMS - Business Process Management System

A modern, lightweight Business Process Management System built with Symfony 7 and React. This project explores how to build enterprise-grade workflow systems using contemporary web technologies, with a strong focus on security and clean architecture.

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-7.0-000000)](https://symfony.com)
[![React](https://img.shields.io/badge/React-18.3-61DAFB)](https://react.dev)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.5-3178C6)](https://typescriptlang.org)

## What is this?

This is a business process management system that allows organizations to model, execute, and monitor their workflows. Think of it as a foundation for building applications where you need to track multi-step processes - things like employee onboarding, purchase approvals, customer support tickets, or any workflow that involves multiple stages and stakeholders.

The system provides:
- A RESTful API for managing processes, tasks, and workflow instances
- JWT-based authentication for secure access
- A React-based frontend for interacting with the system
- Docker containerization for easy deployment

## Technology Choices

**Backend:** I chose Symfony 7 with API Platform because it provides excellent tooling for building REST APIs quickly while maintaining clean architecture. The combination of Doctrine ORM and PostgreSQL gives us robust data persistence, and Redis handles caching and queue management.

**Frontend:** React with TypeScript offers a great developer experience and type safety. I used Vite as the build tool because it's significantly faster than webpack, and Tailwind CSS for styling because it makes building responsive UIs straightforward.

**Infrastructure:** Everything runs in Docker containers, which means consistent environments across development and production. The setup uses Nginx as a reverse proxy, with services isolated on internal networks for security.

## Getting Started

### Prerequisites

You'll need Docker Desktop installed on your machine. That's pretty much it - Docker handles the rest of the dependencies.

### Initial Setup

Clone the repository:

```bash
git clone https://github.com/syeedalireza/Lite-Business-Process-Management-System.git
cd Lite-Business-Process-Management-System
```

Copy the environment configuration file:

```bash
cp .env.example .env
```

Before starting the containers, edit the `.env` file and change the default passwords. Never use these defaults in production:

```env
DB_PASSWORD=change_this_password
REDIS_PASSWORD=change_redis_pass
APP_SECRET=change_this_secret_key_in_production
JWT_PASSPHRASE=change_this_too
```

Start the Docker containers:

```bash
docker-compose up -d
```

### Backend Configuration

Once the containers are running, set up the backend:

```bash
# Enter the backend container
docker exec -it bpms_backend bash

# Install PHP dependencies
composer install

# Generate JWT authentication keys
php bin/console lexik:jwt:generate-keypair

# Create the database
php bin/console doctrine:database:create

# Run migrations to set up the schema
php bin/console doctrine:migrations:migrate

# Exit the container
exit
```

### Access the Application

After setup, you can access:
- Frontend: http://localhost
- API Documentation: http://localhost/api/docs
- API Endpoints: http://localhost/api

Create your first user by visiting http://localhost/register

## Architecture Overview

The project follows a clean architecture approach with clear separation of concerns:

### Backend Structure

```
backend/
├── config/          # Symfony configuration
├── src/
│   ├── Controller/  # API endpoints
│   ├── Entity/      # Domain models (User, Process, Task, WorkflowInstance)
│   └── Repository/  # Data access layer
└── tests/          # Unit and integration tests
```

The backend exposes a RESTful API using API Platform, which automatically generates OpenAPI documentation. All database operations go through Doctrine ORM to prevent SQL injection, and authentication uses JWT tokens.

### Frontend Structure

```
frontend/
├── src/
│   ├── api/         # API client and service layer
│   ├── components/  # React components
│   ├── pages/       # Page-level components
│   ├── stores/      # Zustand state management
│   └── types/       # TypeScript type definitions
```

The frontend is a single-page application that communicates with the backend API. I used TanStack Query for data fetching because it handles caching and background updates elegantly.

## Security Considerations

Security was a primary concern during development:

- **Network Isolation:** Database services (PostgreSQL, Redis) are only accessible within the Docker network - they're not exposed to the host machine. This prevents unauthorized access.

- **Authentication:** JWT tokens are used for API authentication, with tokens signed using RSA keys. Passwords are hashed using Argon2.

- **Redis Protection:** The Redis instance requires password authentication and is configured with memory limits to prevent resource exhaustion.

- **Input Validation:** All API inputs are validated using Symfony's validator component before processing.

- **CORS Configuration:** Cross-origin requests are carefully controlled through CORS headers.

## Available API Endpoints

The system provides these main endpoints:

**Authentication:**
- `POST /api/auth/register` - Create a new user account
- `POST /api/auth/login` - Authenticate and receive JWT token

**Processes:**
- `GET /api/processes` - List all processes
- `POST /api/processes` - Create a new process
- `GET /api/processes/{id}` - Get process details
- `PATCH /api/processes/{id}` - Update a process
- `DELETE /api/processes/{id}` - Delete a process

**Tasks:**
- `GET /api/tasks` - List all tasks
- `GET /api/tasks/{id}` - Get task details
- `PATCH /api/tasks/{id}` - Update task status

**Workflow Instances:**
- `GET /api/workflow_instances` - List workflow instances
- `POST /api/workflow_instances` - Start a new workflow
- `GET /api/workflow_instances/{id}` - Get instance details

Full API documentation with interactive testing is available at `/api/docs` when the application is running.

## Running Tests

The project includes test suites for both backend and frontend:

```bash
# Backend tests (PHPUnit)
docker exec -it bpms_backend php bin/phpunit

# Frontend tests (Vitest)
docker exec -it bpms_frontend npm test

# End-to-end tests (Playwright)
npx playwright test
```

## Development Workflow

For active development, the frontend runs with hot module replacement, so changes appear immediately in the browser. The backend requires clearing Symfony's cache after configuration changes:

```bash
docker exec -it bpms_backend php bin/console cache:clear
```

## Current Status and Roadmap

This is version 1.0 of the system. It provides core functionality for managing processes and tasks, but there are several features I'd like to add:

**Planned Features:**
- Visual BPMN designer using bpmn-js for creating workflows graphically
- Workflow engine implementation using Symfony's Workflow component
- Form builder for dynamic task forms
- Email notifications for task assignments
- Audit trail for tracking changes
- Timer events for scheduled tasks

The foundation is solid, with proper authentication, API documentation, and database structure. These additional features would build on top of this base.

## Deployment Notes

For production deployment, you'll want to:

1. Generate strong, unique passwords for all services
2. Set `APP_ENV=prod` in your environment
3. Configure HTTPS (use Let's Encrypt with Certbot)
4. Set up regular database backups
5. Configure proper logging and monitoring
6. Review and adjust CORS settings for your domain

The Docker setup is designed to work in production with minimal changes - just update the environment variables appropriately.

## Common Issues

**Database connection failed:** Make sure PostgreSQL container is running: `docker ps | grep postgres`

**JWT authentication not working:** Ensure you've generated the JWT keys: `php bin/console lexik:jwt:generate-keypair`

**Frontend can't reach API:** Check that CORS_ALLOW_ORIGIN in `.env` matches your frontend URL

**Port 80 already in use:** Another service is using port 80. Either stop that service or modify the port mapping in docker-compose.yml

## Contributing

If you'd like to contribute, feel free to fork the repository and submit a pull request. Please follow the existing code style and include tests for new features.

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

This project wouldn't be possible without these excellent frameworks and libraries:
- Symfony and API Platform teams for their fantastic PHP ecosystem
- React team for the component architecture
- BPMN.io for workflow visualization tools (planned integration)
- The Docker community for containerization best practices

---

**Note:** This is an educational/portfolio project demonstrating modern full-stack development practices. While the security measures are sound, please conduct a thorough security audit before using this in production with sensitive data.
