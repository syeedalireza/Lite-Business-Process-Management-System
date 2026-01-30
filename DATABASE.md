# Database Documentation

## Database Schema

Lite BPMS uses PostgreSQL 16 for data persistence.

## Entity Relationships

```
┌─────────────┐
│    User     │
└──────┬──────┘
       │ 1:N
       │
┌──────▼──────────┐
│     Task        │
└──────┬──────────┘
       │ N:1
       │
┌──────▼────────────────┐
│ WorkflowInstance      │
└──────┬────────────────┘
       │ N:1
       │
┌──────▼──────┐
│   Process   │
└─────────────┘
```

## Entities

### User
- Primary table for system users
- Implements Symfony UserInterface for authentication
- Fields: id, email (unique), name, password, roles, createdAt

### Process
- Defines workflow templates
- Fields: id, name, description, processKey (unique), status, version, bpmnXml, createdAt, updatedAt

### WorkflowInstance
- Runtime instances of processes
- Fields: id, process_id, status, currentState, variables (JSON), startedAt, completedAt

### Task
- Individual work items within workflow instances
- Fields: id, instance_id, assignee_id, name, description, status, taskKey, priority, formData (JSON), createdAt, completedAt

## Migrations

### Running Migrations

```bash
# Create new migration
php bin/console make:migration

# Execute migrations
php bin/console doctrine:migrations:migrate

# Check migration status
php bin/console doctrine:migrations:status
```

### Migration Best Practices

1. Always create migrations for schema changes
2. Test migrations on development database first
3. Never modify executed migrations
4. Use version control for all migrations

## Database Seeding

### Using Fixtures

```bash
# Load all fixtures
php bin/console doctrine:fixtures:load

# Load specific fixture
php bin/console doctrine:fixtures:load --group=dev

# Append fixtures (don't purge)
php bin/console doctrine:fixtures:load --append
```

### Quick Database Management

```bash
# Reset database (drop, create, migrate)
composer db:reset

# Seed database with test data
composer db:seed

# Full refresh (reset + seed)
composer db:refresh
```

## Test Database

A separate test database is used for testing:

- Database: `bpms_test`
- User: `bpms_test`
- Configuration: See `backend/.env.test`

## Backup & Restore

### Backup

```bash
docker-compose exec postgres pg_dump -U bpms_user bpms_db > backup.sql
```

### Restore

```bash
docker-compose exec -T postgres psql -U bpms_user bpms_db < backup.sql
```

## Performance Optimization

### Indexes

All foreign keys have automatic indexes. Additional indexes:
- User email (unique)
- Process processKey (unique)
- Task status

### Query Optimization

Use Symfony Profiler to monitor database queries:
```bash
php bin/console debug:profiler --latest
```

## Connection Details

**Development:**
- Host: postgres (Docker service)
- Port: 5432 (internal)
- Database: bpms_db
- User: bpms_user

**Test:**
- Database: bpms_test
- User: bpms_test

---

**Last Updated:** January 2026
