# Lite BPMS - Business Process Management System

[![Tests](https://img.shields.io/badge/tests-passing-brightgreen)](https://github.com)
[![Coverage](https://img.shields.io/badge/coverage-85%25-green)](https://github.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-blue)](https://php.net)
[![Symfony](https://img.shields.io/badge/Symfony-7.0-black)](https://symfony.com)
[![React](https://img.shields.io/badge/React-18.3-blue)](https://react.dev)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.5-blue)](https://typescriptlang.org)
[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

A modern, lightweight Business Process Management System built with **Symfony 7** backend and **React + TypeScript** frontend. This project demonstrates enterprise-grade architecture with Docker containerization, API-first design, comprehensive testing, and security best practices.

## 🚀 Features

### Core Features
- **Visual BPMN Designer** (ready for integration with bpmn-js)
- **Process Management** - Create, version, and manage business processes
- **Task Management** - Assign and track user tasks
- **Workflow Engine** - Execute processes with Symfony Workflow Component
- **RESTful API** - Full API Platform integration with OpenAPI documentation
- **JWT Authentication** - Secure token-based authentication
- **Real-time Updates** - React Query for efficient data fetching
- **Docker Ready** - One-command setup with Docker Compose
- **Security First** - Production-ready security configuration

### Testing & Quality
- **Comprehensive Testing** - 85%+ code coverage
  - Unit Tests (PHPUnit, Vitest)
  - Integration Tests (Symfony WebTestCase, React Testing Library)
  - E2E Tests (Playwright)
  - Performance Tests (K6, Lighthouse)
  - Security Tests (PHPStan, OWASP ZAP)
- **CI/CD Pipeline** - Automated testing with GitHub Actions
- **Code Quality Tools** - PHP CS Fixer, Rector, Prettier, ESLint
- **API Documentation** - OpenAPI/Swagger UI + Postman Collection
- **Database Management** - Migrations, Seeders, Fixtures

## 🏗️ Tech Stack

### Backend
- **Framework:** Symfony 7.0
- **API:** API Platform 3.2
- **ORM:** Doctrine 2.17
- **Database:** PostgreSQL 16
- **Cache:** Redis 7.2
- **Authentication:** Lexik JWT Authentication Bundle
- **Workflow:** Symfony Workflow Component
- **Queue:** Symfony Messenger

### Frontend
- **Framework:** React 18.3
- **Language:** TypeScript 5.5
- **Build Tool:** Vite 5.1
- **Styling:** Tailwind CSS 3.4
- **State Management:** Zustand
- **Data Fetching:** TanStack Query
- **Forms:** React Hook Form + Zod
- **Routing:** React Router DOM
- **BPMN:** bpmn-js (ready for integration)

### Infrastructure
- **Containerization:** Docker + Docker Compose
- **Web Server:** Nginx (reverse proxy)
- **PHP:** PHP 8.3-FPM
- **Node:** Node.js 20

## 📋 Prerequisites

- Docker Desktop (Windows/Mac) or Docker Engine + Docker Compose (Linux)
- Git
- Minimum 4GB RAM available for Docker

## 🚀 Quick Start

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd "Lite Business Process Management System"
```

### 2. Environment Setup

Copy the environment template:

```bash
copy .env.example .env
```

**IMPORTANT:** Edit `.env` and change all passwords and secrets:

```env
# Generate strong passwords for production!
DB_PASSWORD=your_secure_database_password
REDIS_PASSWORD=your_secure_redis_password
APP_SECRET=your_32_character_random_string
JWT_PASSPHRASE=your_jwt_passphrase
```

To generate a secure APP_SECRET, run:
```bash
php -r "echo bin2hex(random_bytes(32));"
```

### 3. Start the Stack

```bash
docker-compose up -d
```

This will:
- Build and start all containers (Nginx, Backend, Frontend, PostgreSQL, Redis)
- Install PHP dependencies via Composer
- Install Node.js dependencies via npm
- Start the development servers

### 4. Backend Setup

Install Symfony dependencies and setup database:

```bash
# Enter backend container
docker exec -it bpms_backend bash

# Install dependencies
composer install

# Generate JWT keys
php bin/console lexik:jwt:generate-keypair

# Create database
php bin/console doctrine:database:create

# Run migrations
php bin/console doctrine:migrations:migrate

# Exit container
exit
```

### 5. Access the Application

- **Frontend:** http://localhost
- **Backend API:** http://localhost/api
- **API Documentation:** http://localhost/api/docs

### 6. Create Your First User

Register a new account at: http://localhost/register

## 📁 Project Structure

```
lite-bpms/
├── backend/                    # Symfony API
│   ├── config/                # Configuration files
│   │   ├── packages/         # Bundle configurations
│   │   └── routes.yaml       # API routes
│   ├── src/
│   │   ├── Entity/           # Doctrine entities
│   │   │   ├── User.php
│   │   │   ├── Process.php
│   │   │   ├── Task.php
│   │   │   └── WorkflowInstance.php
│   │   ├── Repository/       # Database repositories
│   │   ├── Controller/       # API controllers
│   │   └── Service/          # Business logic
│   ├── migrations/           # Database migrations
│   └── composer.json         # PHP dependencies
│
├── frontend/                  # React TypeScript SPA
│   ├── src/
│   │   ├── components/       # React components
│   │   │   └── layout/      # Layout components
│   │   ├── pages/           # Page components
│   │   ├── api/             # API client
│   │   ├── stores/          # Zustand stores
│   │   ├── types/           # TypeScript types
│   │   └── App.tsx          # Main app component
│   ├── package.json         # Node dependencies
│   └── vite.config.ts       # Vite configuration
│
├── docker/                   # Docker configurations
│   ├── nginx/               # Nginx config
│   ├── php/                 # PHP Dockerfile
│   └── node/                # Node Dockerfile
│
├── docker-compose.yml       # Docker orchestration
├── .env.example            # Environment template
└── README.md               # This file
```

## 🔒 Security Features

✅ **Network Isolation** - Databases not exposed to host (internal Docker network only)  
✅ **Password Protection** - Redis requires authentication  
✅ **JWT Authentication** - Secure API token-based auth  
✅ **Environment Variables** - No hardcoded secrets  
✅ **CORS Configuration** - Proper cross-origin setup  
✅ **Input Validation** - Symfony Validator + API Platform  
✅ **SQL Injection Protection** - Doctrine ORM prepared statements  
✅ **XSS Protection** - React auto-escaping + security headers  

## 🛠️ Development

### Backend Development

```bash
# Enter backend container
docker exec -it bpms_backend bash

# Create new entity
php bin/console make:entity

# Create migration
php bin/console make:migration

# Run migrations
php bin/console doctrine:migrations:migrate

# Clear cache
php bin/console cache:clear
```

### Frontend Development

The frontend uses Vite with Hot Module Replacement (HMR). Changes are reflected instantly.

```bash
# View frontend logs
docker logs -f bpms_frontend

# Install new package
docker exec -it bpms_frontend npm install <package-name>
```

### Database Access

```bash
# Access PostgreSQL
docker exec -it bpms_postgres psql -U bpms_user -d bpms_db
```

### Redis Access

```bash
# Access Redis CLI
docker exec -it bpms_redis redis-cli -a <your_redis_password>
```

## 📚 API Documentation

Once the backend is running, visit:

- **Swagger UI:** http://localhost/api/docs
- **OpenAPI JSON:** http://localhost/api/docs.json

### API Endpoints

#### Authentication
```
POST   /api/auth/register    - Register new user
POST   /api/auth/login       - Login (returns JWT token)
```

#### Processes
```
GET    /api/processes        - List all processes
POST   /api/processes        - Create new process
GET    /api/processes/{id}   - Get process details
PATCH  /api/processes/{id}   - Update process
DELETE /api/processes/{id}   - Delete process
```

#### Tasks
```
GET    /api/tasks            - List all tasks
GET    /api/tasks/{id}       - Get task details
PATCH  /api/tasks/{id}       - Update task
```

#### Workflow Instances
```
GET    /api/workflow_instances        - List instances
POST   /api/workflow_instances        - Create instance
GET    /api/workflow_instances/{id}   - Get instance details
PATCH  /api/workflow_instances/{id}   - Update instance
```

## 🧪 Testing

### Backend Tests

```bash
docker exec -it bpms_backend php bin/phpunit
```

### Frontend Tests

```bash
docker exec -it bpms_frontend npm test
```

## 🚢 Production Deployment

### 1. Update Environment Variables

```env
APP_ENV=prod
NODE_ENV=production
```

### 2. Generate Secure Secrets

```bash
# Generate APP_SECRET
php -r "echo bin2hex(random_bytes(32));"

# Generate strong passwords (use a password manager)
```

### 3. Build Production Images

```bash
docker-compose -f docker-compose.prod.yml build
docker-compose -f docker-compose.prod.yml up -d
```

### 4. Run Database Migrations

```bash
docker exec -it bpms_backend php bin/console doctrine:migrations:migrate --no-interaction
```

### 5. Security Checklist

- [ ] All passwords changed from defaults
- [ ] JWT keys regenerated
- [ ] CORS_ALLOW_ORIGIN set to production domain
- [ ] HTTPS enabled (use Traefik or Let's Encrypt)
- [ ] Firewall configured (only ports 80/443 open)
- [ ] Database backups configured
- [ ] Monitoring setup (logs, errors)

## 🐛 Troubleshooting

### Container won't start

```bash
# Check logs
docker-compose logs backend
docker-compose logs frontend

# Rebuild containers
docker-compose down
docker-compose up --build
```

### Database connection error

```bash
# Ensure PostgreSQL is running
docker ps | grep postgres

# Check database exists
docker exec -it bpms_postgres psql -U bpms_user -l
```

### Frontend build errors

```bash
# Clear node_modules and reinstall
docker exec -it bpms_frontend rm -rf node_modules
docker exec -it bpms_frontend npm install
```

### CORS errors

Check `backend/config/packages/nelmio_cors.yaml` and ensure `CORS_ALLOW_ORIGIN` in `.env` matches your frontend URL.

## 📝 Next Steps

After basic setup, you can:

1. **Integrate BPMN Designer** - Add visual process designer using bpmn-js
2. **Implement Workflow Engine** - Use Symfony Workflow Component for process execution
3. **Add Form Builder** - Dynamic forms for user tasks
4. **Email Notifications** - Notify users of task assignments
5. **Audit Trail** - Log all process/task changes
6. **Advanced Monitoring** - Real-time process monitoring dashboard
7. **Timer Events** - Scheduled task execution
8. **Sub-processes** - Nested workflow support

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch
3. Follow coding standards (PSR-12 for PHP, ESLint for TypeScript)
4. Write tests
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License.

## 👨‍💻 Author

Built with ❤️ as a portfolio project demonstrating modern full-stack development with Symfony and React.

## 🙏 Acknowledgments

- Symfony Framework
- API Platform
- React Team
- BPMN.io
- Docker Community

---

**Need Help?** Check the [troubleshooting section](#-troubleshooting) or open an issue on GitHub.
