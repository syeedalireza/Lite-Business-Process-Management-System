# Setup Guide - Lite BPMS

This guide provides step-by-step instructions for setting up the Lite BPMS development environment.

## Prerequisites Check

Before starting, ensure you have:

- [ ] Docker Desktop installed and running
- [ ] At least 4GB RAM available for Docker
- [ ] Git installed
- [ ] Text editor (VS Code recommended)

## Step-by-Step Setup

### Step 1: Environment Configuration

1. Copy the environment template:
   ```bash
   copy .env.example .env
   ```

2. Edit `.env` with your preferred text editor

3. **CRITICAL:** Change these values:
   ```env
   DB_PASSWORD=<choose_strong_password>
   REDIS_PASSWORD=<choose_strong_password>
   APP_SECRET=<generate_32_char_random_string>
   JWT_PASSPHRASE=<choose_passphrase>
   ```

### Step 2: Start Docker Containers

```bash
# Start all services
docker-compose up -d

# Verify all containers are running
docker-compose ps
```

You should see 5 containers running:
- bpms_nginx
- bpms_backend
- bpms_frontend
- bpms_postgres
- bpms_redis

### Step 3: Backend Setup

```bash
# Enter backend container
docker exec -it bpms_backend bash

# Install PHP dependencies
composer install

# Create JWT key pair for authentication
php bin/console lexik:jwt:generate-keypair

# Create database
php bin/console doctrine:database:create

# Generate and run migrations
php bin/console make:migration
php bin/console doctrine:migrations:migrate --no-interaction

# Exit container
exit
```

### Step 4: Frontend Setup

Frontend setup is automatic! The container will:
- Install npm dependencies on first run
- Start Vite dev server with HMR
- Watch for file changes

You can monitor the frontend logs:
```bash
docker logs -f bpms_frontend
```

### Step 5: Verify Installation

1. **Frontend:** Open http://localhost in your browser
   - You should see the login page

2. **API Documentation:** Visit http://localhost/api/docs
   - You should see Swagger UI with API documentation

3. **Health Check:** curl http://localhost/health
   - Should return: "healthy"

### Step 6: Create Admin User

Option A: Via Registration Page
1. Go to http://localhost/register
2. Fill in the form
3. Click "Register"
4. Login with your credentials

Option B: Via Command Line
```bash
# Enter backend container
docker exec -it bpms_backend bash

# Create user manually (optional - for advanced users)
php bin/console doctrine:query:sql "INSERT INTO users (email, name, password, roles, created_at) VALUES ('admin@bpms.local', 'Admin User', '\$argon2id\$v=19\$m=65536,t=4,p=1\$...<hash>', '[\"ROLE_ADMIN\"]', NOW())"

# Exit
exit
```

## Post-Setup Verification

### Test Backend API

```bash
# Test registration endpoint
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "name": "Test User",
    "password": "password123"
  }'

# Test login endpoint
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

### Test Frontend

1. Open http://localhost
2. Register a new account
3. Login
4. Navigate to Dashboard
5. Check Processes and Tasks pages

## Common Setup Issues

### Issue: "Port 80 already in use"

**Solution:**
```bash
# Stop other services using port 80
# On Windows: Stop IIS or other web servers
# Change port in docker-compose.yml if needed:
services:
  nginx:
    ports:
      - "8080:80"  # Use port 8080 instead
```

### Issue: "composer: command not found"

**Solution:**
```bash
# Rebuild PHP container
docker-compose build backend
docker-compose up -d backend
```

### Issue: Frontend not loading

**Solution:**
```bash
# Check frontend logs
docker logs bpms_frontend

# Restart frontend container
docker-compose restart frontend

# If persistent, rebuild:
docker-compose down
docker-compose up --build frontend
```

### Issue: Database connection refused

**Solution:**
```bash
# Check PostgreSQL is running
docker ps | grep postgres

# Check DATABASE_URL in .env matches service name
# Should be: postgresql://user:pass@postgres:5432/db
```

### Issue: JWT token errors

**Solution:**
```bash
# Regenerate JWT keys
docker exec -it bpms_backend bash
php bin/console lexik:jwt:generate-keypair --overwrite
exit

# Restart backend
docker-compose restart backend
```

## Development Workflow

### Making Backend Changes

1. Edit files in `backend/src/`
2. Changes auto-reload (Symfony dev mode)
3. For new entities:
   ```bash
   docker exec -it bpms_backend php bin/console make:entity
   docker exec -it bpms_backend php bin/console make:migration
   docker exec -it bpms_backend php bin/console doctrine:migrations:migrate
   ```

### Making Frontend Changes

1. Edit files in `frontend/src/`
2. Vite HMR auto-reloads browser
3. For new packages:
   ```bash
   docker exec -it bpms_frontend npm install <package>
   ```

### Database Changes

```bash
# Create migration after entity changes
docker exec -it bpms_backend php bin/console make:migration

# Apply migration
docker exec -it bpms_backend php bin/console doctrine:migrations:migrate

# Rollback migration
docker exec -it bpms_backend php bin/console doctrine:migrations:migrate prev
```

### Viewing Logs

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f backend
docker-compose logs -f frontend

# Nginx access logs
docker exec -it bpms_nginx tail -f /var/log/nginx/access.log
```

## Database Management

### Access PostgreSQL

```bash
# Via Docker exec
docker exec -it bpms_postgres psql -U bpms_user -d bpms_db

# Common commands:
\dt              # List tables
\d users         # Describe users table
SELECT * FROM users;  # Query users
\q              # Quit
```

### Access Redis

```bash
# Via Docker exec
docker exec -it bpms_redis redis-cli -a <your_redis_password>

# Common commands:
KEYS *          # List all keys
GET <key>       # Get value
FLUSHALL        # Clear all (use with caution!)
```

### Backup Database

```bash
# Backup
docker exec bpms_postgres pg_dump -U bpms_user bpms_db > backup.sql

# Restore
docker exec -i bpms_postgres psql -U bpms_user bpms_db < backup.sql
```

## Stopping and Restarting

### Stop all services
```bash
docker-compose down
```

### Start all services
```bash
docker-compose up -d
```

### Restart specific service
```bash
docker-compose restart backend
docker-compose restart frontend
```

### Rebuild after changes
```bash
docker-compose down
docker-compose up --build
```

## Next Steps

Once setup is complete:

1. ✅ Verify all endpoints work
2. ✅ Create test processes
3. ✅ Explore API documentation
4. 📖 Read main [README.md](README.md) for features
5. 🔧 Start developing!

## Getting Help

If you encounter issues:

1. Check this setup guide
2. Review [README.md](README.md) troubleshooting section
3. Check Docker logs: `docker-compose logs`
4. Verify `.env` configuration
5. Try rebuilding: `docker-compose down && docker-compose up --build`

Happy coding! 🚀
