# Lite BPMS API Documentation

Complete API documentation for the Lite Business Process Management System.

## Base URL

```
http://localhost/api
```

## Authentication

The API uses JWT (JSON Web Tokens) for authentication.

### Register a New User

```http
POST /api/auth/register
Content-Type: application/json

{
  "email": "user@example.com",
  "name": "John Doe",
  "password": "securepassword"
}
```

**Response:**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "name": "John Doe"
  }
}
```

### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "securepassword"
}
```

**Response:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "email": "user@example.com",
    "name": "John Doe"
  }
}
```

### Using the Token

Include the JWT token in the Authorization header for protected endpoints:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

## Processes

### List All Processes

```http
GET /api/processes
Authorization: Bearer YOUR_JWT_TOKEN
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Leave Approval Process",
    "description": "Employee leave request approval workflow",
    "processKey": "leave_approval_v1",
    "status": "active",
    "version": 1,
    "createdAt": "2026-01-30T10:00:00+00:00",
    "updatedAt": "2026-01-30T10:00:00+00:00"
  }
]
```

### Get Process by ID

```http
GET /api/processes/{id}
Authorization: Bearer YOUR_JWT_TOKEN
```

### Create Process

```http
POST /api/processes
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "name": "Leave Approval Process",
  "description": "Employee leave request approval",
  "processKey": "leave_approval_v1",
  "status": "draft"
}
```

### Update Process

```http
PATCH /api/processes/{id}
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/merge-patch+json

{
  "status": "active"
}
```

### Delete Process

```http
DELETE /api/processes/{id}
Authorization: Bearer YOUR_JWT_TOKEN
```

## Tasks

### List All Tasks

```http
GET /api/tasks
Authorization: Bearer YOUR_JWT_TOKEN
```

### Get Task by ID

```http
GET /api/tasks/{id}
Authorization: Bearer YOUR_JWT_TOKEN
```

### Create Task

```http
POST /api/tasks
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "name": "Review Document",
  "description": "Please review the attached document",
  "taskKey": "review_task_001",
  "priority": 5,
  "status": "pending"
}
```

### Update Task

```http
PATCH /api/tasks/{id}
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/merge-patch+json

{
  "status": "completed"
}
```

## Workflow Instances

### List All Workflow Instances

```http
GET /api/workflow_instances
Authorization: Bearer YOUR_JWT_TOKEN
```

### Create Workflow Instance

```http
POST /api/workflow_instances
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json

{
  "process": "/api/processes/1",
  "status": "active",
  "variables": {
    "userId": 123,
    "requestType": "leave"
  }
}
```

## Error Handling

The API uses standard HTTP status codes:

- `200 OK` - Success
- `201 Created` - Resource created successfully
- `400 Bad Request` - Invalid request data
- `401 Unauthorized` - Authentication required or invalid token
- `403 Forbidden` - Insufficient permissions
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

**Error Response Format:**
```json
{
  "error": "Error message",
  "details": {
    "field": "Specific field error"
  }
}
```

## API Explorer

The API includes an interactive Swagger UI documentation available at:

```
http://localhost/api/docs
```

## Postman Collection

Import the included Postman collection from `postman/Lite-BPMS-API.postman_collection.json` for easy API testing.

## Rate Limiting

Currently, there are no rate limits in the development environment. Production deployments will implement appropriate rate limiting.

## Versioning

The API is currently at version 1.0.0. Future versions will maintain backward compatibility when possible.

---

**Last Updated:** January 2026
