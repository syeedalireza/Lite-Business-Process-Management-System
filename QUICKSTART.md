# Quick Start Guide

Get Lite BPMS running in **5 minutes**!

## Prerequisites

- ✅ Docker Desktop installed and running
- ✅ At least 4GB RAM available

## Installation Steps

### 1. Clone & Setup (30 seconds)

```bash
# Navigate to project directory
cd "c:\development\Lite Business Process Management System"

# The .env file is already configured for development
# (In production, change passwords in .env!)
```

### 2. Start Docker (60 seconds)

```bash
docker-compose up -d
```

Wait for all 5 containers to start:
- ✅ bpms_nginx
- ✅ bpms_backend
- ✅ bpms_frontend
- ✅ bpms_postgres
- ✅ bpms_redis

### 3. Setup Backend (2 minutes)

```bash
# Enter backend container
docker exec -it bpms_backend bash

# Install dependencies
composer install

# Generate JWT keys
php bin/console lexik:jwt:generate-keypair

# Create database
php bin/console doctrine:database:create

# Create tables
php bin/console doctrine:migrations:migrate --no-interaction

# Exit
exit
```

### 4. Open Application (instant)

**Frontend:** http://localhost

You should see the login page! 🎉

### 5. Create First User (30 seconds)

1. Click "Register here"
2. Fill in:
   - Name: Your Name
   - Email: admin@example.com
   - Password: admin123
3. Click "Register"
4. Login with your credentials

### 6. You're Done! ✅

Navigate through:
- **Dashboard** - View statistics
- **Processes** - Manage workflows (empty initially)
- **My Tasks** - View assigned tasks (empty initially)

## Next Steps

### Explore the API

Visit: http://localhost/api/docs

Interactive API documentation with Swagger UI.

### Create Your First Process

Coming soon: BPMN visual designer integration!

For now, you can:

```bash
# Create via API
curl -X POST http://localhost/api/processes \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My First Process",
    "processKey": "process_001",
    "status": "active"
  }'
```

### Verify Everything Works

Follow the detailed checklist: [VERIFY.md](VERIFY.md)

## Troubleshooting

### Port 80 Already in Use

```bash
# Stop IIS or other web server
# OR change port in docker-compose.yml:
services:
  nginx:
    ports:
      - "8080:80"  # Then access http://localhost:8080
```

### Containers Won't Start

```bash
# Check logs
docker-compose logs

# Rebuild
docker-compose down
docker-compose up --build
```

### Can't Login

```bash
# Check backend logs
docker logs bpms_backend

# Ensure JWT keys exist
docker exec -it bpms_backend ls config/jwt/

# Regenerate if missing
docker exec -it bpms_backend php bin/console lexik:jwt:generate-keypair
```

## Stopping & Starting

```bash
# Stop all containers
docker-compose down

# Start again
docker-compose up -d

# View status
docker-compose ps
```

## Need More Help?

- 📖 [README.md](README.md) - Full documentation
- 🔧 [SETUP.md](SETUP.md) - Detailed setup guide
- ✅ [VERIFY.md](VERIFY.md) - Verification checklist
- 🤝 [CONTRIBUTING.md](CONTRIBUTING.md) - Development guide

---

**Time to completion:** ~5 minutes  
**Difficulty:** Easy  
**Prerequisites:** Docker only

Happy coding! 🚀
