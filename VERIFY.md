# Verification Checklist

Use this checklist to verify your Lite BPMS installation is working correctly.

## Pre-Verification

Before running verification:

```bash
# Ensure all containers are running
docker-compose ps

# You should see 5 containers with "Up" status:
# - bpms_nginx
# - bpms_backend
# - bpms_frontend
# - bpms_postgres
# - bpms_redis
```

## Step 1: Docker Infrastructure ✅

### Check Container Status

```bash
docker-compose ps
```

**Expected Output:**
- All 5 containers should show "Up" status
- No containers in "Restarting" or "Exited" state

### Check Logs

```bash
# Check for errors in logs
docker-compose logs backend | grep -i error
docker-compose logs frontend | grep -i error
docker-compose logs nginx | grep -i error
```

**Expected:**
- No critical errors
- Backend should show "Listening on http://0.0.0.0:9000"
- Frontend should show "VITE ready" or similar

## Step 2: Network Security ✅

### Verify Port Exposure

```bash
# Check listening ports on host
netstat -an | grep LISTEN | grep ":80"
netstat -an | grep LISTEN | grep ":5432"
netstat -an | grep LISTEN | grep ":6379"
```

**Expected:**
- ✅ Port 80 should be LISTENING (Nginx)
- ❌ Port 5432 should NOT be listening on host (PostgreSQL internal only)
- ❌ Port 6379 should NOT be listening on host (Redis internal only)

### Test Database Isolation

```bash
# This should FAIL (good - means DB is not exposed)
psql -h localhost -p 5432 -U bpms_user -d bpms_db
```

**Expected:** Connection refused or timeout (database not accessible from host)

### Test Redis Protection

```bash
# This should FAIL (good - means Redis is not exposed)
redis-cli -h localhost -p 6379 ping
```

**Expected:** Connection refused (Redis not accessible from host)

## Step 3: Backend API ✅

### Health Check

```bash
curl http://localhost/health
```

**Expected Output:**
```
healthy
```

### API Documentation

Open in browser: http://localhost/api/docs

**Expected:**
- Swagger UI loads successfully
- Shows API endpoints (auth, processes, tasks, workflow_instances)
- "Authorize" button visible for JWT authentication

### Test Registration Endpoint

```bash
curl -X POST http://localhost/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "verify@test.com",
    "name": "Verify User",
    "password": "verify123"
  }'
```

**Expected Output:**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "email": "verify@test.com",
    "name": "Verify User"
  }
}
```

### Test Login Endpoint

```bash
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "verify@test.com",
    "password": "verify123"
  }'
```

**Expected Output:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": { ... }
}
```

### Test Protected Endpoint

```bash
# First get token from login
TOKEN="<paste_token_here>"

curl -X GET http://localhost/api/processes \
  -H "Authorization: Bearer $TOKEN"
```

**Expected Output:**
```json
{
  "hydra:member": [],
  "hydra:totalItems": 0
}
```

## Step 4: Frontend Application ✅

### Access Frontend

Open in browser: http://localhost

**Expected:**
- Login page loads
- No console errors (press F12)
- Styling looks correct (Tailwind CSS applied)
- Form inputs visible

### Test Registration Flow

1. Click "Register here" link
2. Fill in form:
   - Name: Test User
   - Email: test@example.com
   - Password: test123
3. Click "Register"

**Expected:**
- Redirects to login page
- Success message shown

### Test Login Flow

1. Enter credentials:
   - Email: test@example.com
   - Password: test123
2. Click "Sign in"

**Expected:**
- Redirects to Dashboard
- Shows welcome message with user name
- Navigation menu visible (Dashboard, Processes, My Tasks)

### Test Dashboard

After login:

**Expected:**
- Dashboard loads with stats cards
- "Active Processes: 0"
- "Pending Tasks: 0"
- "Completed Tasks: 0"
- No errors in browser console

### Test Navigation

Click through:
- Dashboard ✅
- Processes ✅
- My Tasks ✅

**Expected:**
- All pages load without errors
- Tables show "No data" messages (expected for fresh install)
- Logout button works

## Step 5: Database Connectivity ✅

### Check Database Exists

```bash
docker exec -it bpms_postgres psql -U bpms_user -l
```

**Expected:**
- Shows `bpms_db` in database list

### Check Tables Created

```bash
docker exec -it bpms_postgres psql -U bpms_user -d bpms_db -c "\dt"
```

**Expected:**
```
             List of relations
 Schema |        Name         | Type  |   Owner
--------+---------------------+-------+-----------
 public | doctrine_migration_versions | table | bpms_user
 public | users               | table | bpms_user
 public | processes           | table | bpms_user
 public | workflow_instances  | table | bpms_user
 public | tasks               | table | bpms_user
```

### Verify User Record

```bash
docker exec -it bpms_postgres psql -U bpms_user -d bpms_db -c "SELECT id, email, name FROM users;"
```

**Expected:**
- Shows registered user(s) from testing

## Step 6: Redis Connectivity ✅

### Check Redis Connection

```bash
docker exec -it bpms_redis redis-cli -a redis_dev_password_123 ping
```

**Expected Output:**
```
PONG
```

### Check Redis from Backend

```bash
docker exec -it bpms_backend php -r "
\$redis = new Redis();
\$redis->connect('redis', 6379);
\$redis->auth('redis_dev_password_123');
echo \$redis->ping('PONG') ? 'Connected' : 'Failed';
"
```

**Expected Output:**
```
Connected
```

## Step 7: CORS Configuration ✅

### Test CORS Headers

```bash
curl -I -X OPTIONS http://localhost/api/processes \
  -H "Origin: http://localhost" \
  -H "Access-Control-Request-Method: GET"
```

**Expected Headers:**
```
Access-Control-Allow-Origin: http://localhost
Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With
```

## Step 8: JWT Authentication ✅

### Verify JWT Keys Exist

```bash
docker exec -it bpms_backend ls -la config/jwt/
```

**Expected:**
```
private.pem
public.pem
```

### Test JWT Token Validation

```bash
# Login and get token
TOKEN=$(curl -s -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"test123"}' \
  | grep -o '"token":"[^"]*' | cut -d'"' -f4)

# Use token to access protected endpoint
curl -X GET http://localhost/api/processes \
  -H "Authorization: Bearer $TOKEN"
```

**Expected:**
- First request returns token
- Second request succeeds with 200 status

## Final Verification Summary

✅ **All checks passed?** Your BPMS is ready to use!

If any check failed, refer to:
1. [SETUP.md](SETUP.md) - Setup troubleshooting
2. [README.md](README.md) - General troubleshooting
3. Docker logs: `docker-compose logs <service>`

## Performance Check (Optional)

### Response Times

```bash
# Test API response time
time curl -s http://localhost/api/docs > /dev/null

# Test frontend load time
time curl -s http://localhost > /dev/null
```

**Expected:**
- API: < 500ms
- Frontend: < 1s

### Memory Usage

```bash
docker stats --no-stream
```

**Expected:**
- Backend: < 100MB
- Frontend: < 50MB
- PostgreSQL: < 50MB
- Redis: < 20MB
- Nginx: < 10MB

## Next Steps

Once all verifications pass:

1. ✅ System is ready for development
2. 📖 Read [README.md](README.md) for features
3. 🔧 Start building BPMN workflows
4. 📚 Explore API documentation at http://localhost/api/docs

---

**Verification Date:** _________________  
**Verified By:** _________________  
**All Tests Passed:** ☐ Yes ☐ No  
**Notes:** _____________________________
