# Changelog

All notable changes to Lite BPMS will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned Features
- BPMN visual designer integration (bpmn-js)
- Workflow execution engine
- Form builder for user tasks
- Email notifications
- Audit trail
- Timer events
- Sub-processes support

## [1.0.0] - 2026-01-30

### Added
- Initial project setup with Docker Compose
- Symfony 7 backend with API Platform
- React + TypeScript frontend with Vite
- PostgreSQL database integration
- Redis cache and queue support
- JWT authentication system
- User management (registration, login)
- Process entity and CRUD operations
- Task entity and assignment system
- Workflow instance tracking
- RESTful API with OpenAPI documentation
- Responsive UI with Tailwind CSS
- Protected routes and authentication flow
- Docker security configuration (no exposed database ports)
- Comprehensive documentation (README, SETUP, VERIFY)
- Development environment with hot reload

### Security
- Password hashing with Argon2
- JWT token-based authentication
- CORS configuration
- Database and Redis password protection
- Network isolation for databases
- Input validation with Symfony Validator
- XSS protection
- SQL injection prevention via ORM

### Infrastructure
- Multi-stage Docker builds
- Nginx reverse proxy
- PHP 8.3-FPM
- Node.js 20
- Docker networking
- Volume persistence for data
- Health check endpoints

### Documentation
- README.md - Complete project documentation
- SETUP.md - Step-by-step setup guide
- VERIFY.md - Installation verification checklist
- CONTRIBUTING.md - Contribution guidelines
- API documentation via Swagger UI

## [0.1.0] - Development

### Added
- Project initialization
- Basic architecture design
- Technology stack selection

---

## Version History

- **1.0.0** - Full stack BPMS with authentication and basic entities
- **0.1.0** - Initial development setup

## Upgrade Guide

### Upgrading to 1.0.0

This is the first stable release. Follow [SETUP.md](SETUP.md) for installation.

## Support

For issues and questions:
- Check [README.md](README.md) troubleshooting section
- Review [VERIFY.md](VERIFY.md) for verification steps
- Open an issue on GitHub
